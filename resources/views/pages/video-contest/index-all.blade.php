@extends('layouts.app')

@section('title', 'Video Contest Events')

@section('content')
<div class="container-fluid py-5">
    <div class="container py-5">
        <!-- Header Section -->
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                    <h5 class="fw-bold text-primary text-uppercase">Video Contest</h5>
                    <h1 class="mb-0">Semua Event Video Contest</h1>
                    <p class="mb-4">Temukan dan ikuti berbagai lomba video menarik dari desa wisata kami. Tunjukkan kreativitas Anda dan menangkan hadiah menarik!</p>
                </div>
            </div>
        </div>

        <!-- Events Grid -->
        @if($events->count() > 0)
        <div class="row">
            @foreach($events as $event)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0 video-contest-card">
                    <!-- Event Image -->
                    <div class="position-relative overflow-hidden">
                        @if($event->image)
                        <img src="{{ asset('storage/' . $event->image) }}"
                            class="card-img-top"
                            alt="{{ $event->title }}"
                            style="height: 200px; object-fit: cover;">
                        @else
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light"
                            style="height: 200px;">
                            <i class="fas fa-video fa-3x text-muted"></i>
                        </div>
                        @endif
                        <div class="position-absolute top-0 end-0 m-3">
                            @if($event->status === 'active')
                            <span class="badge bg-success">
                                <i class="fas fa-play me-1"></i>Aktif
                            </span>
                            @elseif($event->status === 'upcoming')
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-clock me-1"></i>Segera
                            </span>
                            @elseif($event->status === 'finished')
                            <span class="badge bg-danger">
                                <i class="fas fa-stop me-1"></i>Selesai
                            </span>
                            @elseif($event->status === 'inactive')
                            <span class="badge bg-secondary">
                                <i class="fas fa-pause me-1"></i>Tidak Aktif
                            </span>
                            @else
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-question me-1"></i>{{ ucfirst($event->status) }}
                            </span>
                            @endif
                        </div>

                        <!-- Video Count Badge -->
                        <div class="position-absolute bottom-0 start-0 m-3">
                            <span class="badge bg-dark bg-opacity-75">
                                <i class="fas fa-video me-1"></i>{{ $event->youtubeVideos->count() }} Video
                            </span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column">
                        <!-- Event Category -->
                        <div class="mb-2">
                            <span class="badge bg-primary">
                                <i class="fas fa-trophy me-1"></i>Video Contest
                            </span>
                            @if($event->category)
                            <span class="badge bg-outline-secondary ms-1">{{ ucfirst($event->category) }}</span>
                            @endif
                        </div>

                        <!-- Event Title -->
                        <h5 class="card-title fw-bold mb-3">
                            <a href="{{ route('video-contest.gallery', $event->slug) }}"
                                class="text-decoration-none text-dark">
                                {{ $event->title }}
                            </a>
                        </h5>

                        <!-- Event Description -->
                        <p class="card-text text-muted mb-3 flex-grow-1">
                            {{ Str::limit($event->description, 120) }}
                        </p>

                        <!-- Event Details -->
                        <div class="mb-3">
                            <div class="row g-2">
                                <div class="col-12">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $event->start_date->format('d M Y') }}
                                        @if($event->end_date && $event->start_date->format('Y-m-d') !== $event->end_date->format('Y-m-d'))
                                        - {{ $event->end_date->format('d M Y') }}
                                        @endif
                                    </small>
                                </div>
                                @if($event->location)
                                <div class="col-12">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ Str::limit($event->location, 30) }}
                                    </small>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-auto">
                            <div class="d-grid gap-2">
                                <a href="{{ route('video-contest.gallery', $event->slug) }}"
                                    class="btn btn-primary">
                                    <i class="fas fa-play me-2"></i>Lihat Video Contest
                                </a>
                            </div>

                            @if($event->status === 'active' || $event->status === 'upcoming')
                            <div class="mt-2">
                                @if($event->status === 'active')
                                <a href="{{ route('video-contest.submit', $event->slug) }}"
                                    class="btn btn-outline-success btn-sm w-100">
                                    <i class="fas fa-upload me-1"></i>Submit Video
                                </a>
                                @elseif($event->status === 'upcoming')
                                <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                    <i class="fas fa-clock me-1"></i>Belum Dimulai
                                </button>
                                @endif
                            </div>
                            @elseif($event->status === 'finished')
                            <div class="mt-2">
                                <button class="btn btn-outline-danger btn-sm w-100" disabled>
                                    <i class="fas fa-flag-checkered me-1"></i>Event Selesai
                                </button>
                            </div>
                            @elseif($event->status === 'inactive')
                            <div class="mt-2">
                                <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                    <i class="fas fa-ban me-1"></i>Event Nonaktif
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $events->links() }}
                </div>
            </div>
        </div>
        @else
        <!-- Empty State -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-video fa-4x text-muted mb-4"></i>
                    <h4 class="text-muted mb-3">Belum Ada Event Video Contest</h4>
                    <p class="text-muted mb-4">
                        Saat ini belum ada event video contest yang tersedia.
                        Pantau terus untuk update event terbaru!
                    </p>
                    <a href="{{ route('events.index') }}" class="btn btn-primary">
                        <i class="fas fa-calendar me-2"></i>Lihat Semua Event
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('styles')
<style>
    .video-contest-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
    }

    .video-contest-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    .video-contest-card .card-img-top {
        transition: transform 0.3s ease;
    }

    .video-contest-card:hover .card-img-top {
        transform: scale(1.05);
    }

    .section-title {
        position: relative;
    }

    .section-title::before {
        position: absolute;
        content: "";
        width: 150px;
        height: 5px;
        bottom: 0px;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(45deg, #2878EB, #1c5aa8);
        border-radius: 2px;
    }

    .badge {
        font-size: 0.75rem;
        padding: 0.5rem 0.75rem;
    }

    .btn {
        border-radius: 25px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .pagination {
        margin-top: 2rem;
    }

    .pagination .page-link {
        border-radius: 25px;
        margin: 0 2px;
        border: none;
        color: #2878EB;
    }

    .pagination .page-item.active .page-link {
        background-color: #2878EB;
        border-color: #2878EB;
    }

    .pagination .page-link:hover {
        color: #1c5aa8;
        background-color: #f8f9fa;
    }

    @media (max-width: 768px) {
        .video-contest-card {
            margin-bottom: 1.5rem;
        }

        .section-title h1 {
            font-size: 1.75rem;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add smooth scroll animation for cards
        const cards = document.querySelectorAll('.video-contest-card');

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    });
</script>
@endsection