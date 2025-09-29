@extends('layouts.app')

@section('title', 'Register for ' . $event->title)

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Register for Event</h4>
                    </div>
                    <div class="card-body">
                        <h5>{{ $event->title }}</h5>
                        <p class="text-muted">
                            <i class="bi bi-calendar"></i> {{ $event->start_date->format('d M Y, H:i') }} -
                            {{ $event->end_date->format('d M Y, H:i') }}<br>
                            <i class="bi bi-geo-alt"></i> {{ $event->location }}
                        </p>

                        <hr>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('events.register.submit', $event->slug) }}" method="POST">
                            @csrf

                            <!-- Ticket Type Selection -->
                            <div class="mb-4">
                                <label for="ticket_id" class="form-label">Ticket Type</label>
                                <select name="ticket_id" id="ticket_id"
                                    class="form-select @error('ticket_id') is-invalid @enderror" required>
                                    <option value="">-- Select Ticket --</option>
                                    @foreach($tickets as $ticket)
                                        <option value="{{ $ticket->id }}" {{ old('ticket_id') == $ticket->id ? 'selected' : '' }}>
                                            {{ $ticket->name }} -
                                            {{ $ticket->price > 0 ? 'Rp ' . number_format($ticket->price, 0, ',', '.') : 'Free' }}
                                            @if($ticket->quantity > 0)
                                                ({{ $ticket->getAvailableCount() }} left)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('ticket_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Full Name -->
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Full Name</label>
                                <input type="text" name="full_name" id="full_name"
                                    class="form-control @error('full_name') is-invalid @enderror"
                                    value="{{ old('full_name', auth()->user() ? auth()->user()->name : '') }}" required>
                                @error('full_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', auth()->user() ? auth()->user()->email : '') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" name="phone" id="phone"
                                    class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}"
                                    required>
                                @error('phone')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <!-- Additional Info -->
                            <div class="mb-4">
                                <label for="additional_info" class="form-label">Additional Information</label>
                                <textarea name="additional_info" id="additional_info"
                                    class="form-control @error('additional_info') is-invalid @enderror"
                                    rows="3">{{ old('additional_info') }}</textarea>
                                <div class="form-text">Any specific requirements, questions, or information for the
                                    organizers.</div>
                                @error('additional_info')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Terms Agreement -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input @error('terms_agreement') is-invalid @enderror"
                                        type="checkbox" name="terms_agreement" id="terms_agreement" value="1" {{ old('terms_agreement') ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="terms_agreement">
                                        I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">terms
                                            and conditions</a> of this event
                                    </label>
                                    @error('terms_agreement')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Register Now</button>
                            </div>

                            <div class="mt-3 text-center">
                                <a href="{{ route('events.show', $event->slug) }}" class="text-decoration-none">
                                    <i class="bi bi-arrow-left"></i> Back to Event Details
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Terms and Conditions Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5>Event Registration Terms</h5>
                    <p>These Terms and Conditions govern your registration for and participation in {{ $event->title }}.</p>

                    <h6>1. Registration and Payment</h6>
                    <ul>
                        <li>Registration is only confirmed upon receipt of full payment (if applicable).</li>
                        <li>Prices are listed in Indonesian Rupiah and include all applicable taxes.</li>
                        <li>The organizer reserves the right to modify ticket prices at any time.</li>
                    </ul>

                    <h6>2. Cancellation and Refund Policy</h6>
                    <ul>
                        <li>Cancellations made more than 14 days before the event may be eligible for a full refund.</li>
                        <li>Cancellations made 7-14 days before the event may be eligible for a 50% refund.</li>
                        <li>No refunds will be issued for cancellations made less than 7 days before the event.</li>
                        <li>If the event is cancelled by the organizer, registered participants will receive a full refund.
                        </li>
                    </ul>

                    <h6>3. Event Changes</h6>
                    <ul>
                        <li>The organizer reserves the right to modify event details including date, venue, speakers, and
                            schedule.</li>
                        <li>In case of significant changes, registered participants will be notified via email.</li>
                    </ul>

                    <h6>4. Privacy and Data Protection</h6>
                    <ul>
                        <li>Personal information collected during registration will be used for event management purposes.
                        </li>
                        <li>Participant data may be shared with event sponsors and partners.</li>
                        <li>Photography and video recording may take place during the event for promotional purposes.</li>
                    </ul>

                    <h6>5. Code of Conduct</h6>
                    <ul>
                        <li>Participants must behave in a professional and respectful manner.</li>
                        <li>The organizer reserves the right to remove any participant who violates this code of conduct
                            without refund.</li>
                    </ul>

                    <h6>6. Liability</h6>
                    <ul>
                        <li>The organizer is not responsible for any loss, injury, or damage to personal property.</li>
                        <li>Participants attend the event at their own risk.</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">I Understand</button>
                </div>
            </div>
        </div>
    </div>
@endsection