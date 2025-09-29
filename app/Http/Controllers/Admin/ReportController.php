<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Registration;
use App\Models\FormResponse;
use App\Models\StandBooking;
use App\Models\Ticket;
use App\Exports\TicketSalesExport;
use App\Exports\FormResponsesExport;
use App\Exports\StandBookingsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Summary of all reports
        $totalEvents = Event::count();
        $totalTickets = Registration::where('payment_status', 'paid')->count();
        $totalForms = FormResponse::where('payment_status', 'paid')->count();
        $totalStands = StandBooking::where('payment_status', 'paid')->count();

        $totalRevenue = Registration::where('payment_status', 'paid')->sum('amount_paid') +
            FormResponse::where('payment_status', 'paid')->sum('amount_paid') +
            StandBooking::where('payment_status', 'paid')->sum('amount_paid');
        return view('dashboards.admin.reports.index', compact(
            'totalEvents',
            'totalTickets',
            'totalForms',
            'totalStands',
            'totalRevenue'
        ));
    }
    public function tickets(Request $request)
    {
        $events = Event::orderBy('title')->get();
        $eventId = $request->event_id;
        $dateRange = $request->date_range;
        $paymentStatus = $request->payment_status;

        $query = Registration::with(['event', 'ticket']);

        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($dateRange) {
            $dates = explode(' - ', $dateRange);
            if (count($dates) == 2) {
                $startDate = Carbon::createFromFormat('Y-m-d', $dates[0])->startOfDay();
                $endDate = Carbon::createFromFormat('Y-m-d', $dates[1])->endOfDay();
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        }

        $ticketSales = $query->get();
        // Only count successful payments for revenue
        $totalRevenue = $ticketSales->whereIn('payment_status', ['success', 'paid'])->sum('amount_paid');
        $totalCount = $ticketSales->count();

        // Handle Export
        if ($request->has('export')) {
            $exportType = $request->export;

            if ($exportType === 'xlsx') {
                return Excel::download(
                    new TicketSalesExport($ticketSales),
                    'ticket_sales_' . now()->format('Y-m-d_His') . '.xlsx'
                );
            }

            if ($exportType === 'pdf') {
                $pdf = Pdf::loadView('dashboards.admin.reports.exports.tickets_pdf', [
                    'ticketSales' => $ticketSales,
                    'totalRevenue' => $totalRevenue,
                    'totalCount' => $totalCount
                ]);
                return $pdf->download('ticket_sales_' . now()->format('Y-m-d_His') . '.pdf');
            }
        }

        return view('dashboards.admin.reports.tickets', compact(
            'events',
            'ticketSales',
            'totalRevenue',
            'totalCount',
            'eventId',
            'dateRange',
            'paymentStatus'
        ));
    }
    public function forms(Request $request)
    {
        $events = Event::orderBy('title')->get();
        $eventId = $request->event_id;
        $dateRange = $request->date_range;
        $paymentStatus = $request->payment_status;

        $query = FormResponse::with(['formTemplate', 'event']);
        // Removed payment status filter to show all form responses

        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($dateRange) {
            $dates = explode(' - ', $dateRange);
            if (count($dates) == 2) {
                $startDate = Carbon::createFromFormat('Y-m-d', $dates[0])->startOfDay();
                $endDate = Carbon::createFromFormat('Y-m-d', $dates[1])->endOfDay();
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        }
        $formResponses = $query->get();

        // Only count successful payments for revenue
        $totalRevenue = $formResponses->whereIn('payment_status', ['success', 'paid'])->sum('amount_paid');
        $totalCount = $formResponses->count();

        // Handle Export
        if ($request->has('export')) {
            $exportType = $request->export;

            if ($exportType === 'xlsx') {
                return Excel::download(
                    new FormResponsesExport($formResponses),
                    'form_registrations_' . now()->format('Y-m-d_His') . '.xlsx'
                );
            }

            if ($exportType === 'pdf') {
                $pdf = Pdf::loadView('dashboards.admin.reports.exports.forms_pdf', [
                    'formResponses' => $formResponses,
                    'totalRevenue' => $totalRevenue,
                    'totalCount' => $totalCount
                ]);
                return $pdf->download('form_registrations_' . now()->format('Y-m-d_His') . '.pdf');
            }
        }

        return view('dashboards.admin.reports.forms', compact(
            'events',
            'formResponses',
            'totalRevenue',
            'totalCount',
            'eventId',
            'dateRange',
            'paymentStatus'
        ));
    }
    public function stands(Request $request)
    {
        $events = Event::orderBy('title')->get();
        $eventId = $request->event_id;
        $dateRange = $request->date_range;
        $paymentStatus = $request->payment_status;

        $query = StandBooking::with(['stand', 'event', 'user']);
        // Removed payment status filter to show all stand bookings

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        if ($dateRange) {
            $dates = explode(' - ', $dateRange);
            if (count($dates) == 2) {
                $startDate = Carbon::createFromFormat('Y-m-d', $dates[0])->startOfDay();
                $endDate = Carbon::createFromFormat('Y-m-d', $dates[1])->endOfDay();
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        }
        $standBookings = $query->get();

        // Only count successful payments for revenue
        $totalRevenue = $standBookings->whereIn('payment_status', ['success', 'paid'])->sum('amount_paid');
        $totalCount = $standBookings->count();

        // Handle Export
        if ($request->has('export')) {
            $exportType = $request->export;

            if ($exportType === 'xlsx') {
                return Excel::download(
                    new StandBookingsExport($standBookings),
                    'stand_bookings_' . now()->format('Y-m-d_His') . '.xlsx'
                );
            }

            if ($exportType === 'pdf') {
                $pdf = Pdf::loadView('dashboards.admin.reports.exports.stands_pdf', [
                    'standBookings' => $standBookings,
                    'totalRevenue' => $totalRevenue,
                    'totalCount' => $totalCount
                ]);
                return $pdf->download('stand_bookings_' . now()->format('Y-m-d_His') . '.pdf');
            }
        }

        return view('dashboards.admin.reports.stands', compact(
            'events',
            'standBookings',
            'totalRevenue',
            'totalCount',
            'eventId',
            'dateRange',
            'paymentStatus'
        ));
    }

    public function eventSummary($eventId)
    {
        $event = Event::findOrFail($eventId);

        // Ticket sales for this event
        $ticketSales = Registration::where('event_id', $eventId)
            ->where('payment_status', 'paid')
            ->get();
        $ticketRevenue = $ticketSales->sum('amount_paid');
        $ticketCount = $ticketSales->count();

        // Form registrations for this event
        $formResponses = FormResponse::where('event_id', $eventId)
            ->where('payment_status', 'paid')
            ->get();
        $formRevenue = $formResponses->sum('amount_paid');
        $formCount = $formResponses->count();

        // Stand bookings for this event
        $standBookings = StandBooking::where('event_id', $eventId)
            ->where('payment_status', 'paid')
            ->get();
        $standRevenue = $standBookings->sum('amount_paid');
        $standCount = $standBookings->count();

        // Total revenue for this event
        $totalRevenue = $ticketRevenue + $formRevenue + $standRevenue;        // Sales by date for chart
        $salesByDate = Registration::selectRaw('DATE(created_at) as date, SUM(amount_paid) as revenue')
            ->where('event_id', $eventId)
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
        return view('dashboards.admin.reports.event-summary', compact(
            'event',
            'ticketSales',
            'ticketRevenue',
            'ticketCount',
            'formResponses',
            'formRevenue',
            'formCount',
            'standBookings',
            'standRevenue',
            'standCount',
            'totalRevenue',
            'salesByDate'
        ));
    }
}
