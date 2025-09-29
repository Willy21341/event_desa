<?php

namespace App\Services;

use App\Models\YoutubeVideo;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class YouTubeService
{
    protected $apiKey;
    protected $baseUrl = 'https://www.googleapis.com/youtube/v3';

    public function __construct()
    {
        $this->apiKey = config('services.youtube.api_key');
    }

    /**
     * Validate YouTube URL and extract video ID
     */
    public function validateAndExtractVideoId($url): ?string
    {
        return YoutubeVideo::extractYouTubeId($url);
    }

    /**
     * Get video details from YouTube API
     */
    public function getVideoDetails($videoId): ?array
    {
        if (!$this->apiKey) {
            Log::error('YouTube API key not configured');
            return null;
        }

        try {
            $response = Http::get("{$this->baseUrl}/videos", [
                'part' => 'snippet,statistics,contentDetails,status',
                'id' => $videoId,
                'key' => $this->apiKey
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['items'][0])) {
                    return $this->formatVideoData($data['items'][0]);
                }
            }

            Log::error('YouTube API request failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('YouTube API Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Format video data from YouTube API response
     */
    private function formatVideoData($videoData): array
    {
        $snippet = $videoData['snippet'] ?? [];
        $statistics = $videoData['statistics'] ?? [];
        $contentDetails = $videoData['contentDetails'] ?? [];
        $status = $videoData['status'] ?? [];

        return [
            'title' => $snippet['title'] ?? '',
            'description' => $snippet['description'] ?? '',
            'thumbnail_url' => $this->getBestThumbnail($snippet['thumbnails'] ?? []),
            'duration' => $this->parseDuration($contentDetails['duration'] ?? ''),
            'view_count' => (int)($statistics['viewCount'] ?? 0),
            'like_count' => (int)($statistics['likeCount'] ?? 0),
            'comment_count' => (int)($statistics['commentCount'] ?? 0),
            'category_id' => $snippet['categoryId'] ?? null,
            'published_at' => $snippet['publishedAt'] ?? null,
            'privacy_status' => $status['privacyStatus'] ?? 'unknown',
            'embeddable' => $status['embeddable'] ?? false,
            'public_stats_viewable' => $status['publicStatsViewable'] ?? false,
        ];
    }

    /**
     * Get the best quality thumbnail
     */
    private function getBestThumbnail($thumbnails): string
    {
        $priorities = ['maxres', 'high', 'medium', 'standard', 'default'];

        foreach ($priorities as $quality) {
            if (isset($thumbnails[$quality]['url'])) {
                return $thumbnails[$quality]['url'];
            }
        }

        return '';
    }

    /**
     * Parse ISO 8601 duration to seconds
     */
    private function parseDuration($duration): int
    {
        if (empty($duration)) {
            return 0;
        }

        try {
            $interval = new \DateInterval($duration);
            return ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
        } catch (\Exception $e) {
            Log::error('Error parsing video duration: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Check if video is public and embeddable
     */
    public function isVideoPublicAndEmbeddable($videoId): bool
    {
        $details = $this->getVideoDetails($videoId);

        if (!$details) {
            return false;
        }

        return $details['privacy_status'] === 'public' && $details['embeddable'];
    }

    /**
     * Get video categories from YouTube API
     */
    public function getVideoCategories($regionCode = 'ID'): array
    {
        if (!$this->apiKey) {
            return [];
        }

        try {
            $response = Http::get("{$this->baseUrl}/videoCategories", [
                'part' => 'snippet',
                'regionCode' => $regionCode,
                'key' => $this->apiKey
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $categories = [];

                foreach ($data['items'] ?? [] as $item) {
                    $categories[$item['id']] = $item['snippet']['title'];
                }

                return $categories;
            }
        } catch (\Exception $e) {
            Log::error('YouTube Categories API Error: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Search videos by query
     */
    public function searchVideos($query, $maxResults = 10): array
    {
        if (!$this->apiKey) {
            return [];
        }

        try {
            $response = Http::get("{$this->baseUrl}/search", [
                'part' => 'snippet',
                'q' => $query,
                'type' => 'video',
                'maxResults' => $maxResults,
                'key' => $this->apiKey
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['items'] ?? [];
            }
        } catch (\Exception $e) {
            Log::error('YouTube Search API Error: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Get channel details
     */
    public function getChannelDetails($channelId): ?array
    {
        if (!$this->apiKey) {
            return null;
        }

        try {
            $response = Http::get("{$this->baseUrl}/channels", [
                'part' => 'snippet,statistics',
                'id' => $channelId,
                'key' => $this->apiKey
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['items'][0])) {
                    return $data['items'][0];
                }
            }
        } catch (\Exception $e) {
            Log::error('YouTube Channel API Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Validate video meets contest requirements
     */
    public function validateVideoForContest($videoId, $rules = []): array
    {
        $details = $this->getVideoDetails($videoId);
        $errors = [];

        if (!$details) {
            $errors[] = 'Video tidak ditemukan atau tidak dapat diakses';
            return $errors;
        }

        // Check if video is public
        if ($details['privacy_status'] !== 'public') {
            $errors[] = 'Video harus berstatus public';
        }

        // Check if video is embeddable
        if (!$details['embeddable']) {
            $errors[] = 'Video harus dapat di-embed';
        }

        // Check minimum duration (if specified)
        if (isset($rules['min_duration']) && $details['duration'] < $rules['min_duration']) {
            $errors[] = 'Video harus minimal ' . gmdate('i:s', $rules['min_duration']) . ' menit';
        }

        // Check maximum duration (if specified)
        if (isset($rules['max_duration']) && $details['duration'] > $rules['max_duration']) {
            $errors[] = 'Video tidak boleh lebih dari ' . gmdate('i:s', $rules['max_duration']) . ' menit';
        }

        // Check if published date is within allowed range
        if (isset($rules['min_publish_date']) && $details['published_at']) {
            $publishedDate = new \DateTime($details['published_at']);
            $minDate = new \DateTime($rules['min_publish_date']);

            if ($publishedDate < $minDate) {
                $errors[] = 'Video harus dipublikasikan setelah ' . $minDate->format('d/m/Y');
            }
        }

        return $errors;
    }

    /**
     * Get quota usage estimation
     */
    public function getQuotaUsage(): array
    {
        // YouTube API quota costs:
        // - videos.list: 1 unit per call
        // - search.list: 100 units per call
        // - channels.list: 1 unit per call
        // - videoCategories.list: 1 unit per call

        return [
            'daily_limit' => config('services.youtube.quota_limit', 10000),
            'video_details' => 1,
            'search' => 100,
            'channel_details' => 1,
            'categories' => 1
        ];
    }
}
