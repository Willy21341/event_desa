@extends('layouts.admin')

@section('title', 'Stand Booking Details')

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

    /* Enhanced Status Badge */
    .status-badge {
        font-size: 0.95rem;
        font-weight: 700;
        padding: 12px 24px;
        border-radius: 25px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        text-transform: uppercase;
        letter-spacing: 0.8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 120px;
        text-align: center;
        color: white !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    }

    /* Specific color fixes for badges */
    .bg-success,
    .status-badge.bg-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
        color: white !important;
        border-color: rgba(255, 255, 255, 0.3) !important;
    }

    .bg-primary,
    .status-badge.bg-primary {
        background: linear-gradient(135deg, #4e73df 0%, #667eea 100%) !important;
        color: white !important;
    }

    .bg-warning,
    .status-badge.bg-warning {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%) !important;
        color: #212529 !important;
        text-shadow: none !important;
    }

    .bg-danger,
    .status-badge.bg-danger {
        background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%) !important;
        color: white !important;
    }

    /* Enhanced Card Header Icons */
    .card-header i {
        width: 24px;
        height: 24px;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: linear-gradient(135deg, #4e73df, #667eea);
        color: white;
        border-radius: 8px;
        margin-right: 12px;
        font-size: 14px;
        flex-shrink: 0;
    }

    /* Enhanced QR Container */
    .qr-container {
        background: linear-gradient(145deg, #f8f9ff 0%, #e8ecff 100%);
        padding: 25px;
        border-radius: 20px;
        border: 2px dashed rgba(78, 115, 223, 0.3);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .qr-container .bi-qr-code-scan {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        font-size: 20px;
        margin: 0 auto 10px auto;
    }

    /* Enhanced QR Text Alignment */
    .qr-container p {
        text-align: center;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .info-card {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
    }

    .card-header {
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        padding: 0.8rem 0.7rem;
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
    }

    .qr-container:hover {
        background: #ffffff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border: 1px dashed #4e73df;
    }

    .qr-image-wrapper {
        background: white;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        margin-bottom: 15px;
    }

    .action-buttons .btn {
        border-radius: 6px;
        margin-right: 5px;
        display: inline-flex;
        align-items: center;
    }

    /* Enhanced Icon Circle */
    .icon-circle {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        flex-shrink: 0;
        background: linear-gradient(135deg, #4e73df 0%, #667eea 100%);
        color: white;
        margin-right: 15px;
        box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3);
        transition: transform 0.3s ease;
        font-size: 16px;
    }

    .icon-circle i {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 100%;
        height: 100%;
        margin: 0 !important;
        background: none !important;
        border-radius: 0 !important;
    }

    .icon-circle:hover {
        transform: scale(1.1) rotate(10deg);
    }

    .bg-light-primary {
        background-color: rgba(78, 115, 223, 0.1);
    }

    .bg-light-success {
        background-color: rgba(40, 167, 69, 0.1);
    }

    .bg-light-warning {
        background-color: rgba(255, 193, 7, 0.1);
    }

    .bg-light-info {
        background-color: rgba(23, 162, 184, 0.1);
    }

    /* Enhanced Card Header */
    .card-header {
        background: linear-gradient(135deg, #f8f9ff 0%, #e3e7ff 100%);
        border-bottom: 1px solid rgba(78, 115, 223, 0.1);
        padding: 1.2rem 1.5rem;
        position: relative;
        overflow: hidden;
    }

    .card-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #4e73df, #667eea, #764ba2);
    }

    .card-header h5 {
        font-weight: 700;
        color: #2d3748;
        display: flex;
        align-items: center;
        margin: 0;
    }

    .card-header .d-flex {
        align-items: center !important;
    }

    /* Enhanced Action Buttons */
    .action-buttons .btn {
        border-radius: 12px;
        margin-right: 8px;
        margin-bottom: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0.5px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .action-buttons .btn i {
        margin-right: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .action-buttons .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .action-buttons .btn:hover::before {
        left: 100%;
    }

    .action-buttons .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .action-buttons .btn-primary {
        background: linear-gradient(135deg, #4e73df 0%, #667eea 100%);
        border: none;
        color: white;
    }

    .action-buttons .btn-outline-primary {
        border: 2px solid #4e73df;
        color: #4e73df;
        background: transparent;
    }

    .action-buttons .btn-outline-primary:hover {
        background: linear-gradient(135deg, #4e73df 0%, #667eea 100%);
        border-color: transparent;
        color: white;
    }

    .action-buttons .btn-outline-success {
        border: 2px solid #28a745;
        color: #28a745;
        background: transparent;
    }

    .action-buttons .btn-outline-success:hover {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border-color: transparent;
        color: white;
    }

    .action-buttons .btn-outline-secondary {
        border: 2px solid #6c757d;
        color: #6c757d;
        background: transparent;
    }

    .action-buttons .btn-outline-secondary:hover {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border-color: transparent;
        color: white;
    }

    .table-details td {
        padding: 12px 8px;
    }

    .stand-image-container {
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #eee;
    }

    .payment-status-container {
        display: inline-block;
        position: relative;
    }

    .payment-status-container::after {
        content: '';
        position: absolute;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        bottom: 3px;
        right: -5px;
    }

    .payment-status-container.paid::after {
        background-color: #00b74a;
        animation: pulse-green 2s infinite;
    }

    .payment-status-container.pending::after {
        background-color: #f4a100;
    }

    .payment-status-container.refunded::after {
        background-color: #fa5252;
    }

    @keyframes pulse-green {
        0% {
            box-shadow: 0 0 0 0 rgba(0, 183, 74, 0.7);
        }

        70% {
            box-shadow: 0 0 0 8px rgba(0, 183, 74, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(0, 183, 74, 0);
        }
    }

    /* Responsive Design for Mobile */
    @media (max-width: 768px) {
        .action-buttons .btn {
            margin-bottom: 10px;
            width: 100%;
            justify-content: center;
        }

        .booking-header {
            padding: 20px;
            text-align: center;
        }

        .qr-container {
            padding: 20px 15px;
        }

        .card-header .d-flex {
            justify-content: center;
        }
    }

    /* Enhanced Text Alignment */
    .text-center {
        text-align: center !important;
    }

    .d-flex.justify-content-center {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
    }

    /* Fix for Bootstrap Icons */
    .bi::before,
    [class^="bi-"]::before,
    [class*=" bi-"]::before {
        display: inline-block;
        text-align: center;
        vertical-align: middle;
        line-height: 1;
    }
</style>
@endsection

@section('content')
<div class="page-heading">
    <div class="booking-header">
        <div class="row align-items-center">
            <div class="col-12 col-md-8">
                <div class="d-flex align-items-center">
                    <i class="bi-shop-window fs-2 me-3"></i>
                    <div>
                        <h3 class="mb-0">Stand Booking Details</h3>
                        <p class="text-light mb-0 opacity-75">Booking #{{ $standBooking->booking_number }}</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 mt-3 mt-md-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-white">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.stand-bookings.index') }}" class="text-white">Stand Bookings</a></li>
                        <li class="breadcrumb-item text-white opacity-75 active" aria-current="page">Details</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="row mb-4 action-buttons">
            <div class="col-12 d-flex justify-content-end">
                <a href="{{ route('admin.stand-bookings.edit', $standBooking->id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil-square"></i> Edit Booking
                </a>
                <button type="button" class="btn btn-outline-primary" onclick="printQrCode()">
                    <i class="bi bi-printer"></i> Print QR Code
                </button>
                <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#statusModal">
                    <i class="bi bi-check-circle"></i> Change Status
                </button>
                <a href="{{ route('admin.stand-bookings.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 order-md-2">
                <!-- Status Card -->
                <div class="info-card mb-4">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0">
                            <div class="d-flex align-items-center ps-3">
                                <i class="bi bi-info-circle"></i>
                                <span>Booking Status</span>
                            </div>
                        </h5>
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="mb-4">
                            <span class="status-badge bg-{{ $standBooking->status_color }}">
                                {{ ucfirst($standBooking->status) }}
                            </span>
                        </div>
                        <div class="mb-4">
                            <p class="text-muted mb-1">Reference Number</p>
                            <h4 class="mb-0">{{ $standBooking->booking_number }}</h4>
                        </div>
                        <div class="qr-container mb-3" id="qrCodeContainer">
                            <div class="qr-image-wrapper">
                                <img src="{{ $standBooking->qr_code_url }}" alt="QR Code" class="img-fluid"
                                    style="max-width: 180px;">
                            </div>
                            <div class="text-center">
                                <div class="d-flex justify-content-center mb-2">
                                    <i class="bi bi-qr-code-scan text-info"></i>
                                </div>
                                <span class="d-block text-primary fw-bold">Scan for check-in</span>
                                <span class="text-muted small">Use the official event scanner app</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Card -->
                <div class="info-card">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0">
                            <div class="d-flex align-items-center ps-3">
                                <i class="bi bi-credit-card"></i>
                                <span>Payment Details</span>
                            </div>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="payment-status-container {{ strtolower($standBooking->payment_status) }}">
                                <span class="status-badge bg-{{ $standBooking->payment_status_color }}">
                                    {{ ucfirst($standBooking->payment_status) }}
                                </span>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-borderless table-details">
                                <tr>
                                    <td class="text-muted"><i class="bi bi-tag me-2"></i> Stand Price:</td>
                                    <td class="text-end fw-bold">{{ $standBooking->stand->price_formatted }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-wallet me-2"></i> Payment Method:</td>
                                    <td class="text-end">{{ $standBooking->payment_method ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-calendar-check me-2"></i> Paid At:</td>
                                    <td class="text-end">{{ $standBooking->paid_at ? $standBooking->paid_at->format('d M Y, H:i') : 'Not paid yet' }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8 order-md-1">
                <div class="info-card mb-4">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0">
                            <div class="d-flex align-items-center ps-3">
                                <i class="bi bi-building"></i>
                                <span>Company Information</span>
                            </div>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">{!! $standBooking->business_name !!}</h4>
                                <p class="text-muted mb-4">{{ $standBooking->description ?? 'No description provided' }}</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person text-primary fs-5 me-3"></i>
                                    <div>
                                        <span class="text-muted d-block">Contact Person</span>
                                        <span class="fw-bold">{{ $standBooking->contact_name }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-telephone text-primary fs-5 me-3"></i>
                                    <div>
                                        <span class="text-muted d-block">Phone</span>
                                        <span class="fw-bold">{{ $standBooking->phone }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-envelope text-primary fs-5 me-3"></i>
                                    <div>
                                        <span class="text-muted d-block">Email</span>
                                        <span class="fw-bold">{{ $standBooking->email }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-briefcase text-primary fs-5 me-3"></i>
                                    <div>
                                        <span class="text-muted d-block">Business Type</span>
                                        <span class="fw-bold">{{ $standBooking->business_type ?? 'Not specified' }}</span>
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
                                        <span class="fw-bold">{{ $standBooking->created_at->format('d M Y, H:i') }}</span>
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
                                        <span class="fw-bold">{{ $standBooking->updated_at->format('d M Y, H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($standBooking->notes)
                        <div class="alert alert-light mt-3 mb-0">
                            <h6 class="fw-bold"><i class="bi bi-sticky me-2"></i> Notes:</h6>
                            <p class="mb-0">{{ $standBooking->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="info-card mb-4">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0">
                            <div class="d-flex align-items-center ps-3">
                                <i class="bi bi-shop-window"></i>
                                <span>Stand Information</span>
                            </div>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-4 mb-4 mb-md-0">
                                <div class="stand-image-container">
                                    @if($standBooking->stand->image)
                                    <img src="{{ asset('storage/' . $standBooking->stand->image) }}"
                                        alt="{{ $standBooking->stand->name }}" class="img-fluid rounded w-100">
                                    @else
                                    <div class="bg-light-primary rounded p-4 text-center">
                                        <i class="bi bi-shop text-primary" style="font-size: 4rem;"></i>
                                        <p class="mt-3 text-muted mb-0">No image available</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h4 class="text-primary mb-2">{{ $standBooking->stand->name }}</h4>
                                <p class="mb-3 d-flex align-items-center">
                                    <i class="bi bi-calendar-event me-2 text-muted"></i>
                                    <span>{{ $standBooking->stand->event->title }}</span>
                                </p>

                                <div class="mb-4 d-flex flex-wrap">
                                    <span class="badge bg-primary rounded-pill me-2 mb-2 px-3 py-2">
                                        <i class="bi bi-cash me-1"></i> {{ $standBooking->stand->price_formatted }}
                                    </span>
                                    @if($standBooking->stand->size)
                                    <span class="badge bg-info rounded-pill me-2 mb-2 px-3 py-2">
                                        <i class="bi bi-arrows-fullscreen me-1"></i> {{ $standBooking->stand->size }}
                                    </span>
                                    @endif
                                    @if($standBooking->stand->location)
                                    <span class="badge bg-secondary rounded-pill me-2 mb-2 px-3 py-2">
                                        <i class="bi bi-geo-alt me-1"></i> {{ $standBooking->stand->location }}
                                    </span>
                                    @endif
                                </div>

                                <div class="p-3 bg-light rounded mb-4">
                                    <p class="mb-0">{{ $standBooking->stand->description ?? 'No description available' }}</p>
                                </div>

                                @if($standBooking->stand->facilities)
                                <div>
                                    <h6 class="text-primary"><i class="bi bi-gear-fill me-2"></i>Facilities:</h6>
                                    <div class="p-3 bg-light-success rounded mb-3">
                                        <p class="mb-0">{{ $standBooking->stand->facilities }}</p>
                                    </div>
                                </div>
                                @endif

                                <div class="mt-3">
                                    <a href="{{ route('admin.stands.show', $standBooking->stand->id) }}"
                                        class="btn btn-outline-primary">
                                        <i class="bi bi-info-circle me-1"></i> View Stand Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Danger Zone -->
                <div class="card bg-light-danger border-danger mt-4">
                    <div class="card-body">
                        <h5 class="text-danger"><i class="bi bi-exclamation-triangle me-2"></i> Danger Zone</h5>
                        <p>Deleting this booking will permanently remove all associated data and cannot be undone.</p>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="bi bi-trash"></i> Delete Booking
                        </button>
                    </div>
                </div>
            </div>
        </div>
</div>
</div>
</section>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel"><i class="bi bi-exclamation-triangle me-2"></i> Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-trash text-danger" style="font-size: 3rem;"></i>
                </div>
                <p class="text-center fs-5">Are you sure you want to delete this stand booking?</p>
                <p class="text-center text-danger mb-4">This action cannot be undone.</p>

                <div class="alert alert-light border">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle text-primary me-3 fs-4"></i>
                        <div>
                            <strong>Booking:</strong> {{ $standBooking->booking_number }}<br>
                            <strong>Company:</strong> {{ $standBooking->business_name }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x"></i> Cancel
                </button>
                <form action="{{ route('admin.stand-bookings.destroy', $standBooking->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Status Change Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="statusModalLabel"><i class="bi bi-check-circle me-2"></i> Update Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('admin.stand-bookings.update', $standBooking->id) }}" method="POST"
                    id="statusForm">
                    @csrf
                    @method('PUT')

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="alert alert-light border">
                                <p class="mb-0"><strong>Booking:</strong> {{ $standBooking->booking_number }} <br>
                                    <strong>Company:</strong> {{ $standBooking->business_name }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="modal_status" class="form-label fw-bold"><i class="bi bi-flag me-2"></i> Booking Status</label>
                        <select class="form-select form-select-lg border-primary" id="modal_status" name="status">
                            <option value="pending" {{ $standBooking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $standBooking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="cancelled" {{ $standBooking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="completed" {{ $standBooking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="modal_payment_status" class="form-label fw-bold"><i class="bi bi-credit-card me-2"></i> Payment Status</label>
                        <select class="form-select form-select-lg border-primary" id="modal_payment_status" name="payment_status">
                            <option value="pending" {{ $standBooking->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $standBooking->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="refunded" {{ $standBooking->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="modal_notes" class="form-label fw-bold"><i class="bi bi-sticky me-2"></i> Update Notes</label>
                        <textarea class="form-control border-primary" id="modal_notes" name="status_notes" rows="3"
                            placeholder="Add any notes about this status update..."></textarea>
                    </div>

                    <input type="hidden" name="update_type" value="status">
                </form>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('statusForm').submit();">
                    <i class="bi bi-check-lg"></i> Update Status
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function printQrCode() {
        const qrImageSrc = document.querySelector("#qrCodeContainer img").src;
        const originalContent = document.body.innerHTML;

        document.body.innerHTML = `
            <div style="text-align:center; margin:20px; font-family: Arial, sans-serif;">
                <div style="max-width: 500px; margin: 0 auto; padding: 20px; border: 2px solid #435ebe; border-radius: 10px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);">
                    <div style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: white; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                        <h2 style="margin: 0; font-weight: 600;">Stand Booking QR Code</h2>
                    </div>
                    
                    <div style="margin-bottom: 25px; border: 1px solid #eee; border-radius: 8px; padding: 15px; background: #f8fbff;">
                        <div style="font-size: 16px; margin-bottom: 8px;"><strong style="color: #435ebe;">Reference:</strong> {{ $standBooking->booking_number }}</div>
                        <div style="font-size: 16px; margin-bottom: 8px;"><strong style="color: #435ebe;">Company:</strong> {{ $standBooking->business_name }}</div>
                        <div style="font-size: 16px; margin-bottom: 8px;"><strong style="color: #435ebe;">Event:</strong> {{ $standBooking->stand->event->title }}</div>
                        <div style="font-size: 16px; margin-bottom: 8px;"><strong style="color: #435ebe;">Stand:</strong> {{ $standBooking->stand->name }}</div>
                    </div>
                    
                    <div style="margin: 25px auto; padding: 20px; border: 2px dashed #435ebe; display: inline-block; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);">
                        <img src="${qrImageSrc}" style="max-width: 200px;" />
                        <div style="margin-top: 15px; font-weight: 600; color: #435ebe;">SCAN FOR CHECK-IN</div>
                    </div>
                    
                    <p style="color: #666; font-style: italic;">This QR code is required for stand verification at event entrance</p>
                    
                    <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee; font-size: 12px; color: #666;">
                        <p>Generated on: ${new Date().toLocaleString()}</p>
                    </div>
                </div>
            </div>
        `;

        window.print();
        document.body.innerHTML = originalContent;
    }
    document.addEventListener('DOMContentLoaded', function() {

        // Add pulse animation to payment status
        if (document.querySelector('.payment-status-container.paid')) {
            const paymentBadge = document.querySelector('.payment-status-container.paid .status-badge');
            paymentBadge.classList.add('animate__animated', 'animate__pulse', 'animate__infinite', 'animate__slow');
        }
    });
</script>
@endsection