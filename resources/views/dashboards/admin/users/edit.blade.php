@extends('layouts.admin')

@section('title', 'Edit User')

@section('page-title', 'Edit User')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .user-avatar {
        width: 80px;
        height: 80px;
        border: 4px solid #fff;
        border-radius: 50%;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        position: relative;
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        border-radius: 50%;
    }

    .user-avatar .avatar-text {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.5rem;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white !important;
    }

    .profile-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        border: none;
        overflow: hidden;
    }

    .profile-card .card-body {
        position: relative;
        z-index: 2;
    }

    .profile-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="white" fill-opacity="0.1"/><circle cx="80" cy="40" r="1" fill="white" fill-opacity="0.1"/><circle cx="40" cy="80" r="1" fill="white" fill-opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
        z-index: 1;
    }

    .info-card {
        border-left: 4px solid #435ebe;
        border-radius: 10px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    }

    .form-floating .form-control:focus,
    .form-floating .form-control:not(:placeholder-shown) {
        padding-top: 1.625rem;
        padding-bottom: 0.625rem;
    }

    .form-floating label {
        opacity: 0.65;
    }

    .role-card {
        transition: all 0.3s ease;
        cursor: pointer;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        background: var(--bs-card-bg);
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    }

    .role-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        border-color: #435ebe;
    }

    .role-icon {
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border-radius: 50%;
        background: rgba(67, 94, 190, 0.1);
        transition: all 0.3s ease;
    }

    .role-card:hover .role-icon {
        background: rgba(67, 94, 190, 0.2);
        transform: scale(1.1);
    }

    /* Role card selected state - Universal blue color */
    .role-card.selected {
        border-color: #435ebe !important;
        background-color: #435ebe !important;
        background: #435ebe !important;
        color: white !important;
    }

    .role-card.selected .card-title,
    .role-card.selected .card-text {
        color: white !important;
    }

    .role-card.selected .role-icon {
        background: rgba(255, 255, 255, 0.2) !important;
    }

    .role-card.selected .role-icon i {
        color: white !important;
    }

    /* Additional CSS to ensure blue color consistency in ALL scenarios */
    .role-card.selected:not(.no-override) {
        background: #435ebe !important;
        background-color: #435ebe !important;
        border-color: #435ebe !important;
        color: white !important;
    }

    /* Target all possible theme variations */
    body[data-bs-theme="dark"] .role-card.selected,
    body.theme-dark .role-card.selected,
    .dark-mode .role-card.selected,
    html.dark .role-card.selected,
    html[data-theme="dark"] .role-card.selected,
    .role-card.selected[data-theme="dark"],
    body.dark .role-card.selected {
        background: #435ebe !important;
        background-color: #435ebe !important;
        border-color: #435ebe !important;
        color: white !important;
    }

    /* Ensure text elements are white in selected state */
    .role-card.selected h5,
    .role-card.selected p,
    .role-card.selected .card-title,
    .role-card.selected .card-text,
    body.theme-dark .role-card.selected h5,
    body.theme-dark .role-card.selected p,
    body.theme-dark .role-card.selected .card-title,
    body.theme-dark .role-card.selected .card-text {
        color: white !important;
    }

    /* Stats icon in selected state */
    .role-card.selected .role-icon,
    body.theme-dark .role-card.selected .role-icon {
        background: rgba(255, 255, 255, 0.2) !important;
    }

    .role-card.selected .role-icon i,
    body.theme-dark .role-card.selected .role-icon i {
        color: white !important;
    }

    /* Dark mode specific base styles */
    body.theme-dark .role-card {
        background: var(--bs-dark);
        border-color: rgba(255, 255, 255, 0.1);
    }

    body.theme-dark .role-card:hover {
        border-color: #435ebe;
        background: var(--bs-gray-800);
    }

    body.theme-dark .role-icon {
        background: rgba(67, 94, 190, 0.2);
    }

    body.theme-dark .role-card:hover .role-icon {
        background: rgba(67, 94, 190, 0.3);
    }

    /* Universal selected state - overrides everything */
    .role-card.selected,
    body.theme-dark .role-card.selected,
    [data-bs-theme="dark"] .role-card.selected,
    .dark .role-card.selected,
    html[data-theme="dark"] .role-card.selected {
        background-color: #435ebe !important;
        background: #435ebe !important;
        border-color: #435ebe !important;
        color: white !important;
    }

    .role-card.selected *,
    body.theme-dark .role-card.selected *,
    [data-bs-theme="dark"] .role-card.selected *,
    .dark .role-card.selected *,
    html[data-theme="dark"] .role-card.selected * {
        color: white !important;
    }

    .role-card.selected .role-icon,
    body.theme-dark .role-card.selected .role-icon,
    [data-bs-theme="dark"] .role-card.selected .role-icon,
    .dark .role-card.selected .role-icon,
    html[data-theme="dark"] .role-card.selected .role-icon {
        background: rgba(255, 255, 255, 0.2) !important;
    }

    /* Badge improvements for dark mode */
    .profile-meta .badge.bg-light {
        background: rgba(255, 255, 255, 0.9) !important;
        color: #333 !important;
    }

    body.theme-dark .profile-meta .badge.bg-light {
        background: rgba(255, 255, 255, 0.15) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* Page-specific styles */
    .profile-header-content {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        position: relative;
        z-index: 2;
    }

    .profile-info {
        flex: 1;
        min-width: 0;
    }

    .profile-info h3 {
        margin-bottom: 0.5rem;
        font-weight: 600;
        font-size: 1.75rem;
        line-height: 1.2;
    }

    .profile-info p {
        margin-bottom: 0.75rem;
        opacity: 0.9;
        font-size: 1rem;
    }

    .profile-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        flex-shrink: 0;
    }

    .profile-actions .btn {
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .profile-actions .btn:hover {
        transform: translateY(-2px);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .user-avatar {
            width: 60px;
            height: 60px;
        }

        .user-avatar .avatar-text {
            font-size: 1.25rem;
        }

        .profile-info h3 {
            font-size: 1.5rem;
        }

        .profile-header-content {
            flex-direction: column;
            text-align: center;
            gap: 1.5rem;
        }

        .profile-actions {
            justify-content: center;
            width: 100%;
        }

        .profile-actions .btn {
            flex: 1;
            min-width: 120px;
        }
    }

    @media (max-width: 576px) {
        .profile-actions {
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <!-- Profile Header -->
    <section class="row mb-4">
        <div class="col-12">
            <div class="profile-card card">
                <div class="card-body p-4">
                    <div class="profile-header-content">
                        <!-- Avatar -->
                        <div class="user-avatar">
                            @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}"
                                alt="{{ $user->name }}">
                            @else
                            <div class="avatar-text">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            @endif
                        </div>

                        <!-- User Info -->
                        <div class="profile-info flex-grow-1">
                            <h3 class="text-white mb-2">Edit User: {{ $user->name }}</h3>
                            <p class="text-white-50 mb-3">
                                <i class="fas fa-envelope me-2"></i>{{ $user->email }}
                            </p>

                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                @php
                                $roleColors = [
                                'super_admin' => 'bg-danger',
                                'admin' => 'bg-warning text-dark',
                                'user' => 'bg-info'
                                ];
                                @endphp
                                <span class="badge {{ $roleColors[$user->role] ?? 'bg-secondary' }}">
                                    <i class="fas fa-user-shield me-1"></i>
                                    Current: {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>

                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-calendar me-1"></i>
                                    Member since {{ $user->created_at->format('M Y') }}
                                </span>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="profile-actions">
                            <a href="{{ route('admin.users.show', $user) }}"
                                class="btn btn-light btn-sm">
                                <i class="fas fa-eye me-1"></i>
                                View Profile
                            </a>

                            <a href="{{ route('admin.users.index') }}"
                                class="btn btn-outline-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>
                                Back to Users
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Edit Form -->
    <section class="row">
        <div class="col-lg-8 mx-auto">
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="needs-validation" novalidate>
                @csrf
                @method('PUT')

                <!-- User Information Section -->
                <div class="info-card card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Current Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label text-muted small">User ID</label>
                                    <div class="p-2 bg-light rounded">
                                        <code class="text-primary">{{ $user->user_id }}</code>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label text-muted small">Member Since</label>
                                    <div class="p-2 bg-light rounded">
                                        {{ $user->created_at->format('M d, Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal Information Section -->
                <div class="info-card card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-person-circle me-2"></i>Personal Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="Full Name" required>
                                    <label for="name"><i class="bi bi-person me-1"></i>Full Name</label>
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Email Address" required>
                                    <label for="email"><i class="bi bi-envelope me-1"></i>Email Address</label>
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('user_id') is-invalid @enderror"
                                        id="user_id" name="user_id" value="{{ old('user_id', $user->user_id) }}" placeholder="User ID" required>
                                    <label for="user_id"><i class="bi bi-card-text me-1"></i>User ID</label>
                                    <div class="form-text">Unique identifier for login</div>
                                    @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Role Selection Section -->
                <div class="info-card card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-shield-check me-2"></i>Role & Permissions</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="role-card card h-100 text-center p-3 {{ old('role', $user->role) == 'user' ? 'selected' : '' }}" data-role="user">
                                    <div class="card-body">
                                        <div class="role-icon mb-3">
                                            <i class="bi-person fs-1 text-primary"></i>
                                        </div>
                                        <h6 class="card-title mb-2">Regular User</h6>
                                        <p class="card-text small text-muted mb-0">Basic access to user features</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="role-card card h-100 text-center p-3 {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}" data-role="admin">
                                    <div class="card-body">
                                        <div class="role-icon mb-3">
                                            <i class="bi-person-gear fs-1 text-warning"></i>
                                        </div>
                                        <h6 class="card-title mb-2">Administrator</h6>
                                        <p class="card-text small text-muted mb-0">Full admin panel access</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="role-card card h-100 text-center p-3 {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}" data-role="super_admin">
                                    <div class="card-body">
                                        <div class="role-icon mb-3">
                                            <i class="bi-shield-fill-check fs-1 text-danger"></i>
                                        </div>
                                        <h6 class="card-title mb-2">Super Admin</h6>
                                        <p class="card-text small text-muted mb-0">Complete system control</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="role" id="role" value="{{ old('role', $user->role) }}" required>
                        @error('role')
                        <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Security Section -->
                <div class="info-card card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-key me-2"></i>Security Settings</h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Leave password fields empty to keep current password
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="New Password">
                                    <label for="password"><i class="bi bi-lock me-1"></i>New Password</label>
                                    @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control"
                                        id="password_confirmation" name="password_confirmation" placeholder="Confirm New Password">
                                    <label for="password_confirmation"><i class="bi bi-lock-fill me-1"></i>Confirm New Password</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-arrow-left me-1"></i> Back to Users
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-circle me-1"></i> Update User
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Role card selection
        const roleCards = document.querySelectorAll('.role-card');
        const roleInput = document.getElementById('role');

        roleCards.forEach(card => {
            card.addEventListener('click', function() {
                // Remove selected class from all cards
                roleCards.forEach(c => {
                    c.classList.remove('selected');
                    // Force remove any inline styles that might override
                    c.style.removeProperty('background-color');
                    c.style.removeProperty('background');
                    c.style.removeProperty('border-color');
                    c.style.removeProperty('color');
                });

                // Add selected class to clicked card
                this.classList.add('selected');

                // Apply consistent blue styling regardless of theme
                this.style.setProperty('background', '#435ebe', 'important');
                this.style.setProperty('background-color', '#435ebe', 'important');
                this.style.setProperty('border-color', '#435ebe', 'important');
                this.style.setProperty('color', 'white', 'important');

                // Also style child elements
                const cardTitle = this.querySelector('.card-title');
                const cardText = this.querySelector('.card-text');
                const roleIcon = this.querySelector('.role-icon');

                if (cardTitle) cardTitle.style.setProperty('color', 'white', 'important');
                if (cardText) cardText.style.setProperty('color', 'white', 'important');
                if (roleIcon) {
                    roleIcon.style.setProperty('background', 'rgba(255, 255, 255, 0.2)', 'important');
                    const icon = roleIcon.querySelector('i');
                    if (icon) icon.style.setProperty('color', 'white', 'important');
                }

                // Set the hidden input value
                roleInput.value = this.dataset.role;
            });
        });

        // Function to force blue styling on selected card
        function forceSelectedStyling(card) {
            if (card && card.classList.contains('selected')) {
                card.style.setProperty('background', '#435ebe', 'important');
                card.style.setProperty('background-color', '#435ebe', 'important');
                card.style.setProperty('border-color', '#435ebe', 'important');
                card.style.setProperty('color', 'white', 'important');

                // Style child elements
                const cardTitle = card.querySelector('.card-title');
                const cardText = card.querySelector('.card-text');
                const roleIcon = card.querySelector('.role-icon');

                if (cardTitle) cardTitle.style.setProperty('color', 'white', 'important');
                if (cardText) cardText.style.setProperty('color', 'white', 'important');
                if (roleIcon) {
                    roleIcon.style.setProperty('background', 'rgba(255, 255, 255, 0.2)', 'important');
                    const icon = roleIcon.querySelector('i');
                    if (icon) icon.style.setProperty('color', 'white', 'important');
                }
            }
        }

        // Ensure initially selected card has correct styling
        const initialSelected = document.querySelector('.role-card.selected');
        forceSelectedStyling(initialSelected);

        // Watch for theme changes and reapply styling
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' &&
                    (mutation.attributeName === 'class' || mutation.attributeName === 'data-bs-theme')) {
                    const selected = document.querySelector('.role-card.selected');
                    forceSelectedStyling(selected);
                }
            });
        });

        // Observe changes on body and html for theme switches
        observer.observe(document.body, {
            attributes: true,
            attributeFilter: ['class', 'data-bs-theme']
        });
        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class', 'data-bs-theme', 'data-theme']
        });

        // Form validation
        const form = document.querySelector('.needs-validation');
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity() || !roleInput.value) {
                event.preventDefault();
                event.stopPropagation();

                if (!roleInput.value) {
                    alert('Please select a role for the user.');
                }
            }
            form.classList.add('was-validated');
        });

        // Password confirmation validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('password_confirmation');

        function validatePassword() {
            if (password.value && password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity("Passwords don't match");
            } else {
                confirmPassword.setCustomValidity('');
            }
        }

        password.addEventListener('change', validatePassword);
        confirmPassword.addEventListener('keyup', validatePassword);
    });
</script>
@endpush