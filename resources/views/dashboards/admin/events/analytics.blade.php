@extends('layouts.admin')

@section('title', 'Event Analytics - ' . $event->title)

@section('page-title', 'Event Analytics')

@section('styles')
<!-- Additional styles for charts -->
<link rel="stylesheet" href="{{ asset('mazer/assets/extensions/apexcharts/apexcharts.css') }}">
<style>
    .metric-card {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .metric-card:hover {
        transform: translateY(-5px);
    }

    .metric-icon {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }

    .metric-value {
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .metric-label {
        font-size: 1rem;
        color: #6c757d;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <!-- Event Header -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h2>{{ $event->title }}</h2>
                        <p>
                            <i class="bi bi-calendar"></i> {{ $event->start_date->format('j M Y') }} - {{ $event->end_date->format('j M Y') }}
                            <i class="bi bi-geo-alt ms-3"></i> {{ $event->location }}
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.events.show', $event) }}" class="btn btn-primary">
                            <i class="bi bi-arrow-left"></i> Back to Event
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Summary -->
    <div class="row">
        <div class="col-12 col-md-3 mb-4">
            <div class="card h-100 bg-light-primary metric-card">
                <div class="card-body text-center py-4">
                    <i class="bi bi-people metric-icon text-primary"></i>
                    <div class="metric-value text-primary">{{ $registrationCount + $formResponseCount }}</div>
                    <div class="metric-label">Total Registrations</div>
                    <div class="mt-3 small">{{ number_format(($registrationConversionRate + $formConversionRate) / 2, 1) }}% conversion rate</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3 mb-4">
            <div class="card h-100 bg-light-success metric-card">
                <div class="card-body text-center py-4">
                    <i class="bi bi-shop metric-icon text-success"></i>
                    <div class="metric-value text-success">{{ $standBookingCount }}</div>
                    <div class="metric-label">Stand Bookings</div>
                    <div class="mt-3 small">{{ number_format($standConversionRate, 1) }}% conversion rate</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3 mb-4">
            <div class="card h-100 bg-light-info metric-card">
                <div class="card-body text-center py-4">
                    <i class="bi bi-cash-coin metric-icon text-info"></i>
                    <div class="metric-value text-info">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    <div class="metric-label">Total Revenue</div>
                    <div class="mt-3 small">From all successful payments</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3 mb-4">
            <div class="card h-100 bg-light-warning metric-card">
                <div class="card-body text-center py-4">
                    <i class="bi bi-check-circle metric-icon text-warning"></i>
                    <div class="metric-value text-warning">{{ $paidRegistrationCount + $paidFormResponseCount }}</div>
                    <div class="metric-label">Confirmed Participants</div>
                    <div class="mt-3 small">Out of {{ $registrationCount + $formResponseCount }} registrations</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Timeline -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Registration Activity Timeline</h4>
                </div>
                <div class="card-body">
                    <div id="registration-timeline-chart"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Breakdown -->
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4>Revenue Breakdown</h4>
                </div>
                <div class="card-body">
                    <div id="revenue-breakdown-chart"></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h4>Revenue Distribution</h4>
                </div>
                <div class="card-body">
                    <div id="revenue-distribution-chart"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ticket Sales Analysis -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Ticket Sales Analysis</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ticket Type</th>
                                    <th>Price (Rp)</th>
                                    <th>Total Registrations</th>
                                    <th>Confirmed Payments</th>
                                    <th>Conversion Rate</th>
                                    <th>Revenue (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ticketData as $ticket)
                                <tr>
                                    <td>{{ $ticket->name }}</td>
                                    <td>{{ number_format($ticket->price, 0, ',', '.') }}</td>
                                    <td>{{ $ticket->registrations_count }}</td>
                                    <td>{{ $ticket->paid_registrations_count }}</td>
                                    <td>{{ $ticket->registrations_count > 0 ? number_format(($ticket->paid_registrations_count / $ticket->registrations_count) * 100, 1) : 0 }}%</td>
                                    <td>{{ number_format($ticket->revenue, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <th>Total</th>
                                    <th>-</th>
                                    <th>{{ $registrationCount }}</th>
                                    <th>{{ $paidRegistrationCount }}</th>
                                    <th>{{ number_format($registrationConversionRate, 1) }}%</th>
                                    <th>{{ number_format($ticketRevenue, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stand Bookings Analysis -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Stand Bookings Analysis</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Stand Type</th>
                                    <th>Price (Rp)</th>
                                    <th>Total Bookings</th>
                                    <th>Confirmed Payments</th>
                                    <th>Conversion Rate</th>
                                    <th>Revenue (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($standData as $stand)
                                <tr>
                                    <td>{{ $stand->name }}</td>
                                    <td>{{ number_format($stand->price, 0, ',', '.') }}</td>
                                    <td>{{ $stand->bookings_count }}</td>
                                    <td>{{ $stand->paid_bookings_count }}</td>
                                    <td>{{ $stand->bookings_count > 0 ? number_format(($stand->paid_bookings_count / $stand->bookings_count) * 100, 1) : 0 }}%</td>
                                    <td>{{ number_format($stand->revenue, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-success">
                                    <th>Total</th>
                                    <th>-</th>
                                    <th>{{ $standBookingCount }}</th>
                                    <th>{{ $paidStandBookingCount }}</th>
                                    <th>{{ number_format($standConversionRate, 1) }}%</th>
                                    <th>{{ number_format($standRevenue, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Submissions Analysis -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Form Submissions Analysis</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Form Template</th>
                                    <th>Type</th>
                                    <th>Total Submissions</th>
                                    <th>Confirmed Payments</th>
                                    <th>Conversion Rate</th>
                                    <th>Revenue (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($formData as $form)
                                <tr>
                                    <td>{{ $form->name }}</td>
                                    <td>{{ ucfirst($form->type) }}</td>
                                    <td>{{ $form->responses_count }}</td>
                                    <td>{{ $form->paid_responses_count }}</td>
                                    <td>{{ $form->responses_count > 0 ? number_format(($form->paid_responses_count / $form->responses_count) * 100, 1) : 0 }}%</td>
                                    <td>{{ number_format($form->revenue, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-info">
                                    <th>Total</th>
                                    <th>-</th>
                                    <th>{{ $formResponseCount }}</th>
                                    <th>{{ $paidFormResponseCount }}</th>
                                    <th>{{ number_format($formConversionRate, 1) }}%</th>
                                    <th>{{ number_format($formRevenue, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- ApexCharts for visualization -->
<script src="{{ asset('mazer/assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Parse chart data from PHP
        const chartData = JSON.parse('{!! addslashes($chartDataJson) !!}');

        // Registration Timeline Chart
        const timelineOptions = {
            series: [{
                    name: 'Ticket Registrations',
                    data: chartData.timelineChart.registrations
                },
                {
                    name: 'Form Submissions',
                    data: chartData.timelineChart.formResponses
                },
                {
                    name: 'Stand Bookings',
                    data: chartData.timelineChart.standBookings
                }
            ],
            chart: {
                height: 350,
                type: 'area',
                toolbar: {
                    show: false,
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth'
            },
            xaxis: {
                type: 'datetime',
                categories: chartData.timelineChart.dates
            },
            tooltip: {
                x: {
                    format: 'dd MMM yyyy'
                }
            },
            colors: ['#435ebe', '#55c6e8', '#47B39C']
        };

        const timelineChart = new ApexCharts(document.querySelector("#registration-timeline-chart"), timelineOptions);
        timelineChart.render();

        // Revenue Breakdown Chart
        const breakdownOptions = {
            series: [{
                    name: 'Ticket Sales',
                    data: [chartData.revenueChart.ticketRevenue]
                },
                {
                    name: 'Stand Bookings',
                    data: [chartData.revenueChart.standRevenue]
                },
                {
                    name: 'Form Registrations',
                    data: [chartData.revenueChart.formRevenue]
                }
            ],
            chart: {
                type: 'bar',
                height: 350,
                stacked: true,
                toolbar: {
                    show: true
                },
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                },
            },
            xaxis: {
                categories: ['{{ $event->title }}'],
            },
            legend: {
                position: 'top'
            },
            fill: {
                opacity: 1
            },
            colors: ['#435ebe', '#47B39C', '#55c6e8']
        };

        const breakdownChart = new ApexCharts(document.querySelector("#revenue-breakdown-chart"), breakdownOptions);
        breakdownChart.render();

        // Revenue Distribution Chart
        const distributionOptions = {
            series: [
                chartData.revenueChart.ticketRevenue,
                chartData.revenueChart.standRevenue,
                chartData.revenueChart.formRevenue
            ],
            chart: {
                width: '100%',
                type: 'pie',
            },
            labels: ['Ticket Sales', 'Stand Bookings', 'Form Registrations'],
            colors: ['#435ebe', '#47B39C', '#55c6e8'],
            legend: {
                position: 'bottom'
            }
        };

        const distributionChart = new ApexCharts(document.querySelector("#revenue-distribution-chart"), distributionOptions);
        distributionChart.render();
    });
</script>
@endsection