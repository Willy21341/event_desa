@extends('layouts.admin')

@section('title', 'Event Details')

@section('page-title', 'Event Details')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://kit.fontawesome.com/1266d2fa76.js" crossorigin="anonymous"></script>
@endsection

@section('content')
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>{{ $event->title }}</h4>
                    <div> <a href="{{ route('admin.events.analytics', $event->id) }}" class="btn btn-info">
                            <i class="bi bi-graph-up"></i> Analytics
                        </a>
                        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit Event
                        </a>
                        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary ms-2">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">Status</th>
                                    <td>
                                        @if($event->is_active)
                                        <span class="badge bg-success">Active</span>
                                        @else
                                        <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Category</th>
                                    <td>{{ ucfirst($event->category) }}</td>
                                </tr>
                                <tr>
                                    <th>Location</th>
                                    <td>{{ $event->location }}</td>
                                </tr>
                                <tr>
                                    <th>Start Date</th>
                                    <td>{{ $event->start_date->format('D, M d, Y - H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>End Date</th>
                                    <td>{{ $event->end_date->format('D, M d, Y - H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Duration</th>
                                    <td>{{ $event->start_date->diffForHumans($event->end_date, true) }}</td>
                                </tr>
                                <tr>
                                    <th>Max Participants</th>
                                    <td>{{ $event->max_participants ?? 'Unlimited' }}</td>
                                </tr>
                                <tr>
                                    <th>Current Participants</th>
                                    <td>{{ $event->current_participants }}</td>
                                </tr>
                                <tr>
                                    <th>Contact Email</th>
                                    <td>{{ $event->contact_email ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Contact Phone</th>
                                    <td>{{ $event->contact_phone ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Website</th>
                                    <td>
                                        @if($event->website)
                                        <a href="{{ $event->website }}" target="_blank" class="text-decoration-none">
                                            {{ $event->website }}
                                            <i class="fa-solid fa-external-link-alt ms-1"></i>
                                        </a>
                                        @else
                                        Not provided
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Social Media</th>
                                    <td>
                                        @if($event->facebook || $event->instagram || $event->twitter || $event->tiktok)
                                        <div class="d-flex gap-2">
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
                                                <i class="fa-brands fa-tiktok" style="font-size: 1.1em;"></i>
                                            </a>
                                            @endif
                                        </div>
                                        @else
                                        Not provided
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>URL Slug</th>
                                    <td>{{ $event->slug }}</td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $event->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated</th>
                                    <td>{{ $event->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Event Image</h5>
                                </div>
                                <div class="card-body text-center">
                                    @if($event->image)
                                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                                        class="img-fluid rounded">
                                    @else
                                    <div class="border rounded p-5 text-center text-muted">
                                        <i class="bi bi-image" style="font-size: 5rem;"></i>
                                        <p class="mt-3">No image uploaded</p>
                                        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-primary">
                                            Upload Image
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>Description</h5>
                            <div class="card">
                                <div class="card-body">
                                    {!! nl2br(e($event->description)) !!}
                                </div>
                            </div>
                        </div>
                    </div> @if($event->regulation_image)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="mb-3">
                                <h5>Event Regulations</h5>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <div class="text-center">
                                        <img src="{{ asset('storage/' . $event->regulation_image) }}" alt="Event Regulations"
                                            class="img-fluid rounded">
                                        <div class="mt-3">
                                            <a href="{{ asset('storage/' . $event->regulation_image) }}"
                                                class="btn btn-sm btn-primary"
                                                target="_blank">
                                                <i class="bi bi-eye"></i> View Full Size
                                            </a>
                                            <a href="{{ asset('storage/' . $event->regulation_image) }}"
                                                class="btn btn-sm btn-secondary"
                                                download="event-regulations-{{ $event->slug }}.jpg">
                                                <i class="bi bi-download"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.events.index') }}" class="btn btn-light-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to List
                                </a>
                                <div>
                                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this event?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger ms-2">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection