@extends('layouts.admin')

@section('title', 'Form Fields - ' . $formTemplate->name)

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Form Fields: {{ $formTemplate->name }}</h3>
                <p class="text-subtitle text-muted">Manage fields for {{ ucfirst($formTemplate->type) }} form template
                </p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.form-templates.index') }}">Form
                                Templates</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Fields</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12 col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Template Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Name:</label>
                            <p class="font-bold">{{ $formTemplate->name }}</p>
                        </div>
                        <div class="form-group">
                            <label>Type:</label>
                            <p>
                                @if($formTemplate->type == 'ticket')
                                <span class="badge bg-primary">Ticket</span>
                                @elseif($formTemplate->type == 'registration')
                                <span class="badge bg-info">Registration</span>
                                @else
                                <span class="badge bg-secondary">Other</span>
                                @endif
                            </p>
                        </div>
                        <div class="form-group">
                            <label>Event:</label>
                            <p>{{ $formTemplate->event->title }}</p>
                        </div>
                        <div class="form-group">
                            <label>Description:</label>
                            <p>{{ $formTemplate->description ?: 'No description provided.' }}</p>
                        </div>
                        <div class="form-group">
                            <label>Status:</label>
                            <p>
                                @if($formTemplate->is_active)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-danger">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">Fields List</h4>
                        <a href="{{ route('admin.form-templates.fields.create', $formTemplate->id) }}"
                            class="btn btn-primary">
                            <i class="bi bi-plus"></i> Add Field
                        </a>
                    </div>
                    <div class="card-body">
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

                        @if($formTemplate->event && $formTemplate->event->isVideoContest())

                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped" id="fieldsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Label</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Required</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($fields as $index => $field)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $field->label }}</td>
                                        <td><code>{{ $field->name }}</code></td>
                                        <td>{{ ucfirst($field->type) }}</td>
                                        <td>
                                            @if($field->is_required)
                                            <span class="badge bg-danger">Required</span>
                                            @else
                                            <span class="badge bg-light-secondary">Optional</span>
                                            @endif
                                            @if($field->is_system_field)
                                            <span class="badge bg-warning">System</span>
                                            @endif
                                            @if(in_array($field->name, ['participant_name', 'participant_email', 'participant_phone']))
                                            <span class="badge bg-info">Core</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group mb-1">
                                                @php
                                                $isCoreField = in_array($field->name, ['participant_name', 'participant_email', 'participant_phone']);
                                                $isSystemField = $field->is_system_field;
                                                $isProtected = $isCoreField || $isSystemField;
                                                @endphp

                                                @if(!$isProtected)
                                                <a href="{{ route('admin.form-fields.edit', $field->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger delete-field-btn"
                                                    data-id="{{ $field->id }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                                @elseif($isCoreField)
                                                <a href="{{ route('admin.form-fields.edit', $field->id) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Edit label/description only">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <span class="btn btn-sm btn-outline-secondary disabled" title="Core notification field - cannot be deleted">
                                                    <i class="bi bi-shield-lock"></i>
                                                </span>
                                                @else
                                                <span class="btn btn-sm btn-secondary disabled" title="System field cannot be modified">
                                                    <i class="bi bi-lock"></i> Protected
                                                </span>
                                                @endif
                                            </div>
                                            @if($isCoreField)
                                            <small class="d-block text-muted mt-1">
                                                <i class="bi bi-envelope-at"></i> Required for email & WhatsApp notifications
                                            </small>
                                            @elseif($isSystemField)
                                            <small class="d-block text-muted mt-1">
                                                <i class="bi bi-info-circle"></i> Required for video contest
                                            </small>
                                            @endif
                                            <i class="bi bi-trash"></i>
                                            </button>
                                            <form id="delete-form-{{ $field->id }}"
                                                action="{{ route('admin.form-fields.destroy', $field->id) }}"
                                                method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                        </div>
                        </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No fields defined yet. <a
                                    href="{{ route('admin.form-templates.fields.create', $formTemplate->id) }}">Add
                                    your first field</a>.
                            </td>
                        </tr>
                        @endforelse
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
</div>
</section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof $ !== 'undefined' && typeof $.fn.DataTable !== 'undefined') {
            console.log('Initializing fields DataTable');
            try {
                // Check table structure before initialization
                const headerCols = $('#fieldsTable thead tr th').length;
                console.log('Fields table - Header columns:', headerCols);

                // Check each row for proper column count
                $('#fieldsTable tbody tr').each(function(index) {
                    const rowCols = $(this).find('td').length;
                    console.log(`Row ${index} columns:`, rowCols);

                    // Automatically fix rows with incorrect column count
                    if (rowCols !== headerCols && rowCols > 0) { // Only fix if it's not an empty indicator row
                        console.warn(`Fixing row ${index} column count: ${rowCols} vs expected ${headerCols}`);

                        // Add missing cells or remove extra ones
                        if (rowCols < headerCols) {
                            for (let i = rowCols; i < headerCols; i++) {
                                $(this).append('<td>-</td>');
                            }
                        } else if (rowCols > headerCols) {
                            $(this).find('td').slice(headerCols).remove();
                        }
                    }
                });

                // Destroy existing DataTable if it exists
                if ($.fn.dataTable.isDataTable('#fieldsTable')) {
                    $('#fieldsTable').DataTable().destroy();
                }

                // Initialize with simple config
                $('#fieldsTable').DataTable({
                    "paging": true,
                    "searching": true,
                    "info": true,
                    "columnDefs": [{
                            "width": "5%",
                            "targets": 0
                        }, // # column
                        {
                            "orderable": false,
                            "targets": 5
                        } // Actions column
                    ]
                });
            } catch (e) {
                console.error('DataTable initialization error:', e);
            }

            // Handle delete button clicks
            $('.delete-field-btn').on('click', function() {
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You are about to delete this form field. This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            });
        } else {
            console.error('jQuery or DataTables not loaded');
        }
    });
</script>
@endpush