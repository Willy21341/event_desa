@extends('layouts.app')

@section('title', 'Registration Confirmation')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-success">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-check-circle"></i> Registration Successful</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="display-1 text-success mb-3">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <h3>Thank You, {{ $registration->full_name }}!</h3>
                            <p class="lead">Your registration for {{ $event->title }} has been confirmed.</p>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Registration Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Registration Number:</div>
                                    <div class="col-md-8">{{ $registration->registration_number }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Event:</div>
                                    <div class="col-md-8">{{ $event->title }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Date & Time:</div>
                                    <div class="col-md-8">{{ $event->start_date->format('d M Y, H:i') }} -
                                        {{ $event->end_date->format('d M Y, H:i') }}
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Location:</div>
                                    <div class="col-md-8">{{ $event->location }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Ticket Type:</div>
                                    <div class="col-md-8">{{ $ticket->name }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Amount Paid:</div>
                                    <div class="col-md-8">
                                        @if($registration->amount_paid > 0)
                                            Rp {{ number_format($registration->amount_paid, 0, ',', '.') }}
                                        @else
                                            <span class="badge bg-success">Free</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <h5><i class="bi bi-info-circle"></i> What's Next?</h5>
                            <ol class="mb-0">
                                <li>You'll receive a confirmation email with your registration details.</li>
                                <li>Save your registration number: <strong>{{ $registration->registration_number }}</strong>
                                </li>
                                <li>Bring your registration details (printed or on your phone) to the event.</li>
                            </ol>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('registration.show', $registration->registration_number) }}"
                                class="btn btn-outline-primary">
                                <i class="bi bi-ticket-detailed"></i> View Registration Details
                            </a>
                            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-calendar-event"></i> Browse More Events
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection