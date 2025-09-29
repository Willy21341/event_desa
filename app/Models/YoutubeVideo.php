<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class YoutubeVideo extends Model
{
    protected $fillable = [
        'event_id',
        'form_response_id',
        'user_id',
        'youtube_id',
        'youtube_url',
        'title',
        'description',
        'thumbnail_url',
        'duration',
        'category',
        'status',
        'admin_notes',
        'approved_at',
        'approved_by',
        'like_count',
        'view_count',
        'comment_count',
        'last_sync_at',
        'participant_name',
        'participant_email',
        'participant_phone'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'last_sync_at' => 'datetime',
        'like_count' => 'integer',
        'view_count' => 'integer',
        'comment_count' => 'integer',
        'duration' => 'integer'
    ];

    /**
     * Get the event that owns the video
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the form response that owns the video (nullable for direct video contest)
     */
    public function formResponse(): BelongsTo
    {
        return $this->belongsTo(FormResponse::class);
    }

    /**
     * Get the user that owns the video
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the likes for the video
     */
    public function likes(): HasMany
    {
        return $this->hasMany(VideoLike::class);
    }

    /**
     * Get the user who approved the video
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Extract YouTube video ID from URL
     */
    public static function extractYouTubeId($url): ?string
    {
        $patterns = [
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/watch\?.*v=([a-zA-Z0-9_-]{11})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Validate YouTube URL
     */
    public static function validateYouTubeUrl($url): bool
    {
        return self::extractYouTubeId($url) !== null;
    }

    /**
     * Get YouTube video metadata from API
     */
    public static function getYouTubeVideoData($videoId): ?array
    {
        $apiKey = config('services.youtube.api_key');

        if (!$apiKey) {
            return null;
        }

        try {
            $response = Http::get('https://www.googleapis.com/youtube/v3/videos', [
                'part' => 'snippet,statistics,contentDetails',
                'id' => $videoId,
                'key' => $apiKey
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['items'][0])) {
                    $video = $data['items'][0];

                    // Parse duration from ISO 8601 format
                    $duration = null;
                    if (isset($video['contentDetails']['duration'])) {
                        $duration = self::parseDuration($video['contentDetails']['duration']);
                    }

                    return [
                        'title' => $video['snippet']['title'] ?? '',
                        'description' => $video['snippet']['description'] ?? '',
                        'thumbnail_url' => $video['snippet']['thumbnails']['high']['url'] ??
                            $video['snippet']['thumbnails']['default']['url'] ?? '',
                        'duration' => $duration,
                        'view_count' => (int)($video['statistics']['viewCount'] ?? 0),
                        'like_count' => (int)($video['statistics']['likeCount'] ?? 0),
                        'comment_count' => (int)($video['statistics']['commentCount'] ?? 0),
                        'category_id' => $video['snippet']['categoryId'] ?? null,
                        'published_at' => $video['snippet']['publishedAt'] ?? null,
                    ];
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('YouTube API Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Parse ISO 8601 duration to seconds
     */
    private static function parseDuration($duration): int
    {
        $interval = new \DateInterval($duration);
        return ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
    }

    /**
     * Sync video data with YouTube API using new service
     * Note: like_count from YouTube is displayed, local likes are for tracking only
     */
    public function syncWithYouTube(): bool
    {
        $youtubeService = app(\App\Services\YouTubeDataService::class);
        $data = $youtubeService->getVideoData($this->youtube_id);

        if ($data) {
            // Get current local like count for comparison
            $localLikeCount = $this->getAccurateLikeCount();

            // Update with YouTube data including like_count
            $this->update([
                'title' => $data['title'],
                'description' => $data['description'],
                'thumbnail_url' => $data['thumbnail_url'],
                'duration' => $data['duration'],
                'view_count' => $data['view_count'],
                'like_count' => $data['like_count'], // Use YouTube like count for display
                'comment_count' => $data['comment_count'],
                'last_sync_at' => now()
            ]);

            Log::info("Synced YouTube data for video {$this->youtube_id}: {$data['view_count']} views, YouTube likes: {$data['like_count']}, Local likes: {$localLikeCount}, {$data['duration']} seconds");
            return true;
        }

        Log::warning("Failed to sync YouTube data for video {$this->youtube_id}");
        return false;
    }

    /**
     * Check if video needs sync (older than 5 minutes)
     */
    public function needsSync(): bool
    {
        if (!$this->last_sync_at) {
            return true;
        }

        return $this->last_sync_at->diffInMinutes(now()) >= 5;
    }

    /**
     * Auto sync if needed
     */
    public function autoSync(): bool
    {
        if ($this->needsSync()) {
            return $this->syncWithYouTube();
        }
        return false;
    }

    /**
     * Get fresh YouTube data without caching
     */
    public function getFreshYouTubeData(): ?array
    {
        $youtubeService = app(\App\Services\YouTubeDataService::class);
        $youtubeService->clearVideoCache($this->youtube_id);
        return $youtubeService->getVideoData($this->youtube_id, 0); // No cache
    }

    /**
     * Get real-time view count from YouTube
     */
    public function getRealTimeViewCount(): int
    {
        $data = $this->getFreshYouTubeData();
        return $data['view_count'] ?? $this->view_count ?? 0;
    }

    /**
     * Get real-time like count from YouTube
     */
    public function getRealTimeLikeCount(): int
    {
        $data = $this->getFreshYouTubeData();
        return $data['like_count'] ?? $this->like_count ?? 0;
    }

    /**
     * Get real-time duration from YouTube
     */
    public function getRealTimeDuration(): int
    {
        $data = $this->getFreshYouTubeData();
        return $data['duration'] ?? $this->duration ?? 0;
    }

    /**
     * Get formatted duration with real-time data
     */
    public function getRealTimeFormattedDuration(): string
    {
        $data = $this->getFreshYouTubeData();
        if ($data && isset($data['duration_formatted'])) {
            return $data['duration_formatted'];
        }
        return $this->getFormattedDurationAttribute();
    }

    /**
     * Check if video is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if video is pending approval
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Approve video
     */
    public function approve($adminId = null, $notes = null): bool
    {
        return $this->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $adminId,
            'admin_notes' => $notes
        ]);
    }

    /**
     * Reject video
     */
    public function reject($adminId = null, $notes = null): bool
    {
        return $this->update([
            'status' => 'rejected',
            'approved_by' => $adminId,
            'admin_notes' => $notes
        ]);
    }

    /**
     * Get formatted duration
     */
    public function getFormattedDurationAttribute(): string
    {
        if (!$this->duration) {
            return '0:00';
        }

        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;

        return sprintf('%d:%02d', $minutes, $seconds);
    }

    /**
     * Get embed URL
     */
    public function getEmbedUrlAttribute(): string
    {
        return "https://www.youtube.com/embed/{$this->youtube_id}";
    }

    /**
     * Get watch URL
     */
    public function getWatchUrlAttribute(): string
    {
        return "https://www.youtube.com/watch?v={$this->youtube_id}";
    }

    /**
     * Scope for approved videos
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for pending videos
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for event videos
     */
    public function scopeForEvent($query, $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    /**
     * Scope for ordering by likes
     */
    public function scopeOrderByLikes($query, $direction = 'desc')
    {
        return $query->orderBy('like_count', $direction);
    }

    /**
     * Check if video is liked by user (DEPRECATED - Only Google OAuth users can vote)
     */
    public function isLikedBy($user): bool
    {
        // Only Google OAuth users can vote now
        return false;
    }

    /**
     * Get user liked status for this video (DEPRECATED - Only Google OAuth users can vote)
     */
    public function getUserLikedStatus($user = null): bool
    {
        // Only Google OAuth users can vote now
        return false;
    }

    /**
     * Check if a Google user has liked this video
     */
    public function isLikedByGoogleUser($googleUserId): bool
    {
        if (!$googleUserId) {
            return false;
        }

        return $this->likes()
            ->where('google_user_id', $googleUserId)
            ->where('is_liked', true)
            ->exists();
    }

    /**
     * Get accurate like count from database
     */
    public function getAccurateLikeCount(): int
    {
        return $this->likes()->where('is_liked', true)->count();
    }

    /**
     * Sync like count with YouTube data (not local database)
     * Local likes are for tracking only, display shows YouTube count
     */
    public function syncLikeCount(): void
    {
        // Force sync with YouTube to get latest like count
        $this->syncWithYouTube();
    }
}
