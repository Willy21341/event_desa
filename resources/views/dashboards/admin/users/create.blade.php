@extends('layouts.admin')

@section('title', 'Create User')

@section('page-title', 'Create New User')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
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

    /* Dark mode adjustments for role cards */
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

    /* Page header styling */
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        border: none;
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .page-header .card-body {
        position: relative;
        z-index: 2;
    }

    .page-header::before {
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

    .page-header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        z-index: 2;
    }

    .page-header-info h3 {
        margin-bottom: 0.5rem;
        font-weight: 600;
        font-size: 1.75rem;
    }

    .page-header-info p {
        margin-bottom: 0;
        opacity: 0.9;
    }

    .page-header-actions .btn {
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .page-header-actions .btn:hover {
        transform: translateY(-2px);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header-content {
            flex-direction: column;
            text-align: center;
            gap: 1.5rem;
        }

        .page-header-info h3 {
            font-size: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <!-- Page Header -->
    <section class="row mb-4">
        <div class="col-12">
            <div class="page-header card">
                <div class="card-body p-4">
                    <div class="page-header-content">
                        <div class="page-header-info">
                            <h3 class="text-white mb-2">
                                <i class="fas fa-user-plus me-2"></i>Create New User
                            </h3>
                            <p class="text-white-50">
                                Add a new user to the system with role and permissions
                            </p>
                        </div>
                        <div class="page-header-actions">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-light">
                                <i class="fas fa-arrow-left me-1"></i>
                                Back to Users
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Create Form -->
    <section class="row">
        <div class="col-lg-8 mx-auto">
            <form method="POST" action="{{ route('admin.users.store') }}" class="needs-validation" novalidate>
                @csrf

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
                                        id="name" name="name" value="{{ old('name') }}" placeholder="Full Name" required>
                                    <label for="name"><i class="bi bi-person me-1"></i>Full Name</label>
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required>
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
                                        id="user_id" name="user_id" value="{{ old('user_id') }}" placeholder="User ID" required>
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
                                <div class="role-card card h-100 text-center p-3" data-role="user">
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
                                <div class="role-card card h-100 text-center p-3" data-role="admin">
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
                                <div class="role-card card h-100 text-center p-3" data-role="super_admin">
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
                        <input type="hidden" name="role" id="role" value="{{ old('role') }}" required>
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
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="Password" required>
                                    <label for="password"><i class="bi bi-lock me-1"></i>Password</label>
                                    @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control"
                                        id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
                                    <label for="password_confirmation"><i class="bi bi-lock-fill me-1"></i>Confirm Password</label>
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
                        <i class="bi bi-person-plus me-1"></i> Create User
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

        // Set initial selection if there's an old value
        if (roleInput.value) {
            const selectedCard = document.querySelector(`[data-role="${roleInput.value}"]`);
            if (selectedCard) {
                selectedCard.classList.add('selected');
                forceSelectedStyling(selectedCard);
            }
        }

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
            if (password.value !== confirmPassword.value) {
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