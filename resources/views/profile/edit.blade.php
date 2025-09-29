@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="container-fluid bg-primary py-5 mb-5 page-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-3 text-white animated slideInDown">Edit Profile</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center transparent-breadcrumb">
                        <li class="breadcrumb-item"><a class="text-white" href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a class="text-white" href="{{ route('profile.show') }}">Profile</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card profile-edit-card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">
                            <i class="fas fa-user-edit me-2"></i>
                            Edit Profile Information
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name" class="form-label">
                                            <i class="fas fa-user me-2"></i>Full Name
                                        </label>
                                        <input type="text"
                                            class="form-control @error('name') is-invalid @enderror"
                                            id="name"
                                            name="name"
                                            value="{{ old('name', $user->name) }}"
                                            placeholder="Enter your full name"
                                            required>
                                        @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope me-2"></i>Email Address
                                        </label>
                                        <input type="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            id="email"
                                            name="email"
                                            value="{{ old('email', $user->email) }}"
                                            placeholder="Enter your email address"
                                            required>
                                        @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            @if($user->user_id)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="user_id" class="form-label">
                                            <i class="fas fa-id-card me-2"></i>User ID
                                        </label>
                                        <input type="text"
                                            class="form-control"
                                            id="user_id"
                                            value="{{ $user->user_id }}"
                                            readonly>
                                        <small class="form-text text-muted">
                                            User ID cannot be changed
                                        </small>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-lg me-2">
                                    <i class="fas fa-save me-2"></i>Update Profile
                                </button>
                                <a href="{{ route('profile.show') }}" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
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

    /* Profile Edit Card Styling */
    .profile-edit-card {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }

    .profile-edit-card .card-header {
        background: var(--bs-primary);
        border: none;
        padding: 1.5rem;
    }

    .profile-edit-card .card-header h4 {
        color: white;
        font-weight: 600;
        margin: 0;
    }

    .profile-edit-card .card-body {
        padding: 2.5rem 2rem 2rem 2rem;
    }

    /* Form Styling */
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

    .form-control[readonly] {
        background-color: #f8f9fa;
        color: #6c757d;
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
        font-weight: 600;
    }

    .btn-primary:hover {
        background: var(--bs-primary);
        filter: brightness(0.9);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
        font-weight: 600;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
    }

    .btn-lg {
        padding: 1rem 2rem;
        font-size: 1.1rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .card-body {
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

    .profile-edit-card {
        animation: fadeInUp 0.6s ease;
    }
</style>
@endsection