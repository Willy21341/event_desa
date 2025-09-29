<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\FormResponse;
use App\Models\Registration;
use App\Models\StandBooking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventAnalyticsController extends Controller
{
    /**
     * Show analytics for a specific event
     */    public function show($id)
    {
        $event = Event::with(['tickets', 'registrations', 'formResponses', 'formTemplates', 'stands', 'standBookings'])
            ->findOrFail($id);
        // Get summary statistics - include both 'success' and 'paid' payment statuses
        $registrationCount = $event->registrations()->count();
        $paidRegistrationCount = $event->registrations()->whereIn('payment_status', ['success', 'paid'])->count();
        $ticketRevenue = $event->registrations()->whereIn('payment_status', ['success', 'paid'])->sum('amount_paid');

        $formResponseCount = $event->formResponses()->count();
        $paidFormResponseCount = $event->formResponses()->whereIn('payment_status', ['success', 'paid'])->count();
        $formRevenue = $event->formResponses()->whereIn('payment_status', ['success', 'paid'])->sum('amount_paid');

        $standBookingCount = $event->standBookings()->count();
        $paidStandBookingCount = $event->standBookings()->whereIn('payment_status', ['success', 'paid'])->count();
        $standRevenue = $event->standBookings()->whereIn('payment_status', ['success', 'paid'])->sum('amount_paid');

        $totalRevenue = $ticketRevenue + $formRevenue + $standRevenue;

        // Registration conversion rate
        $registrationConversionRate = $registrationCount > 0 ? ($paidRegistrationCount / $registrationCount) * 100 : 0;
        $formConversionRate = $formResponseCount > 0 ? ($paidFormResponseCount / $formResponseCount) * 100 : 0;
        $standConversionRate = $standBookingCount > 0 ? ($paidStandBookingCount / $standBookingCount) * 100 : 0;

        // Get daily registration data (from event creation to now)
        $eventCreatedAt = Carbon::parse($event->created_at)->startOfDay();
        $now = Carbon::now()->endOfDay();

        $dailyData = DB::table(function ($query) use ($event, $eventCreatedAt, $now) {
            $query->select(
                DB::raw("DATE(created_at) as date"),
                DB::raw("'registrations' as type"),
                DB::raw("COUNT(*) as count")
            )
                ->from('registrations')
                ->where('event_id', $event->id)
                ->whereBetween('created_at', [$eventCreatedAt, $now])
                ->groupBy(DB::raw("DATE(created_at)"))
                ->unionAll(
                    DB::table('form_responses')
                        ->select(
                            DB::raw("DATE(created_at) as date"),
                            DB::raw("'form_responses' as type"),
                            DB::raw("COUNT(*) as count")
                        )
                        ->where('event_id', $event->id)
                        ->whereBetween('created_at', [$eventCreatedAt, $now])
                        ->groupBy(DB::raw("DATE(created_at)"))
                )
                ->unionAll(
                    DB::table('stand_bookings')
                        ->select(
                            DB::raw("DATE(created_at) as date"),
                            DB::raw("'stand_bookings' as type"),
                            DB::raw("COUNT(*) as count")
                        )
                        ->where('event_id', $event->id)
                        ->whereBetween('created_at', [$eventCreatedAt, $now])
                        ->groupBy(DB::raw("DATE(created_at)"))
                );
        }, 'daily_data')
            ->select('date', 'type', 'count')
            ->orderBy('date')
            ->get();

        // Format daily data for chart
        $dates = [];
        $dailyCountsByType = [
            'registrations' => [],
            'form_responses' => [],
            'stand_bookings' => []
        ];

        foreach ($dailyData as $item) {
            if (!in_array($item->date, $dates)) {
                $dates[] = $item->date;
            }

            $dailyCountsByType[$item->type][$item->date] = $item->count;
        }

        // Fill in missing dates with zero
        foreach ($dates as $date) {
            foreach ($dailyCountsByType as $type => $data) {
                if (!isset($data[$date])) {
                    $dailyCountsByType[$type][$date] = 0;
                }
            }
        }
        // Get ticket breakdown data - include both 'success' and 'paid' payment statuses
        $ticketData = $event->tickets()
            ->withCount([
                'registrations',
                'registrations as paid_registrations_count' => function ($query) {
                    $query->whereIn('payment_status', ['success', 'paid']);
                }
            ])
            ->withSum(['registrations as revenue' => function ($query) {
                $query->whereIn('payment_status', ['success', 'paid']);
            }], 'amount_paid')
            ->get();
        // Get stand data - include both 'success' and 'paid' payment statuses
        $standData = $event->stands()
            ->withCount([
                'bookings',
                'bookings as paid_bookings_count' => function ($query) {
                    $query->whereIn('payment_status', ['success', 'paid']);
                }
            ])
            ->withSum(['bookings as revenue' => function ($query) {
                $query->whereIn('payment_status', ['success', 'paid']);
            }], 'amount_paid')
            ->get();
        // Get form template data - include both 'success' and 'paid' payment statuses
        $formData = $event->formTemplates()
            ->withCount([
                'responses',
                'responses as paid_responses_count' => function ($query) {
                    $query->whereIn('payment_status', ['success', 'paid']);
                }
            ])
            ->withSum(['responses as revenue' => function ($query) {
                $query->whereIn('payment_status', ['success', 'paid']);
            }], 'amount_paid')
            ->get();

        // Prepare chart data for JavaScript
        $chartData = [
            'timelineChart' => [
                'registrations' => [],
                'formResponses' => [],
                'standBookings' => [],
                'dates' => []
            ],
            'revenueChart' => [
                'ticketRevenue' => $ticketRevenue,
                'standRevenue' => $standRevenue,
                'formRevenue' => $formRevenue
            ]
        ];

        // Format dates for chart
        foreach ($dates as $date) {
            $formattedDate = Carbon::parse($date)->format('Y-m-d');
            $chartData['timelineChart']['dates'][] = $formattedDate;
            $chartData['timelineChart']['registrations'][] = $dailyCountsByType['registrations'][$date] ?? 0;
            $chartData['timelineChart']['formResponses'][] = $dailyCountsByType['form_responses'][$date] ?? 0;
            $chartData['timelineChart']['standBookings'][] = $dailyCountsByType['stand_bookings'][$date] ?? 0;
        }

        // Convert to JSON for JavaScript
        $chartDataJson = json_encode($chartData);

        return view('dashboards.admin.events.analytics', compact(
            'event',
            'registrationCount',
            'paidRegistrationCount',
            'ticketRevenue',
            'formResponseCount',
            'paidFormResponseCount',
            'formRevenue',
            'standBookingCount',
            'paidStandBookingCount',
            'standRevenue',
            'totalRevenue',
            'registrationConversionRate',
            'formConversionRate',
            'standConversionRate',
            'ticketData',
            'standData',
            'formData',
            'chartDataJson'
        ));
    }
}
