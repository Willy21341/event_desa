<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoLike extends Model
{
    protected $fillable = [
        'youtube_video_id',
        'user_id',
        'google_user_id',
        'google_email',
        'google_name',
        'is_liked',
        'youtube_like_id',
        'liked_at',
        'synced_at',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'is_liked' => 'boolean',
        'liked_at' => 'datetime',
        'synced_at' => 'datetime'
    ];

    /**
     * Get the video that owns the like
     */
    public function youtubeVideo(): BelongsTo
    {
        return $this->belongsTo(YoutubeVideo::class);
    }

    /**
     * Get the user that owns the like
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if Google user has liked a video (only Google OAuth users can vote)
     */
    public static function hasUserLikedVideo($videoId, $userId = null, $googleUserId = null): bool
    {
        $query = self::where('youtube_video_id', $videoId)
            ->where('is_liked', true);

        // Only check for Google users
        if ($googleUserId) {
            $query->where('google_user_id', $googleUserId);
        } else {
            // No regular users allowed
            return false;
        }

        return $query->exists();
    }

    /**
     * Toggle like for a video (only Google OAuth users)
     */
    public static function toggleLike($videoId, $userId = null, $googleUserId = null, $googleEmail = null, $googleName = null): bool
    {
        // Only allow Google users to vote
        if (!$googleUserId) {
            return false;
        }

        // Find existing like record (only check Google user)
        $existingLike = self::where('youtube_video_id', $videoId)
            ->where('google_user_id', $googleUserId)
            ->first();

        if ($existingLike) {
            // Toggle existing like
            $newLikedState = !$existingLike->is_liked;
            $existingLike->update([
                'is_liked' => $newLikedState,
                'liked_at' => $newLikedState ? now() : null
            ]);

            return $newLikedState;
        } else {
            // Create new like
            self::create([
                'youtube_video_id' => $videoId,
                'user_id' => null, // No registered users
                'google_user_id' => $googleUserId,
                'google_email' => $googleEmail,
                'google_name' => $googleName,
                'is_liked' => true,
                'liked_at' => now(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);

            return true;
        }
    }

    /**
     * Get like count for a video
     */
    public static function getLikeCount($videoId): int
    {
        return self::where('youtube_video_id', $videoId)
            ->where('is_liked', true)
            ->count();
    }

    /**
     * Sync like count to video
     */
    public static function syncLikeCountToVideo($videoId): void
    {
        $likeCount = self::getLikeCount($videoId);

        YoutubeVideo::where('id', $videoId)->update([
            'like_count' => $likeCount
        ]);
    }

    /**
     * Scope for liked videos
     */
    public function scopeLiked($query)
    {
        return $query->where('is_liked', true);
    }

    /**
     * Scope for specific video
     */
    public function scopeForVideo($query, $videoId)
    {
        return $query->where('youtube_video_id', $videoId);
    }

    /**
     * Scope for specific user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for specific Google user
     */
    public function scopeForGoogleUser($query, $googleUserId)
    {
        return $query->where('google_user_id', $googleUserId);
    }
}
