@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="container-fluid bg-primary py-5 mb-5 page-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-3 text-white animated slideInDown">Settings</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center transparent-breadcrumb">
                        <li class="breadcrumb-item"><a class="text-white" href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Settings</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row">
                    <!-- Settings Menu -->
                    <div class="col-lg-3 col-md-4 mb-4">
                        <div class="card settings-menu">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-cog me-2"></i>Settings Menu
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    <a href="{{ route('profile.show') }}" class="list-group-item list-group-item-action">
                                        <i class="fas fa-user me-2"></i>Profile
                                    </a>
                                    <a href="{{ route('settings.notifications') }}" class="list-group-item list-group-item-action active">
                                        <i class="fas fa-bell me-2"></i>Notifications
                                    </a>
                                    <a href="{{ route('settings.privacy') }}" class="list-group-item list-group-item-action">
                                        <i class="fas fa-lock me-2"></i>Privacy
                                    </a>
                                    <a href="{{ route('settings.security') }}" class="list-group-item list-group-item-action">
                                        <i class="fas fa-shield-alt me-2"></i>Security
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Settings Content -->
                    <div class="col-lg-9 col-md-8">
                        <div class="card settings-content">
                            <div class="card-header">
                                <h4 class="card-title mb-0">
                                    <i class="fas fa-bell me-2"></i>Notification Settings
                                </h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('settings.notifications.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="settings-section">
                                        <h5 class="section-title">Email Notifications</h5>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="email_events" name="email_events" checked>
                                            <label class="form-check-label" for="email_events">
                                                Event Updates
                                            </label>
                                            <small class="form-text text-muted d-block">
                                                Receive notifications about new events and updates
                                            </small>
                                        </div>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="email_bookings" name="email_bookings" checked>
                                            <label class="form-check-label" for="email_bookings">
                                                Booking Confirmations
                                            </label>
                                            <small class="form-text text-muted d-block">
                                                Receive confirmations for your bookings and registrations
                                            </small>
                                        </div>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="email_promotions" name="email_promotions">
                                            <label class="form-check-label" for="email_promotions">
                                                Promotional Emails
                                            </label>
                                            <small class="form-text text-muted d-block">
                                                Receive promotional emails and special offers
                                            </small>
                                        </div>
                                    </div>

                                    <div class="settings-section">
                                        <h5 class="section-title">SMS Notifications</h5>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="sms_reminders" name="sms_reminders">
                                            <label class="form-check-label" for="sms_reminders">
                                                Event Reminders
                                            </label>
                                            <small class="form-text text-muted d-block">
                                                Get SMS reminders for upcoming events
                                            </small>
                                        </div>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="sms_urgent" name="sms_urgent">
                                            <label class="form-check-label" for="sms_urgent">
                                                Urgent Updates
                                            </label>
                                            <small class="form-text text-muted d-block">
                                                Important updates about your bookings
                                            </small>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save me-2"></i>Save Settings
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Transparent Breadcrumb */
    .transparent-breadcrumb {
        background: transparent !important;
        padding: 0;
        margin: 0;
    }

    .transparent-breadcrumb .breadcrumb-item+.breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.7);
    }

    /* Settings Cards */
    .settings-menu {
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .settings-menu .card-header {
        background: var(--bs-primary);
        border: none;
        padding: 1rem;
    }

    .settings-menu .card-header h5 {
        color: white;
        font-weight: 600;
        margin: 0;
        font-size: 1rem;
    }

    .settings-content {
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .settings-content .card-header {
        background: var(--bs-primary);
        border: none;
        padding: 1.5rem;
    }

    .settings-content .card-header h4 {
        color: white;
        font-weight: 600;
        margin: 0;
    }

    .settings-content .card-body {
        padding: 2rem;
    }

    /* List Group Styling */
    .list-group-item {
        border: none;
        padding: 1rem 1.5rem;
        transition: all 0.3s ease;
    }

    .list-group-item:hover {
        background-color: #f8f9fa;
        padding-left: 2rem;
    }

    .list-group-item.active {
        background: var(--bs-primary);
        color: white;
        border-color: transparent;
    }

    .list-group-item.active:hover {
        background: var(--bs-primary);
        filter: brightness(0.9);
    }

    /* Settings Sections */
    .settings-section {
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid #e9ecef;
    }

    .settings-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .section-title {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
    }

    /* Form Switches */
    .form-check-input:checked {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
    }

    .form-check-input:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .form-check-label {
        font-weight: 500;
        color: #2c3e50;
    }

    /* Button Styling */
    .btn {
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-primary {
        background: var(--bs-primary);
        color: white;
    }

    .btn-primary:hover {
        background: var(--bs-primary);
        filter: brightness(0.9);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    }

    .btn-lg {
        padding: 1rem 2rem;
        font-size: 1.1rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .settings-menu {
            margin-bottom: 1rem;
        }

        .card-body {
            padding: 1.5rem !important;
        }
    }

    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .settings-menu,
    .settings-content {
        animation: fadeInUp 0.6s ease;
    }

    .settings-content {
        animation-delay: 0.2s;
    }
</style>
@endsection