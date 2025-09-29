@extends('layouts.app')

@section('title', 'Registration Summary')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Registration Summary</h4>
                </div>
                <div class="card-body">
                    <h5>{{ $event->title }}</h5>
                    <p class="text-muted">
                        Registration Number: <strong>{{ $registration->registration_number }}</strong><br>
                        Date: {{ $event->start_date->format('d M Y H:i') }} - {{ $event->end_date->format('d M Y H:i') }}
                    </p>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="mb-2">Personal Information</h6>
                            <p class="mb-1">Name: <strong>{{ $registration->full_name }}</strong></p>
                            <p class="mb-1">Email: {{ $registration->email }}</p>
                            <p>Phone: {{ $registration->phone }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-2">Ticket Information</h6>
                            <p class="mb-1">Ticket: <strong>{{ $ticket->name }}</strong></p>
                            <p>Price: Rp {{ number_format($ticket->price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Ticket: {{ $ticket->name }}</span>
                                <span>Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total Amount:</span>
                                <span>Rp {{ number_format($registration->amount_paid, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>                    <div class="text-center mt-4">                        <form action="{{ route('registration.process-payment', $registration->registration_number) }}" method="post" id="payment-form">
                            @csrf
                            <input type="hidden" name="redirect_to_payment" value="true">
                            <button type="submit" class="btn btn-primary btn-lg">Pay Now</button>
                        </form>

                        @if(session('error'))
                        <div class="alert alert-danger mt-3">
                            {{ session('error') }}
                        </div>
                        @endif
                    </div>

                    <div class="alert alert-info mt-4">
                        <p class="mb-0"><i class="bi bi-info-circle me-2"></i> Click the "Pay Now" button to proceed to the payment page.</p>
                    </div>                    <!-- Direct Payment Link (Alternative) -->
                    <div class="text-center mt-3">
                        <p><small>If the button above doesn't work, <a href="{{ route('registration.process-payment', $registration->registration_number) }}" id="direct-payment-link">click here</a> to try an alternative payment method.</small></p>
                    </div>

                    <div class="mt-4 text-center">
                        <p class="mb-0">
                            <small class="text-muted">
                                For any issues with your registration, please contact us at support@eventdesa.com
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Create a hidden form for the direct payment link
        const createHiddenForm = () => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('registration.process-payment', $registration->registration_number) }}";
            form.style.display = 'none';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = "{{ csrf_token() }}";
            form.appendChild(csrfToken);
            
            const redirectFlag = document.createElement('input');
            redirectFlag.type = 'hidden';
            redirectFlag.name = 'redirect_to_payment';
            redirectFlag.value = 'true';
            form.appendChild(redirectFlag);
            
            document.body.appendChild(form);
            return form;
        };
        
        // Handle direct payment link
        const directPaymentLink = document.getElementById('direct-payment-link');
        if (directPaymentLink) {
            directPaymentLink.addEventListener('click', function(e) {
                e.preventDefault();
                const form = createHiddenForm();
                form.submit();
            });
        }

        // Handle main form submission
        const paymentForm = document.getElementById('payment-form');
        if (paymentForm) {
            paymentForm.addEventListener('submit', function(e) {
                // Disable button to prevent double submissions
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
                }
            });
        }
    });
</script>
@endsection