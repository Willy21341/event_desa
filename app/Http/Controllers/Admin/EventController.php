<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Helpers\MapsHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */    public function index(Request $request)
    {
        $query = Event::query();

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply category filter
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }        // Apply status filter
        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Order by ID in ascending order (smallest to largest)
        $events = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();

        return view('dashboards.admin.events.index', compact('events'));
    }    // Featured functionality has been removed

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboards.admin.events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'image' => 'nullable|image|max:2048', // Max 2MB
            'regulation_image' => 'nullable|image|max:2048', // Max 2MB
            'max_participants' => 'nullable|integer|min:0',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
            'category' => 'nullable|string|max:100',
            'is_video_contest' => 'nullable|in:0,1',
            'max_videos_per_participant' => 'nullable|integer|min:1|max:10',
            'video_upload_start' => 'nullable|date',
            'video_upload_end' => 'nullable|date|after:video_upload_start',
            'voting_start' => 'nullable|date',
            'voting_end' => 'nullable|date|after:voting_start',
            'video_contest_rules' => 'nullable|string|max:5000',
            'video_categories' => 'nullable|array',
        ]);
        try {
            // Handle image upload
            $imagePath = null;
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $imagePath = $request->file('image')->store('events', 'public');
            }

            // Handle regulation image upload
            $regulationImagePath = null;
            if ($request->hasFile('regulation_image') && $request->file('regulation_image')->isValid()) {
                $regulationImagePath = $request->file('regulation_image')->store('events/regulations', 'public');
            }

            // Format dates
            $startDate = date('Y-m-d H:i:s', strtotime($request->start_date));
            $endDate = date('Y-m-d H:i:s', strtotime($request->end_date));

            // Process maps embed from location (for both URLs and addresses)
            $mapsEmbed = null;
            if (!empty($request->location)) {
                $mapsEmbed = MapsHelper::convertToEmbed($request->location);
            }

            // Create event
            $event = Event::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title) . '-' . uniqid(),
                'description' => $request->description,
                'location' => $request->location,
                'maps_embed' => $mapsEmbed,
                'image' => $imagePath,
                'regulation_image' => $regulationImagePath,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'max_participants' => $request->max_participants ?? 0,
                'current_participants' => 0,
                'contact_email' => $request->contact_email,
                'contact_phone' => $request->contact_phone,
                'category' => $request->category,
                'is_active' => $request->has('is_active'),
                'website' => $request->website,
                'facebook' => $request->facebook,
                'instagram' => $request->instagram,
                'twitter' => $request->twitter,
                'tiktok' => $request->tiktok,
                'is_video_contest' => (bool) $request->input('is_video_contest', 0),
                'max_videos_per_participant' => $request->max_videos_per_participant,
                'video_upload_start' => $request->video_upload_start,
                'video_upload_end' => $request->video_upload_end,
                'voting_start' => $request->voting_start,
                'voting_end' => $request->voting_end,
                'video_contest_rules' => $request->video_contest_rules,
                'video_categories' => $request->video_categories ? json_encode(array_filter($request->video_categories)) : null,
            ]);

            return redirect()->route('admin.events.index')->with('success', 'Event created successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to create event: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to create event: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return view('dashboards.admin.events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('dashboards.admin.events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'image' => 'nullable|image|max:2048',
            'regulation_image' => 'nullable|image|max:2048',
            'max_participants' => 'nullable|integer|min:0',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
            'category' => 'nullable|string|max:100',
            'is_video_contest' => 'nullable|in:0,1',
            'max_videos_per_participant' => 'nullable|integer|min:1|max:10',
            'video_upload_start' => 'nullable|date',
            'video_upload_end' => 'nullable|date',
            'voting_start' => 'nullable|date',
            'voting_end' => 'nullable|date',
            'video_contest_rules' => 'nullable|string|max:5000',
            'video_categories' => 'nullable|array',
            'video_categories.*' => 'nullable|string|max:255',
        ]);

        try {
            // Handle image upload if new image provided
            $imagePath = $event->image;
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                // Delete old image if exists
                if ($event->image && Storage::disk('public')->exists($event->image)) {
                    Storage::disk('public')->delete($event->image);
                }
                $imagePath = $request->file('image')->store('events', 'public');
            }

            // Handle regulation image upload if new image provided
            $regulationImagePath = $event->regulation_image;
            if ($request->hasFile('regulation_image') && $request->file('regulation_image')->isValid()) {
                // Delete old regulation image if exists
                if ($event->regulation_image && Storage::disk('public')->exists($event->regulation_image)) {
                    Storage::disk('public')->delete($event->regulation_image);
                }
                $regulationImagePath = $request->file('regulation_image')->store('events/regulations', 'public');
            }

            // Format dates
            $startDate = date('Y-m-d H:i:s', strtotime($request->start_date));
            $endDate = date('Y-m-d H:i:s', strtotime($request->end_date));

            // Process maps embed from location (for both URLs and addresses)
            $mapsEmbed = $event->maps_embed; // Keep existing if no change
            if (!empty($request->location)) {
                $mapsEmbed = MapsHelper::convertToEmbed($request->location);
            }

            // No longer need to check registration forms as the feature has been removed

            // Update event
            $event->update([
                'title' => $request->title,
                'description' => $request->description,
                'location' => $request->location,
                'maps_embed' => $mapsEmbed,
                'image' => $imagePath,
                'regulation_image' => $regulationImagePath,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'max_participants' => $request->max_participants ?? 0,
                'contact_email' => $request->contact_email,
                'contact_phone' => $request->contact_phone,
                'category' => $request->category,
                'is_active' => $request->has('is_active'),
                'website' => $request->website,
                'facebook' => $request->facebook,
                'instagram' => $request->instagram,
                'twitter' => $request->twitter,
                'tiktok' => $request->tiktok,
                'is_video_contest' => (bool) $request->input('is_video_contest', 0),
                'max_videos_per_participant' => $request->max_videos_per_participant ?? 1,
                'video_upload_start' => $request->video_upload_start,
                'video_upload_end' => $request->video_upload_end,
                // Voting periods removed - voting active immediately after approval
                'voting_start' => null,
                'voting_end' => null,
                'video_contest_rules' => $request->video_contest_rules,
                'video_categories' => $request->video_categories && is_array($request->video_categories)
                    ? json_encode(array_filter(array_map('trim', $request->video_categories), function ($cat) {
                        return !empty($cat);
                    }))
                    : null,
            ]);

            return redirect()->route('admin.events.index')->with('success', 'Event updated successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to update event: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update event: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        try {
            // Delete event image using Laravel's storage system
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }

            $event->delete();

            return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Event deletion failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete event: ' . $e->getMessage());
        }
    }

    /**
     * Get form templates for a specific event
     */
    public function getFormTemplates($eventId)
    {
        $event = Event::findOrFail($eventId);
        $formTemplates = $event->formTemplates()
            ->select('id', 'name', 'type')
            ->get();

        return response()->json($formTemplates);
    }
}
