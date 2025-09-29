@extends('layouts.admin')

@section('title', 'Create Form Template')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Create Form Template</h3>
                <p class="text-subtitle text-muted">Create a new flexible form template</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.form-templates.index') }}">Form
                                Templates</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Template Details</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.form-templates.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" id="name" class="form-control @error('name') is-invalid @enderror"
                                    name="name" value="{{ old('name') }}" required>
                                @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group mt-3">
                                <label for="type">Type</label>
                                <select id="type" class="form-select @error('type') is-invalid @enderror" name="type"
                                    required>
                                    @foreach($types as $value => $label)
                                    <option value="{{ $value }}" {{ old('type') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group mt-3">
                                <label for="event_id">Event</label>
                                <select id="event_id" class="form-select @error('event_id') is-invalid @enderror"
                                    name="event_id" required>
                                    <option value="">Select Event</option>
                                    @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->title }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('event_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description"
                                    class="form-control @error('description') is-invalid @enderror" name="description"
                                    rows="5">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                    value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>

                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" id="is_paid" name="is_paid"
                                    value="1" {{ old('is_paid') == '1' ? 'checked' : '' }} onchange="togglePaymentAmount()">
                                <label class="form-check-label" for="is_paid">Requires Payment</label>
                            </div>

                            <div class="form-group mt-3" id="payment_amount_container" style="display: none;">
                                <label for="payment_amount">Payment Amount (IDR)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" id="payment_amount" class="form-control @error('payment_amount') is-invalid @enderror"
                                        name="payment_amount" value="{{ old('payment_amount', 0) }}" step="1000" min="0">
                                </div>
                                @error('payment_amount')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Auto-Generated Fields Information -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h6 class="alert-heading">
                                    <i class="bi bi-info-circle"></i> Auto-Generated System Fields
                                </h6>
                                <p class="mb-2">The following <strong>core notification fields</strong> will be automatically created for this form template:</p>
                                <ul class="mb-2">
                                    <li><strong>Nama Lengkap Peserta</strong> (participant_name) - Text field, required</li>
                                    <li><strong>Email Peserta</strong> (participant_email) - Email field</li>
                                    <li><strong>No. WhatsApp Peserta</strong> (participant_phone) - Phone field</li>
                                </ul>
                                <small class="text-muted">
                                    <i class="bi bi-shield-lock"></i> These fields are protected and cannot be deleted as they are required for email and WhatsApp notifications to work properly.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary me-1 mb-1">Create & Add Fields</button>
                        <a href="{{ route('admin.form-templates.index') }}"
                            class="btn btn-light-secondary mb-1">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function togglePaymentAmount() {
        const isPaid = document.getElementById('is_paid').checked;
        const paymentAmountContainer = document.getElementById('payment_amount_container');

        if (isPaid) {
            paymentAmountContainer.style.display = 'block';
        } else {
            paymentAmountContainer.style.display = 'none';
            document.getElementById('payment_amount').value = 0;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize on page load
        togglePaymentAmount();
    });
</script>
@endpush