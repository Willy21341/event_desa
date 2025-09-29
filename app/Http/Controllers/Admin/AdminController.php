<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\FormResponse;
use App\Models\Registration;
use App\Models\StandBooking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function __construct()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            abort(401, 'Unauthorized');
        }

        // Check if user has admin role or super admin role
        if (!in_array(Auth::user()->role, ['admin', 'super_admin'])) {
            abort(403, 'You do not have permission to access this page.');
        }
    }
    public function index()
    {
        // Get summary counts
        $totalEvents = Event::count();
        $activeEvents = Event::where('is_active', true)->count();
        $totalRegistrations = Registration::count();
        $totalFormResponses = FormResponse::count();
        $totalStandBookings = StandBooking::count();

        // Calculate total revenue - adjust payment status conditions to include all completed payments
        // UMK Voice should show 2 form responses that are paid
        $ticketRevenue = Registration::whereIn('payment_status', ['success', 'paid'])->sum('amount_paid');
        $standRevenue = StandBooking::whereIn('payment_status', ['success', 'paid'])->sum('amount_paid');
        $formRevenue = FormResponse::whereIn('payment_status', ['success', 'paid'])->sum('amount_paid');
        $totalRevenue = $ticketRevenue + $standRevenue + $formRevenue;

        // Get recent events (last 10)
        $recentEvents = Event::orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        // Get top events by registration count - include both ticket registrations and form responses
        $topEventsByRegistrations = Event::withCount(['registrations', 'formResponses'])
            ->orderByRaw('(registrations_count + form_responses_count) DESC')
            ->take(5)
            ->get()
            ->map(function ($event) {
                // Add a computed property for total registrations
                $event->total_registrations = $event->registrations_count + $event->form_responses_count;
                return $event;
            });
        // Get top events by revenue - include both 'success' and 'paid' statuses
        $topEventsByRevenue = Event::withSum(['registrations' => function ($query) {
            $query->whereIn('payment_status', ['success', 'paid']);
        }], 'amount_paid')
            ->withSum(['standBookings' => function ($query) {
                $query->whereIn('payment_status', ['success', 'paid']);
            }], 'amount_paid')
            ->withSum(['formResponses' => function ($query) {
                $query->whereIn('payment_status', ['success', 'paid']);
            }], 'amount_paid')
            ->orderByRaw('COALESCE(registrations_sum_amount_paid, 0) + 
                         COALESCE(stand_bookings_sum_amount_paid, 0) + 
                         COALESCE(form_responses_sum_amount_paid, 0) DESC')
            ->take(5)
            ->get()
            ->map(function ($event) {
                $event->total_revenue = ($event->registrations_sum_amount_paid ?? 0) +
                    ($event->stand_bookings_sum_amount_paid ?? 0) +
                    ($event->form_responses_sum_amount_paid ?? 0);
                return $event;
            });

        // Get monthly revenue data for the current year
        $startOfYear = Carbon::now()->startOfYear();
        $monthlyRevenue = DB::table(function ($query) use ($startOfYear) {
            $query->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw("SUM(CASE WHEN payment_status IN ('success', 'paid') THEN amount_paid ELSE 0 END) as revenue"),
                DB::raw("'registrations' as type")
            )
                ->from('registrations')
                ->where('created_at', '>=', $startOfYear)
                ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
                ->unionAll(
                    DB::table('stand_bookings')
                        ->select(
                            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                            DB::raw("SUM(CASE WHEN payment_status IN ('success', 'paid') THEN amount_paid ELSE 0 END) as revenue"),
                            DB::raw("'stand_bookings' as type")
                        )
                        ->where('created_at', '>=', $startOfYear)
                        ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
                )
                ->unionAll(
                    DB::table('form_responses')
                        ->select(
                            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                            DB::raw("SUM(CASE WHEN payment_status IN ('success', 'paid') THEN amount_paid ELSE 0 END) as revenue"),
                            DB::raw("'form_responses' as type")
                        )
                        ->where('created_at', '>=', $startOfYear)
                        ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
                );
        }, 'revenue_data')
            ->select('month', 'type', 'revenue')
            ->orderBy('month')
            ->get();

        // Format the monthly revenue data for charts
        $months = [];
        $revenueByType = [
            'registrations' => [],
            'stand_bookings' => [],
            'form_responses' => []
        ];

        foreach ($monthlyRevenue as $item) {
            if (!in_array($item->month, $months)) {
                $months[] = $item->month;
            }

            $revenueByType[$item->type][$item->month] = $item->revenue;
        }

        // Fill in missing months with zero
        foreach ($months as $month) {
            foreach ($revenueByType as $type => $data) {
                if (!isset($data[$month])) {
                    $revenueByType[$type][$month] = 0;
                }
            }
        }

        // Daily registrations for the last 30 days
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $dailyRegistrations = Registration::where('created_at', '>=', $thirtyDaysAgo)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();
        // Conversion rates - update to include all successful payment statuses
        $eventsWithForms = Event::has('formTemplates')->count();
        $formSubmissions = FormResponse::count();
        $formSubmissionsWithPayment = FormResponse::whereIn('payment_status', ['success', 'paid'])->count();
        $formConversionRate = $formSubmissions > 0 ? ($formSubmissionsWithPayment / $formSubmissions) * 100 : 0;

        $ticketBookings = Registration::count();
        $ticketBookingsWithPayment = Registration::whereIn('payment_status', ['success', 'paid'])->count();
        $ticketConversionRate = $ticketBookings > 0 ? ($ticketBookingsWithPayment / $ticketBookings) * 100 : 0;

        $standBookings = StandBooking::count();
        $standBookingsWithPayment = StandBooking::whereIn('payment_status', ['success', 'paid'])->count();
        $standConversionRate = $standBookings > 0 ? ($standBookingsWithPayment / $standBookings) * 100 : 0;

        // Prepare chart data for JavaScript
        $chartData = [
            'revenueChart' => [
                'ticketSales' => [],
                'standBookings' => [],
                'formRegistrations' => [],
                'categories' => []
            ],
            'dailyRegistrationsChart' => [
                'data' => [],
                'labels' => []
            ],
            'conversionRatesChart' => [
                'ticket' => number_format($ticketConversionRate, 1),
                'stand' => number_format($standConversionRate, 1),
                'form' => number_format($formConversionRate, 1)
            ]
        ];

        // Prepare monthly revenue chart data
        foreach ($months as $month) {
            $chartData['revenueChart']['ticketSales'][] = $revenueByType['registrations'][$month] ?? 0;
            $chartData['revenueChart']['standBookings'][] = $revenueByType['stand_bookings'][$month] ?? 0;
            $chartData['revenueChart']['formRegistrations'][] = $revenueByType['form_responses'][$month] ?? 0;
            $chartData['revenueChart']['categories'][] = Carbon::createFromFormat('Y-m', $month)->format('M Y');
        }

        // Prepare daily registrations chart data
        for ($i = 30; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateString = $date->format('Y-m-d');
            $chartData['dailyRegistrationsChart']['labels'][] = $date->format('j M');
            $chartData['dailyRegistrationsChart']['data'][] = $dailyRegistrations[$dateString] ?? 0;
        }

        // Convert to JSON for JavaScript
        $chartDataJson = json_encode($chartData);

        return view('dashboards.admin.index', compact(
            'totalEvents',
            'activeEvents',
            'totalRegistrations',
            'totalFormResponses',
            'totalStandBookings',
            'totalRevenue',
            'recentEvents',
            'topEventsByRegistrations',
            'topEventsByRevenue',
            'chartDataJson',
            'ticketConversionRate',
            'standConversionRate',
            'formConversionRate'
        ));
    }
}
