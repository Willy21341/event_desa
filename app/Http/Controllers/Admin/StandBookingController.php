<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StandBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Handle potential case where event_id is null
        DB::statement("UPDATE stand_bookings sb 
                        INNER JOIN stands s ON sb.stand_id = s.id 
                        SET sb.event_id = s.event_id 
                        WHERE sb.event_id IS NULL OR sb.event_id = 0");

        $query = \App\Models\StandBooking::with(['stand.event', 'event', 'user']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by event
        if ($request->has('event_id') && $request->event_id) {
            $query->whereHas('stand', function ($q) use ($request) {
                $q->where('event_id', $request->event_id);
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        $bookings = $query->latest()->paginate(15);
        $stands = \App\Models\Stand::all();
        $events = \App\Models\Event::all();
        $statuses = ['pending', 'confirmed', 'cancelled', 'completed'];

        // Get statistics for charts
        $statusCounts = \App\Models\StandBooking::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $paymentCounts = \App\Models\StandBooking::selectRaw('payment_status, COUNT(*) as count')
            ->groupBy('payment_status')
            ->pluck('count', 'payment_status')
            ->toArray();

        // Get top events with booking counts and revenue
        $topEvents = \App\Models\Event::withCount([
            'standBookings',
            'standBookings as pending_count' => function ($query) {
                $query->where(function ($q) {
                    $q->where('status', 'pending')
                        ->orWhere('status', 'pending_verification');
                });
            },
            'standBookings as confirmed_count' => function ($query) {
                $query->where('status', 'confirmed');
            },
            'standBookings as completed_count' => function ($query) {
                $query->where('status', 'completed');
            }
        ])
            ->with([
                // Include ALL stand bookings for accurate counts
                'standBookings',
                'stands'
            ])
            ->whereHas('standBookings')
            ->orderBy('stand_bookings_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($event) {
                // Calculate revenue only from paid bookings
                $revenue = $event->standBookings
                    ->where('payment_status', 'paid')
                    ->sum('amount_paid');
                $event->revenue_formatted = 'Rp ' . number_format($revenue, 0, ',', '.');

                // Calculate total stands by summing the quantity field from all stands
                $event->total_stands = $event->stands->sum('quantity');

                // Calculate available stands
                $event->available_stands = $event->stands->sum('quantity') - $event->stands->sum('booked');
                $event->occupancy_rate = $event->stands->sum('quantity') > 0
                    ? round(($event->stands->sum('booked') / $event->stands->sum('quantity')) * 100, 1) . '%'
                    : 'N/A';
                $event->start_date_formatted = $event->start_date ? $event->start_date->format('d M Y') : 'N/A';
                $event->end_date_formatted = $event->end_date ? $event->end_date->format('d M Y') : 'N/A';
                return $event;
            });

        // If no top events found through regular relationship, try a direct query
        if ($topEvents->isEmpty()) {
            // Get event IDs directly from stand_bookings table
            $eventIds = DB::table('stand_bookings')
                ->select('event_id', DB::raw('COUNT(*) as booking_count'))
                ->whereNotNull('event_id')
                ->groupBy('event_id')
                ->orderBy('booking_count', 'desc')
                ->limit(5)
                ->pluck('event_id');

            if (count($eventIds) > 0) {
                $topEvents = \App\Models\Event::whereIn('id', $eventIds)
                    ->withCount(['standBookings'])
                    ->with([
                        'standBookings' => function ($query) {
                            $query->where('payment_status', 'paid');
                        }
                    ])
                    ->get()
                    ->map(function ($event) {
                        $revenue = $event->standBookings->sum('amount_paid');
                        $event->revenue_formatted = 'Rp ' . number_format($revenue, 0, ',', '.');
                        return $event;
                    });
            }
        }

        return view('dashboards.admin.stand_bookings.index', compact('bookings', 'stands', 'events', 'statuses', 'statusCounts', 'paymentCounts', 'topEvents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $stands = \App\Models\Stand::where('is_active', true)
            ->whereRaw('quantity > booked')
            ->get();

        $events = \App\Models\Event::where('is_active', true)->get();
        $users = \App\Models\User::all();

        return view('dashboards.admin.stand_bookings.create', compact('stands', 'events', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'stand_id' => 'required|exists:stands,id',
            'event_id' => 'required|exists:events,id',
            'user_id' => 'nullable|exists:users,id',
            'business_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'description' => 'nullable|string',
            'amount_paid' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'payment_status' => 'required|in:pending,paid,refunded',
            'additional_info' => 'nullable|array'
        ]);

        // Get the stand and check availability
        $stand = \App\Models\Stand::findOrFail($request->stand_id);

        if (!$stand->isAvailable() || $stand->quantity <= $stand->booked) {
            return back()->withErrors(['stand_id' => 'This stand is no longer available.'])->withInput();
        }

        // Create stand booking
        $standBooking = \App\Models\StandBooking::create([
            'stand_id' => $request->stand_id,
            'event_id' => $request->event_id,
            'user_id' => $request->user_id,
            'booking_number' => \App\Models\StandBooking::generateBookingNumber(),
            'business_name' => $request->business_name,
            'contact_name' => $request->contact_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'description' => $request->description,
            'amount_paid' => $request->amount_paid,
            'status' => $request->status,
            'payment_status' => $request->payment_status,
            'additional_info' => $request->additional_info
        ]);

        // Update the stand's booked count
        $stand->increment('booked');

        return redirect()->route('admin.stand-bookings.show', $standBooking->id)
            ->with('success', 'Stand booking created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $standBooking = \App\Models\StandBooking::with(['stand', 'stand.event', 'user'])->findOrFail($id);

        // Get payment date from additional_info if available
        $additionalInfo = $standBooking->additional_info;
        if ($additionalInfo) {
            if (is_string($additionalInfo)) {
                $additionalInfo = json_decode($additionalInfo, true);
            }

            if (isset($additionalInfo['payment_date'])) {
                $standBooking->setAttribute('paid_at', \Carbon\Carbon::parse($additionalInfo['payment_date']));
            }
        }

        return view('dashboards.admin.stand_bookings.show', compact('standBooking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $standBooking = \App\Models\StandBooking::findOrFail($id);
        $stands = \App\Models\Stand::where('is_active', true)->get();
        $events = \App\Models\Event::where('is_active', true)->get();
        $users = \App\Models\User::all();
        $statuses = ['pending', 'confirmed', 'cancelled', 'completed'];

        return view('dashboards.admin.stand_bookings.edit', compact('standBooking', 'stands', 'events', 'users', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $standBooking = \App\Models\StandBooking::findOrFail($id);

        // Check if it's a status update from the status modal
        if ($request->has('status') && $request->has('payment_status') && !$request->has('business_name')) {
            $request->validate([
                'status' => 'required|in:pending,confirmed,cancelled,completed',
                'payment_status' => 'required|in:pending,paid,refunded',
                'status_notes' => 'nullable|string'
            ]);

            // Update the status and payment_status
            $standBooking->update([
                'status' => $request->status,
                'payment_status' => $request->payment_status
            ]);

            // If notes provided, add them to additional_info
            if ($request->has('status_notes') && !empty($request->status_notes)) {
                $additionalInfo = is_array($standBooking->additional_info) ? $standBooking->additional_info : [];
                $additionalInfo['status_notes'] = $request->status_notes;
                $additionalInfo['status_updated_at'] = now()->format('Y-m-d H:i:s');

                $standBooking->update([
                    'additional_info' => $additionalInfo
                ]);
            }

            // If paid, set payment date
            if ($request->payment_status == 'paid' && (!$standBooking->paid_at)) {
                $additionalInfo = is_array($standBooking->additional_info) ? $standBooking->additional_info : [];
                $additionalInfo['payment_date'] = now()->format('Y-m-d H:i:s');

                $standBooking->update([
                    'additional_info' => $additionalInfo
                ]);
            }

            return redirect()->route('admin.stand-bookings.show', $standBooking->id)
                ->with('success', 'Booking status updated successfully.');
        }

        // Regular update (from edit page)
        $request->validate([
            'business_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'description' => 'nullable|string',
            'amount_paid' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'payment_status' => 'required|in:pending,paid,refunded',
            'additional_info' => 'nullable|array'
        ]);

        // If changing stand, update booked counts
        if ($request->has('stand_id') && $request->stand_id != $standBooking->stand_id) {
            $oldStand = \App\Models\Stand::findOrFail($standBooking->stand_id);
            $newStand = \App\Models\Stand::findOrFail($request->stand_id);

            // Check if new stand is available
            if (!$newStand->isAvailable() || $newStand->quantity <= $newStand->booked) {
                return back()->withErrors(['stand_id' => 'This stand is no longer available.'])->withInput();
            }

            // Update stand booked counts
            $oldStand->decrement('booked');
            $newStand->increment('booked');
        }

        $standBooking->update([
            'stand_id' => $request->stand_id ?? $standBooking->stand_id,
            'event_id' => $request->event_id ?? $standBooking->event_id,
            'user_id' => $request->user_id,
            'business_name' => $request->business_name,
            'contact_name' => $request->contact_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'description' => $request->description,
            'amount_paid' => $request->amount_paid,
            'status' => $request->status,
            'payment_status' => $request->payment_status,
            'additional_info' => $request->additional_info
        ]);

        return redirect()->route('admin.stand-bookings.show', $standBooking->id)
            ->with('success', 'Stand booking updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $standBooking = \App\Models\StandBooking::findOrFail($id);

        // Update the stand's booked count
        $stand = $standBooking->stand;
        $stand->decrement('booked');

        $standBooking->delete();

        return redirect()->route('admin.stand-bookings.index')
            ->with('success', 'Stand booking deleted successfully.');
    }

    /**
     * Export stand bookings to Excel
     */
    public function export(Request $request)
    {
        // Apply the same filters as the index page
        $query = \App\Models\StandBooking::with(['stand.event', 'event', 'user']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by event
        if ($request->has('event_id') && $request->event_id) {
            $query->whereHas('stand', function ($q) use ($request) {
                $q->where('event_id', $request->event_id);
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        $standBookings = $query->latest()->get();

        // Export to Excel
        try {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\StandBookingsExport($standBookings),
                'stand_bookings_' . now()->format('Y-m-d_His') . '.xlsx'
            );
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Stand bookings Excel export failed: ' . $e->getMessage());
            return back()->with('error', 'Export failed. Please try again or contact administrator.');
        }
    }

    /**
     * Export stand bookings to CSV
     */
    public function exportCsv(Request $request)
    {
        // Apply the same filters as the index page
        $query = \App\Models\StandBooking::with(['stand.event', 'event', 'user']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by event
        if ($request->has('event_id') && $request->event_id) {
            $query->whereHas('stand', function ($q) use ($request) {
                $q->where('event_id', $request->event_id);
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        $standBookings = $query->latest()->get();

        $filename = 'stand_bookings_' . now()->format('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($standBookings) {
            $file = fopen('php://output', 'w');

            // Add header row
            $headers = [
                'Booking Number',
                'Business Name',
                'Contact Name',
                'Event',
                'Stand',
                'Email',
                'Phone',
                'Status',
                'Payment Status',
                'Amount Paid (Rp)',
                'Booking Date',
                'Description'
            ];

            fputcsv($file, $headers);

            foreach ($standBookings as $booking) {
                // Get event name
                $eventName = '';
                if ($booking->event) {
                    $eventName = $booking->event->title ?? $booking->event->name ?? '';
                } elseif ($booking->stand && $booking->stand->event) {
                    $eventName = $booking->stand->event->title ?? $booking->stand->event->name ?? '';
                }

                $data = [
                    $booking->booking_number ?? '',
                    $booking->business_name ?? '',
                    $booking->contact_name ?? '',
                    $eventName,
                    $booking->stand->name ?? '',
                    $booking->email ?? '',
                    $booking->phone ?? '',
                    ucfirst($booking->status ?? 'pending'),
                    ucfirst($booking->payment_status ?? 'pending'),
                    number_format($booking->amount_paid ?? 0, 0, ',', '.'),
                    $booking->created_at->format('Y-m-d H:i'),
                    $booking->description ?? ''
                ];

                fputcsv($file, $data);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
