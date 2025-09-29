<?php

namespace App\Http\Controllers;

use App\Models\YoutubeVideo;
use App\Models\VideoLike;
use App\Models\Event;
use App\Services\GoogleOAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class VideoLikeController extends Controller
{
    protected $googleOAuthService;

    public function __construct(GoogleOAuthService $googleOAuthService)
    {
        $this->googleOAuthService = $googleOAuthService;
    }

    /**
     * Initiate Google OAuth for liking videos
     */
    public function initiateGoogleAuth(Request $request)
    {
        $videoId = $request->get('video_id');
        $returnUrl = $request->get('return_url', url()->previous());

        // Store video ID and return URL in session
        Session::put('like_video_id', $videoId);
        Session::put('like_return_url', $returnUrl);

        // Get authorization URL
        $authUrl = $this->googleOAuthService->getAuthorizationUrl([
            'https://www.googleapis.com/auth/youtube'
        ]);

        return redirect($authUrl);
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback(Request $request)
    {
        $code = $request->get('code');
        $state = $request->get('state');
        $error = $request->get('error');

        if ($error) {
            Log::error('Google OAuth error: ' . $error);
            return redirect()->route('events.index')
                ->with('error', 'Gagal melakukan autentikasi dengan Google.');
        }

        if (!$code) {
            return redirect()->route('events.index')
                ->with('error', 'Kode autentikasi tidak ditemukan.');
        }

        // Exchange code for access token
        $tokenData = $this->googleOAuthService->getAccessToken($code, $state);

        if (!$tokenData) {
            return redirect()->route('events.index')
                ->with('error', 'Gagal mendapatkan token akses.');
        }

        // Get user profile
        $userProfile = $this->googleOAuthService->getUserProfile($tokenData['access_token']);

        if (!$userProfile) {
            return redirect()->route('events.index')
                ->with('error', 'Gagal mendapatkan profil pengguna.');
        }

        // Store user data and token in session
        Session::put('google_user', [
            'id' => $userProfile['id'],
            'email' => $userProfile['email'],
            'name' => $userProfile['name'],
            'picture' => $userProfile['picture'] ?? null,
        ]);

        Session::put('google_access_token', $tokenData['access_token']);
        Session::put('google_refresh_token', $tokenData['refresh_token'] ?? null);

        // Get video ID from session and redirect to like
        $videoId = Session::pull('like_video_id');
        $returnUrl = Session::pull('like_return_url', route('events.index'));

        if ($videoId) {
            return redirect()->route('video-like.toggle', $videoId)
                ->with('success', 'Berhasil login dengan Google!');
        }

        return redirect($returnUrl)
            ->with('success', 'Berhasil login dengan Google!');
    }

    /**
     * Toggle like for a video
     */
    public function toggleLike(Request $request)
    {
        $videoId = $request->input('video_id');
        $video = YoutubeVideo::findOrFail($videoId);

        $event = $video->event;

        if (!$event->isVideoContest()) {
            return response()->json(['success' => false, 'message' => 'Event ini bukan lomba video.'], 400);
        }

        // Check if event is still active (simplified - no voting period restriction)
        if (!$event->is_active) {
            return response()->json(['success' => false, 'message' => 'Event sudah berakhir.'], 400);
        }

        // Check if event end date has passed
        if ($event->end_date && $event->end_date->isPast()) {
            return response()->json(['success' => false, 'message' => 'Event sudah berakhir.'], 400);
        }

        if (!$video->isApproved()) {
            return response()->json(['success' => false, 'message' => 'Video belum disetujui.'], 400);
        }

        // Only allow Google OAuth users to vote
        $googleUser = Session::get('google_user');
        $googleAccessToken = Session::get('google_access_token');

        // Check if user is authenticated via Google
        if (!$googleUser) {
            // Generate return URL for current page
            $returnUrl = request()->headers->get('referer') ?: url()->current();

            return response()->json([
                'success' => false,
                'message' => 'Anda harus login dengan Google untuk memberikan like.',
                'requires_auth' => true,
                'auth_url' => route('auth.google', ['return_url' => $returnUrl])
            ], 401);
        }

        try {
            // Initialize variables
            $isLiked = false;
            $newLikeCount = 0;

            // Use database transaction to ensure consistency
            DB::transaction(function () use ($video, $googleUser, &$isLiked, &$newLikeCount) {
                // Check if user already liked this video (only check Google user)
                $existingLike = VideoLike::where('youtube_video_id', $video->id)
                    ->where('google_user_id', $googleUser['id'])
                    ->first();

                if ($existingLike) {
                    // Toggle existing like
                    $newIsLiked = !$existingLike->is_liked;
                    $existingLike->update([
                        'is_liked' => $newIsLiked,
                        'liked_at' => $newIsLiked ? now() : null
                    ]);
                    $isLiked = $newIsLiked;
                } else {
                    // Create new like
                    VideoLike::create([
                        'youtube_video_id' => $video->id,
                        'user_id' => null, // No registered user, only Google user
                        'google_user_id' => $googleUser['id'],
                        'google_email' => $googleUser['email'],
                        'google_name' => $googleUser['name'],
                        'is_liked' => true,
                        'liked_at' => now(),
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent()
                    ]);
                    $isLiked = true;
                }

                // Recalculate and update video like count accurately
                $newLikeCount = VideoLike::where('youtube_video_id', $video->id)
                    ->where('is_liked', true)
                    ->count();

                // Ensure like count is never negative
                $newLikeCount = max(0, $newLikeCount);

                $video->update(['like_count' => $newLikeCount]);
            });

            // If we have Google access token, also like on YouTube
            if ($isLiked && $googleAccessToken) {
                try {
                    $this->googleOAuthService->likeYouTubeVideo($googleAccessToken, $video->youtube_id);

                    // Sync with YouTube to get updated like count after successful YouTube like
                    $video->syncWithYouTube();
                    // Refresh like count from database after sync
                    $newLikeCount = $video->fresh()->like_count;

                    Log::info('Video successfully liked on YouTube and synced', [
                        'video_id' => $video->id,
                        'youtube_id' => $video->youtube_id,
                        'new_like_count' => $newLikeCount
                    ]);
                } catch (\Exception $e) {
                    Log::warning('Failed to like video on YouTube: ' . $e->getMessage());
                    // Don't fail the request if YouTube like fails
                }
            } elseif (!$isLiked && $googleAccessToken) {
                try {
                    $this->googleOAuthService->unlikeYouTubeVideo($googleAccessToken, $video->youtube_id);

                    // Sync with YouTube to get updated like count after successful YouTube unlike
                    $video->syncWithYouTube();
                    // Refresh like count from database after sync
                    $newLikeCount = $video->fresh()->like_count;

                    Log::info('Video successfully unliked on YouTube and synced', [
                        'video_id' => $video->id,
                        'youtube_id' => $video->youtube_id,
                        'new_like_count' => $newLikeCount
                    ]);
                } catch (\Exception $e) {
                    Log::warning('Failed to unlike video on YouTube: ' . $e->getMessage());
                    // Don't fail the request if YouTube unlike fails
                }
            }

            return response()->json([
                'success' => true,
                'liked' => $isLiked,
                'like_count' => $newLikeCount,
                'message' => $isLiked ? 'Video berhasil di-like!' : 'Like berhasil dibatalkan.'
            ]);
        } catch (\Exception $e) {
            Log::error('Error toggling video like: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses like.'
            ], 500);
        }
    }

    /**
     * Get like status for a video
     */
    public function getLikeStatus(YoutubeVideo $video)
    {
        $googleUser = Session::get('google_user');

        $hasLiked = false;

        // Only check for Google users
        if ($googleUser) {
            $hasLiked = VideoLike::where('youtube_video_id', $video->id)
                ->where('is_liked', true)
                ->where('google_user_id', $googleUser['id'])
                ->exists();
        }

        return response()->json([
            'success' => true,
            'has_liked' => $hasLiked,
            'like_count' => $video->like_count,
            'is_authenticated' => (bool) $googleUser,
            'auth_url' => route('auth.google', ['return_url' => request()->headers->get('referer') ?: url()->current()])
        ]);
    }

    /**
     * Get user's liked videos
     */
    public function getUserLikedVideos(Request $request)
    {
        $googleUser = Session::get('google_user');

        if (!$googleUser) {
            return response()->json(['error' => 'Google authentication required'], 401);
        }

        $likedVideos = VideoLike::with(['youtubeVideo.event'])
            ->where('is_liked', true)
            ->where('google_user_id', $googleUser['id'])
            ->orderBy('liked_at', 'desc')
            ->paginate(12);

        return response()->json([
            'success' => true,
            'liked_videos' => $likedVideos->map(function ($like) {
                return [
                    'id' => $like->youtubeVideo->id,
                    'title' => $like->youtubeVideo->title,
                    'participant_name' => $like->youtubeVideo->participant_name,
                    'thumbnail_url' => $like->youtubeVideo->thumbnail_url,
                    'like_count' => $like->youtubeVideo->like_count,
                    'view_count' => $like->youtubeVideo->view_count,
                    'event_name' => $like->youtubeVideo->event->title,
                    'event_slug' => $like->youtubeVideo->event->slug,
                    'liked_at' => $like->liked_at->format('d/m/Y H:i'),
                ];
            }),
            'pagination' => [
                'current_page' => $likedVideos->currentPage(),
                'last_page' => $likedVideos->lastPage(),
                'per_page' => $likedVideos->perPage(),
                'total' => $likedVideos->total(),
            ]
        ]);
    }

    /**
     * Logout from Google
     */
    public function logoutGoogle()
    {
        $accessToken = Session::get('google_access_token');

        if ($accessToken) {
            try {
                $this->googleOAuthService->revokeToken($accessToken);
            } catch (\Exception $e) {
                Log::warning('Failed to revoke Google token: ' . $e->getMessage());
            }
        }

        // Clear Google session data
        Session::forget(['google_user', 'google_access_token', 'google_refresh_token']);

        return redirect()->back()->with('success', 'Berhasil logout dari Google.');
    }

    /**
     * Get video like statistics
     */
    public function getVideoLikeStats(YoutubeVideo $video)
    {
        $stats = [
            'total_likes' => $video->like_count,
            'total_unique_likers' => VideoLike::where('youtube_video_id', $video->id)
                ->where('is_liked', true)
                ->count(),
            'registered_users' => VideoLike::where('youtube_video_id', $video->id)
                ->where('is_liked', true)
                ->whereNotNull('user_id')
                ->count(),
            'google_users' => VideoLike::where('youtube_video_id', $video->id)
                ->where('is_liked', true)
                ->whereNotNull('google_user_id')
                ->count(),
            'recent_likes' => VideoLike::where('youtube_video_id', $video->id)
                ->where('is_liked', true)
                ->where('liked_at', '>=', now()->subDays(7))
                ->count(),
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Handle YouTube API like integration
     */
    public function youtubeApiLike(Request $request)
    {
        $videoId = $request->input('video_id');

        if (!$videoId) {
            return response()->json([
                'success' => false,
                'message' => 'Video ID diperlukan.'
            ], 400);
        }

        try {
            // For now, we'll use the existing local like functionality
            // Later, this can be expanded to integrate with YouTube Data API

            // Find the video by YouTube ID
            $video = YoutubeVideo::where('youtube_id', $videoId)->first();

            if (!$video) {
                return response()->json([
                    'success' => false,
                    'message' => 'Video tidak ditemukan.'
                ], 404);
            }

            // Use the existing toggle like functionality
            $likeRequest = new Request(['video_id' => $video->id]);
            $toggleResult = $this->toggleLike($likeRequest);

            // If the toggle was successful, return success
            if ($toggleResult->getStatusCode() === 200) {
                $data = $toggleResult->getData(true);
                if ($data['success']) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Successfully liked the video!',
                        'liked' => $data['liked'],
                        'like_count' => $data['like_count']
                    ]);
                }
            }

            // If not successful, return the original response
            return $toggleResult;
        } catch (\Exception $e) {
            Log::error('YouTube API like error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses like.',
                'error' => 'Internal server error'
            ], 500);
        }
    }

    /**
     * Authorize YouTube access for the current user
     */
    public function authorizeYouTube(Request $request)
    {
        // Remove the Auth::check() requirement since we only want Google OAuth
        try {
            // Get authorization URL for YouTube scope
            $authUrl = $this->googleOAuthService->getAuthorizationUrl([
                'https://www.googleapis.com/auth/youtube'
            ]);

            return response()->json([
                'success' => true,
                'auth_url' => $authUrl
            ]);
        } catch (\Exception $e) {
            Log::error('YouTube authorization error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to get authorization URL.'
            ], 500);
        }
    }

    /**
     * Get YouTube authentication status
     */
    public function getYouTubeAuthStatus(Request $request)
    {
        $googleUser = Session::get('google_user');
        $googleAccessToken = Session::get('google_access_token');

        return response()->json([
            'success' => true,
            'authenticated' => !empty($googleUser) && !empty($googleAccessToken),
            'user' => $googleUser
        ]);
    }
}
