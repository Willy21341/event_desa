<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the events.
     */
    public function index(Request $request)
    {
        // Base query for active events
        $query = \App\Models\Event::where('is_active', true);

        // Apply category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Apply date range filter
        if ($request->filled('date_start')) {
            $query->where('start_date', '>=', $request->date_start);
        }
        if ($request->filled('date_end')) {
            $query->where('end_date', '<=', $request->date_end);
        }

        // Apply status filter
        if ($request->filled('status')) {
            $now = now();
            switch ($request->status) {
                case 'upcoming':
                    $query->where('start_date', '>', $now);
                    break;
                case 'ongoing':
                    $query->where('start_date', '<=', $now)
                        ->where('end_date', '>=', $now);
                    break;
                case 'past':
                    $query->where('end_date', '<', $now);
                    break;
            }
        }

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('location', 'like', '%' . $search . '%');
            });
        }

        // Get filtered events
        $events = $query->orderBy('start_date', 'asc')->get();

        // Get popular events using EXACT same logic as homepage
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
            ->get();

        // Calculate total confirmed participants for each event (same as homepage)
        foreach ($popularEvents as $event) {
            // Calculate confirmed registrations/participants (only counting successful payments)
            $event->total_registrations = $event->confirmed_form_responses +
                $event->confirmed_registrations +
                $event->confirmed_stands;

            // Always use the confirmed registrations count for determining popularity
            $event->total_confirmed = $event->total_registrations;
            $event->total_participants = $event->total_registrations;
        }

        // Sort by total confirmed participants (same as homepage)
        $popularEvents = $popularEvents->sortByDesc('total_participants');

        // Get all available categories (including those without events)
        $categories = \App\Helpers\EventCategoryHelper::getAllCategories();

        return view('pages.events.events', compact('events', 'popularEvents', 'categories'));
    }

    /**
     * Display the specified event.
     */
    public function show($slug)
    {
        $event = \App\Models\Event::where('slug', $slug)->firstOrFail();

        // Check if event has ended
        $now = now();
        $eventEnded = $now > $event->end_date;

        // Get available tickets for this event
        $tickets = \App\Models\Ticket::where('event_id', $event->id)
            ->where('is_active', true)
            ->get()
            ->filter(function ($ticket) {
                return $ticket->isAvailable();
            });

        // Get available form templates for this event
        $formTemplates = \App\Models\FormTemplate::where('event_id', $event->id)
            ->where('is_active', true)
            ->get();

        // Determine if the event has tickets and form templates
        $hasTickets = !$tickets->isEmpty();
        $hasFormTemplates = !$formTemplates->isEmpty();

        // Check if registration is available based on new rules:
        // - If the event has tickets, it can't have registration (form templates)
        // - If the event has registration (form templates), it can't sell tickets
        // - If event has ended, both registration and ticket sales should be disabled
        if ($eventEnded) {
            // Event has ended, disable both registration and ticket sales
            $registrationAvailable = false;
            $ticketsAvailable = false;
        } elseif ($hasTickets) {
            // This event sells tickets, so registration should be disabled
            $registrationAvailable = false;
            $ticketsAvailable = true;
        } elseif ($hasFormTemplates) {
            // This event has registration forms but no tickets
            $registrationAvailable = true;
            $ticketsAvailable = false;
        } else {
            // No tickets or registration forms available
            $registrationAvailable = false;
            $ticketsAvailable = false;
        }

        // Get available stands for this event
        $stands = \App\Models\Stand::where('event_id', $event->id)
            ->where('is_active', true)
            ->get()
            ->filter(function ($stand) {
                return $stand->isAvailable();
            });

        return view('pages.events.show', compact(
            'event',
            'tickets',
            'formTemplates',
            'registrationAvailable',
            'ticketsAvailable',
            'stands',
            'eventEnded'
        ));
    }
}
