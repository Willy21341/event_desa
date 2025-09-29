@extends('layouts.admin')

@php
use Illuminate\Support\Facades\Route;
@endphp

@section('title', 'Stand Bookings')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Stand Bookings</h3>
                <p class="text-subtitle text-muted">Manage all stand bookings</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Stand Bookings</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Stand Bookings List</h4>
                    <div>
                        <a href="{{ route('admin.stand-bookings.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus"></i> Create Booking
                        </a>
                        <div class="btn-group ms-2">
                            <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-file-earmark-excel"></i> Export
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.stand-bookings.export', request()->query()) }}">
                                        <i class="bi bi-file-earmark-excel"></i> Excel (.xlsx)
                                    </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.stand-bookings.export-csv', request()->query()) }}">
                                        <i class="bi bi-filetype-csv"></i> CSV (.csv)
                                    </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="row mb-4">
                    <div class="col-md-12">
                        <form action="{{ route('admin.stand-bookings.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                            <input type="text" name="search" class="form-control" style="max-width: 250px;"
                                placeholder="Search bookings..." value="{{ request('search') }}">

                            <select name="event_id" class="form-select" style="max-width: 200px;">
                                <option value="">All Events</option>
                                @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                                @endforeach
                            </select>

                            <select name="status" class="form-select" style="max-width: 150px;">
                                <option value="">All Statuses</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>

                            <select name="payment_status" class="form-select" style="max-width: 150px;">
                                <option value="">All Payment Statuses</option>
                                <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Search & Filter
                            </button>

                            @if(request('search') || request('event_id') || request('status') || request('payment_status'))
                            <a href="{{ route('admin.stand-bookings.index') }}" class="btn btn-light">
                                <i class="bi bi-x-circle"></i> Clear All
                            </a>
                            @endif
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover" id="standBookingsTable">
                        <thead>
                            <tr>
                                <th>Ref #</th>
                                <th>Company</th>
                                <th>Event</th>
                                <th>Stand</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $booking->booking_number ?? 'N/A' }}</td>
                                <td>
                                    <div><strong>{{ $booking->business_name }}</strong></div>
                                    <small class="text-muted">{{ $booking->contact_name }}</small>
                                </td>
                                <td>
                                    @php
                                    $eventName = '';
                                    // First try direct event relationship
                                    if ($booking->event) {
                                    $eventName = $booking->event->title ?? $booking->event->name;
                                    }
                                    // If not found but stand exists with event
                                    elseif ($booking->stand && $booking->stand->event) {
                                    $eventName = $booking->stand->event->title ?? $booking->stand->event->name;
                                    }
                                    // Print the event name or N/A
                                    echo !empty($eventName) ? $eventName : 'N/A';
                                    @endphp
                                </td>
                                <td>{{ $booking->stand->name ?? 'N/A' }}</td>
                                <td>
                                    @php
                                    $statusColors = [
                                    'pending' => 'warning',
                                    'confirmed' => 'primary',
                                    'cancelled' => 'danger',
                                    'completed' => 'success'
                                    ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$booking->status] ?? 'secondary' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                    $paymentColors = [
                                    'pending' => 'warning',
                                    'paid' => 'success',
                                    'refunded' => 'secondary'
                                    ];
                                    @endphp
                                    <span class="badge bg-{{ $paymentColors[$booking->payment_status] ?? 'secondary' }}">
                                        {{ ucfirst($booking->payment_status ?? 'pending') }}
                                    </span>
                                </td>
                                <td>{{ $booking->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('admin.stand-bookings.show', $booking->id) }}"
                                            class="btn btn-sm btn-info me-1" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.stand-bookings.edit', $booking->id) }}"
                                            class="btn btn-sm btn-primary me-1" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.stand-bookings.destroy', $booking->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        No stand bookings found
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $bookings->links() }}
                </div>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Top Events</h4>
                        <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-grid"></i> View All Events
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Total Bookings</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Occupancy</th>
                                    <th class="text-end">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topEvents as $event)
                                <tr>
                                    <td>
                                        @if(Route::has('admin.events.show'))
                                        <a href="{{ route('admin.events.show', $event->id) }}" class="fw-bold text-decoration-none">
                                            {{ $event->title ?? $event->name ?? 'Unknown Event' }}
                                        </a>
                                        @else
                                        <span class="fw-bold">{{ $event->title ?? $event->name ?? 'Unknown Event' }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <small>{{ $event->start_date_formatted }} - {{ $event->end_date_formatted }}</small>
                                    </td>
                                    <td class="text-center"> <span class="fw-bold">{{ $event->stand_bookings_count }}</span>
                                        <div class="small text-muted">
                                            <span class="badge bg-light-warning text-dark" title="Includes pending and pending_verification statuses">{{ $event->pending_count }} pending</span> /
                                            <span class="badge bg-light-primary text-dark">{{ $event->confirmed_count }} confirmed</span> /
                                            <span class="badge bg-light-success text-dark">{{ $event->completed_count }} completed</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column justify-content-center">
                                            <div class="mb-1">{{ $event->total_stands }} stands</div>
                                            <div class="small">{{ $event->available_stands }} available</div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @php
                                        $occupancyValue = str_replace('%', '', $event->occupancy_rate ?? '0');
                                        $occupancyWidth = is_numeric($occupancyValue) ? $occupancyValue : 0;
                                        @endphp
                                        <div class="progress" style="height: 10px; --progress-width: {{ $occupancyWidth }}%;" title="{{ $event->occupancy_rate }} occupancy">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                aria-valuenow="{{ $occupancyValue }}"
                                                aria-valuemin="0"
                                                aria-valuemax="100"></div>
                                        </div>
                                        <div class="small text-muted mt-1">{{ $event->occupancy_rate }}</div>
                                    </td>
                                    <td class="text-end fw-bold">{{ $event->revenue_formatted }}</td>
                                </tr>
                                @endforeach
                                @if(count($topEvents) === 0)
                                <tr>
                                    <td colspan="6" class="text-center py-3">
                                        <div class="text-muted">
                                            <i class="bi bi-bar-chart-line fs-1 d-block mb-2"></i>
                                            No event data available yet
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('styles')
<style>
    .progress .progress-bar {
        width: var(--progress-width, 0%);
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const value = this.value.toLowerCase();
                const rows = document.querySelectorAll('#standBookingsTable tbody tr');
                rows.forEach(function(row) {
                    row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
                });
            });
        }
    });
</script>


@endsection