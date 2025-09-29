@extends('layouts.admin')

@section('title', 'Ticket Details')

@section('page-title', 'Ticket Details')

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
                        <h4 class="card-title">Ticket Details</h4>
                        <div>
                            <a href="{{ route('admin.tickets.edit', $ticket->id) }}" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Edit Ticket
                            </a>
                            <a href="{{ route('admin.tickets.index', ['event_id' => $ticket->event_id]) }}"
                                class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Tickets
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">ID</th>
                                        <td>{{ $ticket->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Name</th>
                                        <td>{{ $ticket->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Event</th>
                                        <td>
                                            <a href="{{ route('admin.events.show', $ticket->event->id) }}">
                                                {{ $ticket->event->title }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Description</th>
                                        <td>{{ $ticket->description ? $ticket->description : 'No description' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Type</th>
                                        <td>
                                            @if($ticket->type == 'free')
                                                <span class="badge bg-success">Free</span>
                                            @elseif($ticket->type == 'paid')
                                                <span class="badge bg-primary">Paid</span>
                                            @else
                                                <span class="badge bg-info">Donation</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">Price</th>
                                        <td>
                                            @if($ticket->price == 0)
                                                <span class="badge bg-success">Free</span>
                                            @else
                                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Quantity</th>
                                        <td>
                                            @if($ticket->quantity == 0)
                                                <span class="badge bg-primary">Unlimited</span>
                                            @else
                                                {{ $ticket->quantity }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Sold</th>
                                        <td>
                                            {{ $ticket->sold }}
                                            @if($ticket->quantity > 0)
                                                ({{ number_format(($ticket->sold / $ticket->quantity) * 100, 1) }}%)
                                                @if($ticket->sold >= $ticket->quantity)
                                                    <span class="badge bg-danger">Sold Out</span>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Sales Period</th>
                                        <td>
                                            @if($ticket->sales_start && $ticket->sales_end)
                                                {{ $ticket->sales_start->format('d M Y, H:i') }} -
                                                {{ $ticket->sales_end->format('d M Y, H:i') }}
                                            @elseif($ticket->sales_start)
                                                From {{ $ticket->sales_start->format('d M Y, H:i') }}
                                            @elseif($ticket->sales_end)
                                                Until {{ $ticket->sales_end->format('d M Y, H:i') }}
                                            @else
                                                <span class="badge bg-info">Always Available</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            @if($ticket->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <h5 class="mt-4">Registrations</h5>

                        @if($ticket->registrations->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Registration No.</th>
                                            <th>Name</th>
                                            <th>Amount Paid</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ticket->registrations as $registration)
                                            <tr>
                                                <td>{{ $registration->id }}</td>
                                                <td>{{ $registration->registration_number }}</td>
                                                <td>{{ $registration->full_name }}</td>
                                                <td>
                                                    @if($registration->amount_paid == 0)
                                                        <span class="badge bg-success">Free</span>
                                                    @else
                                                        Rp {{ number_format($registration->amount_paid, 0, ',', '.') }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($registration->status == 'confirmed')
                                                        <span class="badge bg-success">Confirmed</span>
                                                    @elseif($registration->status == 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                    @else
                                                        <span class="badge bg-danger">Cancelled</span>
                                                    @endif
                                                </td>
                                                <td>{{ $registration->created_at->format('d M Y, H:i') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.registrations.show', $registration->id) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        @else
                            <div class="alert alert-info">
                                No registrations found for this ticket.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection