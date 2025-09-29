<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Check for search/filter parameters
        $category = $request->category;
        $search = $request->search;

        // Base query for active events
        $query = \App\Models\Event::where('is_active', true);

        // Apply category filter if provided
        if ($category) {
            $query->where('category', $category);
        }

        // Apply search filter if provided
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Get latest events
        $latestEvents = clone $query;
        $latestEvents = $latestEvents->orderBy('created_at', 'desc')
            ->take(3)
            ->get();        // Get popular events based on confirmed/paid registrations, ticket sales, and stand bookings
        $popularEvents = \App\Models\Event::where('is_active', true)
            ->with(['formResponses', 'registrations', 'standBookings'])
            ->withCount(['formResponses as confirmed_form_responses' => function ($query) {
                $query->where('payment_status', 'paid');
            }, 'registrations as confirmed_registrations' => function ($query) {
                $query->where('payment_status', 'paid');
            }, 'standBookings as confirmed_stands' => function ($query) {
                $query->where('payment_status', 'paid');
            }])
            // Prevent caching issues
            ->latest('updated_at')
            ->get(); // Calculate total confirmed participants for each event
        foreach ($popularEvents as $event) {
            // Calculate confirmed registrations/participants (only counting successful payments)
            $event->total_registrations = $event->confirmed_form_responses +
                $event->confirmed_registrations +
                $event->confirmed_stands;

            // Always use the confirmed registrations count for determining popularity
            $event->total_confirmed = $event->total_registrations;
            $event->total_participants = $event->total_registrations;
        }

        // Sort by total confirmed participants
        $popularEvents = $popularEvents->sortByDesc('total_participants');

        // Take just the first 4 events
        $popularEvents = $popularEvents->take(4);

        // Get all unique categories from active events
        $categories = \App\Models\Event::where('is_active', true)
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        return view('pages.homepage', compact(
            'latestEvents',
            'popularEvents',
            'categories'
        ));
    }

    /**
     * Show the about page
     */
    public function about()
    {
        // Get some statistics for the about page
        $totalEvents = \App\Models\Event::where('is_active', true)->count();
        $totalParticipants = \App\Models\Registration::where('payment_status', 'paid')->count() +
            \App\Models\FormResponse::where('payment_status', 'paid')->count();
        $totalStands = \App\Models\StandBooking::where('payment_status', 'paid')->count();

        // Get featured events count by category
        $categories = \App\Models\Event::where('is_active', true)
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get();

        return view('pages.about', compact(
            'totalEvents',
            'totalParticipants',
            'totalStands',
            'categories'
        ));
    }

    /**
     * Show the contact page
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Handle contact form submission
     */
    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Here you can add logic to send email or save to database
        // For now, we'll just return a success message

        return redirect()->route('contact')->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
    }
}
