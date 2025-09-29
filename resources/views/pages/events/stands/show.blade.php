@extends('layouts.app')

@section('title', $stand->name . ' - ' . $stand->event->title)

@section('styles')
<style>
    .stand-gallery-image {
        height: 400px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .facility-item {
        background-color: #f8f9fa;
        padding: 8px 15px;
        margin-right: 8px;
        margin-bottom: 8px;
        border-radius: 20px;
        display: inline-block;
    }

    .stand-price {
        font-size: 2rem;
        font-weight: bold;
        color: var(--bs-primary);
    }

    .booking-card {
        position: sticky;
        top: 20px;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('events.show', $stand->event->slug) }}" class="text-decoration-none">
            <i class="fa fa-arrow-left me-2"></i> Back to Event
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Stand Image -->
            @if($stand->image)
            <img src="{{ asset('storage/' . $stand->image) }}" class="stand-gallery-image img-fluid w-100"
                alt="{{ $stand->name }}">
            @else
            <div class="bg-light text-center p-5 rounded mb-4">
                <i class="fa fa-store fa-5x text-muted mb-3"></i>
                <h5 class="text-muted">No image available</h5>
            </div>
            @endif

            <!-- Stand Details -->
            <h1 class="mb-2">{{ $stand->name }}</h1>
            <p class="text-muted mb-4">{{ $stand->event->title }}</p>

            <div class="card mb-4">
                <div class="card-body">
                    <h4>Description</h4>
                    <p>{!! nl2br(e($stand->description)) !!}</p>
                </div>
            </div>

            <!-- Stand Specifications -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Stand Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6>Size</h6>
                            <p>{{ $stand->size ?: 'Not specified' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6>Location</h6>
                            <p>{{ $stand->location ?: 'Not specified' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Facilities -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Facilities</h4>
                </div>
                <div class="card-body">
                    @if($stand->facilities)
                    @foreach(explode(',', $stand->facilities) as $facility)
                    <span class="facility-item">
                        <i class="fa fa-check-circle me-1 text-success"></i>
                        {{ trim($facility) }}
                    </span>
                    @endforeach
                    @else
                    <p class="text-muted">No facilities information provided.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Booking Card -->
            <div class="card booking-card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Book This Stand</h5>
                    <p class="stand-price mb-3">Rp {{ number_format($stand->price, 0, ',', '.') }}</p>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Availability:</span>
                            <span class="badge {{ $stand->getAvailableCount() > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $stand->getAvailableCount() > 0 ? 'Available' : 'Not Available' }}
                            </span>
                        </div>

                        @if($stand->getAvailableCount() > 0)
                        <div class="d-flex justify-content-between">
                            <span>Remaining:</span>
                            <span>{{ $stand->getAvailableCount() }}
                                {{ $stand->getAvailableCount() > 1 ? 'units' : 'unit' }}</span>
                        </div>
                        @endif
                    </div>

                    @if(isset($eventEnded) && $eventEnded)
                    <button class="btn btn-secondary btn-lg w-100" disabled>
                        <i class="fa fa-ban me-2"></i>Event Sudah Berakhir
                    </button>
                    @elseif($stand->isAvailable())
                    <a href="{{ route('stands.booking-form', $stand->id) }}" class="btn btn-primary btn-lg w-100">
                        Book Now
                    </a>
                    @else
                    <button class="btn btn-secondary btn-lg w-100" disabled>
                        Not Available
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection