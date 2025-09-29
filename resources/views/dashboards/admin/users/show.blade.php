@extends('layouts.admin')

@section('title', 'User Details')

@section('page-title', 'User Profile')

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

    .stat-card {
        transition: all 0.3s ease;
        border-radius: 10px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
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
        /* Prevent overflow */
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

    .profile-meta {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .profile-meta .badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 500;
        font-size: 0.875rem;
        white-space: nowrap;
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

        .profile-meta {
            justify-content: center;
        }

        .profile-meta .badge {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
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
                            <h3 class="text-white mb-2">{{ $user->name }}</h3>
                            <p class="text-white-50 mb-3">
                                <i class="fas fa-envelope me-2"></i>{{ $user->email }}
                            </p>

                            <div class="profile-meta">
                                @php
                                $roleColors = [
                                'super_admin' => 'bg-danger',
                                'admin' => 'bg-warning',
                                'user' => 'bg-info'
                                ];
                                @endphp
                                <span class="badge {{ $roleColors[$user->role] ?? 'bg-secondary' }}">
                                    <i class="fas fa-user-shield me-1"></i>
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>

                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-calendar me-1"></i>
                                    Bergabung {{ $user->created_at->format('M Y') }}
                                </span>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="profile-actions">
                            <a href="{{ route('admin.users.edit', $user) }}"
                                class="btn btn-light btn-sm">
                                <i class="fas fa-edit me-1"></i>
                                Edit
                            </a>

                            @if($user->role !== 'super_admin')
                            <button type="button"
                                class="btn btn-danger btn-sm"
                                onclick="confirmDelete('{{ $user->id }}', '{{ $user->name }}')">
                                <i class="fas fa-trash me-1"></i>
                                Hapus
                            </button>
                            @endif

                            <a href="{{ route('admin.users.index') }}"
                                class="btn btn-outline-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- User Details -->
    <section class="row">
        <div class="col-lg-8">
            <!-- Account Information -->
            <div class="info-card card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Account Information</h5>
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
                                <label class="form-label text-muted small">Database ID</label>
                                <div class="p-2 bg-light rounded">
                                    #{{ $user->id }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Full Name</label>
                                <div class="p-2 bg-light rounded">
                                    {{ $user->name }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Email Address</label>
                                <div class="p-2 bg-light rounded">
                                    <a href="mailto:{{ $user->email }}" class="text-decoration-none">
                                        {{ $user->email }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role & Permissions -->
            <div class="info-card card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-shield-check me-2"></i>Role & Permissions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Current Role</label>
                                <div class="p-3 bg-light rounded">
                                    @if($user->role == 'super_admin')
                                    <div class="d-flex align-items-center">
                                        <div class="stats-icon red me-3" style="width: 40px; height: 40px;">
                                            <i class="bi-shield-fill-check"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Super Administrator</h6>
                                            <small class="text-muted">Complete system control</small>
                                        </div>
                                    </div>
                                    @elseif($user->role == 'admin')
                                    <div class="d-flex align-items-center">
                                        <div class="stats-icon yellow me-3" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person-gear"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Administrator</h6>
                                            <small class="text-muted">Full admin panel access</small>
                                        </div>
                                    </div>
                                    @else
                                    <div class="d-flex align-items-center">
                                        <div class="stats-icon blue me-3" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Regular User</h6>
                                            <small class="text-muted">Basic user access</small>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Permissions</label>
                                <div class="p-3 bg-light rounded">
                                    @if($user->role == 'super_admin')
                                    <div class="d-flex flex-column gap-1">
                                        <span class="badge bg-success">✓ User Management</span>
                                        <span class="badge bg-success">✓ Admin Panel Access</span>
                                        <span class="badge bg-success">✓ System Configuration</span>
                                    </div>
                                    @elseif($user->role == 'admin')
                                    <div class="d-flex flex-column gap-1">
                                        <span class="badge bg-success">✓ Admin Panel Access</span>
                                        <span class="badge bg-success">✓ Content Management</span>
                                        <span class="badge bg-secondary">✗ User Management</span>
                                    </div>
                                    @else
                                    <div class="d-flex flex-column gap-1">
                                        <span class="badge bg-success">✓ Basic User Access</span>
                                        <span class="badge bg-secondary">✗ Admin Panel</span>
                                        <span class="badge bg-secondary">✗ User Management</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Account Statistics -->
            <div class="stat-card card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Account Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Member Since</span>
                                <strong>{{ $user->created_at->format('M d, Y') }}</strong>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Days Active</span>
                                <strong>{{ $user->created_at->diffInDays(now()) }} days</strong>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Last Updated</span>
                                <strong>{{ $user->updated_at->format('M d, Y') }}</strong>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Account Status</span>
                                <span class="badge bg-success">Active</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-lightning me-2"></i>Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                            <i class="bi bi-pencil me-2"></i> Edit User
                        </a>
                        @if($user->id !== auth()->id())
                        <button class="btn btn-outline-danger" onclick="confirmDelete()">
                            <i class="bi bi-trash me-2"></i> Delete User
                        </button>
                        @endif
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i> Back to Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@if($user->id !== auth()->id())
@push('scripts')
<script>
    function confirmDelete() {
        if (confirm(`Are you sure you want to delete user "{{ $user->name }}"?\n\nThis action cannot be undone.`)) {
            // Create and submit delete form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.users.destroy", $user) }}';

            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';

            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';

            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endpush
@endif