@extends('layouts.admin')

@section('title', 'Form Templates')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Form Templates</h3>
                <p class="text-subtitle text-muted">Manage flexible form templates</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Form Templates</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Form Templates List</h4>
                    <a href="{{ route('admin.form-templates.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Create New Form
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif <!-- Simple table with id for easy DataTables initialization -->
                <table class="table table-striped" id="formTemplatesTable">
                    <thead>
                        <tr>
                            <th data-column="0">Name</th>
                            <th data-column="1">Type</th>
                            <th data-column="2">Event</th>
                            <th data-column="3">Fields</th>
                            <th data-column="4">Payment</th>
                            <th data-column="5">Status</th>
                            <th data-column="6">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($formTemplates as $template)
                        <tr>
                            <td>{{ $template->name }}</td>
                            <td>
                                @if($template->type == 'ticket')
                                <span class="badge bg-primary">Ticket</span>
                                @elseif($template->type == 'registration')
                                <span class="badge bg-info">Registration</span>
                                @else
                                <span class="badge bg-secondary">Other</span>
                                @endif
                            </td>
                            <td>{{ $template->event->title ?? 'Event Deleted' }}</td>
                            <td>{{ $template->fields->count() }}</td>
                            <td>
                                @if($template->is_paid)
                                <span class="badge bg-info">Paid</span>
                                <span class="ms-1">Rp {{ number_format($template->payment_amount, 0, ',', '.') }}</span>
                                @else
                                <span class="badge bg-secondary">Free</span>
                                @endif
                            </td>
                            <td>
                                @if($template->is_active)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex">
                                    <a href="{{ route('admin.form-templates.fields.index', $template->id) }}"
                                        class="btn btn-sm btn-info me-1" title="Manage Fields">
                                        <i class="bi bi-list-check"></i> Fields
                                    </a>
                                    <a href="{{ route('admin.form-responses.index', ['form_template_id' => $template->id]) }}"
                                        class="btn btn-sm btn-success me-1" title="View Responses">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </a>
                                    <a href="{{ route('admin.form-templates.edit', $template->id) }}"
                                        class="btn btn-sm btn-primary me-1" title="Edit Template">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $template->id }}" title="Delete Template">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $template->id }}"
                                        action="{{ route('admin.form-templates.destroy', $template->id) }}"
                                        method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr> @empty <tr class="no-data-row">
                            <td colspan="7" class="text-center">
                                <div class="p-3">
                                    <i class="bi bi-clipboard-x fs-1 text-muted"></i>
                                    <p class="mt-3">No form templates found.</p>
                                    <a href="{{ route('admin.form-templates.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus-circle"></i> Create First Form Template
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM Content Loaded');

        // Check table structure
        const tableHeaders = document.querySelectorAll('#formTemplatesTable thead th');
        console.log('Header count:', tableHeaders.length);

        document.querySelectorAll('#formTemplatesTable tbody tr').forEach((row, index) => {
            const cells = row.querySelectorAll('td');
            console.log(`Row ${index}: ${cells.length} cells`);
        });

        if (typeof $ !== 'undefined' && typeof $.fn.DataTable !== 'undefined') {
            try {
                // First, destroy any existing DataTable instances
                if ($.fn.dataTable.isDataTable('#formTemplatesTable')) {
                    $('#formTemplatesTable').DataTable().destroy();
                }

                if ($.fn.dataTable.isDataTable('#newDataTable')) {
                    $('#newDataTable').DataTable().destroy();
                    $('#newDataTable').remove();
                }
                // Check if we have any data rows (not just the "No templates found" row)
                const hasDataRows = $('#formTemplatesTable tbody tr.no-data-row').length === 0;

                if (hasDataRows) {
                    // Only initialize DataTables if we have actual data rows
                    $('#formTemplatesTable').DataTable({
                        "paging": true,
                        "ordering": true,
                        "info": true,
                        "searching": true,
                        "columnDefs": [{
                                "targets": 6,
                                "orderable": false
                            } // Make the Actions column not sortable
                        ]
                    });
                    console.log('DataTable initialized successfully on original table');
                } else {
                    console.log('No data rows found, skipping DataTables initialization');
                }
            } catch (e) {
                console.error('DataTable initialization error:', e);
            }
        }
        // Handle delete button clicks
        $('.delete-btn').on('click', function() {
            var id = $(this).data('id');
            var templateName = $(this).closest('tr').find('td:first').text();
            var fieldCount = parseInt($(this).closest('tr').find('td:eq(3)').text());
            var responseWarning = '';

            // Enhanced warning message for templates with fields
            if (fieldCount > 0) {
                responseWarning = '<br><br>This template has <strong>' + fieldCount + ' fields</strong> that will be deleted.';
                responseWarning += '<br>All form responses submitted through this template will also be permanently deleted.';
            }

            Swal.fire({
                title: 'Delete Form Template?',
                html: "You are about to delete the form template <strong>" + templateName + "</strong>." +
                    responseWarning +
                    "<br><br>This action <strong>cannot be undone!</strong>",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        });
    });
</script>
@endpush