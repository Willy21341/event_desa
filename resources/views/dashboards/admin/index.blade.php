@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('page-title', 'Event Analytics Dashboard')

@section('styles')
<!-- Additional styles for charts -->
<link rel="stylesheet" href="{{ asset('mazer/assets/extensions/apexcharts/apexcharts.css') }}">
<style>
    .stats-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 auto;
        color: white;
    }

    .stats-icon i {
        font-size: 1.5rem;
    }

    .bg-light-primary {
        background-color: rgba(67, 94, 190, 0.1) !important;
    }

    .bg-light-success {
        background-color: rgba(71, 179, 156, 0.1) !important;
    }

    .bg-light-info {
        background-color: rgba(85, 198, 232, 0.1) !important;
    }

    .bg-light-danger {
        background-color: rgba(240, 101, 72, 0.1) !important;
    }

    .overview-card {
        transition: transform 0.3s;
        border-radius: 10px;
    }

    .overview-card:hover {
        transform: translateY(-5px);
    }

    .progress {
        background-color: rgba(0, 0, 0, 0.1);
    }

    /* Progress width classes for conversion rates */
    .progress-width-0 {
        width: 0%;
    }

    .progress-width-10 {
        width: 10%;
    }

    .progress-width-20 {
        width: 20%;
    }

    .progress-width-30 {
        width: 30%;
    }

    .progress-width-40 {
        width: 40%;
    }

    .progress-width-50 {
        width: 50%;
    }

    .progress-width-60 {
        width: 60%;
    }

    .progress-width-70 {
        width: 70%;
    }

    .progress-width-80 {
        width: 80%;
    }

    .progress-width-90 {
        width: 90%;
    }

    .progress-width-100 {
        width: 100%;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4><i class="bi bi-bar-chart-line me-2"></i> Event Platform Overview</h4>
                    <span class="text-muted small">Last updated: {{ \Carbon\Carbon::now()->format('j M Y, H:i') }}</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Events Card -->
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card shadow-sm border-0 h-100 bg-light-primary overview-card">
                                <div class="card-body text-center p-3">
                                    <div class="stats-icon bg-primary mb-3">
                                        <i class="bi-calendar-check"></i>
                                    </div>
                                    <h5 class="font-bold text-primary">{{ $totalEvents }}</h5>
                                    <h6 class="text-muted">Total Events</h6>
                                    <div class="mt-2 d-flex justify-content-center">
                                        <span class="badge bg-success me-1">{{ $activeEvents }} active</span>
                                        <span class="badge bg-secondary">{{ $totalEvents - $activeEvents }} inactive</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Registrations Card (Combined) -->
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card shadow-sm border-0 h-100 bg-light-info overview-card">
                                <div class="card-body text-center p-3">
                                    <div class="stats-icon bg-info mb-3">
                                        <i class="bi-people"></i>
                                    </div>
                                    <h5 class="font-bold text-info">{{ $totalRegistrations + $totalFormResponses }}</h5>
                                    <h6 class="text-muted">Total Registrations</h6>
                                    <div class="mt-2 d-flex justify-content-center flex-wrap">
                                        <span class="badge bg-primary me-1 mb-1" title="Ticket Registrations">
                                            <i class="bi bi-ticket-perforated"></i> {{ $totalRegistrations }}
                                        </span>
                                        <span class="badge bg-info mb-1" title="Form Submissions">
                                            <i class="bi bi-file-earmark-text"></i> {{ $totalFormResponses }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stand Bookings Card -->
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card shadow-sm border-0 h-100 bg-light-success overview-card">
                                <div class="card-body text-center p-3">
                                    <div class="stats-icon bg-success mb-3">
                                        <i class="bi-shop"></i>
                                    </div>
                                    <h5 class="font-bold text-success">{{ $totalStandBookings }}</h5>
                                    <h6 class="text-muted">Stand Bookings</h6>
                                    <div class="mt-2">
                                        <div class="progress" style="height: 8px">
                                            <div class="progress-bar bg-success progress-width-{{ floor($standConversionRate) }}" role="progressbar"
                                                aria-valuenow="{{ $standConversionRate }}"
                                                aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ number_format($standConversionRate, 1) }}% payment rate</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Revenue Card -->
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card shadow-sm border-0 h-100 bg-light-danger overview-card">
                                <div class="card-body text-center p-3">
                                    <div class="stats-icon bg-danger mb-3">
                                        <i class="bi-currency-dollar"></i>
                                    </div>
                                    <h5 class="font-bold text-danger">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h5>
                                    <h6 class="text-muted">Total Revenue</h6>
                                    <div class="mt-2 small">
                                        <div class="d-flex justify-content-between">
                                            <span>Tickets: {{ number_format($ticketConversionRate, 1) }}%</span>
                                            <span>Forms: {{ number_format($formConversionRate, 1) }}%</span>
                                        </div>
                                        <div class="progress mt-1" style="height: 5px">
                                            <div class="progress-bar bg-primary progress-width-{{ floor($ticketConversionRate) }}" role="progressbar"
                                                aria-valuenow="{{ $ticketConversionRate }}"
                                                aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Revenue Analytics Section -->
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Monthly Revenue Breakdown ({{ Carbon\Carbon::now()->year }})</h4>
                </div>
                <div class="card-body">
                    <div id="revenue-chart"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Analytics Section -->
    <section class="row">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4>Daily Registration Activity (Last 30 Days)</h4>
                </div>
                <div class="card-body">
                    <div id="daily-registrations-chart"></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h4>Conversion Rates</h4>
                </div>
                <div class="card-body">
                    <div id="conversion-chart"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top Events Section -->
    <section class="row">
        <div class="col-12 col-xl-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Top Events by Total Registrations</h4>
                    <span class="text-muted small">(Tickets + Form Submissions)</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-lg">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Total Registrations</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($topEventsByRegistrations as $event)
                                <tr>
                                    <td class="col-8">
                                        <div class="d-flex align-items-center">
                                            <p class="font-bold ms-3 mb-0">
                                                <a href="{{ route('admin.events.show', $event) }}">{{ $event->title }}
                                                </a>
                                            </p>
                                        </div>
                                    </td>
                                    <td class="col-auto">
                                        <p class="mb-0">{{ $event->total_registrations }}</p>
                                        <small class="text-muted">(Tickets: {{ $event->registrations_count }}, Forms: {{ $event->form_responses_count }})</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Top Events by Revenue</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-lg">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($topEventsByRevenue as $event)
                                <tr>
                                    <td class="col-8">
                                        <div class="d-flex align-items-center">
                                            <p class="font-bold ms-3 mb-0">
                                                <a href="{{ route('admin.events.show', $event) }}">{{ $event->title }}
                                                </a>
                                            </p>
                                        </div>
                                    </td>
                                    <td class="col-auto">
                                        <p class="mb-0">Rp {{ number_format($event->total_revenue, 0, ',', '.') }}</p>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Events Section -->
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Recent Events</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-lg">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Start Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentEvents as $event)
                                <tr>
                                    <td>{{ $event->title }}</td>
                                    <td>{{ $event->start_date->format('j M Y') }}</td>
                                    <td>
                                        @if($event->is_active)
                                        <span class="badge bg-success">Active</span>
                                        @else
                                        <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.events.show', $event) }}" class="btn btn-sm btn-primary">Details
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<!-- ApexCharts for visualization -->
<script src="{{ asset('mazer/assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Parse the chart data from PHP
        const chartData = JSON.parse('{!! addslashes($chartDataJson) !!}');

        // ======= REVENUE CHART =======
        const revenueOptions = {
            series: [{
                    name: 'Ticket Sales',
                    data: chartData.revenueChart.ticketSales
                },
                {
                    name: 'Stand Bookings',
                    data: chartData.revenueChart.standBookings
                },
                {
                    name: 'Form Registrations',
                    data: chartData.revenueChart.formRegistrations
                }
            ],
            chart: {
                type: 'bar',
                height: 350,
                stacked: true,
                toolbar: {
                    show: true
                }
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    legend: {
                        position: 'bottom',
                        offsetX: -10,
                        offsetY: 0
                    }
                }
            }],
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                },
            },
            xaxis: {
                categories: chartData.revenueChart.categories
            },
            legend: {
                position: 'top'
            },
            fill: {
                opacity: 1
            },
            colors: ['#435ebe', '#55c6e8', '#47B39C']
        };

        const revenueChart = new ApexCharts(document.querySelector("#revenue-chart"), revenueOptions);
        revenueChart.render();

        // ======= DAILY REGISTRATIONS CHART =======
        const dailyRegistrationsOptions = {
            series: [{
                name: 'Registrations',
                data: chartData.dailyRegistrationsChart.data
            }],
            chart: {
                height: 350,
                type: 'line',
                zoom: {
                    enabled: false
                }
            },
            stroke: {
                curve: 'smooth',
                width: 3,
            },
            colors: ['#435ebe'],
            grid: {
                row: {
                    colors: ['#f3f3f3', 'transparent'],
                    opacity: 0.5
                },
            },
            xaxis: {
                categories: chartData.dailyRegistrationsChart.labels
            },
            markers: {
                size: 4
            }
        };

        const dailyRegistrationsChart = new ApexCharts(document.querySelector("#daily-registrations-chart"), dailyRegistrationsOptions);
        dailyRegistrationsChart.render();

        // ======= CONVERSION RATES CHART =======
        const conversionOptions = {
            series: [
                parseFloat(chartData.conversionRatesChart.ticket),
                parseFloat(chartData.conversionRatesChart.stand),
                parseFloat(chartData.conversionRatesChart.form)
            ],
            chart: {
                height: 300,
                type: 'radialBar',
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        size: '70%',
                    },
                    dataLabels: {
                        name: {
                            fontSize: '22px',
                        },
                        value: {
                            fontSize: '16px',
                            formatter: function(val) {
                                return val + '%';
                            }
                        },
                        total: {
                            show: true,
                            label: 'Conversions',
                            formatter: function() {
                                return 'Payment Rates';
                            }
                        }
                    }
                }
            },
            labels: ['Tickets', 'Stands', 'Forms'],
            colors: ['#435ebe', '#55c6e8', '#47B39C']
        };

        const conversionChart = new ApexCharts(document.querySelector("#conversion-chart"), conversionOptions);
        conversionChart.render();
    });
</script>
@endsection