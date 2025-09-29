@extends('layouts.app')

@section('title', 'Stand Booking Details - ' . $booking->booking_number)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-{{ $booking->isPaymentConfirmed() ? 'success' : 'primary' }} text-white">
                    <h4 class="mb-0">
                        <i class="fa fa-{{ $booking->isPaymentConfirmed() ? 'check-circle' : 'info-circle' }} me-2"></i> 
                        Stand Booking {{ $booking->isPaymentConfirmed() ? 'Confirmed' : 'Details' }}
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger mb-4">
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            @if($booking->isPaymentConfirmed())
                                <i class="fa fa-check-circle fa-4x text-success"></i>
                            @else
                                <i class="fa fa-clipboard-list fa-4x text-primary"></i>
                            @endif
                        </div>
                        <h3>{{ $booking->stand->event->title }}</h3>
                        <p class="lead">Stand: {{ $booking->stand->name }}</p>
                    </div>
                    
                    @if(!$booking->isPaymentConfirmed())
                        <div class="alert alert-info mb-4">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fa fa-info-circle fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">Payment Required</h5>
                                    <p class="mb-0">Please complete your payment to confirm your stand reservation.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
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
                                        <span class="badge bg-{{ $booking->isPaymentConfirmed() ? 'success' : 'warning' }}">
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

                            @if($booking->description)
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <p class="mb-1 text-muted">Description</p>
                                    <p>{{ $booking->description }}</p>
                                </div>
                            </div>
                            @endif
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
                                        <span class="badge bg-{{ $booking->isPaymentConfirmed() ? 'success' : 'warning' }}">
                                            {{ $booking->isPaymentConfirmed() ? 'Paid' : 'Pending Payment' }}
                                        </span>
                                    </h5>
                                </div>
                            </div>
                            
                            @if(!$booking->isPaymentConfirmed())
                                <div class="alert alert-warning">
                                    <h5><i class="fa fa-exclamation-triangle me-2"></i> Payment Required</h5>
                                    <p class="mb-0">Please complete your payment to confirm your stand reservation.</p>
                                </div>
                                
                                <div class="text-center mt-4">
                                    <a href="{{ route('stands.booking-confirmation', $booking->booking_number) }}" class="btn btn-primary btn-lg">
                                        <i class="fa fa-credit-card me-2"></i> Make Payment
                                    </a>
                                </div>                            @else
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
                                
                                <div class="text-center mt-4">
                                    <button id="print-invoice" class="btn btn-secondary">
                                        <i class="fa fa-print me-2"></i> Print Invoice
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                      @if($booking->isPaymentConfirmed())
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Booking QR Code</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="mb-3">
                                {!! $booking->qr_code !!}
                            </div>
                            <p class="mb-0 text-muted">Please show this QR code when checking in at the event.</p>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Stand Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Stand Type</p>
                                    <h5>{{ $booking->stand->name }}</h5>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Size</p>
                                    <h5>{{ $booking->stand->size ?? 'N/A' }}</h5>
                                </div>
                            </div>
                            
                            @if($booking->stand->description)
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <p class="mb-1 text-muted">Description</p>
                                    <p>{{ $booking->stand->description }}</p>
                                </div>
                            </div>
                            @endif
                            
                            <div class="alert alert-info mt-3">
                                <h5><i class="fa fa-info-circle me-2"></i> Stand Setup Information</h5>
                                <p>Please arrive at least 2 hours before the event starts for stand setup. Bring your booking confirmation and ID for check-in.</p>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="text-center mt-4">
                        <a href="{{ route('events.show', $booking->stand->event->slug) }}" class="btn btn-outline-primary">
                            <i class="fa fa-arrow-left me-2"></i> Return to Event
                        </a>
                    </div>                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>    document.getElementById('print-invoice').addEventListener('click', function() {
        // Create a printable version of the invoice that fits on a single page
        const printContent = document.createElement('div');
        printContent.innerHTML = `
            <div style="max-width: 800px; margin: 0 auto; padding: 15px; font-family: Arial, sans-serif; font-size: 12px;">
                <div style="text-align: center; margin-bottom: 15px;">
                    <h2 style="margin: 0 0 5px 0; font-size: 18px;">STAND BOOKING INVOICE</h2>
                    <p style="color: #666; margin: 0;">{{ $booking->stand->event->title }}</p>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <div>
                        <p style="margin: 3px 0;"><strong>Booking:</strong> {{ $booking->booking_number }}</p>
                        <p style="margin: 3px 0;"><strong>Date:</strong> {{ $booking->created_at->format('d M Y') }}</p>
                    </div>
                    <div style="text-align: right;">
                        <p style="margin: 3px 0;"><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
                        <p style="margin: 3px 0;"><strong>Payment:</strong> {{ ucfirst($booking->payment_status) }}</p>
                    </div>
                </div>

                <div style="display: flex; margin-bottom: 15px;">
                    <div style="width: 60%; padding-right: 15px;">
                        <h3 style="border-bottom: 1px solid #ccc; padding-bottom: 5px; font-size: 14px; margin: 0 0 5px 0;">Business Information</h3>
                        <p style="margin: 3px 0;"><strong>Business:</strong> {{ $booking->business_name }}</p>
                        <p style="margin: 3px 0;"><strong>Contact:</strong> {{ $booking->contact_name }}</p>
                        <p style="margin: 3px 0;"><strong>Email:</strong> {{ $booking->email }}</p>
                        <p style="margin: 3px 0;"><strong>Phone:</strong> {{ $booking->phone }}</p>
                        
                        <h3 style="border-bottom: 1px solid #ccc; padding-bottom: 5px; font-size: 14px; margin: 15px 0 5px 0;">Stand Details</h3>
                        <p style="margin: 3px 0;"><strong>Stand:</strong> {{ $booking->stand->name }}</p>
                        <p style="margin: 3px 0;"><strong>Event:</strong> {{ $booking->stand->event->title }}</p>
                        <p style="margin: 3px 0;"><strong>Date:</strong> {{ $booking->stand->event->start_date->format('d M Y') }}</p>
                    </div>
                    
                    <div style="width: 40%; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                        <img src="{{ $booking->qr_code_url }}" style="width: 120px; height: 120px;">
                        <p style="font-size: 10px; margin: 5px 0 0 0;">Please present this QR code at check-in</p>
                    </div>
                </div>

                <div>
                    <h3 style="border-bottom: 1px solid #ccc; padding-bottom: 5px; font-size: 14px; margin: 0 0 5px 0;">Payment Details</h3>
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 5px 0;"><strong>Description</strong></td>
                            <td style="text-align: right; padding: 5px 0;"><strong>Amount</strong></td>
                        </tr>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 5px 0;">{{ $booking->stand->name }} Stand Rental</td>
                            <td style="text-align: right; padding: 5px 0;">Rp {{ number_format($booking->stand->price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 0;"><strong>Total Amount</strong></td>
                            <td style="text-align: right; padding: 5px 0;"><strong>Rp {{ number_format($booking->amount_paid, 0, ',', '.') }}</strong></td>
                        </tr>
                    </table>
                </div>

                <div style="text-align: center; margin-top: 15px; border-top: 1px dashed #ccc; padding-top: 10px;">
                    <p style="margin: 0;">Thank you for your booking!</p>
                    <p style="font-size: 10px; color: #666; margin-top: 5px;">For inquiries, please contact support@eventdesa.com</p>
                </div>
            </div>
        `;        // Open a new window for printing
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Stand Booking Invoice - {{ $booking->booking_number }}</title>
                    <style>
                        @page {
                            size: A4;
                            margin: 10mm;
                        }
                        body {
                            margin: 0;
                            padding: 0;
                            font-family: Arial, sans-serif;
                        }
                        .invoice-container {
                            width: 100%;
                            max-width: 210mm;
                            min-height: 297mm;
                            position: relative;
                            margin: 0 auto;
                            page-break-after: always;
                        }
                        /* Ensure nothing breaks across pages */
                        .no-break {
                            page-break-inside: avoid;
                        }
                        /* Hide all browser UI elements when printing */
                        @media print {
                            @page {
                                size: A4 portrait;
                                margin: 10mm;
                            }
                            body {
                                -webkit-print-color-adjust: exact !important;
                                print-color-adjust: exact !important;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class="invoice-container">
                        <div class="no-break">
                            ${printContent.innerHTML}
                        </div>
                    </div>
                    <script>
                        window.onload = function() {
                            window.print();
                            setTimeout(function() { window.close(); }, 500);
                        };
                    <\/script>
                </body>
            </html>
        `);
        
        printWindow.document.close();
    });
</script>
@endpush

@endsection
