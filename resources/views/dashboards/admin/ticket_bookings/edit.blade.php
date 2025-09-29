@extends('layouts.admin')

@section('title', 'Edit Ticket Booking')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Edit Ticket Booking</h3>
                    <p class="text-subtitle text-muted">Update ticket booking information</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.ticket-bookings.index') }}">Ticket
                                    Bookings</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Booking Information</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.ticket-bookings.update', ['ticket_booking' => $registration->id]) }}" method="POST"
                        class="form form-horizontal">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4">
                            <div class="col-md-6 col-12">
                                <h5 class="mb-3">Event & Ticket Information</h5>

                                <div class="form-group mb-3 row align-items-center">
                                    <label class="col-md-4 col-form-label">Event</label>
                                    <div class="col-md-8">
                                        <p class="form-control-static mb-0">{{ $registration->event->title ?? 'N/A' }}</p>
                                    </div>
                                </div>

                                <div class="form-group mb-3 row align-items-center">
                                    <label class="col-md-4 col-form-label">Ticket Type</label>
                                    <div class="col-md-8">
                                        <p class="form-control-static mb-0">{{ $registration->ticket->name ?? 'N/A' }}</p>
                                    </div>
                                </div>

                                <div class="form-group mb-3 row align-items-center">
                                    <label class="col-md-4 col-form-label">Ticket Price</label>
                                    <div class="col-md-8">
                                        <p class="form-control-static mb-0">Rp
                                            {{ number_format($registration->ticket->price ?? 0, 0, ',', '.') }}</p>
                                    </div>
                                </div>

                                <div class="form-group mb-3 row align-items-center">
                                    <label class="col-md-4 col-form-label">Registration Number</label>
                                    <div class="col-md-8">
                                        <p class="form-control-static mb-0">{{ $registration->registration_number }}</p>
                                    </div>
                                </div>

                                <div class="form-group mb-3 row align-items-center">
                                    <label class="col-md-4 col-form-label">Created At</label>
                                    <div class="col-md-8">
                                        <p class="form-control-static mb-0">
                                            {{ $registration->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                </div>

                                <div class="form-group mb-3 row align-items-center">
                                    <label class="col-md-4 col-form-label">Status</label>
                                    <div class="col-md-8">
                                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                                            <option value="pending" {{ $registration->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="confirmed" {{ $registration->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                            <option value="cancelled" {{ $registration->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group mb-3 row align-items-center">
                                    <label class="col-md-4 col-form-label">Checked In</label>
                                    <div class="col-md-8">
                                        <p class="form-control-static mb-0">
                                            @if($registration->checked_in_at)
                                                <span class="badge bg-success">Yes -
                                                    {{ $registration->checked_in_at->format('d M Y, H:i') }}</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-12">
                                <h5 class="mb-3">Customer Information</h5>

                                <div class="form-group mb-3">
                                    <label for="full_name">Full Name</label>
                                    <input type="text" class="form-control @error('full_name') is-invalid @enderror"
                                        id="full_name" name="full_name"
                                        value="{{ old('full_name', $registration->full_name) }}" required>
                                    @error('full_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="email">Email Address</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                        name="email" value="{{ old('email', $registration->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="phone">Phone Number</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                        name="phone" value="{{ old('phone', $registration->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="amount_paid">Amount Paid (Rp)</label>
                                    <input type="number" class="form-control @error('amount_paid') is-invalid @enderror"
                                        id="amount_paid" name="amount_paid"
                                        value="{{ old('amount_paid', $registration->amount_paid) }}">
                                    @error('amount_paid')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                @if($registration->additional_info)
                                    <div class="form-group mb-3">
                                        <label for="additional_info">Additional Information</label>
                                        <textarea class="form-control @error('additional_info') is-invalid @enderror"
                                            id="additional_info" name="additional_info"
                                            rows="4">{{ old('additional_info', is_string($registration->additional_info) ? $registration->additional_info : json_encode($registration->additional_info, JSON_PRETTY_PRINT)) }}</textarea>
                                        @error('additional_info')
                                            <div class="invalid-feedback">{{ $errors->first('additional_info') }}</div>
                                        @enderror
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary me-2">Update Booking</button>                            <a href="{{ route('admin.ticket-bookings.show', ['ticket_booking' => $registration->id]) }}"
                                class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection