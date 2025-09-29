@extends('layouts.app')

@section('title', 'Pembayaran Pendaftaran - ' . $event->title)

@section('styles')
<style>
    .payment-card {
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .event-info {
        background-color: #f9f9f9;
        border-radius: 10px;
        padding: 15px;
    }

    .payment-detail {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .payment-method-title {
        font-weight: 600;
        margin-bottom: 15px;
        color: #333;
    }

    .payment-amount {
        font-size: 1.8rem;
        font-weight: 700;
        color: #4e73df;
        margin-bottom: 20px;
    }

    /* Tambahkan animasi loading */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }

    .btn-loading:after {
        content: '';
        position: absolute;
        width: 1rem;
        height: 1rem;
        border: 2px solid #fff;
        border-radius: 50%;
        border-top-color: transparent;
        left: calc(50% - 0.5rem);
        top: calc(50% - 0.5rem);
        animation: spinner 0.6s linear infinite;
    }

    @keyframes spinner {
        to {
            transform: rotate(360deg);
        }
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Page Title -->
            <div class="mb-4 text-center">
                <h2 class="mb-2">Pembayaran Pendaftaran</h2>
                <h4 class="text-primary">{{ $event->title }}</h4>
            </div>

            <!-- Error Messages -->
            @if (session('error'))
            <div class="alert alert-danger mb-4">
                {{ session('error') }}
            </div>
            @endif

            @if (session('info'))
            <div class="alert alert-info mb-4">
                {{ session('info') }}
            </div>
            @endif

            <!-- Payment Information Card -->
            <div class="card payment-card">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">Informasi Pembayaran</h4>
                </div>
                <div class="card-body p-4">
                    <!-- Transaction Details -->
                    <div class="payment-detail mb-4">
                        <div class="row mb-2">
                            <div class="col-6">
                                <span class="text-muted">Nomor Pendaftaran:</span>
                            </div>
                            <div class="col-6 text-end">
                                <strong>{{ $formResponse->registration_number }}</strong>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">
                                <span class="text-muted">Form:</span>
                            </div>
                            <div class="col-6 text-end">
                                <strong>{{ $formTemplate->name }}</strong>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">
                                <span class="text-muted">Tanggal:</span>
                            </div>
                            <div class="col-6 text-end">
                                <strong>{{ now()->format('d M Y, H:i') }}</strong>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <span class="text-muted">Total Pembayaran:</span>
                            </div>
                            <div class="col-6 text-end">
                                <strong class="text-primary">Rp {{ number_format($formResponse->amount_paid, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Instructions -->
                    <div class="text-center mb-4">
                        <div class="payment-amount">
                            Rp {{ number_format($formResponse->amount_paid, 0, ',', '.') }}
                        </div>
                        <p class="mb-4">Silakan pilih metode pembayaran dengan mengklik tombol di bawah ini.</p>

                        <!-- Pay Button Container -->
                        <div id="payButtonContainer" class="d-grid gap-2">
                            @if(!empty($snapToken ?? ''))
                            <button id="pay-button" class="btn btn-primary btn-lg">
                                <i class="fa fa-credit-card me-2"></i> Bayar Sekarang
                            </button>
                            @else
                            <div class="alert alert-danger">
                                <strong>Token pembayaran tidak tersedia.</strong><br>
                                Silakan muat ulang halaman atau hubungi administrator.
                            </div>
                            <button id="reload-page" class="btn btn-secondary">
                                <i class="fa fa-refresh me-2"></i> Muat Ulang Halaman
                            </button>
                            @endif
                            <div class="payment-status mt-2" style="display: none;"></div>
                        </div>
                    </div>

                    <!-- Back Button -->
                    <div class="text-center mt-4">
                        <a href="{{ route('events.show', $event->slug) }}" class="btn btn-light">
                            <i class="fa fa-arrow-left me-2"></i> Kembali ke Detail Event
                        </a>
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
</div>
@endsection

@push('scripts')
<!-- Load Midtrans Snap.js -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey ?? config('services.midtrans.client_key') }}"></script>

<script>
    $(document).ready(function() {
        console.log('Payment page ready');
        console.log('Snap Token:', "{{ $snapToken ?? 'Not set' }}");
        console.log('Client Key:', "{{ $clientKey ?? config('services.midtrans.client_key') }}");

        // Cek keberadaan token pembayaran
        var snapToken = "{{ $snapToken ?? '' }}";

        if (!snapToken) {
            console.error('Payment token is missing');
            $('.payment-status').show().html('<div class="alert alert-danger">Error: Token pembayaran tidak tersedia. Silakan muat ulang halaman atau hubungi administrator.</div>');
            $('#pay-button').prop('disabled', true);
        }

        // Add reload handler
        $('#reload-page').click(function() {
            location.reload();
        });

        // Add click event to pay button
        $('#pay-button').click(function(e) {
            e.preventDefault();

            if (!snapToken) {
                alert('Token pembayaran tidak tersedia. Silakan muat ulang halaman atau hubungi administrator.');
                return;
            }

            // Show loading state
            $(this).prop('disabled', true).addClass('btn-loading');

            // Open Snap payment popup
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    console.log('Payment success:', result);
                    alert('Payment successful! Redirecting to your registration invoice...');
                    console.log(result);

                    // Update the payment status via AJAX
                    fetch("{{ route('payment.success') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                type: 'form',
                                id: "{{ $formResponse->registration_number }}",
                                transaction_id: result.transaction_id,
                                payment_type: result.payment_type,
                                status_code: result.status_code,
                                ensure_invoice: true // Signal to ensure invoice is sent
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            console.log('Payment status updated:', data);

                            if (data.redirect) {
                                // Display a more detailed message
                                alert('Payment processed successfully! An invoice will be sent to your email shortly.');
                                window.location.href = data.redirect;
                            } else {
                                // Fallback URL with manual update parameter - redirects to invoice page
                                alert('Payment processed successfully! You will be redirected to view your registration details.');
                                window.location.href = "{{ route('form-response.show', $formResponse->registration_number) }}?payment=success&manual_update=needed";
                            }
                        })
                        .catch(error => {
                            console.error('Error updating payment status:', error);
                            // Fallback URL with manual update parameter
                            alert('Payment was successful but we encountered an issue updating your record. You will be redirected to view your registration details.');
                            window.location.href = "{{ route('form-response.show', $formResponse->registration_number) }}?payment=success&manual_update=needed";
                        });
                },
                onPending: function(result) {
                    /* You may add your own implementation here */
                    alert('Payment is pending. You need to complete the payment to access your registration details.');
                    console.log(result);
                    // Redirect back to the payment page
                    // Use a GET request to show the payment page again
                    window.location.href = "{{ route('form-response.process-payment.get', $formResponse->registration_number) }}?status=pending";
                },
                onError: function(result) {
                    /* You may add your own implementation here */
                    alert('Payment failed! Please try again or contact support.');
                    console.log(result);
                    // Redirect back to the payment page - using GET method
                    window.location.href = "{{ route('form-response.process-payment.get', $formResponse->registration_number) }}?status=error";
                },
                onClose: function() {
                    /* You may add your own implementation here */
                    alert('You closed the popup without finishing the payment. You need to complete payment to confirm your registration.');
                    // Reset button state
                    $('#pay-button').prop('disabled', false);
                    $('#pay-button').html('<i class="fa fa-credit-card me-2"></i> Bayar Sekarang');
                }
            });
        });
    });
</script>
@endpush