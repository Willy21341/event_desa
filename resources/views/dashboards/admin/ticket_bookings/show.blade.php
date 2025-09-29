@extends('layouts.admin')

@section('title', 'Ticket Booking Details')

@section('styles')
<style>
    .booking-header {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: #fff;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
    }

    .status-badge {
        font-size: 0.9rem;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 20px;
    }

    .info-card {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 20px;
    }

    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
    }

    .card-header {
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        padding: 1.2rem 0.7rem;
        position: relative;
        overflow: hidden;
        min-height: 60px;
        display: flex;
        align-items: center;
    }

    .card-header h5.card-title {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        width: 100%;
    }

    .card-header .d-flex {
        width: 100%;
    }

    .card-header i.bi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        min-height: 24px;
    }

    .card-header:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 20px;
        right: 20px;
        height: 2px;
        background: linear-gradient(to right, #4e73df, transparent);
    }

    .qr-container {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        border: 1px dashed #dee2e6;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: all 0.3s ease;
        margin-top: 15px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .qr-container:hover {
        background: #ffffff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border: 1px dashed #4e73df;
    }

    .action-buttons .btn {
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
    }

    .action-buttons .btn i {
        margin-right: 5px;
    }

    .table-details td {
        padding: 12px 8px;
        vertical-align: middle;
    }

    .checked-in-badge {
        display: inline-flex;
        align-items: center;
        background-color: #d1e7dd;
        color: #0f5132;
        padding: 8px 15px;
        border-radius: 6px;
        font-weight: 500;
    }

    .checked-in-badge i {
        margin-right: 8px;
    }

    .event-title {
        color: #4e73df;
        font-weight: 600;
    }

    .ticket-name {
        background-color: rgba(78, 115, 223, 0.1);
        color: #4e73df;
        padding: 5px 10px;
        border-radius: 4px;
        font-weight: 500;
        display: inline-block;
    }
</style>
@endsection

@section('content')
<div class="page-heading">
    <div class="booking-header">
        <div class="row align-items-center">
            <div class="col-12 col-md-8">
                <div class="d-flex align-items-center">
                    <i class="bi bi-ticket-perforated-fill fs-2 me-3"></i>
                    <div>
                        <h3 class="mb-0">Ticket Booking Details</h3>
                        <p class="text-light mb-0 opacity-75">Booking #{{ $registration->registration_number }}</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 mt-3 mt-md-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-white">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.ticket-bookings.index') }}" class="text-white">Ticket Bookings</a></li>
                        <li class="breadcrumb-item text-white opacity-75 active" aria-current="page">Details</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row mb-4">
            <div class="col-12 d-flex flex-wrap justify-content-end action-buttons">
                <a href="{{ route('admin.ticket-bookings.edit', ['ticket_booking' => $registration->id]) }}" class="btn btn-primary m-1">
                    <i class="bi bi-pencil-square"></i> Edit Booking
                </a>
                <button type="button" class="btn btn-outline-primary m-1" onclick="printQrCode()">
                    <i class="bi bi-printer"></i> Print QR Code
                </button>
                <a href="{{ route('admin.ticket-bookings.index') }}" class="btn btn-outline-secondary m-1">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 order-md-2">
                <div class="info-card">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 w-100">
                            <div class="d-flex align-items-center ps-3">
                                <i class="bi bi-info-circle text-primary me-3 fs-5"></i>
                                <span>Booking Status</span>
                            </div>
                        </h5>
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="mb-4">
                            <span class="status-badge bg-{{ $registration->status == 'confirmed' ? 'success' : ($registration->status == 'cancelled' ? 'danger' : 'warning') }}">
                                {{ ucfirst($registration->status) }}
                            </span>
                        </div>
                        <div class="mb-4">
                            <p class="text-muted mb-1">Reference Number</p>
                            <h4 class="mb-0">{{ $registration->registration_number }}</h4>
                        </div>
                        <div class="qr-container" id="qrCodeContainer">
                            <div class="qr-image-wrapper">
                                {!! $registration->qr_code !!}
                            </div>
                            <p class="mb-0 text-center">
                                <i class="bi bi-qr-code-scan text-info mb-2"></i>
                                <span class="d-block text-primary fw-bold">Scan for check-in</span>
                                <span class="text-muted small">Use the official event scanner app</span>
                            </p>
                        </div>

                        @if(!$registration->is_checked_in)
                        <div class="mt-4">
                            <form
                                action="{{ route('admin.ticket-bookings.check-in', ['ticket_booking' => $registration->id]) }}"
                                method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle-fill me-2"></i> Check In Attendee
                                </button>
                            </form>
                        </div>
                        @else
                        <div class="mt-4">
                            <div class="checked-in-badge w-100 justify-content-center">
                                <i class="bi bi-check-circle-fill"></i> Checked in at
                                {{ $registration->checked_in_at->format('d M Y, H:i') }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="info-card">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 w-100">
                            <div class="d-flex align-items-center ps-3">
                                <i class="bi bi-credit-card text-primary me-3 fs-5"></i>
                                <span>Payment Details</span>
                            </div>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="payment-status-container {{ $registration->amount_paid >= ($registration->ticket ? $registration->ticket->price : 0) ? 'paid' : 'pending' }}">
                                <span class="status-badge bg-{{ $registration->amount_paid >= ($registration->ticket ? $registration->ticket->price : 0) ? 'success' : 'warning' }}">
                                    {{ $registration->amount_paid >= ($registration->ticket ? $registration->ticket->price : 0) ? 'Paid' : 'Unpaid' }}
                                </span>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-borderless table-details">
                                <tr>
                                    <td class="text-muted"><i class="bi bi-tag me-2"></i> Ticket Price:</td>
                                    <td class="text-end fw-bold">{{ $registration->ticket ? 'Rp ' . number_format($registration->ticket->price, 0, ',', '.') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-cash-coin me-2"></i> Amount Paid:</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($registration->amount_paid, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-wallet me-2"></i> Payment Method:</td>
                                    <td class="text-end">{{ $registration->payment_method ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-calendar-check me-2"></i> Paid At:</td>
                                    <td class="text-end">{{ $registration->paid_at ? $registration->paid_at->format('d M Y, H:i') : 'Not paid yet' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8 order-md-1">
                <div class="info-card">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 w-100">
                            <div class="d-flex align-items-center ps-3">
                                <i class="bi bi-person text-primary me-3 fs-5"></i>
                                <span>Customer Details</span>
                            </div>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">{{ $registration->full_name }}</h4>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-envelope text-primary fs-5 me-3"></i>
                                    <div>
                                        <span class="text-muted d-block">Email</span>
                                        <span class="fw-bold">{{ $registration->email }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-telephone text-primary fs-5 me-3"></i>
                                    <div>
                                        <span class="text-muted d-block">Phone</span>
                                        <span class="fw-bold">{{ $registration->phone }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-calendar-plus text-muted me-2"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="text-muted d-block">Booked At</span>
                                        <span class="fw-bold">{{ $registration->created_at->format('d M Y, H:i') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-calendar-check text-muted me-2"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="text-muted d-block">Last Updated</span>
                                        <span class="fw-bold">{{ $registration->updated_at->format('d M Y, H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="info-card">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 w-100">
                            <div class="d-flex align-items-center ps-3">
                                <i class="bi bi-calendar-event text-primary me-3 fs-5"></i>
                                <span>Event & Ticket Information</span>
                            </div>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @if($registration->event)
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-calendar2-week text-primary fs-4 me-3"></i>
                                <div>
                                    <span class="text-muted d-block">Event</span>
                                    <a href="{{ route('admin.events.show', $registration->event->id) }}" class="event-title fs-5">
                                        {{ $registration->event->title }}
                                    </a>
                                </div>
                            </div>

                            <div class="p-3 bg-light rounded">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-geo-alt me-2 text-muted"></i>
                                    <span>{{ $registration->event->location ?? 'Location not specified' }}</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-clock me-2 text-muted"></i>
                                    <span>{{ $registration->event->start_date ? $registration->event->start_date->format('d M Y, H:i') : 'Date not specified' }}</span>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="alert alert-light">
                            <i class="bi bi-info-circle me-2"></i> Event information not available
                        </div>
                        @endif

                        @if($registration->ticket)
                        <hr class="my-4">
                        <div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-ticket-perforated text-primary fs-4 me-3"></i>
                                <div>
                                    <span class="text-muted d-block">Ticket Type</span>
                                    <a href="{{ route('admin.tickets.show', $registration->ticket->id) }}" class="ticket-name">
                                        {{ $registration->ticket->name }}
                                    </a>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-tag me-2 text-muted"></i>
                                        <div>
                                            <span class="small text-muted d-block">Price</span>
                                            <span class="fw-bold">Rp {{ number_format($registration->ticket->price, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-person-badge me-2 text-muted"></i>
                                        <div>
                                            <span class="small text-muted d-block">Ticket ID</span>
                                            <span class="fw-bold">{{ $registration->ticket->id }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="alert alert-light">
                            <i class="bi bi-info-circle me-2"></i> Ticket information not available
                        </div>
                        @endif
                    </div>
                </div>

                @if($registration->additional_info)
                <div class="info-card">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 w-100">
                            <div class="d-flex align-items-center ps-3">
                                <i class="bi bi-info-square text-primary me-3 fs-5"></i>
                                <span>Additional Information</span>
                            </div>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                        $additionalInfo = is_array($registration->additional_info)
                        ? $registration->additional_info
                        : (is_string($registration->additional_info)
                        ? json_decode($registration->additional_info, true)
                        : []);
                        @endphp

                        @if(is_array($additionalInfo) && count($additionalInfo) > 0)
                        <div class="table-responsive">
                            <table class="table table-borderless table-details">
                                @foreach($additionalInfo as $key => $value)
                                <tr>
                                    <td width="30%" class="text-muted">
                                        <i class="bi bi-dot me-2"></i>
                                        <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong>
                                    </td>
                                    <td class="fw-bold">
                                        @if(is_array($value))
                                        <span class="badge bg-light text-dark p-2">{{ implode('</span> <span class="badge bg-light text-dark p-2">', $value) }}</span>
                                        @elseif(filter_var($value, FILTER_VALIDATE_URL))
                                        <a href="{{ $value }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-paperclip me-1"></i> View Attachment
                                        </a>
                                        @else
                                        {{ $value }}
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                        @else
                        <div class="alert alert-light mb-0">
                            <i class="bi bi-info-circle me-2"></i> No additional information available.
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    function printQrCode() {
        const printContents = document.getElementById('qrCodeContainer').innerHTML;
        const originalContents = document.body.innerHTML;

        document.body.innerHTML = `
                <div style="text-align:center; margin:20px; font-family: Arial, sans-serif;">
                    <div style="max-width: 500px; margin: 0 auto; padding: 20px; border: 2px solid #435ebe; border-radius: 10px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);">
                        <div style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: white; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                            <h2 style="margin: 0; font-weight: 600;">Ticket Booking QR Code</h2>
                        </div>
                        
                        <div style="margin-bottom: 25px; border: 1px solid #eee; border-radius: 8px; padding: 15px; background: #f8fbff;">
                            <div style="font-size: 16px; margin-bottom: 8px;"><strong style="color: #435ebe;">Reference:</strong> {{ $registration->registration_number }}</div>
                            <div style="font-size: 16px; margin-bottom: 8px;"><strong style="color: #435ebe;">Name:</strong> {{ $registration->full_name }}</div>
                            <div style="font-size: 16px; margin-bottom: 8px;"><strong style="color: #435ebe;">Event:</strong> {{ $registration->event ? $registration->event->title : 'No Event' }}</div>
                            <div style="font-size: 16px; margin-bottom: 8px;"><strong style="color: #435ebe;">Ticket:</strong> {{ $registration->ticket ? $registration->ticket->name : 'No Ticket' }}</div>
                        </div>
                        
                        <div style="margin: 25px auto; padding: 20px; border: 2px dashed #435ebe; display: inline-block; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);">
                            ${printContents}
                            <div style="margin-top: 15px; font-weight: 600; color: #435ebe;">SCAN FOR CHECK-IN</div>
                        </div>
                        
                        <p style="color: #666; font-style: italic;">This QR code is required for event admission</p>
                        
                        <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee; font-size: 12px; color: #666;">
                            <p>Generated on: ${new Date().toLocaleString()}</p>
                        </div>
                    </div>
                </div>
            `;

        window.print();
        document.body.innerHTML = originalContents;
    }
</script>
@endsection