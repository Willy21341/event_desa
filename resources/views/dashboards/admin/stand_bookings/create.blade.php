@extends('layouts.admin')

@section('title', 'Create Stand Booking')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Create Stand Booking</h3>
                <p class="text-subtitle text-muted">Register a new stand booking</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.stand-bookings.index') }}">Stand
                                Bookings</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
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
                <form action="{{ route('admin.stand-bookings.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="event_id">Event</label>
                                <select id="event_id" class="form-select @error('event_id') is-invalid @enderror"
                                    name="event_id" required>
                                    <option value="">Select Event</option>
                                    @foreach($events as $event)
                                    <option value="{{ $event->id }}">{{ $event->title }}</option>
                                    @endforeach
                                </select>
                                @error('event_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stand_id">Stand</label>
                                <select name="stand_id" id="stand_id"
                                    class="form-select @error('stand_id') is-invalid @enderror" required>
                                    <option value="">Select a stand</option>
                                    <!-- Stand options will be populated via AJAX -->
                                </select>
                                @error('stand_id')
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
                                <label for="company_name">Company Name</label>
                                <input type="text" id="company_name"
                                    class="form-control @error('company_name') is-invalid @enderror" name="company_name"
                                    value="{{ old('company_name') }}" required>
                                @error('company_name')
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
                                    value="{{ old('contact_name') }}" required>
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
                                    name="email" value="{{ old('email') }}" required>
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
                                    name="phone" value="{{ old('phone') }}" required>
                                @error('phone')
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
                                <label for="business_type">Business Type</label>
                                <select class="form-select @error('business_type') is-invalid @enderror"
                                    id="business_type" name="business_type" required>
                                    <option value="" selected disabled>Select business type</option>
                                    <option value="Food & Beverage" {{ old('business_type') == 'Food & Beverage' ? 'selected' : '' }}>Food & Beverage</option>
                                    <option value="Retail" {{ old('business_type') == 'Retail' ? 'selected' : '' }}>Retail
                                    </option>
                                    <option value="Arts & Crafts" {{ old('business_type') == 'Arts & Crafts' ? 'selected' : '' }}>Arts & Crafts</option>
                                    <option value="Services" {{ old('business_type') == 'Services' ? 'selected' : '' }}>
                                        Services</option>
                                    <option value="Technology" {{ old('business_type') == 'Technology' ? 'selected' : '' }}>Technology</option>
                                    <option value="Non-profit" {{ old('business_type') == 'Non-profit' ? 'selected' : '' }}>Non-profit</option>
                                    <option value="Other" {{ old('business_type') == 'Other' ? 'selected' : '' }}>Other
                                    </option>
                                </select>
                                @error('business_type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="products">Products/Services Description</label>
                                <input type="text" id="products"
                                    class="form-control @error('products') is-invalid @enderror" name="products"
                                    value="{{ old('products') }}" required>
                                @error('products')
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
                                <label for="notes">Notes</label>
                                <textarea id="notes" class="form-control @error('notes') is-invalid @enderror"
                                    name="notes" rows="4">{{ old('notes') }}</textarea>
                                @error('notes')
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
                                <label for="status">Status</label>
                                <select name="status" id="status"
                                    class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>
                                        Confirmed</option>
                                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                                        Cancelled</option>
                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                        Completed</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_status">Payment Status</label>
                                <select name="payment_status" id="payment_status"
                                    class="form-select @error('payment_status') is-invalid @enderror" required>
                                    <option value="pending" {{ old('payment_status') == 'pending' ? 'selected' : '' }}>
                                        Pending</option>
                                    <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Paid
                                    </option>
                                    <option value="refunded" {{ old('payment_status') == 'refunded' ? 'selected' : '' }}>
                                        Refunded</option>
                                </select>
                                @error('payment_status')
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
                                <label for="payment_proof">Payment Proof (if available)</label>
                                <input type="file" id="payment_proof"
                                    class="form-control @error('payment_proof') is-invalid @enderror"
                                    name="payment_proof">
                                @error('payment_proof')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary me-1 mb-1">Create Stand Booking</button>
                        <a href="{{ route('admin.stand-bookings.index') }}"
                            class="btn btn-light-secondary me-1 mb-1">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get references to the select elements
        const eventSelect = document.getElementById('event_id');
        const standSelect = document.getElementById('stand_id');

        // Function to load stands based on selected event
        function loadStands() {
            const eventId = eventSelect.value;

            // Clear current options
            standSelect.innerHTML = '<option value="">Select a stand</option>';

            if (eventId) {
                // Use fetch to get stands for the selected event
                fetch(`/admin/events/${eventId}/stands`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(stand => {
                            const option = document.createElement('option');
                            option.value = stand.id;
                            option.textContent = `${stand.name} - ${stand.size} (${stand.price_formatted})`;
                            standSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error loading stands:', error));
            }
        }

        // Add event listener for event selection change
        eventSelect.addEventListener('change', loadStands);

        // Load stands for initial event if preselected
        if (eventSelect.value) {
            loadStands();
        }
    });
</script>
@endsection