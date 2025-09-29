@extends('layouts.admin')

@section('title', 'Create Form Response')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Create New Form Response</h3>
                <p class="text-subtitle text-muted">
                    Manually add a new form response
                </p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.form-responses.index') }}">Form
                                Responses</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Response Details</h4>
            </div>
            <div class="card-body">
                <form id="createResponseForm" action="{{ route('admin.form-responses.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="event_id">Event <span class="text-danger">*</span></label>
                                <select id="event_id" name="event_id"
                                    class="form-select @error('event_id') is-invalid @enderror" required>
                                    <option value="">-- Select Event First --</option>
                                    @foreach($events as $event)
                                    <option value="{{ $event->id }}">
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
                                <label for="form_template_id">Form Template <span class="text-danger">*</span></label>
                                <select id="form_template_id" name="form_template_id"
                                    class="form-select @error('form_template_id') is-invalid @enderror" required disabled>
                                    <option value="">-- Select Event First --</option>
                                </select>
                                @error('form_template_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="user_id">User (Optional)</label>
                                <select id="user_id" name="user_id"
                                    class="form-select @error('user_id') is-invalid @enderror">
                                    <option value="">-- Guest Submission --</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}">
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="amount_paid">Amount Paid</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" id="amount_paid" name="amount_paid"
                                                class="form-control @error('amount_paid') is-invalid @enderror"
                                                value="{{ old('amount_paid', 0) }}">
                                        </div>
                                        @error('amount_paid')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="status">Payment Status</label>
                                        <select id="status" name="status"
                                            class="form-select @error('status') is-invalid @enderror" required>
                                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>
                                                Pending</option>
                                            <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid
                                            </option>
                                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                        @error('status')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="formFields" class="mt-4">
                        <h5>Form Fields</h5>
                        <div class="alert alert-info">
                            <p class="mb-0">Select a form template above to load its fields.</p>
                        </div>
                    </div>

                    <div class="form-group d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary me-1 mb-1">Save Form Response</button>
                        <a href="{{ route('admin.form-responses.index') }}" class="btn btn-light-secondary me-1 mb-1">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const eventSelect = document.getElementById('event_id');
        const formTemplateSelect = document.getElementById('form_template_id');
        const formFields = document.getElementById('formFields');

        // Load form templates when event changes
        eventSelect.addEventListener('change', function() {
            const eventId = this.value;
            console.log('Event selected:', eventId);

            // Reset form template and fields
            formTemplateSelect.innerHTML = '<option value="">-- Select Form Template --</option>';
            formTemplateSelect.disabled = true;
            formFields.innerHTML = `
                <h5>Form Fields</h5>
                <div class="alert alert-info">
                    <p class="mb-0">Select a form template to load its fields.</p>
                </div>
            `;

            if (!eventId) {
                formTemplateSelect.innerHTML = '<option value="">-- Select Event First --</option>';
                return;
            }

            // Show loading state for form templates
            formTemplateSelect.innerHTML = '<option value="">-- Loading Templates... --</option>';

            // Load form templates for selected event
            fetch(`/admin/events/${eventId}/form-templates`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(templates => {
                    console.log('Templates loaded:', templates);

                    formTemplateSelect.innerHTML = '<option value="">-- Select Form Template --</option>';

                    if (templates.length === 0) {
                        formTemplateSelect.innerHTML = '<option value="">-- No Templates Available --</option>';
                    } else {
                        templates.forEach(template => {
                            const option = document.createElement('option');
                            option.value = template.id;
                            option.textContent = `${template.name} (${template.type})`;
                            formTemplateSelect.appendChild(option);
                        });
                        formTemplateSelect.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error loading templates:', error);
                    formTemplateSelect.innerHTML = '<option value="">-- Error Loading Templates --</option>';
                });
        });

        // Load form fields when template changes
        formTemplateSelect.addEventListener('change', function() {
            const templateId = this.value;
            console.log('Template selected:', templateId);

            if (!templateId) {
                formFields.innerHTML = `
                    <h5>Form Fields</h5>
                    <div class="alert alert-info">
                        <p class="mb-0">Select a form template to load its fields.</p>
                    </div>
                `;
                return;
            }

            // Show loading state
            formFields.innerHTML = `
                <h5>Form Fields</h5>
                <div class="alert alert-info">
                    <p class="mb-0">Loading form fields...</p>
                </div>
            `;

            // Load the form fields
            fetch(`/admin/form-templates/${templateId}/fields/json`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(fields => {
                    console.log('Fields loaded:', fields);
                    renderFormFields(fields);
                })
                .catch(error => {
                    console.error('Error details:', error);
                    formFields.innerHTML = `
                        <h5>Form Fields</h5>
                        <div class="alert alert-danger">
                            <p class="mb-0">Error loading form fields: ${error.message}</p>
                        </div>
                    `;
                });
        });

        // Render form fields based on response
        function renderFormFields(fields) {
            if (!fields || fields.length === 0) {
                formFields.innerHTML = `
                            <h5>Form Fields</h5>
                            <div class="alert alert-warning">
                                <p class="mb-0">This form template has no fields. Please add fields first.</p>
                            </div>
                        `;
                return;
            }

            let fieldsHtml = `<h5>Form Fields</h5><hr>`;

            fields.forEach(field => {
                let fieldHtml = `
                            <div class="form-group mb-4">
                                <label for="response_data[${field.name}]">
                                    ${field.label} ${field.is_required ? '<span class="text-danger">*</span>' : ''}
                                </label>
                        `;

                switch (field.type) {
                    case 'text':
                    case 'email':
                    case 'tel':
                    case 'date':
                    case 'time':
                    case 'number':
                        fieldHtml += `
                                    <input 
                                        type="${field.type}" 
                                        id="response_data[${field.name}]"
                                        name="response_data[${field.name}]"
                                        class="form-control"
                                        placeholder="${field.placeholder || ''}"
                                        ${field.is_required ? 'required' : ''}
                                    >
                                `;
                        break;

                    case 'textarea':
                        fieldHtml += `
                                    <textarea 
                                        id="response_data[${field.name}]"
                                        name="response_data[${field.name}]"
                                        class="form-control"
                                        rows="3"
                                        placeholder="${field.placeholder || ''}"
                                        ${field.is_required ? 'required' : ''}
                                    ></textarea>
                                `;
                        break;

                    case 'select':
                        fieldHtml += `
                                    <select 
                                        id="response_data[${field.name}]"
                                        name="response_data[${field.name}]"
                                        class="form-select"
                                        ${field.is_required ? 'required' : ''}
                                    >
                                        <option value="">-- Select Option --</option>
                                `;

                        if (field.options) {
                            field.options.forEach(option => {
                                fieldHtml += `<option value="${option}">${option}</option>`;
                            });
                        }

                        fieldHtml += `</select>`;
                        break;

                    case 'radio':
                        if (field.options) {
                            field.options.forEach((option, index) => {
                                fieldHtml += `
                                            <div class="form-check">
                                                <input 
                                                    type="radio"
                                                    id="response_data[${field.name}]_${index}"
                                                    name="response_data[${field.name}]"
                                                    value="${option}"
                                                    class="form-check-input"
                                                    ${field.is_required ? 'required' : ''}
                                                >
                                                <label class="form-check-label" for="response_data[${field.name}]_${index}">
                                                    ${option}
                                                </label>
                                            </div>
                                        `;
                            });
                        }
                        break;

                    case 'checkbox':
                        if (field.options) {
                            field.options.forEach((option, index) => {
                                fieldHtml += `
                                            <div class="form-check">
                                                <input 
                                                    type="checkbox"
                                                    id="response_data[${field.name}]_${index}"
                                                    name="response_data[${field.name}][]"
                                                    value="${option}"
                                                    class="form-check-input"
                                                >
                                                <label class="form-check-label" for="response_data[${field.name}]_${index}">
                                                    ${option}
                                                </label>
                                            </div>
                                        `;
                            });
                        }
                        break;

                    case 'file':
                        fieldHtml += `
                                    <input 
                                        type="file" 
                                        id="response_data[${field.name}]"
                                        name="response_data[${field.name}]"
                                        class="form-control"
                                        ${field.is_required ? 'required' : ''}
                                    >
                                `;
                        break;

                    default:
                        fieldHtml += `
                                    <input 
                                        type="text" 
                                        id="response_data[${field.name}]"
                                        name="response_data[${field.name}]"
                                        class="form-control"
                                        ${field.is_required ? 'required' : ''}
                                    >
                                `;
                }

                if (field.description) {
                    fieldHtml += `<small class="text-muted">${field.description}</small>`;
                }

                fieldHtml += `</div>`;
                fieldsHtml += fieldHtml;
            });

            formFields.innerHTML = fieldsHtml;
        }

        // Handle form submission
        document.getElementById('createResponseForm').addEventListener('submit', function(e) {
            const eventId = eventSelect.value;
            if (!eventId) {
                e.preventDefault();
                alert('Please select an event first.');
                return false;
            }

            const templateId = formTemplateSelect.value;
            if (!templateId) {
                e.preventDefault();
                alert('Please select a form template.');
                return false;
            }

            // Validation will be handled by required attributes and server-side validation
            return true;
        });
    });
</script>
@endpush