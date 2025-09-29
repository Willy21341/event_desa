<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\YoutubeVideo;
use App\Services\YouTubeDataService;
use Illuminate\Support\Facades\Log;

class SyncYouTubeVideos extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'youtube:sync 
                            {--event= : Sync videos for specific event ID}
                            {--force : Force sync all videos regardless of last sync time}
                            {--batch=10 : Number of videos to process in each batch}';

    /**
     * The console command description.
     */
    protected $description = 'Sync YouTube video data (views, likes, duration) from YouTube API';

    private $youtubeService;

    public function __construct()
    {
        parent::__construct();
        $this->youtubeService = app(YouTubeDataService::class);
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting YouTube video sync...');

        // Test API connection first
        $apiTest = $this->youtubeService->testApiConnection();
        if (!$apiTest['success']) {
            $this->error('YouTube API connection failed: ' . $apiTest['message']);
            return 1;
        }

        $this->info('✓ YouTube API connection successful');

        // Build query
        $query = YoutubeVideo::query();

        if ($this->option('event')) {
            $query->where('event_id', $this->option('event'));
            $this->info('Filtering by event ID: ' . $this->option('event'));
        }

        if (!$this->option('force')) {
            // Only sync videos that need updating (older than 5 minutes or never synced)
            $query->where(function ($q) {
                $q->whereNull('last_sync_at')
                    ->orWhere('last_sync_at', '<', now()->subMinutes(5));
            });
        }

        $videos = $query->get();
        $totalVideos = $videos->count();

        if ($totalVideos === 0) {
            $this->info('No videos need syncing.');
            return 0;
        }

        $this->info("Found {$totalVideos} videos to sync");

        $batchSize = (int) $this->option('batch');
        $batches = $videos->chunk($batchSize);
        $syncedCount = 0;
        $failedCount = 0;

        $progressBar = $this->output->createProgressBar($totalVideos);
        $progressBar->start();

        foreach ($batches as $batchIndex => $batch) {
            $this->info("\nProcessing batch " . ($batchIndex + 1) . " of " . $batches->count());

            // Get video IDs for batch API call
            $videoIds = $batch->pluck('youtube_id')->toArray();

            // Fetch data for all videos in batch
            $batchData = $this->youtubeService->getBatchVideoData($videoIds);

            foreach ($batch as $video) {
                try {
                    if (isset($batchData[$video->youtube_id])) {
                        $data = $batchData[$video->youtube_id];

                        $oldViews = $video->view_count;
                        $oldLikes = $video->like_count;

                        $video->update([
                            'title' => $data['title'],
                            'description' => $data['description'],
                            'thumbnail_url' => $data['thumbnail_url'],
                            'duration' => $data['duration'],
                            'view_count' => $data['view_count'],
                            'like_count' => $data['like_count'],
                            'comment_count' => $data['comment_count'],
                            'last_sync_at' => now()
                        ]);

                        $syncedCount++;

                        if ($this->getOutput()->isVerbose()) {
                            $this->line("  ✓ {$video->youtube_id}: {$oldViews}→{$data['view_count']} views, {$oldLikes}→{$data['like_count']} likes");
                        }
                    } else {
                        $failedCount++;
                        $this->warn("  ✗ Failed to sync {$video->youtube_id}");
                        Log::warning("YouTube sync failed for video: {$video->youtube_id}");
                    }
                } catch (\Exception $e) {
                    $failedCount++;
                    $this->error("  ✗ Error syncing {$video->youtube_id}: " . $e->getMessage());
                    Log::error("YouTube sync error for video {$video->youtube_id}: " . $e->getMessage());
                }

                $progressBar->advance();
            }

            // Small delay between batches to respect API rate limits
            if ($batchIndex < $batches->count() - 1) {
                sleep(1);
            }
        }

        $progressBar->finish();

        $this->newLine(2);
        $this->info("Sync completed!");
        $this->info("✓ Successfully synced: {$syncedCount} videos");

        if ($failedCount > 0) {
            $this->warn("✗ Failed to sync: {$failedCount} videos");
        }

        $this->info("Total processed: {$totalVideos} videos");

        return 0;
    }
}
