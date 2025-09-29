<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\User;
use App\Exports\TicketBookingsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

class RegistrationController extends Controller
{
    /**
     * Create a new controller instance and set up route model binding.
     */
    public function __construct()
    {
        // Explicitly bind 'ticket_booking' parameter to Registration model
        Route::bind('ticket_booking', function ($value) {
            return Registration::findOrFail($value);
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $eventId = $request->query('event_id');
        $ticketId = $request->query('ticket_id');

        $query = Registration::with(['event', 'ticket', 'user']);

        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        if ($ticketId) {
            $query->where('ticket_id', $ticketId);
        }

        $registrations = $query->latest()->paginate(15);

        // Use the appropriate view based on the route name
        $viewPath = request()->route()->named('admin.ticket-bookings.index')
            ? 'dashboards.admin.ticket_bookings.index'
            : 'dashboards.admin.registrations.index';

        return view($viewPath, compact('registrations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $events = Event::where('is_active', true)->orderBy('title')->get();
        $users = User::orderBy('name')->get();

        // Use the appropriate view based on the route name
        $viewPath = request()->route()->named('admin.ticket-bookings.create')
            ? 'dashboards.admin.ticket_bookings.create'
            : 'dashboards.admin.registrations.create';

        return view($viewPath, compact('events', 'users'));
    }

    /**
     * Get tickets for an event (AJAX endpoint)
     */
    public function getEventTickets($eventId)
    {
        $tickets = Ticket::where('event_id', $eventId)
            ->where('is_active', true)
            ->get();

        return response()->json($tickets);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'ticket_id' => 'required|exists:tickets,id',
            'user_id' => 'nullable|exists:users,id',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'amount_paid' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,cancelled',
            'additional_info' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $ticket = Ticket::find($request->ticket_id);
        $event = Event::find($request->event_id);

        // Check if the event requires registration
        if (!$event->requires_registration) {
            return redirect()->back()
                ->withErrors(['event_id' => 'This event does not require registration forms. Please sell tickets directly.'])
                ->withInput();
        }

        // Check if the event has reached its maximum participants
        if ($event->max_participants > 0 && $event->current_participants >= $event->max_participants) {
            return redirect()->back()
                ->withErrors(['event_id' => 'Sorry, this event has reached its maximum number of participants.'])
                ->withInput();
        }

        // Check if tickets are still available
        if ($ticket->quantity > 0 && $ticket->sold >= $ticket->quantity) {
            return redirect()->back()
                ->withErrors(['ticket_id' => 'This ticket type is sold out.'])
                ->withInput();
        }

        // Create the registration with a generated registration number
        $registration = new Registration($request->all());
        $registration->registration_number = Registration::generateRegistrationNumber();
        $registration->save();

        // Update ticket sold count
        $ticket->increment('sold');

        // Update event current participants count
        $event->increment('current_participants');

        // Determine redirect route based on calling route
        $redirectRoute = request()->route()->named('admin.ticket-bookings.store')
            ? 'admin.ticket-bookings.index'
            : 'admin.registrations.index';

        return redirect()->route($redirectRoute)
            ->with('success', 'Booking created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($registration)
    {
        // Check if $registration is already a model
        if (!($registration instanceof Registration)) {
            // If it's an ID, find the model
            $registration = Registration::findOrFail($registration);
        }

        $registration->load(['event', 'ticket', 'user']);

        // Use the appropriate view based on the route name
        $viewPath = request()->route()->named('admin.ticket-bookings.show')
            ? 'dashboards.admin.ticket_bookings.show'
            : 'dashboards.admin.registrations.show';

        return view($viewPath, compact('registration'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($registration)
    {
        // Check if $registration is already a model
        if (!($registration instanceof Registration)) {
            // If it's an ID, find the model
            $registration = Registration::findOrFail($registration);
        }

        $events = Event::where('is_active', true)->orderBy('title')->get();
        $tickets = Ticket::where('event_id', $registration->event_id)
            ->where('is_active', true)
            ->get();
        $users = User::orderBy('name')->get();

        // Use the appropriate view based on the route name
        $viewPath = request()->route()->named('admin.ticket-bookings.edit')
            ? 'dashboards.admin.ticket_bookings.edit'
            : 'dashboards.admin.registrations.edit';

        return view($viewPath, compact('registration', 'events', 'tickets', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $registration)
    {
        // Check if $registration is already a model
        if (!($registration instanceof Registration)) {
            // If it's an ID, find the model
            $registration = Registration::findOrFail($registration);
        }

        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:pending,confirmed,cancelled',
            'additional_info' => 'nullable|string',
            'amount_paid' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $updateData = $request->only([
            'full_name',
            'email',
            'phone',
            'status',
            'additional_info',
        ]);

        if ($request->has('amount_paid')) {
            $updateData['amount_paid'] = $request->amount_paid;
        }

        $registration->update($updateData);

        // Determine redirect route based on calling route
        $redirectRoute = request()->route()->named('admin.ticket-bookings.update')
            ? 'admin.ticket-bookings.index'
            : 'admin.registrations.index';

        return redirect()->route($redirectRoute)
            ->with('success', 'Booking updated successfully');
    }
    /**
     * Check-in a participant
     */
    public function checkIn($registration)
    {
        // Check if $registration is already a model
        if (!($registration instanceof Registration)) {
            // If it's an ID, find the model
            $registration = Registration::findOrFail($registration);
        }

        $registration->checked_in_at = now();
        $registration->save();

        // Determine redirect route based on calling route
        $backRoute = str_contains(url()->previous(), 'ticket-bookings')
            ? 'admin.ticket-bookings.show'
            : 'admin.registrations.show';

        $routeParam = str_contains(url()->previous(), 'ticket-bookings')
            ? ['ticket_booking' => $registration->id]
            : $registration->id;

        return redirect()->route($backRoute, $routeParam)
            ->with('success', 'Participant checked in successfully');
    }

    /**
     * Show QR code scanner interface
     */
    public function showQrScanner()
    {
        // Use the appropriate view based on the route name
        $viewPath = request()->route()->named('admin.ticket-bookings.qr-scanner')
            ? 'dashboards.admin.ticket_bookings.qr_scanner'
            : 'dashboards.admin.registrations.qr_scanner';

        return view($viewPath);
    }

    /**
     * Process QR code check-in
     */
    public function processQrCheckIn(Request $request)
    {
        $registrationNumber = $request->input('registration_number');

        $registration = Registration::where('registration_number', $registrationNumber)
            ->where('status', 'confirmed')
            ->first();

        if (!$registration) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or unconfirmed registration'
            ]);
        }

        if ($registration->checked_in_at) {
            return response()->json([
                'success' => false,
                'message' => 'Participant already checked in at ' . $registration->checked_in_at->format('d M Y, H:i'),
                'registration' => [
                    'id' => $registration->id,
                    'full_name' => $registration->full_name,
                    'registration_number' => $registration->registration_number,
                    'event' => $registration->event->title,
                    'checked_in_at' => $registration->checked_in_at->format('d M Y, H:i')
                ]
            ]);
        }

        $registration->checked_in_at = now();
        $registration->save();

        return response()->json([
            'success' => true,
            'message' => 'Participant checked in successfully',
            'registration' => [
                'id' => $registration->id,
                'full_name' => $registration->full_name,
                'registration_number' => $registration->registration_number,
                'event' => $registration->event->title,
                'checked_in_at' => $registration->checked_in_at->format('d M Y, H:i')
            ]
        ]);
    }

    /**
     * Display registration statistics
     */
    public function statistics()
    {
        // Basic stats
        $totalRegistrations = Registration::count();
        $confirmedRegistrations = Registration::where('status', 'confirmed')->count();
        $pendingRegistrations = Registration::where('status', 'pending')->count();
        $checkedInRegistrations = Registration::whereNotNull('checked_in_at')->count();

        // Registration trend (last 15 days)
        $startDate = now()->subDays(14);
        $endDate = now();

        $registrationTrend = Registration::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $trendDates = [];
        $trendCounts = [];

        // Fill in missing dates
        for ($date = clone $startDate; $date <= $endDate; $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            $trendDates[] = $date->format('M d');

            $dayData = $registrationTrend->firstWhere('date', $formattedDate);
            $trendCounts[] = $dayData ? $dayData->count : 0;
        }

        // Ticket distribution
        $ticketDistribution = Registration::selectRaw('tickets.name, COUNT(*) as count')
            ->join('tickets', 'registrations.ticket_id', '=', 'tickets.id')
            ->groupBy('tickets.name')
            ->orderBy('count', 'desc')
            ->get();

        $ticketLabels = $ticketDistribution->pluck('name')->toArray();
        $ticketCounts = $ticketDistribution->pluck('count')->toArray();

        // Top events by registration count
        $topEvents = Event::withCount([
            'registrations',
            'registrations as confirmed_registrations_count' => function ($query) {
                $query->where('status', 'confirmed');
            },
            'registrations as pending_registrations_count' => function ($query) {
                $query->where('status', 'pending');
            },
            'registrations as checked_in_registrations_count' => function ($query) {
                $query->whereNotNull('checked_in_at');
            }
        ])
            ->withSum('registrations as total_revenue', 'amount_paid')
            ->orderBy('registrations_count', 'desc')
            ->take(10)
            ->get();

        // Events for export dropdown
        $events = Event::orderBy('title')->get();

        // Use the appropriate view based on the route name
        $viewPath = request()->route()->named('admin.ticket-bookings.statistics')
            ? 'dashboards.admin.ticket_bookings.statistics'
            : 'dashboards.admin.registrations.statistics';

        return view($viewPath, compact(
            'totalRegistrations',
            'confirmedRegistrations',
            'pendingRegistrations',
            'checkedInRegistrations',
            'trendDates',
            'trendCounts',
            'ticketLabels',
            'ticketCounts',
            'topEvents',
            'events'
        ));
    }

    /**
     * Export registrations to Excel
     */
    public function export(Request $request)
    {
        $eventId = $request->input('event_id');
        $ticketId = $request->input('ticket_id');

        $fileName = 'ticket-bookings-' . date('Y-m-d-H-i-s') . '.xlsx';

        try {
            return Excel::download(new TicketBookingsExport($eventId, $ticketId), $fileName);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export registrations as CSV
     */
    public function exportCsv(Request $request)
    {
        $eventId = $request->input('event_id');
        $ticketId = $request->input('ticket_id');

        $fileName = 'ticket-bookings-' . date('Y-m-d-H-i-s') . '.csv';

        try {
            return Excel::download(new TicketBookingsExport($eventId, $ticketId), $fileName, \Maatwebsite\Excel\Excel::CSV);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'CSV export failed: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($registration)
    {
        // Check if $registration is already a model
        if (!($registration instanceof Registration)) {
            // If it's an ID, find the model
            $registration = Registration::findOrFail($registration);
        }

        // If the registration status was confirmed, decrement the ticket sold count
        if ($registration->status === 'confirmed') {
            $ticket = Ticket::find($registration->ticket_id);
            if ($ticket) {
                $ticket->decrement('sold');
            }

            // Decrement the event's current_participants count
            $event = Event::find($registration->event_id);
            if ($event) {
                $event->decrement('current_participants');
            }
        }

        $registration->delete();

        // Determine redirect route based on calling route
        $redirectRoute = request()->route()->named('admin.ticket-bookings.destroy')
            ? 'admin.ticket-bookings.index'
            : 'admin.registrations.index';

        return redirect()->route($redirectRoute)
            ->with('success', 'Booking deleted successfully');
    }
}
