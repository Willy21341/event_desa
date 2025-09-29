<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Helpers\EventCategoryHelper;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CalendarController extends Controller
{
    /**
     * Display the admin calendar view.
     */
    public function index()
    {
        return view('dashboards.admin.calendar.index');
    }

    /**
     * Get all events for the calendar in JSON format
     */
    public function getEvents(Request $request)
    {
        // Get start and end dates from request (sent by FullCalendar)
        $start = $request->input('start');
        $end = $request->input('end');

        // Query events within the range
        $events = Event::whereBetween('start_date', [$start, $end])
            ->orWhereBetween('end_date', [$start, $end])
            ->orWhere(function ($query) use ($start, $end) {
                $query->where('start_date', '<=', $start)
                    ->where('end_date', '>=', $end);
            })
            ->get();

        // Format events for FullCalendar
        $formattedEvents = $events->map(function ($event) {
            return [
                'id' => $event->id,
                'title' => $event->title,
                'start' => $event->start_date->format('Y-m-d\TH:i:s'),
                'end' => $event->end_date->format('Y-m-d\TH:i:s'),
                'url' => route('admin.events.edit', $event->id),
                'backgroundColor' => $this->getStatusColor($event),
                'borderColor' => $this->getStatusColor($event),
                'categoryColor' => EventCategoryHelper::getCategoryColor($event->category), // Adding category color for reference
                'textColor' => '#fff',
                'description' => $event->description,
                'location' => $event->location,
                'extendedProps' => [
                    'isActive' => $event->is_active,
                    'category' => $event->category,
                    'currentParticipants' => $event->current_participants,
                    'maxParticipants' => $event->max_participants
                ]
            ];
        });

        return response()->json($formattedEvents);
    }

    /**
     * Get color based on event status
     */
    private function getStatusColor($event)
    {
        // If event is inactive
        if (!$event->is_active) {
            return '#6c757d'; // gray
        }

        // If event has passed
        if ($event->end_date < now()) {
            return '#dc3545'; // red/danger
        }

        // If event is ongoing
        if ($event->start_date <= now() && $event->end_date >= now()) {
            return '#28a745'; // green/success
        }

        // Upcoming event
        return '#0d6efd'; // blue/primary
    }
}
