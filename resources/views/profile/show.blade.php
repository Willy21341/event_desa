@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container-fluid bg-primary py-5 mb-5 page-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-3 text-white animated slideInDown">My Profile</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center transparent-breadcrumb">
                        <li class="breadcrumb-item"><a class="text-white" href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Profile</li>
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
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <!-- Profile Information Card -->
                <div class="card profile-card mb-4">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">
                                <i class="fas fa-user-circle me-2"></i>
                                Profile Information
                            </h4>
                            <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-edit me-1"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Profile Avatar Section -->
                            <div class="col-lg-4 col-md-5">
                                <div class="profile-sidebar text-center">
                                    <div class="profile-avatar-container mb-4">
                                        <div class="profile-avatar">
                                            <i class="fas fa-user-circle"></i>
                                        </div>
                                    </div>
                                    <div class="profile-info">
                                        <h4 class="profile-name">{{ $user->name }}</h4>
                                        <p class="profile-role">
                                            <span class="badge role-badge bg-primary">
                                                <i class="fas fa-user me-1"></i>
                                                {{ ucfirst($user->role ?? 'User') }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Profile Details Section -->
                            <div class="col-lg-8 col-md-7">
                                <div class="profile-details">
                                    <h5 class="section-title">Detail Information</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="info-group">
                                                <label class="info-label">
                                                    <i class="fas fa-user me-2"></i>Full Name
                                                </label>
                                                <p class="info-value">{{ $user->name }}</p>
                                            </div>
                                            <div class="info-group">
                                                <label class="info-label">
                                                    <i class="fas fa-envelope me-2"></i>Email
                                                </label>
                                                <p class="info-value">{{ $user->email }}</p>
                                            </div>
                                            @if($user->user_id)
                                            <div class="info-group">
                                                <label class="info-label">
                                                    <i class="fas fa-id-card me-2"></i>User ID
                                                </label>
                                                <p class="info-value">{{ $user->user_id }}</p>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-group">
                                                <label class="info-label">
                                                    <i class="fas fa-calendar-plus me-2"></i>Member Since
                                                </label>
                                                <p class="info-value">{{ $user->created_at->format('d M Y, H:i') }}</p>
                                            </div>
                                            <div class="info-group">
                                                <label class="info-label">
                                                    <i class="fas fa-clock me-2"></i>Last Updated
                                                </label>
                                                <p class="info-value">{{ $user->updated_at->format('d M Y, H:i') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Password Change Section -->
                <div class="card password-card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">
                            <i class="fas fa-lock me-2"></i>
                            Change Password
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.password.update') }}" method="POST" class="password-form">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group mb-3">
                                        <label for="current_password" class="form-label">
                                            <i class="fas fa-key me-2"></i>Current Password
                                        </label>
                                        <input type="password"
                                            class="form-control @error('current_password') is-invalid @enderror"
                                            id="current_password"
                                            name="current_password"
                                            placeholder="Enter current password"
                                            required>
                                        @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group mb-3">
                                        <label for="new_password" class="form-label">
                                            <i class="fas fa-lock me-2"></i>New Password
                                        </label>
                                        <input type="password"
                                            class="form-control @error('new_password') is-invalid @enderror"
                                            id="new_password"
                                            name="new_password"
                                            placeholder="Enter new password"
                                            required>
                                        @error('new_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Password must be at least 8 characters
                                        </small>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group mb-3">
                                        <label for="new_password_confirmation" class="form-label">
                                            <i class="fas fa-check-square me-2"></i>Confirm New Password
                                        </label>
                                        <input type="password"
                                            class="form-control"
                                            id="new_password_confirmation"
                                            name="new_password_confirmation"
                                            placeholder="Confirm new password"
                                            required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i>Update Password
                                </button>
                            </div>
                        </form>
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

    /* Profile Card Styling */
    .profile-card {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .profile-card .card-header {
        background: var(--bs-primary);
        border: none;
        padding: 1.5rem;
    }

    .profile-card .card-header h4 {
        color: white;
        font-weight: 600;
        margin: 0;
    }

    .profile-card .card-body {
        padding: 3rem 2rem 2rem 2rem;
    }

    /* Profile Sidebar */
    .profile-sidebar {
        border-right: 1px solid #e9ecef;
        padding-right: 2rem;
        padding-top: 1rem;
    }

    .profile-avatar-container {
        position: relative;
        display: inline-block;
        margin-top: 1rem;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        background: var(--bs-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        box-shadow: 0 8px 25px rgba(13, 110, 253, 0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .profile-avatar:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(13, 110, 253, 0.4);
    }

    .profile-avatar i {
        font-size: 3rem;
        color: white;
    }

    .profile-name {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 0.5rem;
        font-size: 1.5rem;
    }

    .profile-role {
        margin-bottom: 0;
    }

    .role-badge {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: 500;
    }

    /* Profile Details */
    .profile-details {
        padding-left: 2rem;
        padding-top: 1rem;
    }

    .section-title {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 0.5rem;
    }

    .info-group {
        margin-bottom: 1.5rem;
    }

    .info-label {
        display: block;
        font-weight: 600;
        color: var(--bs-primary);
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .info-value {
        margin: 0;
        color: #2c3e50;
        font-size: 1rem;
        padding: 0.5rem 0;
    }

    /* Password Card */
    .password-card {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }

    .password-card .card-header {
        background: var(--bs-primary);
        border: none;
        padding: 1.5rem;
    }

    .password-card .card-header h4 {
        color: white;
        font-weight: 600;
        margin: 0;
    }

    .password-card .card-body {
        padding: 2.5rem 2rem 2rem 2rem;
    }

    /* Form Styling */
    .password-form {
        margin-top: 1rem;
    }

    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .form-control {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        transform: translateY(-2px);
    }

    .form-control::placeholder {
        color: #adb5bd;
    }

    /* Button Styling */
    .btn {
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-light {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .btn-light:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
        transform: translateY(-2px);
    }

    .btn-primary {
        background: var(--bs-primary);
        color: white;
        font-weight: 600;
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

    /* Badge Styling */
    .badge {
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        font-weight: 500;
    }

    .badge.bg-success {
        background: linear-gradient(135deg, #00b894 0%, #00cec9 100%) !important;
    }

    .badge.bg-warning {
        background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%) !important;
    }

    .badge.bg-primary {
        background: var(--bs-primary) !important;
    }

    /* Alert Styling */
    .alert {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .alert-success {
        background: linear-gradient(135deg, #198754 0%, #20c997 100%);
        color: white;
    }

    .alert-success .btn-close {
        filter: brightness(0) invert(1);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .profile-sidebar {
            border-right: none;
            border-bottom: 1px solid #e9ecef;
            padding-right: 0;
            padding-bottom: 2rem;
            margin-bottom: 2rem;
            padding-top: 1rem;
        }

        .profile-details {
            padding-left: 0;
            padding-top: 1rem;
        }

        .card-body {
            padding: 2rem 1.5rem 1.5rem 1.5rem !important;
        }

        .password-card .card-body {
            padding: 2rem 1.5rem 1.5rem 1.5rem !important;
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

    .profile-card,
    .password-card {
        animation: fadeInUp 0.6s ease;
    }

    .password-card {
        animation-delay: 0.2s;
    }
</style>
@endsection