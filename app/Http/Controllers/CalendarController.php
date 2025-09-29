<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Helpers\EventCategoryHelper;
use Carbon\Carbon;

class CalendarController extends Controller
{
    /**
     * Show the calendar view
     */
    public function index()
    {
        return view('pages.calendar');
    }

    /**
     * Get events for the calendar
     */
    public function getEvents(Request $request)
    {
        // Get start and end dates from FullCalendar request
        $start = $request->input('start');
        $end = $request->input('end');

        // Query events that fall within the range
        $events = Event::where('is_active', true)
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('start_date', [$start, $end])
                    ->orWhereBetween('end_date', [$start, $end])
                    ->orWhere(function ($q) use ($start, $end) {
                        $q->where('start_date', '<=', $start)
                            ->where('end_date', '>=', $end);
                    });
            })
            ->get();

        // Format events for FullCalendar
        $formattedEvents = $events->map(function ($event) {
            // If the event spans multiple days
            if ($event->start_date->format('Y-m-d') !== $event->end_date->format('Y-m-d')) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'start' => $event->start_date->format('Y-m-d\TH:i:s'),
                    'end' => $event->end_date->format('Y-m-d\TH:i:s'),
                    'url' => route('events.show', $event->slug),
                    'backgroundColor' => EventCategoryHelper::getCategoryColor($event->category),
                    'borderColor' => EventCategoryHelper::getCategoryColor($event->category),
                    'description' => $event->description,
                    'location' => $event->location,
                    'allDay' => true
                ];
            } else {
                // For single-day events
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'start' => $event->start_date->format('Y-m-d\TH:i:s'),
                    'end' => $event->end_date->format('Y-m-d\TH:i:s'),
                    'url' => route('events.show', $event->slug),
                    'backgroundColor' => EventCategoryHelper::getCategoryColor($event->category),
                    'borderColor' => EventCategoryHelper::getCategoryColor($event->category),
                    'description' => $event->description,
                    'location' => $event->location,
                    'allDay' => false
                ];
            }
        });

        return response()->json($formattedEvents);
    }
    /**
     * Get color based on event category
     * @deprecated Use EventCategoryHelper::getCategoryColor() instead
     */
    private function getCategoryColor($category)
    {
        return EventCategoryHelper::getCategoryColor($category);
    }
}
