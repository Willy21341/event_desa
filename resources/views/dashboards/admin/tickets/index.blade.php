@extends('layouts.admin')

@section('title', 'Manage Tickets')

@section('page-title', isset($event) ? 'Tickets for ' . $event->title : 'All Tickets')

@section('content')
<div class="page-content">
    <section class="row">
        <div class="col-12">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4 class="card-title">Tickets</h4>
                    <div>
                        @if(isset($event))
                        <a href="{{ route('admin.tickets.create', ['event_id' => $event->id]) }}"
                            class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Create Ticket for this Event
                        </a>
                        @else
                        <a href="{{ route('admin.tickets.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Create Ticket
                        </a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    @if(!isset($event))
                                    <th>Event</th>
                                    @endif
                                    <th>Price</th>
                                    <th>Availability</th>
                                    <th>Sales Period</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tickets as $ticket)
                                <tr>
                                    <td>{{ $ticket->id }}</td>
                                    <td>{{ $ticket->name }}</td>
                                    @if(!isset($event))
                                    <td>
                                        <a href="{{ route('admin.events.show', $ticket->event->id) }}">
                                            {{ $ticket->event->title }}
                                        </a>
                                    </td>
                                    @endif
                                    <td>
                                        @if($ticket->price == 0)
                                        <span class="badge bg-success">Free</span>
                                        @else
                                        {{ number_format($ticket->price, 0, ',', '.') }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($ticket->quantity == 0)
                                        <span class="badge bg-primary">Unlimited</span>
                                        @else
                                        {{ $ticket->sold }}/{{ $ticket->quantity }}
                                        @if($ticket->sold >= $ticket->quantity)
                                        <span class="badge bg-danger">Sold Out</span>
                                        @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if($ticket->sales_start && $ticket->sales_end)
                                        {{ $ticket->sales_start->format('d M Y') }} -
                                        {{ $ticket->sales_end->format('d M Y') }}
                                        @elseif($ticket->sales_start)
                                        From {{ $ticket->sales_start->format('d M Y') }}
                                        @elseif($ticket->sales_end)
                                        Until {{ $ticket->sales_end->format('d M Y') }}
                                        @else
                                        <span class="badge bg-info">Always Available</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($ticket->is_active)
                                        <span class="badge bg-success">Active</span>
                                        @else
                                        <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1"> <a class="btn btn-sm btn-info text-white" title="View Details"
                                                href="{{ route('admin.tickets.show', $ticket->id) }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a class="btn btn-sm btn-primary" title="Edit"
                                                href="{{ route('admin.tickets.edit', $ticket->id) }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a class="btn btn-sm btn-success" title="View Registrations"
                                                href="{{ route('admin.ticket-bookings.index', ['ticket_id' => $ticket->id]) }}">
                                                <i class="bi bi-list-check"></i>
                                            </a>
                                            <form action="{{ route('admin.tickets.destroy', $ticket->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this ticket?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ isset($event) ? '7' : '8' }}" class="text-center">No tickets found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $tickets->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection