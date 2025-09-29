@extends('layouts.app')

@section('title', 'Stands - ' . $event->title)

@section('styles')
<style>
    .stand-card {
        transition: all 0.3s ease;
        border-radius: 8px;
        overflow: hidden;
        height: 100%;
    }

    .stand-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .stand-card .card-img-top {
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .stand-card:hover .card-img-top {
        transform: scale(1.05);
    }

    .stand-price {
        font-size: 1.2rem;
        font-weight: bold;
        color: var(--bs-primary);
    }

    .stand-location {
        color: #777;
        font-size: 0.9rem;
    }

    .stand-size {
        font-size: 0.9rem;
        background-color: #f8f9fa;
        padding: 2px 8px;
        border-radius: 4px;
        display: inline-block;
        margin-top: 5px;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('events.show', $event->slug) }}" class="text-decoration-none">
            <i class="fa fa-arrow-left me-2"></i> Back to Event
        </a>
    </div>

    <div class="row">
        <div class="col-12">
            <h1>Stands Available</h1>
            <p class="text-muted">{{ $event->title }}</p>
            <hr>
        </div>
    </div>

    <div class="row">
        @if($stands->isNotEmpty())
        @foreach($stands as $stand)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card stand-card">
                @if($stand->image)
                <img src="{{ asset('storage/' . $stand->image) }}" class="card-img-top" alt="{{ $stand->name }}">
                @else
                <div class="bg-light text-center p-5">
                    <i class="fa fa-store fa-3x text-muted"></i>
                </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $stand->name }}</h5>
                    <p class="stand-price mb-2">Rp {{ number_format($stand->price, 0, ',', '.') }}</p>

                    @if($stand->location)
                    <p class="stand-location mb-2">
                        <i class="fa fa-map-marker-alt me-1"></i> {{ $stand->location }}
                    </p>
                    @endif

                    @if($stand->size)
                    <div class="stand-size mb-3">{{ $stand->size }}</div>
                    @endif

                    <p class="card-text">{{ Str::limit($stand->description, 100) }}</p>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge {{ $stand->getAvailableCount() > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $stand->getAvailableCount() > 0 ? $stand->getAvailableCount() . ' tersisa' : 'Habis' }}
                        </span>
                        @if(isset($eventEnded) && $eventEnded)
                        <span class="btn btn-secondary disabled">Event Berakhir</span>
                        @else
                        <a href="{{ route('stands.show', $stand->id) }}" class="btn btn-primary">Lihat Detail</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        @else
        <div class="col-12">
            <div class="alert alert-info text-center py-5">
                <i class="fa fa-store fa-3x mb-3"></i>
                <h4>No Stands Available</h4>
                <p>There are currently no stands available for this event.</p>
            </div>
        </div>
        @endif
    </div>

    <div class="mt-4 text-center">
        <a href="{{ route('events.show', $event->slug) }}" class="btn btn-outline-primary">
            <i class="fa fa-arrow-left me-2"></i> Back to Event Details
        </a>
    </div>
</div>
@endsection