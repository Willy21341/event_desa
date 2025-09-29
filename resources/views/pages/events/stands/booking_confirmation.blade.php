@extends('layouts.app')

@section('title', 'Booking Confirmation - ' . $booking->booking_number)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fa fa-check-circle me-2"></i> Booking Confirmed</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="fa fa-clipboard-check fa-4x text-success"></i>
                        </div>
                        <h3>Thank you for your booking!</h3>
                        <p class="lead">Your stand has been reserved successfully.</p>
                    </div>
                    
                    <div class="alert alert-info mb-4">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fa fa-info-circle fa-2x"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Next Steps</h5>
                                <p class="mb-0">Please complete the payment to confirm your stand reservation. Details about payment methods are provided below.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Booking Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Booking Number</p>
                                    <h5>{{ $booking->booking_number }}</h5>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Status</p>
                                    <h5>
                                        <span class="badge bg-{{ $booking->status == 'paid' ? 'success' : 'warning' }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </h5>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Event</p>
                                    <h5>{{ $booking->stand->event->title }}</h5>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Stand</p>
                                    <h5>{{ $booking->stand->name }}</h5>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Business Name</p>
                                    <h5>{{ $booking->business_name }}</h5>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Contact Name</p>
                                    <h5>{{ $booking->contact_name }}</h5>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Email</p>
                                    <h5>{{ $booking->email }}</h5>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Phone</p>
                                    <h5>{{ $booking->phone }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Payment Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted">Total Amount</p>
                                    <h3 class="text-primary">Rp {{ number_format($booking->stand->price, 0, ',', '.') }}</h3>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted">Payment Status</p>
                                    <h5>
                                        <span class="badge bg-{{ $booking->status == 'paid' ? 'success' : 'warning' }}">
                                            {{ $booking->status == 'paid' ? 'Paid' : 'Pending Payment' }}
                                        </span>
                                    </h5>
                                </div>
                            </div>
                            
                            @if($booking->status != 'paid')
                                <div class="alert alert-warning">
                                    <h5><i class="fa fa-exclamation-triangle me-2"></i> Payment Required</h5>
                                    <p class="mb-0">Please complete your payment to confirm your stand reservation. Your reservation will be held for 24 hours.</p>
                                </div>
                                  <div class="card bg-light mb-3">
                                    <div class="card-body">
                                        <h5 class="mb-3">Complete Your Payment</h5>
                                        <p class="mb-2">Please click the "Pay Now" button below to complete your payment through our secure payment gateway.</p>
                                        <p class="mb-0">Your stand will be confirmed immediately after successful payment.</p>
                                    </div>
                                </div>
                                
                                @if(session('error'))
                                    <div class="alert alert-danger mb-3">
                                        {{ session('error') }}
                                    </div>
                                @endif

                                @if(session('success'))
                                    <div class="alert alert-success mb-3">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                
                                <form action="{{ route('stands.payment', $booking->booking_number) }}" method="POST" class="mt-3">
                                    @csrf
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg">Pay Now</button>
                                    </div>
                                </form>
                            @else
                                <div class="alert alert-success">
                                    <div class="d-flex">
                                        <div class="me-3">
                                            <i class="fa fa-check-circle fa-2x"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1">Payment Completed</h5>
                                            <p class="mb-0">Thank you! Your payment has been received and your stand is confirmed.</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="{{ route('events.show', $booking->stand->event->slug) }}" class="btn btn-outline-primary">
                            <i class="fa fa-arrow-left me-2"></i> Return to Event
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
