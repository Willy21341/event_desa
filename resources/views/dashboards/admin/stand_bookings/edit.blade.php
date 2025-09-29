@extends('layouts.admin')

@section('title', 'Edit Stand Booking')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Edit Stand Booking</h3>
                    <p class="text-subtitle text-muted">Update stand booking information</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.stand-bookings.index') }}">Stand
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
                    <h4 class="card-title">Stand Booking Details</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.stand-bookings.update', $standBooking->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stand_id">Stand</label>
                                    <select name="stand_id" id="stand_id"
                                        class="form-select @error('stand_id') is-invalid @enderror">
                                        @foreach($stands as $stand)
                                            <option value="{{ $stand->id }}" {{ $standBooking->stand_id == $stand->id ? 'selected' : '' }}>
                                                {{ $stand->name }} - {{ $stand->event->name }} ({{ $stand->price_formatted }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('stand_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status"
                                        class="form-select @error('status') is-invalid @enderror">
                                        <option value="pending" {{ $standBooking->status == 'pending' ? 'selected' : '' }}>
                                            Pending</option>
                                        <option value="confirmed" {{ $standBooking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="cancelled" {{ $standBooking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        <option value="completed" {{ $standBooking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="business_name">Company Name</label>
                                    <input type="text" id="business_name"
                                        class="form-control @error('business_name') is-invalid @enderror"
                                        name="business_name"
                                        value="{{ old('business_name', $standBooking->business_name) }}" required>
                                    @error('business_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contact_name">Contact Person</label>
                                    <input type="text" id="contact_name"
                                        class="form-control @error('contact_name') is-invalid @enderror" name="contact_name"
                                        value="{{ old('contact_name', $standBooking->contact_name) }}" required>
                                    @error('contact_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email', $standBooking->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input type="text" id="phone" class="form-control @error('phone') is-invalid @enderror"
                                        name="phone" value="{{ old('phone', $standBooking->phone) }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description">Notes</label>
                                    <textarea id="description"
                                        class="form-control @error('description') is-invalid @enderror" name="description"
                                        rows="4">{{ old('description', $standBooking->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_status">Payment Status</label>
                                    <select name="payment_status" id="payment_status"
                                        class="form-select @error('payment_status') is-invalid @enderror">
                                        <option value="pending" {{ $standBooking->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ $standBooking->payment_status == 'paid' ? 'selected' : '' }}>
                                            Paid</option>
                                        <option value="refunded" {{ $standBooking->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                    </select>
                                    @error('payment_status')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount_paid">Amount Paid</label>
                                    <input type="number" id="amount_paid"
                                        class="form-control @error('amount_paid') is-invalid @enderror" name="amount_paid"
                                        value="{{ old('amount_paid', $standBooking->amount_paid) }}" required step="0.01"
                                        min="0">
                                    @error('amount_paid')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_proof">Payment Proof</label>
                                    @if($standBooking->payment_proof)
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $standBooking->payment_proof) }}" target="_blank"
                                                class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> View Current Payment Proof
                                            </a>
                                        </div>
                                    @endif
                                    <input type="file" id="payment_proof"
                                        class="form-control @error('payment_proof') is-invalid @enderror"
                                        name="payment_proof">
                                    <small class="text-muted">Leave empty to keep current file</small>
                                    @error('payment_proof')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary me-1 mb-1">Update Stand Booking</button>
                            <a href="{{ route('admin.stand-bookings.index') }}"
                                class="btn btn-light-secondary me-1 mb-1">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection