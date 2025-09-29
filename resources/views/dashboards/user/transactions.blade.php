@extends('layouts.app')

@section('title', 'My Transactions - Event Desa')

@push('styles')
<style>
    /* Updated Transaction Styles - Version 2.0 */
    /* Enhanced Dashboard Container with Glass Effect */
    .dashboard-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        padding: 2rem;
        padding-bottom: 6rem;
        overflow: hidden;
        margin-top: 2rem;
        margin-bottom: 4rem;
        min-height: calc(100vh - 8rem);
    }

    /* Enhanced Background with Gradient and Modern Layout */
    .container-fluid {
        background-color: #f8f9fa;
        min-height: 150vh;
        padding-top: 2rem;
        padding-bottom: 10rem;
    }

    .container-fluid.bg-light {
        background-color: #f8f9fa !important;
        min-height: 150vh;
        padding-bottom: 10rem;
    }

    /* Transaction Header with Primary Theme */
    .transaction-header {
        background: #2878EB;
        color: white;
        border-radius: 12px;
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(40, 120, 235, 0.2);
        position: relative;
        overflow: hidden;
    }

    .transaction-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        pointer-events: none;
    }

    .transaction-header h1 {
        font-weight: 700;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 1;
    }

    .transaction-header h6,
    .transaction-header p,
    .transaction-header .btn {
        position: relative;
        z-index: 1;
    }

    /* Filter Card with Primary Theme */
    .filter-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin-bottom: 1.5rem;
        background: white;
        overflow: hidden;
        border-top: 3px solid #2878EB;
    }

    .filter-card .card-body {
        padding: 1.75rem;
    }

    /* Transaction Cards with Primary Theme */
    .transaction-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
        background: white;
        overflow: hidden;
        border-left: 4px solid transparent;
    }

    .transaction-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        border-left-color: #2878EB;
    }

    .transaction-card .card-body {
        padding: 2rem;
    }

    /* Transaction Type Badges with Primary Theme */
    .transaction-type {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0;
    }

    .type-ticket {
        background-color: #ECF4FF;
        color: #2878EB;
        border: 1px solid #2878EB;
    }

    .type-form {
        background-color: #ECF4FF;
        color: #2878EB;
        border: 1px solid #2878EB;
    }

    .type-stand {
        background-color: #fff3e0;
        color: #f57c00;
        border: 1px solid #f57c00;
    }

    /* Status Badges with Bootstrap Colors */
    .status-badge {
        font-size: 0.75rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 0;
        display: inline-block;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .status-badge:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    /* Status Badges - More specific selectors */
    .transaction-card .status-pending {
        background-color: #ffeaa7 !important;
        color: #856404 !important;
        border: 1px solid #ffc107 !important;
        box-shadow: 0 2px 6px rgba(255, 193, 7, 0.3) !important;
        font-weight: 600 !important;
    }

    .transaction-card .status-paid {
        background-color: #00b894 !important;
        color: #ffffff !important;
        border: 1px solid #00a085 !important;
        box-shadow: 0 2px 6px rgba(0, 184, 148, 0.3) !important;
        font-weight: 600 !important;
    }

    .transaction-card .status-success {
        background-color: #74b9ff !important;
        color: #ffffff !important;
        border: 1px solid #0984e3 !important;
        box-shadow: 0 2px 6px rgba(116, 185, 255, 0.3) !important;
        font-weight: 600 !important;
    }

    .transaction-card .status-cancelled {
        background-color: #ff7675 !important;
        color: #ffffff !important;
        border: 1px solid #d63031 !important;
        box-shadow: 0 2px 6px rgba(255, 118, 117, 0.3) !important;
        font-weight: 600 !important;
    }

    .transaction-card .status-processing {
        background-color: #636e72 !important;
        color: #ffffff !important;
        border: 1px solid #2d3436 !important;
        box-shadow: 0 2px 6px rgba(99, 110, 114, 0.3) !important;
        font-weight: 600 !important;
    }

    .transaction-card .status-expired {
        background-color: #e17055 !important;
        color: #ffffff !important;
        border: 1px solid #d63031 !important;
        box-shadow: 0 2px 6px rgba(225, 112, 85, 0.3) !important;
        font-weight: 600 !important;
    }

    /* Continue Button with Primary Theme - Make it more specific */
    .transaction-actions .btn-continue {
        background-color: #2878EB !important;
        border: 2px solid #2878EB !important;
        border-radius: 8px !important;
        padding: 0.75rem 1.5rem !important;
        color: white !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
        box-shadow: 0 3px 8px rgba(40, 120, 235, 0.3) !important;
        text-decoration: none !important;
        display: inline-block !important;
    }

    .transaction-actions .btn-continue:hover {
        background-color: #1c5aa8 !important;
        border-color: #1c5aa8 !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 5px 15px rgba(40, 120, 235, 0.4) !important;
        color: white !important;
        text-decoration: none !important;
    }

    /* Primary Button Styles */
    .btn-primary {
        background-color: #2878EB;
        border: none;
        border-radius: 8px;
        padding: 0.75rem 2rem;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(40, 120, 235, 0.3);
    }

    .btn-primary:hover {
        background-color: #1c5aa8;
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(40, 120, 235, 0.4);
    }

    /* Outline Button Styles */
    .btn-outline-primary {
        border-color: #2878EB;
        color: #2878EB;
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        background-color: #2878EB;
        border-color: #2878EB;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(40, 120, 235, 0.3);
    }

    .btn-outline-secondary {
        border-color: #6c757d;
        color: #6c757d;
        transition: all 0.3s ease;
    }

    .btn-outline-secondary:hover {
        background-color: #6c757d;
        border-color: #6c757d;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
    }

    .btn-outline-light {
        border-color: #f8f9fa;
        color: #f8f9fa;
        transition: all 0.3s ease;
    }

    .btn-outline-light:hover {
        background-color: #f8f9fa;
        border-color: #f8f9fa;
        color: #2878EB;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(248, 249, 250, 0.3);
    }

    /* Empty State Styling */
    .empty-state {
        text-align: center;
        padding: 4rem;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
        color: #2878EB;
    }

    .empty-state .btn {
        background-color: #2878EB;
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .empty-state .btn:hover {
        background-color: #1c5aa8;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(40, 120, 235, 0.4);
    }

    /* Transaction Actions */
    .transaction-actions {
        display: flex;
        gap: 0.75rem;
        flex-direction: column;
        justify-content: flex-start;
        margin-top: 0;
    }

    .transaction-actions .btn-sm {
        padding: 0.75rem 1.25rem;
        font-size: 0.875rem;
        border-radius: 8px;
        font-weight: 600;
        text-align: center;
        border-width: 2px;
        border-style: solid;
        transition: all 0.3s ease;
    }

    /* Transaction Meta */
    .transaction-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #6c757d;
        font-size: 0.8rem;
        margin-top: 0.5rem;
    }

    .transaction-meta i {
        opacity: 0.8;
        color: #2878EB;
        width: 14px;
        text-align: center;
    }

    .transaction-meta span {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    /* Transaction Icons */
    .transaction-icon {
        color: #2878EB;
        background: #ECF4FF;
        padding: 0.75rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 3rem;
        height: 3rem;
        margin-bottom: 0;
    }

    /* Form Controls */
    .form-select {
        border-radius: 8px;
        border: 1px solid #dee2e6;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .form-select:focus {
        border-color: #2878EB;
        box-shadow: 0 0 0 0.2rem rgba(40, 120, 235, 0.25);
    }

    .form-label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 0.5rem;
    }

    /* Breadcrumb */
    .breadcrumb {
        background: transparent;
        padding: 0;
        margin-bottom: 1.5rem;
        font-size: 0.875rem;
    }

    .breadcrumb-item+.breadcrumb-item::before {
        color: #6c757d;
        content: "›";
        font-weight: 600;
    }

    .breadcrumb-item a {
        color: #2878EB;
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: #1c5aa8;
        text-decoration: underline;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container-fluid {
            padding-bottom: 4rem;
        }

        .dashboard-container {
            padding: 1.5rem;
            padding-bottom: 4rem;
            margin-top: 1rem;
            margin-bottom: 3rem;
            min-height: calc(100vh - 6rem);
        }

        .transaction-header {
            padding: 2rem 1.5rem;
            margin-bottom: 1.5rem;
        }

        .transaction-header h1 {
            font-size: 1.75rem;
        }

        .filter-card .card-body {
            padding: 1.5rem;
        }

        .transaction-card .card-body {
            padding: 1.25rem;
        }

        .transaction-actions {
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1rem;
            justify-content: stretch;
        }

        .transaction-actions .btn {
            width: 100%;
            font-size: 0.875rem;
            padding: 0.75rem 1rem;
        }

        .transaction-card:hover {
            transform: none;
        }

        .transaction-icon {
            width: 2.5rem;
            height: 2.5rem;
            padding: 0.5rem;
        }

        .transaction-meta {
            gap: 0.75rem;
            font-size: 0.75rem;
            margin-top: 0.5rem;
            flex-direction: column;
            align-items: flex-start;
        }

        .transaction-meta span {
            margin-bottom: 0.25rem;
        }

        /* Mobile column adjustments */
        .col-md-1.col-2 {
            flex: 0 0 auto;
            width: auto;
            margin-bottom: 1rem;
        }

        .col-md-5.col-10 {
            flex: 1;
            max-width: 100%;
            margin-bottom: 1rem;
        }

        .col-md-3.col-6 {
            flex: 0 0 100%;
            max-width: 100%;
            margin-top: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid bg-light">
    <div class="container dashboard-container">
        <!-- Header -->
        <div class="transaction-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h6 class="text-uppercase mt-4 mb-4" style="color: #ffc107; font-weight: 600; letter-spacing: 1px;">My Transactions</h6>
                    <h1 class="mb-3">Transaction History</h1>
                    <p class="mb-0 opacity-90 lead">View and manage all your event registrations and bookings</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-light">
                            <i class="fas fa-arrow-left me-2"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" style="margin-top: 1rem;">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Transactions</li>
            </ol>
        </nav>

        <!-- Filters -->
        <div class="filter-card card" style="margin-top: 1.5rem;">
            <div class="card-body">
                <form method="GET" action="{{ route('user.transactions') }}">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label for="type" class="form-label">Transaction Type</label>
                            <select name="type" id="type" class="form-select">
                                <option value="all" {{ $type === 'all' ? 'selected' : '' }}>All Types</option>
                                <option value="ticket" {{ $type === 'ticket' ? 'selected' : '' }}>Tickets</option>
                                <option value="form" {{ $type === 'form' ? 'selected' : '' }}>Form Registrations</option>
                                <option value="stand" {{ $type === 'stand' ? 'selected' : '' }}>Stand Bookings</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
                                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="success" {{ $status === 'success' ? 'selected' : '' }}>Success</option>
                                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-2"></i>
                                    Filter
                                </button>
                                <a href="{{ route('user.transactions') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>
                                    Clear
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Transactions List -->
        @if(count($transactions) > 0)
        <div class="row" style="margin-top: 2.5rem;">
            @foreach($transactions as $transaction)
            <div class="col-12 mb-4">
                <div class="transaction-card card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-1 col-2">
                                <div class="text-center">
                                    @if($transaction['type'] === 'ticket')
                                    <div class="transaction-icon">
                                        <i class="fas fa-ticket-alt" style="font-size: 1.25rem;"></i>
                                    </div>
                                    @elseif($transaction['type'] === 'form')
                                    <div class="transaction-icon">
                                        <i class="fas fa-clipboard-list" style="font-size: 1.25rem;"></i>
                                    </div>
                                    @else
                                    <div class="transaction-icon" style="color: #f57c00; background: #fff3e0;">
                                        <i class="fas fa-store" style="font-size: 1.25rem;"></i>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-5 col-10">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="transaction-type type-{{ $transaction['type'] }}">
                                        {{ $transaction['type_label'] }}
                                    </span>
                                    <span class="ms-2 text-muted small">#{{ $transaction['reference_number'] }}</span>
                                </div>
                                <h6 class="mb-2 fw-bold">{{ $transaction['event_title'] }}</h6>
                                <div class="transaction-meta">
                                    <span class="me-3">
                                        <i class="fas fa-calendar me-1"></i>
                                        <small>{{ $transaction['created_at']->format('M d, Y') }}</small>
                                    </span>
                                    <span>
                                        <i class="fas fa-clock me-1"></i>
                                        <small>{{ $transaction['created_at']->diffForHumans() }}</small>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 text-center">
                                <div class="mb-2">
                                    <strong class="text-primary" style="font-size: 1.1rem;">
                                        Rp {{ number_format($transaction['amount'], 0, ',', '.') }}
                                    </strong>
                                </div>
                                @if($transaction['status'] === 'pending')
                                <span class="status-badge status-pending" style="background-color: #ffeaa7 !important; color: #856404 !important; border: 1px solid #ffc107 !important; font-weight: 600 !important; padding: 0.4rem 0.8rem !important; border-radius: 15px !important; font-size: 0.75rem !important;">
                                    <i class="fas fa-clock me-1"></i>Pending
                                </span>
                                @elseif($transaction['status'] === 'paid')
                                <span class="status-badge status-paid" style="background-color: #00b894 !important; color: #ffffff !important; border: 1px solid #00a085 !important; font-weight: 600 !important; padding: 0.4rem 0.8rem !important; border-radius: 15px !important; font-size: 0.75rem !important;">
                                    <i class="fas fa-check-circle me-1"></i>Paid
                                </span>
                                @elseif($transaction['status'] === 'success')
                                <span class="status-badge status-success" style="background-color: #74b9ff !important; color: #ffffff !important; border: 1px solid #0984e3 !important; font-weight: 600 !important; padding: 0.4rem 0.8rem !important; border-radius: 15px !important; font-size: 0.75rem !important;">
                                    <i class="fas fa-check-double me-1"></i>Success
                                </span>
                                @elseif($transaction['status'] === 'cancelled')
                                <span class="status-badge status-cancelled" style="background-color: #ff7675 !important; color: #ffffff !important; border: 1px solid #d63031 !important; font-weight: 600 !important; padding: 0.4rem 0.8rem !important; border-radius: 15px !important; font-size: 0.75rem !important;">
                                    <i class="fas fa-times-circle me-1"></i>Cancelled
                                </span>
                                @elseif($transaction['status'] === 'processing')
                                <span class="status-badge status-processing" style="background-color: #636e72 !important; color: #ffffff !important; border: 1px solid #2d3436 !important; font-weight: 600 !important; padding: 0.4rem 0.8rem !important; border-radius: 15px !important; font-size: 0.75rem !important;">
                                    <i class="fas fa-spinner me-1"></i>Processing
                                </span>
                                @elseif($transaction['status'] === 'expired')
                                <span class="status-badge status-expired" style="background-color: #e17055 !important; color: #ffffff !important; border: 1px solid #d63031 !important; font-weight: 600 !important; padding: 0.4rem 0.8rem !important; border-radius: 15px !important; font-size: 0.75rem !important;">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Expired
                                </span>
                                @else
                                <span class="status-badge status-pending" style="background-color: #ffeaa7 !important; color: #856404 !important; border: 1px solid #ffc107 !important; font-weight: 600 !important; padding: 0.4rem 0.8rem !important; border-radius: 15px !important; font-size: 0.75rem !important;">
                                    <i class="fas fa-question me-1"></i>{{ ucfirst($transaction['status']) }}
                                </span>
                                @endif
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="transaction-actions">
                                    @if($transaction['status'] === 'pending' || $transaction['status'] === 'processing')
                                    @if($transaction['payment_url'])
                                    <a href="{{ $transaction['payment_url'] }}" class="btn btn-continue btn-sm" style="background-color: #2878EB !important; border: 2px solid #2878EB !important; border-radius: 8px !important; padding: 0.75rem 1.5rem !important; color: white !important; font-weight: 600 !important; text-decoration: none !important; display: block !important; text-align: center !important; font-size: 0.875rem !important; box-shadow: 0 3px 8px rgba(40, 120, 235, 0.4) !important; margin-bottom: 0.5rem !important;">
                                        <i class="fas fa-credit-card me-2"></i>
                                        Continue Payment
                                    </a>
                                    @else
                                    <a href="{{ $transaction['details_url'] }}" class="btn btn-continue btn-sm" style="background-color: #2878EB !important; border: 2px solid #2878EB !important; border-radius: 8px !important; padding: 0.75rem 1.5rem !important; color: white !important; font-weight: 600 !important; text-decoration: none !important; display: block !important; text-align: center !important; font-size: 0.875rem !important; box-shadow: 0 3px 8px rgba(40, 120, 235, 0.4) !important; margin-bottom: 0.5rem !important;">
                                        <i class="fas fa-credit-card me-2"></i>
                                        Continue Payment
                                    </a>
                                    @endif
                                    <a href="{{ $transaction['details_url'] }}" class="btn btn-outline-primary btn-sm" style="padding: 0.5rem 1rem !important; font-size: 0.8rem !important;">
                                        <i class="fas fa-eye me-2"></i>
                                        View Details
                                    </a>
                                    @else
                                    <a href="{{ $transaction['details_url'] }}" class="btn btn-outline-primary btn-sm" style="padding: 0.75rem 1.5rem !important; font-size: 0.875rem !important; text-align: center !important; display: block !important;">
                                        <i class="fas fa-eye me-2"></i>
                                        View Details
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <h3>No Transactions Found</h3>
                    <p>You haven't made any transactions yet or no transactions match your filters.</p>
                    <div class="mt-4">
                        <a href="{{ route('events.index') }}" class="btn btn-primary me-2">
                            <i class="fas fa-calendar-alt me-2"></i>
                            Browse Events
                        </a>
                        <a href="{{ route('user.transactions') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>
                            Clear Filters
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-submit form when filter changes
        const typeSelect = document.getElementById('type');
        const statusSelect = document.getElementById('status');

        function autoSubmit() {
            // Add a small delay to prevent rapid submissions
            setTimeout(() => {
                document.querySelector('form').submit();
            }, 100);
        }

        typeSelect.addEventListener('change', autoSubmit);
        statusSelect.addEventListener('change', autoSubmit);

        // Smooth scroll for buttons
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush