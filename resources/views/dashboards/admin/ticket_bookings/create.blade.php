@extends('layouts.admin')

@section('title', 'Create Ticket Booking')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Create Ticket Booking</h3>
                <p class="text-subtitle text-muted">Create a new ticket booking</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.ticket-bookings.index') }}">Ticket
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
                <h4 class="card-title">Booking Information</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.ticket-bookings.store') }}" method="POST" class="form form-horizontal">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-md-6 col-12">
                            <h5 class="mb-3">Event & Ticket Information</h5>

                            <div class="form-group mb-3">
                                <label for="event_id">Event <span class="text-danger">*</span></label>
                                <select class="form-select @error('event_id') is-invalid @enderror" id="event_id" name="event_id" required>
                                    <option value="">Select Event</option>
                                    @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->title }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="ticket_id">Ticket Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('ticket_id') is-invalid @enderror" id="ticket_id" name="ticket_id" required>
                                    <option value="">Select Ticket Type</option>
                                </select>
                                @error('ticket_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="user_id">User (Optional)</label>
                                <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id">
                                    <option value="">Select User (Optional)</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <h5 class="mb-3">Customer Information</h5>

                            <div class="form-group mb-3">
                                <label for="full_name">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('full_name') is-invalid @enderror"
                                    id="full_name" name="full_name" value="{{ old('full_name') }}" required>
                                @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="email">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                    name="email" value="{{ old('email') }}" required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="phone">Phone Number</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                    name="phone" value="{{ old('phone') }}">
                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="amount_paid">Amount Paid (Rp) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('amount_paid') is-invalid @enderror"
                                    id="amount_paid" name="amount_paid" value="{{ old('amount_paid', 0) }}" min="0" required>
                                @error('amount_paid')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="additional_info">Additional Information</label>
                                <textarea class="form-control @error('additional_info') is-invalid @enderror"
                                    id="additional_info" name="additional_info" rows="4">{{ old('additional_info') }}</textarea>
                                @error('additional_info')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary me-2">Create Booking</button>
                        <a href="{{ route('admin.ticket-bookings.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const eventSelect = document.getElementById('event_id');
        const ticketSelect = document.getElementById('ticket_id');
        const amountPaidInput = document.getElementById('amount_paid');

        // Handle event selection changes
        eventSelect.addEventListener('change', function() {
            const eventId = this.value;

            // Clear ticket options
            ticketSelect.innerHTML = '<option value="">Select Ticket Type</option>';
            amountPaidInput.value = 0;

            if (eventId) {
                // Show loading
                ticketSelect.innerHTML = '<option value="">Loading tickets...</option>';

                // Fetch tickets for selected event
                fetch(`{{ route('admin.event-tickets', ':id') }}`.replace(':id', eventId))
                    .then(response => response.json())
                    .then(tickets => {
                        // Clear and populate ticket options
                        ticketSelect.innerHTML = '<option value="">Select Ticket Type</option>';

                        tickets.forEach(ticket => {
                            const option = document.createElement('option');
                            option.value = ticket.id;
                            option.textContent = `${ticket.name} - Rp ${new Intl.NumberFormat('id-ID').format(ticket.price)}`;
                            option.dataset.price = ticket.price;
                            ticketSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching tickets:', error);
                        ticketSelect.innerHTML = '<option value="">Error loading tickets</option>';
                    });
            }
        });

        // Handle ticket selection changes
        ticketSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption && selectedOption.dataset.price) {
                amountPaidInput.value = selectedOption.dataset.price;
            } else {
                amountPaidInput.value = 0;
            }
        });
    });
</script>
@endpush