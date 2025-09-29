@extends('layouts.app')

@section('title', 'Payment Processing')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Payment Details</h4>
                    </div>
                    <div class="card-body">                        <h5>{{ $event->title }}</h5>
                        <p class="text-muted">
                            Registration Number: <strong>{{ $registration->registration_number }}</strong>
                        </p>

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

                        <hr>
                        
                        <div class="alert alert-info">
                            <h5><i class="bi bi-info-circle"></i> Payment Instructions</h5>
                            <p>Please complete your payment through Midtrans to confirm your registration for this event.</p>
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
                        </div>

                        <div class="text-center mt-4">
                            <button id="pay-button" class="btn btn-primary btn-lg">Pay Now with Midtrans</button>
                        </div>

                        <div class="alert alert-warning mt-3">
                            <small>
                                <strong>Important:</strong> Your registration is not confirmed until payment is complete.
                                Reference number: <strong>{{ $registration->registration_number }}</strong>
                            </small>
                        </div>

                        <div class="mt-3 text-center">
                            <p class="mb-0">
                                <small class="text-muted">
                                    For any payment issues, please contact us at support@eventdesa.com
                                </small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey ?? config('services.midtrans.client_key') }}"></script>
<script>
    // Define snap token from PHP variable
    var snapToken = "{{ $snapToken ?? '' }}";
    
    // Debug information
    console.log('Snap Token:', snapToken);
    console.log('Client Key:', "{{ $clientKey ?? config('services.midtrans.client_key') }}");
    console.log('Registration Amount:', "{{ $registration->amount_paid ?? 'Not set' }}");
    console.log('Ticket Price:', "{{ $ticket->price ?? 'Not set' }}");
    
    document.getElementById('pay-button').onclick = function() {
        // Trigger snap popup
        if (!snapToken || snapToken === '') {
            alert('Payment token not available. Please refresh and try again. Check console for details.');
            console.error('Snap token is empty or undefined');
            return;
        }
          console.log('Processing payment with token:', snapToken);
          snap.pay(snapToken, {
            onSuccess: function(result) {
                /* You may add your own implementation here */
                alert('Payment successful! Redirecting to your registration details...');
                console.log('Payment success result:', result);
                
                // Update the payment status via AJAX
                const formData = new FormData();
                formData.append('_token', "{{ csrf_token() }}");
                formData.append('type', 'registration');
                formData.append('id', "{{ $registration->registration_number }}");
                formData.append('transaction_id', result.transaction_id || '');
                formData.append('payment_type', result.payment_type || '');
                formData.append('status_code', result.status_code || '');
                
                console.log('Sending payment update to server...');
                
                fetch("{{ route('payment.success') }}", {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    console.log('Response received:', response);
                    return response.json();
                })
                .then(data => {
                    console.log('Payment status updated:', data);
                    // Force refresh instead of just adding query parameter
                    setTimeout(() => {
                        window.location.href = "{{ route('registration.show', $registration->registration_number) }}?update=success"; 
                    }, 1000);
                })
                .catch(error => {
                    console.error('Error updating payment status:', error);
                    alert('Payment successful but had trouble updating status. Redirecting now...');
                    // Try a direct update approach as fallback
                    window.location.href = "{{ route('registration.show', $registration->registration_number) }}?payment=success&manual_update=needed"; 
                });
            },
            onPending: function(result) {
                /* You may add your own implementation here */
                alert('Payment pending, please complete your payment');
                console.log(result);
                window.location.href = "{{ route('registration.show', $registration->registration_number) }}?status=pending";
            },
            onError: function(result) {
                /* You may add your own implementation here */
                alert('Payment failed!');
                console.log(result);
                window.location.href = "{{ route('registration.show', $registration->registration_number) }}?status=error";
            },
            onClose: function() {
                /* You may add your own implementation here */
                alert('You closed the popup without finishing the payment');
            }
        });
    };
</script>
@endpush