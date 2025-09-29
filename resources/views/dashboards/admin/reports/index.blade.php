@extends('layouts.admin')

@section('title', 'Reports Dashboard')

@section('page-title', 'Reports Dashboard')

@section('content')
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Overview</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5>Total Events</h5>
                                    <h2>{{ $totalEvents }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>Total Tickets Sold</h5>
                                    <h2>{{ $totalTickets }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>Total Form Registrations</h5>
                                    <h2>{{ $totalForms }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5>Total Stand Bookings</h5>
                                    <h2>{{ $totalStands }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Total Revenue</h4>
                                </div>
                                <div class="card-body">
                                    <h2 class="text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Quick Access</h4>
                                </div>
                                <div class="card-body">
                                    <div class="list-group">
                                        <a href="{{ route('admin.reports.tickets') }}" class="list-group-item list-group-item-action">
                                            <i class="bi bi-ticket-perforated-fill me-2"></i> Ticket Sales Reports
                                        </a>
                                        <a href="{{ route('admin.reports.forms') }}" class="list-group-item list-group-item-action">
                                            <i class="bi bi-file-earmark-text-fill me-2"></i> Form Registration Reports
                                        </a>
                                        <a href="{{ route('admin.reports.stands') }}" class="list-group-item list-group-item-action">
                                            <i class="bi bi-shop me-2"></i> Stand Booking Reports
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection