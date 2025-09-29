@extends('layouts.admin')

@section('title', 'Form Responses')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Form Responses</h3>
                <p class="text-subtitle text-muted">Manage all responses submitted through your forms</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Form Responses</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Filters</h4>
                    <div>
                        <a href="{{ route('admin.qr-scanner.form-scanner') }}" class="btn btn-primary me-1">
                            <i class="bi bi-qr-code-scan"></i> QR Scanner
                        </a>
                        <div class="btn-group">
                            <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-file-earmark-excel"></i> Export
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.form-responses.export', request()->query()) }}">
                                        <i class="bi bi-file-earmark-excel"></i> Excel (.xlsx)
                                    </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.form-responses.export-csv', request()->query()) }}">
                                        <i class="bi bi-filetype-csv"></i> CSV (.csv)
                                    </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.form-responses.index') }}" method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <select name="form_template_id" class="form-select">
                                <option value="">-- All Form Templates --</option>
                                @foreach($formTemplates as $template)
                                <option value="{{ $template->id }}" {{ request('form_template_id') == $template->id ? 'selected' : '' }}>
                                    {{ $template->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <select name="event_id" class="form-select">
                                <option value="">-- All Events --</option>
                                @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <select name="status" class="form-select">
                                <option value="">-- All Statuses --</option>
                                @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('admin.form-responses.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="responsesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Registration #</th>
                                <th>Form</th>
                                <th>Event</th>
                                <th>Submitted By</th>
                                <th>Amount</th>
                                <th>Payment Status</th>
                                <th>Status</th>
                                <th>Check-In</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($formResponses as $response)
                            <tr>
                                <td>{{ $response->id }}</td>
                                <td>
                                    <strong>{{ $response->registration_number }}</strong>
                                </td>
                                <td>{{ $response->formTemplate->name }}</td>
                                <td>{{ $response->event->title }}</td>
                                <td>
                                    @if($response->user)
                                    {{ $response->user->name }}
                                    @else
                                    <span class="text-muted">Guest</span>
                                    @endif
                                </td>
                                <td>
                                    Rp {{ number_format($response->amount_paid, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($response->payment_status === 'settlement' || $response->payment_status === 'success' || $response->payment_status === 'paid')
                                    <span class="badge bg-success" data-bs-toggle="tooltip" title="Payment completed">
                                        <i class="bi bi-check-circle"></i> {{ ucfirst($response->payment_status) }}
                                    </span>
                                    @elseif($response->payment_status === 'pending')
                                    <span class="badge bg-warning" data-bs-toggle="tooltip" title="Waiting for payment">
                                        <i class="bi bi-clock"></i> Pending
                                    </span>
                                    @elseif($response->payment_status === 'expire' || $response->payment_status === 'expired' || $response->payment_status === 'failure' || $response->payment_status === 'failed')
                                    <span class="badge bg-danger" data-bs-toggle="tooltip" title="Payment {{ $response->payment_status === 'expire' || $response->payment_status === 'expired' ? 'expired' : 'failed' }}">
                                        <i class="bi bi-x-circle"></i> {{ ucfirst($response->payment_status) }}
                                    </span>
                                    @elseif($response->payment_status === 'deny' || $response->payment_status === 'denied')
                                    <span class="badge bg-danger" data-bs-toggle="tooltip" title="Payment denied">
                                        <i class="bi bi-x-circle"></i> Denied
                                    </span>
                                    @elseif($response->payment_status === 'cancel' || $response->payment_status === 'cancelled')
                                    <span class="badge bg-secondary" data-bs-toggle="tooltip" title="Payment cancelled">
                                        <i class="bi bi-x-circle"></i> Cancelled
                                    </span>
                                    @else
                                    <span class="badge bg-secondary" data-bs-toggle="tooltip" title="No payment status">
                                        <i class="bi bi-dash-circle"></i> N/A
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    @if($response->status === 'success' || $response->status === 'confirmed' || $response->status === 'paid')
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Confirmed
                                    </span>
                                    @elseif($response->status === 'pending')
                                    <span class="badge bg-warning">
                                        <i class="bi bi-clock"></i> Pending
                                    </span>
                                    @elseif($response->status === 'cancelled' || $response->status === 'failed' || $response->status === 'expired')
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle"></i> {{ ucfirst($response->status) }}
                                    </span>
                                    @else
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-dash-circle"></i> {{ ucfirst($response->status) }}
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    @if($response->checked_in_at)
                                    <span class="badge bg-success" data-bs-toggle="tooltip" title="Checked in on {{ $response->checked_in_at->format('d/m/Y H:i') }}">
                                        <i class="bi bi-check-circle"></i>
                                        {{ $response->checked_in_at->format('d/m/Y H:i') }}
                                    </span>
                                    @else
                                    <form action="{{ route('admin.form-responses.check-in', $response->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Mark as checked in">
                                            <i class="bi bi-box-arrow-in-right"></i> Check In
                                        </button>
                                    </form>
                                    @endif
                                </td>
                                <td>{{ $response->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.form-responses.show', $response->id) }}" class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.form-responses.edit', $response->id) }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="Edit response">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Delete response"
                                            onclick="if(confirm('Are you sure you want to delete this response?')) document.getElementById('delete-form-{{ $response->id }}').submit()">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <form id="delete-form-{{ $response->id }}"
                                            action="{{ route('admin.form-responses.destroy', $response->id) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="text-center">No responses found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($formResponses->hasPages())
                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-0">
                            Showing {{ $formResponses->firstItem() }} to {{ $formResponses->lastItem() }} of {{ $formResponses->total() }} results
                        </p>
                    </div>
                    <div>
                        {{ $formResponses->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .pagination {
        margin-bottom: 0;
    }

    .pagination .page-link {
        color: #6c757d;
        border-color: #dee2e6;
    }

    .pagination .page-item.active .page-link {
        background-color: #435ebe;
        border-color: #435ebe;
    }

    .pagination .page-link:hover {
        color: #435ebe;
        background-color: #e9ecef;
        border-color: #dee2e6;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Add click handlers for delete confirmations
        document.querySelectorAll('[data-delete-form]').forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                if (confirm('Are you sure you want to delete this response?')) {
                    document.getElementById(this.dataset.deleteForm).submit();
                }
            });
        });
    });
</script>
@endpush