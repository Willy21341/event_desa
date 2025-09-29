@extends('layouts.admin')

@section('title', 'Stands')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Stands</h3>
                <p class="text-subtitle text-muted">Manage event stands</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Stands</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Stands List</h4>
                    <a href="{{ route('admin.stands.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Create New Stand
                    </a>
                </div>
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

                <div class="table-responsive">
                    <table class="table table-striped" id="standsTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Event</th>
                                <th>Price</th>
                                <th>Availability</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stands as $stand)
                            <tr>
                                <td>{{ $stand->name }}</td>
                                <td>{{ $stand->event->title }}</td>
                                <td>Rp {{ number_format($stand->price, 0, ',', '.') }}</td>
                                <td>
                                    @if($stand->quantity == 0)
                                    <span class="badge bg-info">Unlimited</span>
                                    @else
                                    {{ $stand->booked }} / {{ $stand->quantity }}
                                    @php
                                    $percentage = $stand->quantity > 0 ? ($stand->booked / $stand->quantity) * 100 : 0;
                                    @endphp
                                    <div class="progress mt-1" style="height: 5px; --progress-width: {{ $percentage }}%;">
                                        <div class="progress-bar bg-primary" role="progressbar"
                                            aria-valuenow="{{ $stand->booked }}"
                                            aria-valuemin="0"
                                            aria-valuemax="{{ $stand->quantity }}">
                                        </div>
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    @if($stand->is_active)
                                    <span class="badge bg-success">Active</span>
                                    @else
                                    <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('admin.stands.show', $stand->id) }}"
                                            class="btn btn-sm btn-info me-1">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.stands.edit', $stand->id) }}"
                                            class="btn btn-sm btn-primary me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger"
                                            onclick="confirmDelete('{{ $stand->id }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <form id="delete-form-{{ $stand->id }}"
                                            action="{{ route('admin.stands.destroy', $stand->id) }}" method="POST"
                                            class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                            @if($stands->isEmpty())
                            <tr>
                                <td colspan="6" class="text-center">No stands found.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('styles')
<style>
    .progress .progress-bar {
        width: var(--progress-width, 0%);
    }
</style>
@endsection

@push('scripts') <script>
    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this stand?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }

    $(document).ready(function() {
        // Check and fix column count before initializing DataTable
        var headerColumnCount = $('#standsTable thead tr:first th').length;
        $('#standsTable tbody tr').each(function() {
            var rowColumnCount = $(this).find('td').length;
            if (rowColumnCount < headerColumnCount) {
                // Add missing columns to this row
                for (var i = rowColumnCount; i < headerColumnCount; i++) {
                    $(this).append('<td></td>');
                }
            }
        });

        $('#standsTable').DataTable({
            "responsive": true,
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ]
        });
    });
</script>
@endpush