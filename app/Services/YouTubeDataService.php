<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class YouTubeDataService
{
    private $apiKey;
    private $baseUrl = 'https://www.googleapis.com/youtube/v3';

    public function __construct()
    {
        $this->apiKey = config('services.youtube.api_key');
    }

    /**
     * Get video data from YouTube API with caching
     */
    public function getVideoData($videoId, $cacheDuration = 300): ?array
    {
        if (!$this->apiKey) {
            Log::warning('YouTube API key not configured');
            return null;
        }

        // Cache key for this video
        $cacheKey = "youtube_video_data_{$videoId}";

        // Try to get from cache first
        $cachedData = Cache::get($cacheKey);
        if ($cachedData !== null) {
            Log::info("YouTube data served from cache for video: {$videoId}");
            return $cachedData;
        }

        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}/videos", [
                'part' => 'snippet,statistics,contentDetails',
                'id' => $videoId,
                'key' => $this->apiKey
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['items'][0])) {
                    $video = $data['items'][0];

                    $videoData = [
                        'title' => $video['snippet']['title'] ?? '',
                        'description' => $video['snippet']['description'] ?? '',
                        'thumbnail_url' => $this->getBestThumbnail($video['snippet']['thumbnails'] ?? []),
                        'duration' => $this->parseDuration($video['contentDetails']['duration'] ?? 'PT0S'),
                        'duration_formatted' => $this->formatDuration($this->parseDuration($video['contentDetails']['duration'] ?? 'PT0S')),
                        'view_count' => (int)($video['statistics']['viewCount'] ?? 0),
                        'like_count' => (int)($video['statistics']['likeCount'] ?? 0),
                        'comment_count' => (int)($video['statistics']['commentCount'] ?? 0),
                        'category_id' => $video['snippet']['categoryId'] ?? null,
                        'published_at' => $video['snippet']['publishedAt'] ?? null,
                        'channel_title' => $video['snippet']['channelTitle'] ?? '',
                        'tags' => $video['snippet']['tags'] ?? [],
                        'last_updated' => now()->toISOString()
                    ];

                    // Cache the data
                    Cache::put($cacheKey, $videoData, $cacheDuration);

                    Log::info("YouTube data fetched and cached for video: {$videoId}");
                    return $videoData;
                }
            } else {
                Log::error("YouTube API error for video {$videoId}: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("YouTube API Exception for video {$videoId}: " . $e->getMessage());
        }

        // Cache null result to prevent repeated API calls for invalid videos
        Cache::put($cacheKey, null, 60); // Cache for 1 minute
        return null;
    }

    /**
     * Get multiple videos data in batch
     */
    public function getBatchVideoData(array $videoIds, $cacheDuration = 300): array
    {
        if (empty($videoIds) || !$this->apiKey) {
            return [];
        }

        // Limit to 50 videos per request (YouTube API limit)
        $chunks = array_chunk($videoIds, 50);
        $results = [];

        foreach ($chunks as $chunk) {
            $videoIdString = implode(',', $chunk);

            try {
                $response = Http::timeout(15)->get("{$this->baseUrl}/videos", [
                    'part' => 'snippet,statistics,contentDetails',
                    'id' => $videoIdString,
                    'key' => $this->apiKey
                ]);

                if ($response->successful()) {
                    $data = $response->json();

                    if (isset($data['items'])) {
                        foreach ($data['items'] as $video) {
                            $videoId = $video['id'];
                            $videoData = [
                                'youtube_id' => $videoId,
                                'title' => $video['snippet']['title'] ?? '',
                                'description' => $video['snippet']['description'] ?? '',
                                'thumbnail_url' => $this->getBestThumbnail($video['snippet']['thumbnails'] ?? []),
                                'duration' => $this->parseDuration($video['contentDetails']['duration'] ?? 'PT0S'),
                                'duration_formatted' => $this->formatDuration($this->parseDuration($video['contentDetails']['duration'] ?? 'PT0S')),
                                'view_count' => (int)($video['statistics']['viewCount'] ?? 0),
                                'like_count' => (int)($video['statistics']['likeCount'] ?? 0),
                                'comment_count' => (int)($video['statistics']['commentCount'] ?? 0),
                                'category_id' => $video['snippet']['categoryId'] ?? null,
                                'published_at' => $video['snippet']['publishedAt'] ?? null,
                                'channel_title' => $video['snippet']['channelTitle'] ?? '',
                                'tags' => $video['snippet']['tags'] ?? [],
                                'last_updated' => now()->toISOString()
                            ];

                            $results[$videoId] = $videoData;

                            // Cache individual video data
                            $cacheKey = "youtube_video_data_{$videoId}";
                            Cache::put($cacheKey, $videoData, $cacheDuration);
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error("YouTube Batch API Exception: " . $e->getMessage());
            }
        }

        Log::info("YouTube batch data fetched for " . count($results) . " videos");
        return $results;
    }

    /**
     * Get best quality thumbnail
     */
    private function getBestThumbnail(array $thumbnails): string
    {
        $priorities = ['maxres', 'high', 'medium', 'default'];

        foreach ($priorities as $priority) {
            if (isset($thumbnails[$priority]['url'])) {
                return $thumbnails[$priority]['url'];
            }
        }

        return '';
    }

    /**
     * Parse ISO 8601 duration to seconds
     */
    private function parseDuration(string $duration): int
    {
        try {
            $interval = new \DateInterval($duration);
            return ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
        } catch (\Exception $e) {
            Log::warning("Failed to parse duration: {$duration}");
            return 0;
        }
    }

    /**
     * Format duration in seconds to human readable format
     */
    public function formatDuration(int $seconds): string
    {
        if ($seconds < 60) {
            return "0:" . sprintf('%02d', $seconds);
        } elseif ($seconds < 3600) {
            $minutes = floor($seconds / 60);
            $remainingSeconds = $seconds % 60;
            return $minutes . ":" . sprintf('%02d', $remainingSeconds);
        } else {
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            $remainingSeconds = $seconds % 60;
            return $hours . ":" . sprintf('%02d', $minutes) . ":" . sprintf('%02d', $remainingSeconds);
        }
    }

    /**
     * Clear cache for specific video
     */
    public function clearVideoCache(string $videoId): void
    {
        $cacheKey = "youtube_video_data_{$videoId}";
        Cache::forget($cacheKey);
        Log::info("Cleared cache for video: {$videoId}");
    }

    /**
     * Check if API key is configured and working
     */
    public function testApiConnection(): array
    {
        if (!$this->apiKey) {
            return [
                'success' => false,
                'message' => 'YouTube API key not configured'
            ];
        }

        try {
            // Test with a known video ID
            $response = Http::timeout(5)->get("{$this->baseUrl}/videos", [
                'part' => 'snippet',
                'id' => 'dQw4w9WgXcQ', // Rick Roll video - always exists
                'key' => $this->apiKey
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['items'][0])) {
                    return [
                        'success' => true,
                        'message' => 'YouTube API connection successful',
                        'quota_cost' => 1
                    ];
                }
            }

            return [
                'success' => false,
                'message' => 'YouTube API responded but no data returned',
                'response' => $response->json()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'YouTube API connection failed: ' . $e->getMessage()
            ];
        }
    }
}
