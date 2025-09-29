@extends('layouts.app')

@section('title', 'Registration Details')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Registration Details</h4>
                    </div>
                    <div class="card-body">                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="mb-0">{{ $event->title }}</h5>                            <span
                                class="badge {{ $registration->isPaymentConfirmed() || request()->query('status') == 'success' ? 'bg-success' : ($registration->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                {{ $registration->isPaymentConfirmed() || request()->query('status') == 'success' ? 'Confirmed' : ucfirst($registration->status) }}
                            </span>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Event Information</h5>
                            </div>
                            <div class="card-body">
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
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Registration Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Registration Number:</div>
                                    <div class="col-md-8">{{ $registration->registration_number }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Full Name:</div>
                                    <div class="col-md-8">{{ $registration->full_name }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Email:</div>
                                    <div class="col-md-8">{{ $registration->email }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Phone:</div>
                                    <div class="col-md-8">{{ $registration->phone }}</div>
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
                                <div class="row mb-2">
                                    <div class="col-md-4 fw-bold">Registered On:</div>
                                    <div class="col-md-8">{{ $registration->created_at->format('d M Y, H:i') }}</div>
                                </div>
                                @if($registration->checked_in_at)
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">Checked In:</div>
                                        <div class="col-md-8">
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i>
                                                {{ $registration->checked_in_at->format('d M Y, H:i') }}
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if($registration->status == 'pending' && $registration->amount_paid > 0)                            <div class="alert alert-warning">
                                <h5><i class="bi bi-exclamation-triangle"></i> Payment Required</h5>
                                <p>Your registration is pending payment. Please complete your payment to confirm your spot.</p>
                                <form action="{{ route('registration.process-payment', $registration->registration_number) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-warning">
                                        <i class="bi bi-credit-card"></i> Complete Payment
                                    </button>
                                </form>
                            </div>
                        @endif                        @if($registration->isPaymentConfirmed() || request()->query('status') == 'success' || request()->has('force_display'))
                            <div class="alert alert-success">
                                <h5><i class="bi bi-check-circle"></i> Registration Confirmed</h5>
                                <p>Your registration is confirmed. Please bring your registration number or QR code with you to
                                    the event.</p>

                                <div class="text-center my-3">
                                    <div class="p-3 bg-white border rounded">
                                        <h3 class="mb-0">{{ $registration->registration_number }}</h3>
                                    </div>
                                </div>

                                <div class="text-center my-4">
                                    <h5>Event Check-in QR Code</h5>
                                    <p class="text-muted">Scan this code at the event entrance for quick check-in</p>
                                    <div class="d-inline-block p-3 bg-white border rounded">
                                        {!! $registration->qr_code !!}
                                    </div>
                                    <p class="mt-2"><small class="text-muted">Save this QR code or keep this page accessible
                                            during the event</small></p>
                                    <a href="#" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                                        <i class="bi bi-printer"></i> Print Ticket
                                    </a>
                                </div>
                            </div>                            <script>
                                // Check if the page was redirected from payment success
                                if (window.location.href.indexOf('status=success') > -1) {
                                    // Refresh the page once without the query parameter to ensure we load the latest status
                                    setTimeout(function() {
                                        window.location.href = window.location.href.split('?')[0];
                                    }, 3000);
                                }
                            </script>
                            
                            @if(!$registration->isPaymentConfirmed())
                            <script>
                                // Force check payment status with AJAX if not already confirmed
                                document.addEventListener('DOMContentLoaded', function() {
                                    console.log('Checking payment status via API...');
                                    
                                    // Check status via AJAX
                                    fetch('/debug/check-payment/registration/{{ $registration->registration_number }}')
                                        .then(function(response) { 
                                            return response.json(); 
                                        })
                                        .then(function(data) {
                                            console.log('Payment status check:', data);
                                            
                                            // If backend says payment is confirmed but UI doesn't show it, refresh with force_display
                                            if (data.isPaymentConfirmed) {
                                                console.log('Payment is confirmed in database but not shown in UI, refreshing...');
                                                window.location.href = window.location.href.split('?')[0] + '?force_display=1';
                                            }
                                        })
                                        .catch(function(error) {
                                            console.error('Error checking payment status:', error);
                                        });
                                });
                            </script>
                            @endif
                        @endif

                        <div class="d-grid gap-2">
                            <a href="{{ route('events.show', $event->slug) }}" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-left"></i> Back to Event Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection