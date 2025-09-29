<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ticket;
use App\Rules\SalesEndBeforeEventEnd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $eventId = $request->query('event_id');

        if ($eventId) {
            $event = Event::findOrFail($eventId);
            $tickets = Ticket::where('event_id', $eventId)->latest()->paginate(10);
            return view('dashboards.admin.tickets.index', compact('tickets', 'event'));
        }

        // If no event_id, show all tickets
        $tickets = Ticket::with('event')->latest()->paginate(10);
        return view('dashboards.admin.tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $eventId = $request->query('event_id');
        $events = Event::where('is_active', true)->orderBy('title')->get();

        if ($eventId) {
            $event = Event::findOrFail($eventId);
            return view('dashboards.admin.tickets.create', compact('events', 'event'));
        }

        return view('dashboards.admin.tickets.create', compact('events'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'video_quota' => 'nullable|integer|min:0',
            'quantity' => 'required|integer|min:0',
            'type' => 'required|in:free,paid,donation',
            'sales_start' => 'nullable|date',
            'sales_end' => [
                'nullable',
                'date',
                'after_or_equal:sales_start',
                new SalesEndBeforeEventEnd($request->event_id)
            ],
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if event requires a registration form
        $event = Event::findOrFail($request->event_id);

        // If event has max_participants set, ensure ticket quantity doesn't exceed max participants
        if ($event->max_participants > 0) {
            // Calculate total existing tickets for this event
            $existingTicketsTotal = Ticket::where('event_id', $event->id)->sum('quantity');

            // Check if adding these new tickets would exceed max_participants
            if (($existingTicketsTotal + $request->quantity) > $event->max_participants) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "The total number of tickets would exceed the event's maximum participant limit ({$event->max_participants}).");
            }
        }

        Ticket::create($request->all());
        return redirect()->route('admin.tickets.index', ['event_id' => $request->event_id])
            ->with('success', 'Ticket created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        $ticket->load('event', 'registrations');
        return view('dashboards.admin.tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        $events = Event::where('is_active', true)->orderBy('title')->get();
        return view('dashboards.admin.tickets.edit', compact('ticket', 'events'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'video_quota' => 'nullable|integer|min:0',
            'quantity' => 'required|integer|min:0',
            'type' => 'required|in:free,paid,donation',
            'sales_start' => 'nullable|date',
            'sales_end' => [
                'nullable',
                'date',
                'after_or_equal:sales_start',
                new SalesEndBeforeEventEnd($request->event_id)
            ],
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if event requires a registration form
        $event = Event::findOrFail($request->event_id);

        // If event has max_participants set, ensure ticket quantity doesn't exceed max participants
        if ($event->max_participants > 0) {
            // Calculate total existing tickets for this event (excluding this ticket's current quantity)
            $existingTicketsTotal = Ticket::where('event_id', $event->id)
                ->where('id', '!=', $ticket->id)
                ->sum('quantity');

            // Check if updating this ticket would exceed max_participants
            if (($existingTicketsTotal + $request->quantity) > $event->max_participants) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "The total number of tickets would exceed the event's maximum participant limit ({$event->max_participants}).");
            }
        }

        $ticket->update($request->all());
        return redirect()->route('admin.tickets.index', ['event_id' => $ticket->event_id])
            ->with('success', 'Ticket updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        $eventId = $ticket->event_id;
        $ticket->delete();
        return redirect()->route('admin.tickets.index', ['event_id' => $eventId])
            ->with('success', 'Ticket deleted successfully');
    }
}
