<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\YoutubeVideo;
use App\Services\YouTubeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class VideoContestAdminController extends Controller
{
    protected $youtubeService;

    public function __construct(YouTubeService $youtubeService)
    {
        $this->youtubeService = $youtubeService;
    }

    /**
     * Display simplified video contest interface (Main Dashboard)
     */
    public function index(Request $request)
    {
        // Get all events for filter
        $events = Event::where('is_active', true)
            ->orderBy('title', 'asc')
            ->get();

        // Get videos with basic filtering
        $query = YoutubeVideo::with(['user', 'event'])
            ->withCount('likes');

        // Apply simple filters
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('participant_name', 'like', "%{$search}%");
            });
        }

        $videos = $query->orderBy('created_at', 'desc')
            ->paginate(12); // Grid layout, 12 per page

        // Calculate stats
        $totalVideos = YoutubeVideo::count();
        $pendingVideos = YoutubeVideo::where('status', 'pending')->count();
        $approvedVideos = YoutubeVideo::where('status', 'approved')->count();
        $rejectedVideos = YoutubeVideo::where('status', 'rejected')->count();

        return view('dashboards.admin.video-contest.index', compact(
            'videos',
            'events',
            'totalVideos',
            'pendingVideos',
            'approvedVideos',
            'rejectedVideos'
        ));
    }

    /**
     * Show video details (Keep this for detailed view)
     */
    public function showVideo(YoutubeVideo $video)
    {
        $video->load(['event', 'formResponse', 'user', 'approvedBy', 'likes']);

        // Get latest data from YouTube API
        $youtubeData = $this->youtubeService->getVideoDetails($video->youtube_id);

        return view('dashboards.admin.video-contest.show-video', compact('video', 'youtubeData'));
    }

    /**
     * Get video details via AJAX
     */
    public function getVideoDetails(YoutubeVideo $video)
    {
        try {
            $video->load(['event', 'formResponse', 'user', 'approvedBy']);

            return response()->json([
                'success' => true,
                'video' => [
                    'id' => $video->id,
                    'title' => $video->title,
                    'description' => $video->description,
                    'youtube_id' => $video->youtube_id,
                    'youtube_url' => $video->youtube_url,
                    'thumbnail_url' => $video->thumbnail_url,
                    'duration' => $video->duration,
                    'status' => $video->status,
                    'view_count' => $video->view_count,
                    'like_count' => $video->like_count,
                    'admin_notes' => $video->admin_notes,
                    'created_at' => $video->created_at,
                    'approved_at' => $video->approved_at,
                    'participant_name' => $video->participant_name,
                    'participant_email' => $video->participant_email,
                    'user' => $video->user ? [
                        'name' => $video->user->name,
                        'email' => $video->user->email
                    ] : null,
                    'event' => $video->event ? [
                        'title' => $video->event->title,
                        'slug' => $video->event->slug
                    ] : null
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting video details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Video tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Update video status (Simplified)
     */
    public function updateVideoStatus(Request $request, YoutubeVideo $video)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        try {
            $video->update([
                'status' => $request->status,
                'admin_notes' => $request->admin_notes,
                'reviewed_at' => now(),
                'reviewed_by' => Auth::id(),
            ]);

            // If approved, also set approved fields
            if ($request->status === 'approved') {
                $video->update([
                    'approved_at' => now(),
                    'approved_by' => Auth::id(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => "Video berhasil di{$request->status}."
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating video status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate status video.'
            ], 500);
        }
    }

    /**
     * Simple export functionality
     */
    public function exportVideos(Request $request, Event $event)
    {
        $videos = $event->youtubeVideos()
            ->with(['user', 'formResponse'])
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = "video-submissions-{$event->slug}-" . date('Y-m-d') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\""
        ];

        $callback = function () use ($videos) {
            $file = fopen('php://output', 'w');

            // Header
            fputcsv($file, [
                'ID',
                'Title',
                'Participant',
                'Email',
                'Phone',
                'Status',
                'YouTube URL',
                'Views',
                'Likes',
                'Submitted At',
                'Admin Notes'
            ]);

            // Data
            foreach ($videos as $video) {
                fputcsv($file, [
                    $video->id,
                    $video->title,
                    $video->participant_name ?? ($video->user ? $video->user->name : 'Unknown'),
                    $video->participant_email ?? ($video->user ? $video->user->email : 'Unknown'),
                    $video->participant_phone ?? 'N/A',
                    ucfirst($video->status),
                    $video->youtube_url,
                    $video->view_count,
                    $video->like_count,
                    $video->created_at->format('d M Y H:i'),
                    $video->admin_notes ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display videos for a specific event
     */
    public function eventVideos(Event $event)
    {
        // Get videos for this specific event
        $videos = YoutubeVideo::where('event_id', $event->id)
            ->with(['user'])
            ->withCount('likes')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('dashboards.admin.video-contest.event-videos', compact('event', 'videos'));
    }
}
