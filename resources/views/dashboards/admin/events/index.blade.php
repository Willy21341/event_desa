@extends('layouts.admin')

@section('title', 'Event Management')

@section('page-title', 'Manage Events')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')
<div class="page-content">
    <section class="row mb-3">
        <div class="col-12">
            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2">
                                        <i class="fa-solid fa-calendar-days"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Events</h6>
                                    <h6 class="font-extrabold mb-0">{{ \App\Models\Event::count() }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon green mb-2">
                                        <i class="fa-solid fa-calendar-check"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Active Events</h6>
                                    <h6 class="font-extrabold mb-0">{{ \App\Models\Event::where('is_active', true)->count() }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- Featured event count box removed -->
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon purple mb-2">
                                        <i class="fa-solid fa-file-image"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">With Regulations</h6>
                                    <h6 class="font-extrabold mb-0">{{ \App\Models\Event::whereNotNull('regulation_image')->count() }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>All Events</h4>
                    <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Create New Event
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form action="{{ route('admin.events.index') }}" method="GET" class="row g-3">
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                                        <input type="text" name="search" class="form-control" placeholder="Cari judul event" value="{{ request('search') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <select name="category" class="form-select">
                                        <option value="">Semua Kategori</option>
                                        <option value="competition" {{ request('category') == 'competition' ? 'selected' : '' }}>Competition</option>
                                        <option value="exhibition" {{ request('category') == 'exhibition' ? 'selected' : '' }}>Exhibition</option>
                                        <option value="concert" {{ request('category') == 'concert' ? 'selected' : '' }}>Concert</option>
                                        <option value="seminar" {{ request('category') == 'seminar' ? 'selected' : '' }}>Seminar</option>
                                        <option value="festival" {{ request('category') == 'festival' ? 'selected' : '' }}>Festival</option>
                                    </select>
                                </div>
                                <div class="col-md-3"> <select name="status" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex">
                                        <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                                        @if(request()->anyFilled(['search', 'category', 'status']))
                                        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary ms-1">
                                            <i class="bi bi-x-circle"></i> Clear
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Location</th>
                                    <th>Start Date</th>
                                    <th>Status</th>
                                    <th>Files</th>
                                    <th>Social Media</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($events as $key => $event)
                                <tr>
                                    <td>{{ $events->firstItem() + $key }}</td>
                                    <td>
                                        @if($event->image)
                                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                                            class="img-fluid rounded" style="max-height: 50px;">
                                        @else
                                        <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $event->title }}</td>
                                    <td>{{ $event->category }}</td>
                                    <td>{{ $event->location }}</td>
                                    <td>{{ $event->start_date->format('M d, Y H:i') }}</td>
                                    <td> @if($event->is_active)
                                        <span class="badge bg-success">Active</span>
                                        @else
                                        <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column" style="gap: 0.75rem;">
                                            <!-- Files status -->
                                            <div class="d-flex align-items-center">
                                                <div class="d-inline-flex align-items-center border rounded px-2 py-1" style="min-width: 120px;">
                                                    <i class="fa-solid fa-image text-primary me-1"></i>
                                                    <span class="me-1 small fw-bold">Poster:</span>
                                                    <span class="badge {{ $event->image ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ $event->image ? 'Yes' : 'No' }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Regulations status -->
                                            <div class="d-flex align-items-center">
                                                <div class="d-inline-flex align-items-center border rounded px-2 py-1" style="min-width: 120px;">
                                                    <i class="fa-solid fa-file-pdf text-danger me-1"></i>
                                                    <span class="me-1 small fw-bold">Rules:</span>
                                                    <span class="badge {{ $event->regulation_image ? 'bg-info' : 'bg-secondary' }}">
                                                        {{ $event->regulation_image ? 'Yes' : 'No' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            @if($event->website)
                                            <a href="{{ $event->website }}" target="_blank" class="btn btn-sm btn-outline-info" title="Website">
                                                <i class="fa-solid fa-globe"></i>
                                            </a>
                                            @endif
                                            @if($event->facebook)
                                            <a href="{{ $event->facebook }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Facebook">
                                                <i class="fa-brands fa-facebook-f"></i>
                                            </a>
                                            @endif
                                            @if($event->instagram)
                                            <a href="https://instagram.com/{{ $event->instagram }}" target="_blank" class="btn btn-sm btn-outline-danger" title="Instagram">
                                                <i class="fa-brands fa-instagram"></i>
                                            </a>
                                            @endif
                                            @if($event->twitter)
                                            <a href="https://twitter.com/{{ $event->twitter }}" target="_blank" class="btn btn-sm btn-outline-info" title="Twitter">
                                                <i class="fa-brands fa-x-twitter"></i>
                                            </a>
                                            @endif
                                            @if($event->tiktok)
                                            <a href="https://tiktok.com/@{{ $event->tiktok }}" target="_blank" class="btn btn-sm btn-outline-dark" title="TikTok">
                                                <i class="fa-brands fa-tiktok"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="{{ route('admin.events.show', $event) }}"
                                                class="btn btn-sm btn-info me-1" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.events.analytics', $event->id) }}"
                                                class="btn btn-sm btn-primary me-1" title="Analytics">
                                                <i class="bi bi-bar-chart"></i>
                                            </a>
                                            <a href="{{ route('admin.events.edit', $event) }}"
                                                class="btn btn-sm btn-warning me-1" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this event?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr> @empty <tr>
                                    <td colspan="10" class="text-center">No events found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $events->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Flash message for featured status updates
        if (document.querySelector('.alert-success')) {
            setTimeout(function() {
                document.querySelector('.alert-success').style.transition = 'opacity 1s';
                document.querySelector('.alert-success').style.opacity = '0';
                setTimeout(function() {
                    document.querySelector('.alert-success').style.display = 'none';
                }, 1000);
            }, 3000);
        } // Featured functionality removed
    });
</script>
@endsection