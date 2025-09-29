@extends('layouts.admin')

@php
// Define the selected ticket ID variable for use throughout the template
$selectedTicketId = request()->get('ticket_id');
@endphp

@section('title', 'Ticket Bookings')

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

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Ticket Bookings</h3>
                <p class="text-subtitle text-muted">Manage and track all event ticket reservations</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ticket Bookings</li>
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
                        <a href="{{ route('admin.qr-scanner.ticket-scanner') }}" class="btn btn-primary me-1">
                            <i class="bi bi-qr-code-scan"></i> QR Scanner
                        </a>
                        <div class="btn-group">
                            <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-file-earmark-excel"></i> Export
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.ticket-bookings.export', request()->query()) }}">
                                        <i class="bi bi-file-earmark-excel"></i> Excel (.xlsx)
                                    </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.ticket-bookings.export-csv', request()->query()) }}">
                                        <i class="bi bi-filetype-csv"></i> CSV (.csv)
                                    </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.ticket-bookings.index') }}" method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <select class="form-select" id="event_id" name="event_id">
                                <option value="">-- All Events --</option>
                                @foreach(\App\Models\Event::orderBy('title')->get() as $event)
                                <option value="{{ $event->id }}" {{ request()->get('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <select class="form-select" id="ticket_id" name="ticket_id">
                                <option value="">-- All Tickets --</option>
                                @foreach(\App\Models\Ticket::orderBy('name')->get() as $ticket)
                                <option value="{{ $ticket->id }}"
                                    {{ $selectedTicketId == $ticket->id ? 'selected' : '' }}>
                                    {{ $ticket->name }} ({{ $ticket->event->title ?? 'No Event' }})
                                </option>
                                @endforeach
                            </select>

                            <!-- Hidden div to store ticket data for JavaScript -->
                            <div id="ticket-data-container" class="d-none">
                                @foreach(\App\Models\Ticket::orderBy('name')->get() as $ticket)
                                <div class="ticket-option-data"
                                    data-id="{{ $ticket->id }}"
                                    data-name="{{ $ticket->name }}"
                                    data-event="{{ $ticket->event->title ?? 'No Event' }}"></div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('admin.ticket-bookings.index') }}" class="btn btn-secondary">Reset</a>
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
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Registration No.</th>
                                <th>Event</th>
                                <th>Ticket</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Amount Paid</th>
                                <th>Created At</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($registrations as $registration)
                            <tr class="align-middle">
                                <td>{{ $registration->id }}</td>
                                <td>
                                    <span class="fw-bold">{{ $registration->registration_number }}</span>
                                </td>
                                <td>{{ $registration->event->title ?? 'N/A' }}</td>
                                <td>{{ $registration->ticket->name ?? 'N/A' }}</td>
                                <td>{{ $registration->full_name }}</td>
                                <td>{{ $registration->email }}</td>
                                <td>
                                    <span class="badge bg-{{ $registration->status_color }} rounded-pill">
                                        {{ ucfirst($registration->status) }}
                                    </span>
                                </td>
                                <td>{{ number_format($registration->amount_paid, 0, ',', '.') }}</td>
                                <td>{{ $registration->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('admin.ticket-bookings.show', ['ticket_booking' => $registration->id]) }}"
                                            class="btn btn-sm btn-info text-white" data-bs-toggle="tooltip" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.ticket-bookings.edit', ['ticket_booking' => $registration->id]) }}"
                                            class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $registration->id }}"
                                            data-bs-toggle="tooltip" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Delete Modal -->
                            <div class="modal fade text-left" id="deleteModal{{ $registration->id }}" tabindex="-1"
                                role="dialog" aria-labelledby="deleteModalLabel{{ $registration->id }}"
                                aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.ticket-bookings.destroy', ['ticket_booking' => $registration->id]) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger">
                                                <h5 class="modal-title white"
                                                    id="deleteModalLabel{{ $registration->id }}">
                                                    Delete Ticket Booking
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center mb-4">
                                                    <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                                                </div>
                                                <p class="text-center">Are you sure you want to delete this booking?</p>
                                                <div class="border-top border-bottom py-3 mt-3">
                                                    <p class="mb-1"><strong>Registration Number:</strong>
                                                        {{ $registration->registration_number }}
                                                    </p>
                                                    <p class="mb-0"><strong>Customer:</strong> {{ $registration->full_name }}</p>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light-secondary"
                                                    data-bs-dismiss="modal">
                                                    <i class="bi bi-x-circle"></i> Cancel
                                                </button>
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="bi bi-trash"></i> Yes, Delete
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <div class="empty-state text-center">
                                        <i class="bi bi-ticket-detailed-fill text-secondary" style="font-size: 3rem;"></i>
                                        <p class="mt-2 text-muted">No ticket bookings found</p>
                                        <a href="{{ route('admin.ticket-bookings.index') }}" class="btn btn-sm btn-primary mt-3">
                                            <i class="bi bi-arrow-repeat me-1"></i> Refresh
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($registrations->hasPages())
                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-0">
                            Showing {{ $registrations->firstItem() }} to {{ $registrations->lastItem() }} of {{ $registrations->total() }} results
                        </p>
                    </div>
                    <div>
                        {{ $registrations->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Store selected ticket ID from PHP
        var selectedTicketId = "{{ $selectedTicketId }}";

        // Handle event selection changes
        $('#event_id').change(function() {
            var eventId = $(this).val();

            if (eventId) {
                // Show loading message
                $('#ticket_id').html('<option value="">Loading tickets...</option>');

                // Get tickets for selected event using AJAX
                $.ajax({
                    url: "{{ route('admin.event-tickets', ':id') }}".replace(':id', eventId),
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        // Clear dropdown and add default option
                        $('#ticket_id').html('<option value="">All Tickets</option>');

                        // Add ticket options
                        $.each(data, function(index, ticket) {
                            $('#ticket_id').append(
                                '<option value="' + ticket.id + '" ' +
                                (ticket.id == selectedTicketId ? 'selected' : '') + '>' +
                                ticket.name + '</option>'
                            );
                        });
                    },
                    error: function() {
                        // On error, reset to default with error message
                        $('#ticket_id').html('<option value="">Error loading tickets - Please try again</option>');

                        // Show original options as fallback
                        setTimeout(function() {
                            showAllTickets();
                        }, 1000);
                    }
                });
            } else {
                showAllTickets();
            }
        });

        // Helper function to show all tickets
        function showAllTickets() {
            var $select = $('#ticket_id');
            $select.empty();
            $select.append('<option value="">All Tickets</option>');

            $('.ticket-option-data').each(function() {
                var option = $(this);
                var ticketId = option.data('id');
                var ticketName = option.data('name');
                var eventName = option.data('event');
                var isSelected = (ticketId == selectedTicketId) ? ' selected' : '';

                $select.append('<option value="' + ticketId + '"' + isSelected + '>' +
                    ticketName + ' (' + eventName + ')</option>');
            });
        }
    });
</script>
@endpush