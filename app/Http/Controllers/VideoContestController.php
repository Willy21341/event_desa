<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\YoutubeVideo;
use App\Models\FormResponse;
use App\Models\FormTemplate;
use App\Services\YouTubeService;
use App\Services\GoogleOAuthService;
use App\Services\VideoQuotaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class VideoContestController extends Controller
{
    protected $youtubeService;
    protected $googleOAuthService;
    protected $videoQuotaService;

    public function __construct(YouTubeService $youtubeService, GoogleOAuthService $googleOAuthService, VideoQuotaService $videoQuotaService)
    {
        $this->youtubeService = $youtubeService;
        $this->googleOAuthService = $googleOAuthService;
        $this->videoQuotaService = $videoQuotaService;
    }

    /**
     * Display video contest gallery for an event
     */
    public function index(Event $event)
    {
        if (!$event->isVideoContest()) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Event ini bukan lomba video.');
        }

        // Store current event slug in session for OAuth callback redirect
        session(['current_event_slug' => $event->slug]);

        // Get approved videos with pagination
        $videos = $event->approvedYoutubeVideos()
            ->with(['user', 'formResponse'])
            ->orderBy('like_count', 'desc')
            ->orderBy('view_count', 'desc')
            ->paginate(12);

        // Get leaderboard (top 10)
        $leaderboard = $event->getVideoLeaderboard(10);

        // Get video categories
        $categories = $event->getVideoCategories();

        // Get total statistics
        $totalVideos = $event->approvedYoutubeVideos()->count();
        $totalLikes = $event->approvedYoutubeVideos()->sum('like_count');
        $totalParticipants = $event->approvedYoutubeVideos()->distinct('user_id')->count('user_id');

        // Check if voting is active (simplified - active until event ends)
        $isVotingActive = $event->is_active && (!$event->end_date || !$event->end_date->isPast());

        // Check if user is authenticated for voting (only Google users)
        $canVote = session()->has('google_user') && $isVotingActive;

        return view('pages.video-contest.gallery', compact(
            'event',
            'videos',
            'leaderboard',
            'categories',
            'totalVideos',
            'totalLikes',
            'totalParticipants',
            'isVotingActive',
            'canVote'
        ));
    }

    /**
     * Display all video contest events
     */
    public function indexAll()
    {
        // Get all video contest events (including inactive ones to show proper status)
        $events = Event::where('is_video_contest', true)
            ->with(['youtubeVideos' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->orderByRaw("CASE 
                WHEN is_active = 1 AND start_date <= NOW() AND end_date >= NOW() THEN 1 
                WHEN is_active = 1 AND start_date > NOW() THEN 2 
                WHEN is_active = 1 AND end_date < NOW() THEN 3 
                ELSE 4 
            END")
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('pages.video-contest.index-all', compact('events'));
    }

    /**
     * Display video contest gallery for an event
     */
    public function gallery(Event $event, Request $request)
    {
        if (!$event->isVideoContest()) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Event ini bukan lomba video.');
        }

        // Start with approved videos query
        $query = $event->approvedYoutubeVideos()
            ->with(['user', 'formResponse']);

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('participant_name', 'like', "%{$search}%");
            });
        }

        // Apply category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Apply sorting
        $sortBy = $request->get('sort', 'likes');
        switch ($sortBy) {
            case 'views':
                $query->orderBy('view_count', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'duration':
                $query->orderBy('duration', 'desc');
                break;
            case 'likes':
            default:
                $query->orderBy('like_count', 'desc');
                break;
        }

        $videos = $query->paginate(12)->appends($request->all());

        // Auto-sync video data if needed (background process)
        $this->autoSyncVideosInBackground($videos);

        // Get video categories for filter
        $categories = $event->getVideoCategories();

        // Get total statistics
        $totalVideos = $event->approvedYoutubeVideos()->count();
        $totalLikes = $event->approvedYoutubeVideos()->sum('like_count');
        $totalParticipants = $event->approvedYoutubeVideos()->distinct('user_id')->count('user_id');

        // Check if voting is active (simplified - active until event ends)  
        $isVotingActive = $event->is_active && (!$event->end_date || !$event->end_date->isPast());

        // Check if user is authenticated for voting (only Google users)
        $canVote = session()->has('google_user') && $isVotingActive;

        return view('pages.video-contest.gallery', compact(
            'event',
            'videos',
            'categories',
            'totalVideos',
            'totalLikes',
            'totalParticipants',
            'isVotingActive',
            'canVote'
        ));
    }

    /**
     * Auto-sync videos in background to get latest YouTube data
     */
    private function autoSyncVideosInBackground($videos)
    {
        try {
            foreach ($videos as $video) {
                if ($video->needsSync()) {
                    // Queue sync job in background
                    dispatch(function () use ($video) {
                        $video->syncWithYouTube();
                    })->onQueue('youtube-sync');
                }
            }
        } catch (\Exception $e) {
            Log::warning('Auto-sync failed: ' . $e->getMessage());
        }
    }

    /**
     * Check if current user has liked a video
     */
    private function checkUserLiked($video)
    {
        if (Auth::check()) {
            return $video->likes()->where('user_id', Auth::id())->where('is_liked', true)->exists();
        } elseif (session()->has('google_user')) {
            $googleUser = session('google_user');
            return $video->likes()->where('google_user_id', $googleUser['id'])->where('is_liked', true)->exists();
        }
        return false;
    }

    /**
     * Show video contest submission form
     */
    public function create(Event $event)
    {
        if (!$event->isVideoContest()) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Event ini bukan lomba video.');
        }

        // Check if upload period is active
        $isUploadPeriodActive = $event->isVideoUploadPeriodActive();
        if (!$isUploadPeriodActive) {
            // Add warning message but still allow access for testing
            session()->flash('warning', 'Periode upload video belum/sudah tidak aktif, namun Anda masih dapat mencoba submit video.');
        }

        // Get video categories
        $categories = $event->getVideoCategories();

        return view('pages.video-contest.submit', compact(
            'event',
            'categories'
        ));
    }

    /**
     * Check video quota for email/phone
     */
    public function checkQuota(Request $request, Event $event)
    {
        $validator = Validator::make($request->all(), [
            'email_or_phone' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau No HP wajib diisi.'
            ]);
        }

        $quotaCheck = $this->videoQuotaService->checkQuota($request->email_or_phone, $event);

        // Prepare participant data from either registration or form response
        $participantData = null;

        if ($quotaCheck['registration']) {
            $participantData = [
                'full_name' => $quotaCheck['registration']->full_name,
                'email' => $quotaCheck['registration']->email,
                'phone' => $quotaCheck['registration']->phone
            ];
        } elseif ($quotaCheck['form_response']) {
            $responseData = $quotaCheck['form_response']->response_data;
            $participantData = [
                'full_name' => $responseData['participant_name'] ?? $responseData['name'] ?? '',
                'email' => $responseData['participant_email'] ?? $responseData['email'] ?? '',
                'phone' => $responseData['participant_phone'] ?? $responseData['phone'] ?? ''
            ];
        }

        return response()->json([
            'success' => $quotaCheck['has_quota'],
            'message' => $quotaCheck['message'],
            'quota_remaining' => $quotaCheck['quota_remaining'],
            'registration_data' => $participantData
        ]);
    }

    /**
     * Store video contest submission
     */
    public function store(Request $request, Event $event)
    {
        try {
            Log::info('Video submission started', [
                'event_id' => $event->id,
                'request_data' => $request->all()
            ]);

            if (!$event->isVideoContest()) {
                return $this->jsonOrRedirect($request, false, 'Event ini bukan lomba video.');
            }

            if (!$event->isVideoUploadPeriodActive()) {
                return $this->jsonOrRedirect($request, false, 'Periode upload video sudah berakhir.');
            }

            // Basic validation
            $validator = Validator::make($request->all(), [
                'email_or_phone' => 'required|string',
                'youtube_url' => 'required|url',
                'title' => 'required|string|max:255',
                'agreement' => 'required|accepted',
                'participant_name' => 'required|string|max:255',
                'participant_email' => 'required|email|max:255',
                'participant_phone' => 'nullable|string|max:20',
            ]);

            if ($validator->fails()) {
                Log::warning('Validation failed', ['errors' => $validator->errors()]);
                return $this->jsonOrRedirect($request, false, 'Data tidak valid: ' . $validator->errors()->first());
            }

            // Check video quota first
            $quotaCheck = $this->videoQuotaService->checkQuota($request->email_or_phone, $event);
            if (!$quotaCheck['has_quota']) {
                return $this->jsonOrRedirect($request, false, $quotaCheck['message']);
            }

            // Get the record (either registration or form response)
            $record = $quotaCheck['registration'] ?? $quotaCheck['form_response'];
            if (!$record) {
                return $this->jsonOrRedirect($request, false, 'Data registrasi tidak ditemukan.');
            }

            // Extract YouTube ID using our simple method
            $youtubeId = $this->extractYouTubeId($request->youtube_url);
            if (!$youtubeId) {
                return $this->jsonOrRedirect($request, false, 'URL YouTube tidak valid.');
            }

            // Check if video already exists
            $existingVideo = YoutubeVideo::where('youtube_id', $youtubeId)->first();
            if ($existingVideo) {
                return $this->jsonOrRedirect($request, false, 'Video ini sudah pernah disubmit.');
            }

            DB::beginTransaction();

            // Use video quota
            if (!$this->videoQuotaService->useQuota($record)) {
                return $this->jsonOrRedirect($request, false, 'Gagal menggunakan kuota video.');
            }

            // Get video data from YouTube API
            try {
                $videoData = $this->youtubeService->getVideoDetails($youtubeId);
                $description = $videoData['description'] ?? '';
                $duration = $videoData['duration'] ?? 0;
            } catch (\Exception $e) {
                // If YouTube API fails, use default values
                Log::warning('Failed to get YouTube data', ['youtube_id' => $youtubeId, 'error' => $e->getMessage()]);
                $description = '';
                $duration = 0;
            }

            // Get participant data from either Registration or FormResponse
            if ($record instanceof \App\Models\Registration) {
                $participantName = $record->full_name;
                $participantEmail = $record->email;
                $participantPhone = $record->phone;
                $recordType = 'registration';
                $recordId = $record->id;
            } else { // FormResponse
                $responseData = $record->response_data;
                $participantName = $responseData['participant_name'] ?? $responseData['name'] ?? $request->participant_name;
                $participantEmail = $responseData['participant_email'] ?? $responseData['email'] ?? $request->participant_email;
                $participantPhone = $responseData['participant_phone'] ?? $responseData['phone'] ?? $request->participant_phone;
                $recordType = 'form_response';
                $recordId = $record->id;
            }

            // Create YouTube video record directly (no form response needed)
            $youtubeVideo = YoutubeVideo::create([
                'event_id' => $event->id,
                'form_response_id' => null, // No form response for direct video contest
                'user_id' => Auth::id(),
                'youtube_id' => $youtubeId,
                'youtube_url' => $request->youtube_url,
                'title' => $request->title,
                'description' => $description,
                'thumbnail_url' => "https://img.youtube.com/vi/{$youtubeId}/maxresdefault.jpg",
                'duration' => $duration,
                'view_count' => 0,
                'like_count' => 0,
                'comment_count' => 0,
                'participant_name' => $participantName,
                'participant_email' => $participantEmail,
                'participant_phone' => $participantPhone,
                'status' => 'pending', // Needs admin approval
            ]);

            DB::commit();

            Log::info('Video submission successful', [
                'video_id' => $youtubeVideo->id,
                'record_type' => $recordType,
                'record_id' => $recordId,
                'participant_email' => $participantEmail
            ]);

            // Return appropriate response
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Video berhasil disubmit dan menunggu persetujuan admin!',
                    'redirect_url' => route('video-contest.submission-success', [
                        'event' => $event->slug,
                        'video' => $youtubeVideo->id
                    ])
                ]);
            }

            // Redirect to success page
            return redirect()->route('video-contest.submission-success', [
                'event' => $event->slug,
                'video' => $youtubeVideo->id
            ])->with('success', 'Video berhasil disubmit dan menunggu persetujuan admin.');
        } catch (\Exception $e) {
            DB::rollBack();

            // Return quota if it was used
            if (isset($registration)) {
                $this->videoQuotaService->returnQuota($registration);
            }

            Log::error('Video submission error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return $this->jsonOrRedirect($request, false, 'Terjadi kesalahan saat memproses submission video: ' . $e->getMessage());
        }
    }

    /**
     * Helper method to return JSON or redirect based on request type
     */
    private function jsonOrRedirect(Request $request, bool $success, string $message, array $data = [])
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $message,
                ...$data
            ], $success ? 200 : 400);
        }

        if ($success) {
            return redirect()->back()->with('success', $message);
        } else {
            return redirect()->back()->with('error', $message)->withInput();
        }
    }

    /**
     * Show submission success page
     */
    public function submissionSuccess(Event $event, YoutubeVideo $video)
    {
        if ($video->event_id !== $event->id) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Video tidak ditemukan.');
        }

        return view('pages.video-contest.submission-success', compact('event', 'video'));
    }

    /**
     * Show single video page
     */
    public function show(Event $event, YoutubeVideo $video)
    {
        if (!$event->isVideoContest() || $video->event_id !== $event->id) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Video tidak ditemukan.');
        }

        if (!$video->isApproved()) {
            return redirect()->route('video-contest.index', $event->slug)
                ->with('error', 'Video belum disetujui untuk ditampilkan.');
        }

        // Auto-sync video data for real-time views/likes
        if ($video->needsSync()) {
            $video->syncWithYouTube();
        }

        // Load relationships
        $video->load(['user', 'formResponse', 'likes']);

        // Get related videos from same event
        $moreVideos = $event->approvedYoutubeVideos()
            ->where('id', '!=', $video->id)
            ->limit(6)
            ->get();

        // Check if current user has liked this video (only Google users)
        $hasLiked = false;
        if (session()->has('google_user')) {
            $googleUser = session('google_user');
            $hasLiked = $video->likes()->where('google_user_id', $googleUser['id'])->where('is_liked', true)->exists();
        }

        // Check if voting is active (simplified - active until event ends)
        $isVotingActive = $event->is_active && (!$event->end_date || !$event->end_date->isPast());

        return view('pages.video-contest.detail', compact(
            'event',
            'video',
            'moreVideos',
            'hasLiked',
            'isVotingActive'
        ));
    }

    /**
     * Show video detail page
     */
    public function detail(Event $event, YoutubeVideo $video)
    {
        if (!$event->isVideoContest()) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Event ini bukan lomba video.');
        }

        // Store current URL for OAuth callback redirect
        session(['google_oauth_return_url' => url()->current()]);
        session(['current_event_slug' => $event->slug]);
        session(['current_video_id' => $video->id]);

        // Verify video belongs to the event
        if ($video->event_id !== $event->id) {
            return redirect()->route('video-contest.gallery', $event)
                ->with('error', 'Video tidak ditemukan dalam event ini.');
        }

        // Check if video is approved
        if ($video->status !== 'approved') {
            return redirect()->route('video-contest.gallery', $event)
                ->with('error', 'Video tidak tersedia.');
        }

        // Load relationships
        $video->load(['user', 'formResponse']);

        // Check if user has liked this video (only Google users)
        $googleUser = session('google_user');
        $video->user_liked = $googleUser ? $video->isLikedByGoogleUser($googleUser['id']) : false;

        // Get more videos from same event (excluding current video)
        $moreVideos = $event->approvedYoutubeVideos()
            ->where('id', '!=', $video->id)
            ->with(['user'])
            ->orderBy('like_count', 'desc')
            ->limit(8)
            ->get();

        // Increment view count (you might want to implement proper view tracking)
        $video->increment('view_count');

        return view('pages.video-contest.detail', compact('event', 'video', 'moreVideos'));
    }

    /**
     * Display leaderboard page
     */
    public function leaderboard(Event $event)
    {
        if (!$event->isVideoContest()) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Event ini bukan lomba video.');
        }

        // Get leaderboard videos
        $leaderboard = $event->getVideoLeaderboard(20);

        // Get total statistics
        $totalVideos = $event->approvedYoutubeVideos()->count();
        $totalLikes = $event->approvedYoutubeVideos()->sum('like_count');
        $totalParticipants = $event->approvedYoutubeVideos()->distinct('user_id')->count('user_id');

        // Check if voting is active (simplified - active until event ends)
        $isVotingActive = $event->is_active && (!$event->end_date || !$event->end_date->isPast());

        return view('pages.video-contest.leaderboard', compact(
            'event',
            'leaderboard',
            'totalVideos',
            'totalLikes',
            'totalParticipants',
            'isVotingActive'
        ));
    }

    /**
     * Get leaderboard data (AJAX)
     */
    public function leaderboardData(Event $event)
    {
        if (!$event->isVideoContest()) {
            return response()->json(['error' => 'Event ini bukan lomba video.'], 400);
        }

        $leaderboard = $event->getVideoLeaderboard(20);

        return response()->json([
            'success' => true,
            'leaderboard' => $leaderboard->map(function ($video, $index) {
                return [
                    'rank' => $index + 1,
                    'id' => $video->id,
                    'title' => $video->title,
                    'participant_name' => $video->participant_name,
                    'like_count' => $video->like_count,
                    'view_count' => $video->view_count,
                    'thumbnail_url' => $video->thumbnail_url,
                    'youtube_url' => $video->watch_url,
                    'duration' => $video->formatted_duration,
                    'category' => $video->category,
                ];
            })
        ]);
    }

    /**
     * Filter videos by category (AJAX)
     */
    public function filterByCategory(Request $request, Event $event)
    {
        if (!$event->isVideoContest()) {
            return response()->json(['error' => 'Event ini bukan lomba video.'], 400);
        }

        $category = $request->get('category');
        $sort = $request->get('sort', 'likes'); // likes, views, latest
        $page = $request->get('page', 1);

        $query = $event->approvedYoutubeVideos()->with(['user', 'formResponse']);

        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        // Apply sorting
        switch ($sort) {
            case 'views':
                $query->orderBy('view_count', 'desc');
                break;
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'likes':
            default:
                $query->orderBy('like_count', 'desc');
                break;
        }

        $videos = $query->paginate(12, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'videos' => $videos->map(function ($video) {
                return [
                    'id' => $video->id,
                    'title' => $video->title,
                    'participant_name' => $video->participant_name,
                    'like_count' => $video->like_count,
                    'view_count' => $video->view_count,
                    'thumbnail_url' => $video->thumbnail_url,
                    'embed_url' => $video->embed_url,
                    'watch_url' => $video->watch_url,
                    'duration' => $video->formatted_duration,
                    'category' => $video->category,
                    'created_at' => $video->created_at->format('d/m/Y H:i'),
                ];
            }),
            'pagination' => [
                'current_page' => $videos->currentPage(),
                'last_page' => $videos->lastPage(),
                'per_page' => $videos->perPage(),
                'total' => $videos->total(),
            ]
        ]);
    }
    /**
     * Validate YouTube video URL via AJAX
     */
    public function validateYouTubeVideo(Request $request, Event $event)
    {
        try {
            Log::info('=== YouTube Validation Start ===', [
                'url' => $request->input('youtube_url'),
                'method' => $request->method(),
                'all_input' => $request->all()
            ]);

            // Validate input
            $url = $request->input('youtube_url');
            if (!$url) {
                return response()->json([
                    'success' => false,
                    'message' => 'URL YouTube diperlukan'
                ], 400);
            }

            // Extract YouTube ID
            $youtubeId = $this->extractYouTubeId($url);
            Log::info('YouTube ID extracted', ['id' => $youtubeId]);

            if (!$youtubeId) {
                return response()->json([
                    'success' => false,
                    'message' => 'URL YouTube tidak valid. Pastikan URL berformat YouTube yang benar.'
                ], 400);
            }

            // Generate iframe embed URL with better parameters
            $embedUrl = "https://www.youtube.com/embed/{$youtubeId}?autoplay=0&rel=0&modestbranding=1";
            $fallbackEmbedUrl = "https://www.youtube-nocookie.com/embed/{$youtubeId}?autoplay=0&rel=0";

            $iframeHtml = '<iframe width="560" height="315" src="' . $embedUrl . '" title="YouTube video player" frameborder="0" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>';

            // Return basic success with iframe data
            return response()->json([
                'success' => true,
                'message' => 'Video YouTube valid!',
                'video' => [
                    'youtube_id' => $youtubeId,
                    'title' => 'Video YouTube',
                    'description' => 'Video dari URL: ' . $url,
                    'thumbnail_url' => "https://img.youtube.com/vi/{$youtubeId}/maxresdefault.jpg",
                    'embed_url' => $embedUrl,
                    'fallback_embed_url' => $fallbackEmbedUrl,
                    'iframe_html' => $iframeHtml,
                    'duration' => 'N/A',
                    'view_count' => 'N/A'
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('YouTube validation error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memvalidasi video: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Extract YouTube video ID from various URL formats
     */
    private function extractYouTubeId($url)
    {
        $patterns = [
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/watch\?.*?v=([a-zA-Z0-9_-]{11})/',
            '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Update video status (Admin)
     */
    public function updateStatus(Request $request, $videoId)
    {
        try {
            $video = YoutubeVideo::findOrFail($videoId);

            $validator = Validator::make($request->all(), [
                'status' => 'required|in:pending,approved,rejected',
                'reason' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak valid: ' . $validator->errors()->first()
                ], 422);
            }

            $oldStatus = $video->status;
            $video->status = $request->status;

            if ($request->reason) {
                $video->admin_notes = $request->reason;
            }

            $video->reviewed_at = now();
            $video->reviewed_by = Auth::id();
            $video->save();

            Log::info('Video status updated', [
                'video_id' => $video->id,
                'old_status' => $oldStatus,
                'new_status' => $video->status,
                'admin_id' => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => "Video berhasil di" . ($request->status === 'approved' ? 'setujui' : ($request->status === 'rejected' ? 'tolak' : 'ubah ke pending'))
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating video status', [
                'video_id' => $videoId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate status video'
            ], 500);
        }
    }

    /**
     * Bulk update video status (Admin)
     */
    public function bulkUpdateStatus(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'video_ids' => 'required|array',
                'video_ids.*' => 'integer|exists:youtube_videos,id',
                'status' => 'required|in:pending,approved,rejected',
                'reason' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak valid: ' . $validator->errors()->first()
                ], 422);
            }

            $videoIds = json_decode($request->video_ids);
            $updated = YoutubeVideo::whereIn('id', $videoIds)->update([
                'status' => $request->status,
                'admin_notes' => $request->reason,
                'reviewed_at' => now(),
                'reviewed_by' => Auth::id()
            ]);

            Log::info('Bulk video status update', [
                'video_ids' => $videoIds,
                'status' => $request->status,
                'updated_count' => $updated,
                'admin_id' => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => "{$updated} video berhasil di" . ($request->status === 'approved' ? 'setujui' : ($request->status === 'rejected' ? 'tolak' : 'ubah ke pending'))
            ]);
        } catch (\Exception $e) {
            Log::error('Error bulk updating video status', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate status video'
            ], 500);
        }
    }

    /**
     * Get video preview data (Admin)
     */
    public function preview($videoId)
    {
        try {
            $video = YoutubeVideo::findOrFail($videoId);

            return response()->json([
                'success' => true,
                'embed_url' => "https://www.youtube.com/embed/{$video->youtube_id}",
                'title' => $video->title,
                'description' => $video->description,
                'status' => $video->status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Video tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Get video details (Admin)
     */
    public function details($videoId)
    {
        try {
            $video = YoutubeVideo::with(['user', 'event'])->findOrFail($videoId);

            $html = view('dashboards.admin.video-contest.partials.video-details', compact('video'))->render();

            return response()->json([
                'success' => true,
                'html' => $html
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Video tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Handle video like/unlike
     */
    public function likeVideo(Event $event, Request $request)
    {
        try {
            // Only allow Google OAuth users to vote
            $googleUser = session('google_user');
            if (!$googleUser) {
                // Generate return URL for current page
                $returnUrl = $request->headers->get('referer') ?: url()->current();

                return response()->json([
                    'error' => 'Silakan login dengan Google untuk memberikan like',
                    'auth_url' => route('auth.google', ['return_url' => $returnUrl])
                ], 401);
            }

            $request->validate([
                'video_id' => 'required|integer|exists:youtube_videos,id'
            ]);

            $video = YoutubeVideo::findOrFail($request->video_id);

            // Verify video belongs to the event
            if ($video->event_id !== $event->id) {
                return response()->json([
                    'error' => 'Video tidak ditemukan dalam event ini'
                ], 404);
            }

            // Check if video is approved
            if ($video->status !== 'approved') {
                return response()->json([
                    'error' => 'Video belum disetujui'
                ], 400);
            }

            // Check if event is still active (simplified - no voting period restriction)
            if (!$event->is_active) {
                return response()->json([
                    'error' => 'Event sudah berakhir'
                ], 400);
            }

            // Check if event end date has passed
            if ($event->end_date && $event->end_date->isPast()) {
                return response()->json([
                    'error' => 'Event sudah berakhir'
                ], 400);
            }

            // Try YouTube API like using Google OAuth service
            $youtubeApiLiked = false;
            try {
                if (session()->has('youtube_access_token')) {
                    // Try YouTube like using Google user ID instead of Auth user
                    $youtubeApiLiked = $this->tryYouTubeLike($video->youtube_id, $googleUser['id']);
                    if ($youtubeApiLiked) {
                        Log::info('YouTube API like successful', [
                            'video_id' => $video->youtube_id,
                            'google_user_id' => $googleUser['id']
                        ]);
                    }
                } else {
                    Log::info('No YouTube access token available', [
                        'video_id' => $video->youtube_id,
                        'google_user_id' => $googleUser['id'],
                        'session_keys' => array_keys(session()->all())
                    ]);
                }
            } catch (\Exception $e) {
                Log::warning('YouTube like failed, proceeding with local like only', [
                    'error' => $e->getMessage(),
                    'video_id' => $video->youtube_id,
                    'google_user_id' => $googleUser['id']
                ]);
            }

            Log::info('Processing video like request', [
                'video_id' => $video->id,
                'youtube_id' => $video->youtube_id,
                'google_user_id' => $googleUser['id'],
                'current_like_count' => $video->like_count
            ]);

            // Use the improved VideoLikeController logic instead of the old toggleLike
            $videoLikeController = new \App\Http\Controllers\VideoLikeController(
                app(\App\Services\GoogleOAuthService::class)
            );

            // Create a request object with video_id
            $likeRequest = new Request(['video_id' => $video->id]);
            $likeResponse = $videoLikeController->toggleLike($likeRequest);
            $likeData = $likeResponse->getData(true);

            if (!$likeData['success']) {
                Log::error('VideoLikeController failed', [
                    'error' => $likeData['message'] ?? 'Unknown error',
                    'video_id' => $video->id
                ]);
                return response()->json([
                    'error' => $likeData['message'] ?? 'Gagal memproses like'
                ], 400);
            }

            Log::info('Video like processed successfully', [
                'video_id' => $video->id,
                'liked' => $likeData['liked'],
                'new_like_count' => $likeData['like_count'],
                'youtube_synced' => $youtubeApiLiked
            ]);

            // Refresh video data to get latest like count (which should be from YouTube after sync)
            $video->refresh();

            return response()->json([
                'success' => true,
                'message' => $likeData['message'],
                'liked' => $likeData['liked'],
                'like_count' => $video->like_count, // Use refreshed like count from YouTube
                'youtube_synced' => $youtubeApiLiked
            ]);
        } catch (\Exception $e) {
            Log::error('Video like error', [
                'error' => $e->getMessage(),
                'video_id' => $request->video_id ?? null,
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'error' => 'Gagal memproses like. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * YouTube API like for individual video - simplified approach
     */
    public function youtubeApiLike(YoutubeVideo $video)
    {
        try {
            // Only allow Google OAuth users
            $googleUser = session('google_user');
            if (!$googleUser) {
                // Generate return URL for current page
                $returnUrl = request()->headers->get('referer') ?: url()->current();

                return response()->json([
                    'error' => 'Silakan login dengan Google untuk memberikan like',
                    'auth_url' => route('auth.google', ['return_url' => $returnUrl])
                ], 401);
            }

            // Try YouTube API like directly
            if (session()->has('youtube_access_token')) {
                $youtubeSuccess = $this->tryYouTubeLike($video->youtube_id, $googleUser['id']);

                if ($youtubeSuccess) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Video berhasil dilike di YouTube!',
                        'youtube_synced' => true
                    ]);
                }
            }

            // If not authenticated, return auth URL for immediate redirect
            $returnUrl = request()->headers->get('referer') ?: url()->current();
            return response()->json([
                'success' => false,
                'auth_url' => route('auth.google', ['return_url' => $returnUrl]) // Use the main Google auth route like desa system
            ], 401);
        } catch (\Exception $e) {
            Log::error('YouTube API like failed', [
                'error' => $e->getMessage(),
                'video_id' => $video->youtube_id,
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Gagal like di YouTube'
            ], 500);
        }
    }

    /**
     * Redirect to Google OAuth for YouTube authentication
     */
    public function redirectToGoogle(Request $request)
    {
        try {
            // Store return URL in session if provided
            if ($request->has('return_url')) {
                session(['google_oauth_return_url' => $request->get('return_url')]);
            } elseif ($request->headers->get('referer')) {
                // Use HTTP referer as fallback
                session(['google_oauth_return_url' => $request->headers->get('referer')]);
            }

            $client = new \Google\Client();
            $client->setClientId(config('services.google.client_id'));
            $client->setClientSecret(config('services.google.client_secret'));

            $redirectUri = config('services.google.redirect_uri');
            Log::info('Using redirect URI', ['redirect_uri' => $redirectUri]);
            $client->setRedirectUri($redirectUri);

            // Add scopes for YouTube and user info
            $client->addScope('https://www.googleapis.com/auth/youtube.force-ssl');
            $client->addScope('https://www.googleapis.com/auth/userinfo.profile');
            $client->addScope('https://www.googleapis.com/auth/userinfo.email');

            $client->setPrompt('select_account consent');
            $client->setAccessType('offline');
            $client->setIncludeGrantedScopes(true);

            $authUrl = $client->createAuthUrl();

            Log::info('Google OAuth redirect generated', [
                'auth_url' => $authUrl,
                'return_url' => session('google_oauth_return_url')
            ]);

            return redirect($authUrl);
        } catch (\Exception $e) {
            Log::error('Google OAuth Error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error during Google authentication: ' . $e->getMessage());
        }
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback(Request $request)
    {
        if ($request->has('error')) {
            Log::error('Google OAuth Error: ' . $request->get('error'));
            return redirect()->route('home')
                ->with('error', 'Google OAuth Error: ' . $request->get('error'));
        }

        try {
            $client = new \Google\Client();
            $client->setClientId(config('services.google.client_id'));
            $client->setClientSecret(config('services.google.client_secret'));
            $client->setRedirectUri(config('services.google.redirect_uri'));

            $token = $client->fetchAccessTokenWithAuthCode($request->get('code'));

            if (!isset($token['access_token'])) {
                throw new \Exception('Failed to get access token');
            }

            // Get user info from Google
            $client->setAccessToken($token);
            $oauth2 = new \Google\Service\Oauth2($client);
            $userInfo = $oauth2->userinfo->get();

            // Store Google user data and access token in session
            session([
                'google_user' => [
                    'id' => $userInfo->id,
                    'email' => $userInfo->email,
                    'name' => $userInfo->name,
                    'picture' => $userInfo->picture,
                ],
                'google_access_token' => $token['access_token'],
                'youtube_access_token' => $token // Keep both for compatibility
            ]);

            Log::info('Google authentication successful', [
                'google_user_id' => $userInfo->id,
                'email' => $userInfo->email
            ]);

            // Get return URL from session
            $returnUrl = session('google_oauth_return_url');

            if ($returnUrl) {
                // Clear session data
                session()->forget(['google_oauth_return_url', 'current_event_slug', 'current_video_id']);

                return redirect($returnUrl)
                    ->with('success', 'Berhasil login dengan Google! Sekarang Anda dapat memberikan like pada video.');
            }

            // Fallback: redirect to event video contest page
            $eventSlug = session('current_event_slug');
            if ($eventSlug) {
                session()->forget(['current_event_slug', 'current_video_id']);
                return redirect()->route('video-contest.gallery', $eventSlug)
                    ->with('success', 'Berhasil login dengan Google! Sekarang Anda dapat memberikan like pada video.');
            }

            // Final fallback
            return redirect()->route('home')
                ->with('success', 'Berhasil login dengan Google!');
        } catch (\Exception $e) {
            Log::error('Google Callback Error: ' . $e->getMessage());

            // Try to redirect back to original page if available
            $returnUrl = session('google_oauth_return_url');
            if ($returnUrl) {
                session()->forget(['google_oauth_return_url', 'current_event_slug', 'current_video_id']);
                return redirect($returnUrl)
                    ->with('error', 'Gagal login dengan Google: ' . $e->getMessage());
            }

            return redirect()->route('home')
                ->with('error', 'Error during Google authentication: ' . $e->getMessage());
        }
    }

    /**
     * Try to like video on YouTube using API - improved version
     */
    private function tryYouTubeLike($youtubeId, $userId)
    {
        try {
            if (!session()->has('youtube_access_token')) {
                Log::info('No YouTube access token in session', ['user_id' => $userId]);
                return false;
            }

            $tokenData = session('youtube_access_token');
            Log::info('Token data structure', ['token_keys' => is_array($tokenData) ? array_keys($tokenData) : 'not_array']);

            // Extract access token
            $accessToken = is_array($tokenData) && isset($tokenData['access_token'])
                ? $tokenData['access_token']
                : $tokenData;

            if (empty($accessToken)) {
                Log::error('Empty access token', ['user_id' => $userId]);
                return false;
            }

            Log::info('Attempting YouTube like', [
                'youtube_id' => $youtubeId,
                'user_id' => $userId,
                'token_length' => strlen($accessToken)
            ]);

            // Use YouTube Data API to rate video
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post('https://www.googleapis.com/youtube/v3/videos/rate', [
                'id' => $youtubeId,
                'rating' => 'like'
            ]);

            Log::info('YouTube API response', [
                'youtube_id' => $youtubeId,
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                Log::info('YouTube API like successful', [
                    'youtube_id' => $youtubeId,
                    'user_id' => $userId,
                    'status' => $response->status()
                ]);
                return true;
            } else {
                Log::warning('YouTube API like failed', [
                    'youtube_id' => $youtubeId,
                    'user_id' => $userId,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('YouTube API like exception', [
                'youtube_id' => $youtubeId,
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Get real-time YouTube data for a video
     */
    public function getRealTimeData(Event $event, YoutubeVideo $video)
    {
        if (!$event->isVideoContest() || $video->event_id !== $event->id) {
            return response()->json(['error' => 'Video tidak ditemukan'], 404);
        }

        try {
            $youtubeService = app(\App\Services\YouTubeDataService::class);
            $data = $youtubeService->getVideoData($video->youtube_id, 30); // Cache for 30 seconds

            if ($data) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'youtube_id' => $video->youtube_id,
                        'title' => $data['title'],
                        'view_count' => $data['view_count'],
                        'like_count' => $data['like_count'],
                        'comment_count' => $data['comment_count'],
                        'duration' => $data['duration'],
                        'duration_formatted' => $data['duration_formatted'],
                        'last_updated' => $data['last_updated'],
                        // Include database values for comparison
                        'db_view_count' => $video->view_count,
                        'db_like_count' => $video->like_count,
                        'needs_sync' => $video->needsSync()
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dari YouTube API',
                'data' => [
                    'youtube_id' => $video->youtube_id,
                    'view_count' => $video->view_count,
                    'like_count' => $video->like_count,
                    'duration' => $video->duration,
                    'duration_formatted' => $video->getFormattedDurationAttribute()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Real-time data error for video ' . $video->youtube_id . ': ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data',
                'data' => [
                    'youtube_id' => $video->youtube_id,
                    'view_count' => $video->view_count,
                    'like_count' => $video->like_count,
                    'duration' => $video->duration,
                    'duration_formatted' => $video->getFormattedDurationAttribute()
                ]
            ]);
        }
    }

    /**
     * Sync video data with YouTube API
     */
    public function syncVideoData(Event $event, YoutubeVideo $video)
    {
        if (!$event->isVideoContest() || $video->event_id !== $event->id) {
            return response()->json(['error' => 'Video tidak ditemukan'], 404);
        }

        try {
            $oldData = [
                'view_count' => $video->view_count,
                'like_count' => $video->like_count,
                'duration' => $video->duration
            ];

            $synced = $video->syncWithYouTube();

            if ($synced) {
                $video->refresh();

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil disinkronisasi dengan YouTube',
                    'data' => [
                        'youtube_id' => $video->youtube_id,
                        'old_data' => $oldData,
                        'new_data' => [
                            'view_count' => $video->view_count,
                            'like_count' => $video->like_count,
                            'duration' => $video->duration,
                            'duration_formatted' => $video->getFormattedDurationAttribute()
                        ],
                        'changes' => [
                            'views_diff' => $video->view_count - $oldData['view_count'],
                            'likes_diff' => $video->like_count - $oldData['like_count'],
                            'duration_diff' => $video->duration - $oldData['duration']
                        ],
                        'last_sync_at' => $video->last_sync_at->toISOString()
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyinkronisasi data dengan YouTube'
            ]);
        } catch (\Exception $e) {
            Log::error('Sync video data error for video ' . $video->youtube_id . ': ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyinkronisasi data: ' . $e->getMessage()
            ]);
        }
    }
}
