@extends('layouts.app')

@section('title', 'Dashboard - Event Desa')

@push('styles')
<style>
    /* Modern Dashboard Cards with Glass Effect */
    .dashboard-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        background: white;
        overflow: hidden;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    /* Statistics Cards with Primary Theme Colors */
    .stat-card {
        background: linear-gradient(135deg, #2878EB 0%, #5A8DEE 100%);
        color: white;
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(40, 120, 235, 0.2);
        min-height: 120px;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(40, 120, 235, 0.3);
    }

    .stat-card.green {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
        min-height: 120px;
    }

    .stat-card.green:hover {
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
    }

    .stat-card.orange {
        background: linear-gradient(135deg, #fd7e14 0%, #ffc107 100%);
        box-shadow: 0 4px 15px rgba(253, 126, 20, 0.2);
        min-height: 120px;
    }

    .stat-card.orange:hover {
        box-shadow: 0 8px 25px rgba(253, 126, 20, 0.3);
    }

    .stat-card.purple {
        background: linear-gradient(135deg, #6f42c1 0%, #e83e8c 100%);
        box-shadow: 0 4px 15px rgba(111, 66, 193, 0.2);
        min-height: 120px;
    }

    .stat-card.purple:hover {
        box-shadow: 0 8px 25px rgba(111, 66, 193, 0.3);
    }

    .stat-card.red {
        background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.2);
        min-height: 120px;
    }

    .stat-card.red:hover {
        box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
    }

    .stat-card.teal {
        background: linear-gradient(135deg, #17a2b8 0%, #20c997 100%);
        box-shadow: 0 4px 15px rgba(23, 162, 184, 0.2);
        min-height: 120px;
    }

    .stat-card.teal:hover {
        box-shadow: 0 8px 25px rgba(23, 162, 184, 0.3);
    }

    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.9;
    }

    /* Enhanced Transaction Items with Modern Hover Effects */
    .transaction-item {
        border-left: 4px solid transparent;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border-radius: 12px;
        margin-bottom: 1rem;
        padding: 1rem;
        position: relative;
        overflow: hidden;
    }

    .transaction-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(40, 120, 235, 0.1), transparent);
        transition: left 0.5s ease;
    }

    .transaction-item:hover {
        background: linear-gradient(135deg, #ECF4FF 0%, #E8F2FF 100%);
        border-left-color: #2878EB;
        transform: translateX(10px) scale(1.02);
        box-shadow: 0 8px 25px rgba(40, 120, 235, 0.2);
    }

    .transaction-item:hover::before {
        left: 100%;
    }

    /* Status Badges with Template Colors */
    .status-badge {
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
        border-radius: 50px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffc107;
    }

    .status-paid {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #28a745;
    }

    .status-success {
        background-color: #d1ecf1;
        color: #0c5460;
        border: 1px solid #17a2b8;
    }

    /* Continue Button with Primary Theme */
    .btn-continue {
        background: linear-gradient(135deg, #2878EB 0%, #5A8DEE 100%);
        border: none;
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        color: white;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(40, 120, 235, 0.3);
    }

    .btn-continue:hover {
        background: linear-gradient(135deg, #1c5aa8 0%, #477BE3 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(40, 120, 235, 0.4);
        color: white;
    }

    /* Welcome Section with Featured Event Banner Style */
    .welcome-section {
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
            linear-gradient(135deg, #2878EB 0%, #5A8DEE 100%);
        color: white;
        border-radius: 12px;
        padding: 3rem 2rem;
        margin-bottom: 3rem;
        background-size: cover;
        background-position: center;
        position: relative;
        overflow: hidden;
    }

    .welcome-section::before {
        content: '';
        position: absolute;
        top: 10px;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('{{ asset("template/img/carousel-1.jpg") }}') center/cover;
        opacity: 0.1;
        z-index: 0;
    }

    .welcome-section>* {
        position: relative;
        z-index: 1;
    }

    .welcome-section h1 {
        font-weight: 700;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    /* Empty State Styling */
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
        color: #2878EB;
    }

    .empty-state .btn {
        background: linear-gradient(135deg, #2878EB 0%, #5A8DEE 100%);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .empty-state .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(40, 120, 235, 0.4);
    }

    /* Card Headers */
    .dashboard-card .card-header {
        background: #ECF4FF;
        border-bottom: 2px solid #2878EB;
        padding: 1.5rem;
        border-radius: 8px 8px 0 0;
    }

    .dashboard-card .card-header h5 {
        color: #2878EB;
        font-weight: 600;
        margin: 0;
    }

    .dashboard-card .card-body {
        padding: 1.5rem;
    }

    /* Quick Action Buttons */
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

    .btn-outline-success {
        border-color: #28a745;
        color: #28a745;
        transition: all 0.3s ease;
    }

    .btn-outline-success:hover {
        background-color: #28a745;
        border-color: #28a745;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .btn-outline-info {
        border-color: #17a2b8;
        color: #17a2b8;
        transition: all 0.3s ease;
    }

    .btn-outline-info:hover {
        background-color: #17a2b8;
        border-color: #17a2b8;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
    }

    .btn-outline-warning {
        border-color: #ffc107;
        color: #856404;
        transition: all 0.3s ease;
    }

    .btn-outline-warning:hover {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #856404;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
    }

    .btn-outline-danger {
        border-color: #dc3545;
        color: #dc3545;
        transition: all 0.3s ease;
    }

    .btn-outline-danger:hover {
        background-color: #dc3545;
        border-color: #dc3545;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    }

    .btn-outline-purple {
        border-color: #7b1fa2;
        color: #7b1fa2;
        transition: all 0.3s ease;
    }

    .btn-outline-purple:hover {
        background-color: #7b1fa2;
        border-color: #7b1fa2;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(123, 31, 162, 0.3);
    }

    /* Badges with Warning Color */
    .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #856404;
        font-weight: 600;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .welcome-section {
            padding: 2rem 1.5rem;
            margin-bottom: 2rem;
        }

        .welcome-section h1 {
            font-size: 1.75rem;
        }

        .stat-card {
            margin-bottom: 1.5rem;
            padding: 1.5rem;
            min-height: 100px;
        }

        .dashboard-card {
            margin-bottom: 1.5rem;
        }

        .dashboard-container {
            padding: 1rem;
        }

        .transaction-item:hover {
            transform: none;
        }
    }

    /* Interactive Elements */
    .interactive-card {
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .interactive-card:hover {
        transform: translateY(-5px);
    }

    /* Loading Animation */
    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #2878EB;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Enhanced Background with Gradient and Modern Layout */
    .container-fluid {
        background-color: #f8f9fa;
        min-height: 150vh;
        padding-top: 2rem;
        padding-bottom: 10rem;
    }

    /* Enhanced Dashboard Container with Glass Effect */
    .dashboard-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        padding: 2rem;
        overflow: hidden;
        margin-top: 2rem;
    }

    /* Floating Elements and Particle Effects - DISABLED */
    .floating-element {
        position: absolute;
        opacity: 0.1;
        /* animation: float 6s ease-in-out infinite; */
    }

    .floating-element:nth-child(1) {
        top: 10%;
        left: 10%;
        animation-delay: 0s;
    }

    .floating-element:nth-child(2) {
        top: 20%;
        right: 10%;
        animation-delay: 2s;
    }

    .floating-element:nth-child(3) {
        bottom: 20%;
        left: 15%;
        animation-delay: 4s;
    }

    /* Glassmorphism Effects */
    .glass-effect {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
    }

    /* Neon Glow Effects */
    .neon-glow {
        position: relative;
        overflow: hidden;
    }

    .neon-glow::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        transition: left 0.5s ease;
    }

    .neon-glow:hover::before {
        left: 100%;
    }

    /* Modern Progress Bars */
    .progress-modern {
        height: 8px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        overflow: hidden;
        margin: 1rem 0;
    }

    .progress-modern .progress-bar {
        background: #0d6efd;
        height: 100%;
        border-radius: 10px;
        transition: width 1s ease;
        position: relative;
    }

    .progress-modern .progress-bar::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        /* animation: shimmer 2s infinite; */
    }

    /* Enhanced Status Badges */
    .status-badge-modern {
        position: relative;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.75rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .status-badge-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .status-badge-modern.pending {
        background: linear-gradient(135deg, #ffeaa7, #fdcb6e);
        color: #d63031;
    }

    .status-badge-modern.success {
        background: linear-gradient(135deg, #00b894, #00a085);
        color: white;
    }

    .status-badge-modern.warning {
        background: linear-gradient(135deg, #e17055, #d63031);
        color: white;
    }

    /* Micro Interactions */
    .micro-bounce {
        transition: transform 0.2s ease;
    }

    .micro-bounce:hover {
        transform: scale(1.05);
    }

    .micro-rotate {
        transition: transform 0.3s ease;
    }

    .micro-rotate:hover {
        transform: rotate(5deg);
    }
</style>
@endpush

@section('content')
<div class="container-fluid bg-light">
    <div class="container dashboard-container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h6 class="text-uppercase mt-4 mb-4" style="color: #ffc107; font-weight: 600; letter-spacing: 1px;">Personal Dashboard</h6>
                    <h1 class="mb-3">Welcome back, {{ Auth::user()->name }}!</h1>
                    <p class="mb-0 opacity-90 lead">Manage your event registrations and bookings in one place</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <i class="fas fa-user-circle" style="font-size: 4rem; opacity: 0.7;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-5" style="margin-top: 1.5rem;">
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-2 text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">Total Tickets</h6>
                            <h3 class="mb-0 font-weight-bold">{{ $stats['total_tickets'] }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card green">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-2 text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">Form Registrations</h6>
                            <h3 class="mb-0 font-weight-bold">{{ $stats['total_forms'] }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card orange">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-2 text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">Stand Bookings</h6>
                            <h3 class="mb-0 font-weight-bold">{{ $stats['total_stands'] }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-store"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card purple">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-2 text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">Total Spent</h6>
                            <h3 class="mb-0 font-weight-bold">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Video Submissions Statistics Row -->
        <div class="row mb-5">
            <div class="col-md-6 mb-4">
                <div class="stat-card red">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-2 text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">Total Videos</h6>
                            <h3 class="mb-0 font-weight-bold">{{ $stats['total_videos'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-video"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="stat-card teal">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-2 text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">Approved Videos</h6>
                            <h3 class="mb-0 font-weight-bold">{{ $stats['approved_videos'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Pending Transactions -->
            <div class="col-md-6">
                <div class="dashboard-card card glass-effect">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-clock text-warning me-2"></i>
                            Pending Transactions
                        </h5>
                        @if(count($pendingTransactions) > 0)
                        <span class="badge bg-warning">{{ count($pendingTransactions) }}</span>
                        @endif
                    </div>
                    <div class="card-body">
                        @if(count($pendingTransactions) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($pendingTransactions as $transaction)
                            <div class="list-group-item transaction-item border-0 px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $transaction['event_title'] }}</h6>
                                        <p class="mb-1 text-muted small">
                                            {{ ucfirst($transaction['type']) }} - {{ $transaction['reference_number'] }}
                                        </p>
                                        <small class="text-muted">
                                            {{ $transaction['created_at']->diffForHumans() }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <div class="mb-2">
                                            <strong>Rp {{ number_format($transaction['amount'], 0, ',', '.') }}</strong>
                                        </div>
                                        <a href="{{ $transaction['payment_url'] }}" class="btn btn-continue btn-sm neon-glow">
                                            <i class="fas fa-credit-card me-1"></i>
                                            Continue Payment
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="empty-state">
                            <i class="fas fa-check-circle text-success"></i>
                            <p>No pending transactions</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="col-md-6">
                <div class="dashboard-card card glass-effect">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history text-primary me-2"></i>
                            Recent Transactions
                        </h5>
                        <a href="{{ route('user.transactions') }}" class="btn btn-outline-primary btn-sm">
                            View All
                        </a>
                    </div>
                    <div class="card-body">
                        @php
                        $recentTransactions = collect()
                        ->merge($ticketRegistrations->take(3))
                        ->merge($formResponses->take(3))
                        ->merge($standBookings->take(3))
                        ->sortByDesc('created_at')
                        ->take(5);
                        @endphp

                        @if($recentTransactions->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentTransactions as $transaction)
                            <div class="list-group-item transaction-item border-0 px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $transaction->event->title }}</h6>
                                        <p class="mb-1 text-muted small">
                                            @if($transaction instanceof \App\Models\Registration)
                                            Ticket - {{ $transaction->registration_number }}
                                            @if($transaction->ticket)
                                            ({{ $transaction->ticket->name }})
                                            @endif
                                            @elseif($transaction instanceof \App\Models\FormResponse)
                                            Form - {{ $transaction->registration_number }}
                                            @if($transaction->formTemplate)
                                            ({{ $transaction->formTemplate->name }})
                                            @endif
                                            @else
                                            Stand - {{ $transaction->booking_number }}
                                            @if($transaction->stand)
                                            ({{ $transaction->stand->name }})
                                            @endif
                                            @endif
                                        </p>
                                        <small class="text-muted">
                                            {{ $transaction->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <div class="mb-2">
                                            <strong>Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</strong>
                                        </div>
                                        @if($transaction->payment_status === 'pending')
                                        <span class="status-badge-modern pending">
                                            <i class="fas fa-clock me-1"></i>Pending
                                        </span>
                                        @elseif($transaction->payment_status === 'paid' || $transaction->payment_status === 'success')
                                        <span class="status-badge-modern success">
                                            <i class="fas fa-check me-1"></i>Paid
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="empty-state">
                            <i class="fas fa-receipt"></i>
                            <p>No transactions yet</p>
                            <a href="{{ route('events.index') }}" class="btn btn-primary">
                                Browse Events
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="dashboard-card card glass-effect">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-rocket text-info me-2"></i>
                            Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <a href="{{ route('events.index') }}" class="btn btn-outline-primary w-100 mb-2 neon-glow">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    Browse Events
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('user.transactions') }}" class="btn btn-outline-success w-100 mb-2 neon-glow">
                                    <i class="fas fa-list me-2"></i>
                                    View All Transactions
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('user.video-submissions') }}" class="btn btn-outline-danger w-100 mb-2 neon-glow">
                                    <i class="fas fa-video me-2"></i>
                                    My Video Submissions
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('profile.show') }}" class="btn btn-outline-info w-100 mb-2 neon-glow">
                                    <i class="fas fa-user me-2"></i>
                                    Edit Profile
                                </a>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <a href="{{ route('settings.index') }}" class="btn btn-outline-warning w-100 mb-2 neon-glow">
                                    <i class="fas fa-cog me-2"></i>
                                    Settings
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('video-contest.all.index') }}" class="btn btn-outline-purple w-100 mb-2 neon-glow">
                                    <i class="fas fa-trophy me-2"></i>
                                    Video Contests
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
</nav>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statCards = document.querySelectorAll('.stat-card');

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

        // Tooltip initialization for enhanced UX
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush