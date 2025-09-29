@extends('layouts.admin')

@section('title', 'Stand Details')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Stand Details</h3>
                <p class="text-subtitle text-muted">View stand information</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.stands.index') }}">Stands</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Details</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Stand Information</h4>
                    <div>
                        <a href="{{ route('admin.stands.edit', $stand->id) }}" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Edit Stand
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5 order-md-2">
                        @if($stand->image)
                        <div class="mb-4 text-center">
                            <img src="{{ asset('storage/' . $stand->image) }}" alt="{{ $stand->name }}"
                                class="img-fluid rounded">
                        </div> @else
                        <div class="mb-4 text-center bg-light p-5 rounded">
                            <i class="bi bi-shop-window" style="font-size: 5rem;"></i>
                            <p class="mt-3">No image available</p>
                        </div> @endif
                    </div>
                    <div class="col-md-7 order-md-1">
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Name:</strong></td>
                                <td>{{ $stand->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Event:</strong></td>
                                <td><a
                                        href="{{ route('admin.events.show', $stand->event_id) }}">{{ $stand->event->title ?? 'Unknown Event' }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Price:</strong></td>
                                <td>Rp {{ number_format($stand->price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Size:</strong></td>
                                <td>{{ $stand->size ?: 'Not specified' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Location:</strong></td>
                                <td>{{ $stand->location ?: 'Not specified' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Available:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $stand->is_active ? 'success' : 'danger' }}">
                                        {{ $stand->is_active ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Quantity:</strong></td>
                                <td>{{ $stand->quantity }} units</td>
                            </tr>
                            <tr>
                                <td><strong>Booked:</strong></td>
                                <td>{{ $stand->bookings_count }} / {{ $stand->quantity }}</td>
                            </tr>
                        </table>

                        <div class="mt-4">
                            <h5>Description</h5>
                            <p>{{ $stand->description ?: 'No description provided.' }}</p>
                        </div>

                        <div class="mt-4">
                            <h5>Facilities</h5>
                            <p>{{ $stand->facilities ?: 'No facilities information provided.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Bookings for this Stand</h4>
                    <a href="{{ route('admin.stand-bookings.create', ['stand_id' => $stand->id]) }}"
                        class="btn btn-primary">
                        <i class="bi bi-plus"></i> Add Booking
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Company</th>
                                <th>Contact Person</th>
                                <th>Status</th>
                                <th>Payment Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stand->bookings as $booking) <tr>
                                <td>{{ $booking->id }}</td>
                                <td>
                                    <!-- Business name debug info -->
                                    {{ $booking->business_name ?? '[Missing Name]' }}
                                </td>
                                <td>{{ $booking->contact_name }}</td>
                                <td>
                                    <span class="badge bg-{{ $booking->status_color }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $booking->payment_status_color }}">
                                        {{ ucfirst($booking->payment_status) }}
                                    </span>
                                </td>
                                <td>{{ $booking->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('admin.stand-bookings.show', $booking->id) }}"
                                            class="btn btn-sm btn-info me-1">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.stand-bookings.edit', $booking->id) }}"
                                            class="btn btn-sm btn-primary me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No bookings for this stand yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </section>
</div>
@endsection