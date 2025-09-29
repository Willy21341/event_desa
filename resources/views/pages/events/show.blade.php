@extends('layouts.app')

@section('title', $event->title . ' - Desa Wisata')

@push('meta')
<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="{{ route('events.show', $event->slug) }}">
<meta property="og:title" content="{{ $event->title }}">
<meta property="og:description" content="{{ Str::limit(strip_tags($event->description), 160) }}">
@if($event->image)
<meta property="og:image" content="{{ asset('storage/' . $event->image) }}">
@endif

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ route('events.show', $event->slug) }}">
<meta property="twitter:title" content="{{ $event->title }}">
<meta property="twitter:description" content="{{ Str::limit(strip_tags($event->description), 160) }}">
@if($event->image)
<meta property="twitter:image" content="{{ asset('storage/' . $event->image) }}">
@endif
@endpush

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<style>
    .event-header {
        background-size: cover;
        background-position: center;
        height: 350px;
        position: relative;
    }

    /* Swiper slider styles */
    .swiper {
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
    }

    .swiper-slide {
        text-align: center;
    }

    .swiper-slide img {
        width: 100%;
        height: auto;
        object-fit: contain;
    }

    .swiper-pagination-bullet-active {
        background: #007bff;
    }

    .swiper-button-next,
    .swiper-button-prev {
        color: #ffffff;
        width: 32px;
        height: 32px;
        background-color: rgba(0, 0, 0, 0.4);
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .swiper-button-next:after,
    .swiper-button-prev:after {
        font-size: 14px;
        font-weight: bold;
    }

    .swiper-button-next:hover,
    .swiper-button-prev:hover {
        background-color: rgba(0, 0, 0, 0.6);
    }

    .image-type-badge {
        position: absolute;
        bottom: 10px;
        left: 10px;
        z-index: 10;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
    }

    /* Video Contest Card Styles */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .video-contest-period {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border-radius: 10px;
        padding: 15px;
        color: white;
        margin-bottom: 20px;
    }

    .video-contest-stats {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border-radius: 10px;
        padding: 15px;
        color: white;
    }

    .video-contest-category-badge {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        border: none;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        color: white;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .video-contest-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .video-contest-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    }

    .video-contest-btn-outline {
        border: 2px solid #667eea;
        color: #667eea;
        background: transparent;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .video-contest-btn-outline:hover {
        background: #667eea;
        color: white;
        transform: translateY(-2px);
    }

    .video-contest-icon {
        font-size: 2.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .event-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
    }

    .event-header-content {
        position: relative;
        z-index: 2;
        height: 100%;
    }

    .event-image {
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .event-info-card {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 25px;
        border: none;
    }

    .event-info-icon {
        font-size: 1.5rem;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-right: 15px;
    }

    /* Stand cards styling */
    .stand-card {
        transition: all 0.3s ease;
        border-radius: 8px;
        overflow: hidden;
    }

    .stand-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .stand-card .card-img-top {
        transition: transform 0.5s ease;
    }

    .stand-card:hover .card-img-top {
        transform: scale(1.05);
    }

    .countdown-container {
        background: linear-gradient(135deg, #6c7fff 0%, #2d9cff 100%);
        border-radius: 10px;
        padding: 20px;
        color: white;
        margin-bottom: 25px;
    }

    .countdown-value {
        font-size: 2rem;
        font-weight: bold;
    }

    .countdown-label {
        font-size: 0.8rem;
        text-transform: uppercase;
    }

    .ticket-card {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s;
    }

    .ticket-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    /* Social Media Circle Icons */
    .social-icon-circle {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .social-icon-circle:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }

    .social-icon-circle i {
        font-size: 1.1rem;
    }
</style>
@endsection

@section('content')
<!-- Event Header -->
@php
$backgroundImage = $event->image ? asset('storage/' . $event->image) : asset('template/img/event-placeholder.jpg');
@endphp
<div class="event-header" style="background-image: url('{{ $backgroundImage }}')">
    <div class="container h-100">
        <div class="event-header-content d-flex align-items-end text-white">
            <div class="pb-5">
                <h1 class="display-4 fw-bold text-white">{{ $event->title }}</h1>
                <div class="d-flex align-items-center">
                    <i class="fa fa-map-marker-alt me-2"></i>
                    <span>{{ $event->location }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Details -->
<div class="container py-5">
    @php
    $now = \Carbon\Carbon::now();
    $endDate = $event->end_date;
    @endphp

    @if($now > $endDate)
    <div class="alert alert-warning mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fa fa-exclamation-triangle fa-2x me-3"></i>
            <div>
                <h5 class="alert-heading mb-1">Event Sudah Berakhir</h5>
                <p class="mb-0">Event ini telah berakhir pada {{ $endDate->format('d M Y, H:i') }}. Pendaftaran, pembelian tiket, dan pemesanan stand tidak lagi tersedia.</p>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8"> <!-- Event Pamflet Slider -->
            <div class="card mb-4 overflow-hidden">
                @if($event->image || $event->regulation_image)
                <div class="swiper event-images-swiper">
                    <div class="swiper-wrapper">
                        @if($event->image)
                        <div class="swiper-slide">
                            <div class="image-type-badge bg-primary text-white">Poster</div>
                            <img src="{{ asset('storage/' . $event->image) }}" alt="Poster {{ $event->title }}" class="card-img event-image">
                        </div>
                        @endif

                        @if($event->regulation_image)
                        <div class="swiper-slide">
                            <div class="image-type-badge bg-danger text-white">Ketentuan</div>
                            <img src="{{ asset('storage/' . $event->regulation_image) }}" alt="Regulasi {{ $event->title }}" class="card-img event-image">
                        </div>
                        @endif
                    </div>

                    <!-- Add pagination -->
                    <div class="swiper-pagination"></div>

                    <!-- Add navigation buttons -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                @else
                <div class="bg-light p-5 text-center" style="aspect-ratio: 16/9;">
                    <i class="fa fa-image fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">Pamflet tidak tersedia</p>
                </div>
                @endif
            </div>

            <!-- Event Status Bar -->
            <div class="mb-4">
                <div class="d-flex flex-wrap">
                    <span class="badge bg-primary me-2 mb-2 p-2 text-white">{{ $event->category }}</span>

                    @php
                    $now = \Carbon\Carbon::now();
                    $startDate = $event->start_date;
                    $endDate = $event->end_date;
                    @endphp

                    @if($now < $startDate)
                        <span class="badge bg-info me-2 mb-2 p-2"><i class="fa fa-clock me-1"></i> Akan Datang</span>
                        @elseif($now >= $startDate && $now <= $endDate)
                            <span class="badge bg-success me-2 mb-2 p-2"><i class="fa fa-play-circle me-1"></i> Sedang
                            Berlangsung</span>
                            @else
                            <span class="badge bg-secondary me-2 mb-2 p-2"><i class="fa fa-check-circle me-1"></i> Sudah
                                Berakhir</span>
                            @endif

                            @if($event->max_participants > 0 && $event->current_participants >= $event->max_participants)
                            <span class="badge bg-danger me-2 mb-2 p-2"><i class="fa fa-users-slash me-1"></i> Kuota
                                Penuh</span>
                            @endif
                </div>
            </div>

            <!-- Event Info Cards -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="card event-info-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="event-info-icon bg-primary-light text-primary">
                                <i class="fa fa-calendar-alt"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Tanggal Mulai</h6>
                                <p class="mb-0 fw-bold">{{ $event->start_date->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card event-info-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="event-info-icon bg-danger-light text-danger">
                                <i class="fa fa-calendar-times"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Tanggal Berakhir</h6>
                                <p class="mb-0 fw-bold">{{ $event->end_date->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card event-info-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="event-info-icon bg-success-light text-success">
                                <i class="fa fa-users"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Peserta</h6>
                                <p class="mb-0 fw-bold">
                                    {{ $event->current_participants }} /
                                    {{ $event->max_participants > 0 ? $event->max_participants : 'Tidak Terbatas' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card event-info-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="event-info-icon bg-warning-light text-warning">
                                <i class="fa fa-clock"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Durasi</h6>
                                <p class="mb-0 fw-bold">{{ $event->start_date->diffForHumans($event->end_date, true) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Event Description -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h4>Deskripsi Event</h4>
                </div>
                <div class="card-body">
                    <div class="description-content">
                        {!! nl2br(e($event->description)) !!}
                    </div>
                </div>
            </div> <!-- Event Location -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h4>Lokasi</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3 text-primary">
                            <i class="fa fa-map-marked-alt fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $event->location }}</h5>
                        </div>
                    </div>
                    <div class="embed-responsive embed-responsive-16by9">
                        @if($event->maps_embed)
                        {!! $event->maps_embed !!}
                        @else
                        <div class="bg-light p-5 text-center rounded">
                            <i class="fa fa-map-marker-alt fa-3x text-muted mb-3"></i>
                            <p class="mb-0">Peta lokasi acara tidak tersedia</p>
                            <small class="text-muted">{{ $event->location }}</small>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- Event Stands -->
            @if($stands->isNotEmpty())
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h4>Stand Tersedia</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($stands as $stand)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                @if($stand->image)
                                <img src="{{ asset('storage/' . $stand->image) }}" class="card-img-top" alt="{{ $stand->name }}" style="height: 160px; object-fit: cover;">
                                @else
                                <div class="bg-light text-center p-4">
                                    <i class="fa fa-store fa-3x text-muted"></i>
                                </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title mb-1">{{ $stand->name }}</h5>
                                    <p class="text-primary fw-bold mb-2">Rp {{ number_format($stand->price, 0, ',', '.') }}</p>
                                    <p class="card-text small text-muted mb-2">{{ Str::limit($stand->description, 80) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge {{ $stand->getAvailableCount() > 0 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $stand->getAvailableCount() > 0 ? $stand->getAvailableCount() . ' tersisa' : 'Habis' }}
                                        </span>
                                        @if($now <= $endDate)
                                            <a href="{{ route('stands.show', $stand->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                            @else
                                            <span class="btn btn-sm btn-secondary disabled">Event Berakhir</span>
                                            @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-2">
                        @if($now <= $endDate)
                            <a href="{{ route('events.stands', $event->slug) }}" class="btn btn-primary">
                            <i class="fa fa-store me-2"></i> Lihat Semua Stand
                            </a>
                            @else
                            <button class="btn btn-secondary disabled">
                                <i class="fa fa-store me-2"></i> Event Sudah Berakhir
                            </button>
                            @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Countdown -->
            @if($now < $startDate)
                <div class="countdown-container">
                <h5 class="text-white mb-3">Event Dimulai Dalam</h5>
                <div class="row text-center" id="countdown">
                    <div class="col-3">
                        <div class="countdown-value" id="days">--</div>
                        <div class="countdown-label">hari</div>
                    </div>
                    <div class="col-3">
                        <div class="countdown-value" id="hours">--</div>
                        <div class="countdown-label">jam</div>
                    </div>
                    <div class="col-3">
                        <div class="countdown-value" id="minutes">--</div>
                        <div class="countdown-label">menit</div>
                    </div>
                    <div class="col-3">
                        <div class="countdown-value" id="seconds">--</div>
                        <div class="countdown-label">detik</div>
                    </div>
                </div>
        </div>
        @endif <!-- Registration Card -->
        @if(!$tickets->isNotEmpty())
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Pendaftaran Event</h5>
            </div>
            <div class="card-body">
                @if($registrationAvailable && $now <= $endDate)
                    <div class="alert alert-info mb-4">
                    <i class="fa fa-info-circle me-2"></i> Event ini menggunakan sistem pendaftaran.
            </div>
            <div class="mb-3">
                <a href="{{ route('events.register', $event->slug) }}" class="btn btn-primary btn-lg w-100">
                    <i class="fa fa-clipboard-list me-2"></i> Formulir Pendaftaran
                </a>
            </div>
            @else
            <div class="alert alert-warning mb-0">
                <i class="fa fa-exclamation-triangle me-2"></i>
                @if($now > $endDate)
                Event sudah berakhir, pendaftaran tidak tersedia.
                @elseif($event->max_participants > 0 && $event->current_participants >= $event->max_participants)
                Kuota pendaftaran telah penuh.
                @else
                Pendaftaran untuk event ini tidak tersedia.
                @endif
            </div>
            @endif
        </div>
    </div>
    @endif
    <!-- Tickets Card -->
    @if(!$registrationAvailable)
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Tiket Event</h5>
        </div>
        <div class="card-body">
            @if($tickets->isNotEmpty())
            @foreach($tickets as $ticket)
            <div class="ticket-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-1">{{ $ticket->name }}</h6>
                        <small class="text-muted">{{ $ticket->description }}</small>
                    </div>
                    <div class="text-end">
                        <h6 class="text-primary mb-1">
                            {{ $ticket->price > 0 ? 'Rp ' . number_format($ticket->price, 0, ',', '.') : 'Gratis' }}
                        </h6>
                        <small class="text-muted">
                            @if($ticket->quantity > 0)
                            {{ $ticket->getAvailableCount() }} tiket tersisa
                            @else
                            Tidak terbatas
                            @endif
                        </small>
                    </div>
                </div>
            </div>
            @endforeach

            @if($now <= $endDate)
                <div class="mt-4">
                <a href="{{ route('events.register', $event->slug) }}" class="btn btn-success btn-lg w-100">
                    <i class="fa fa-ticket-alt me-2"></i> Beli Tiket
                </a>
        </div>
        @else
        <div class="alert alert-warning mb-0 mt-4">
            <i class="fa fa-exclamation-triangle me-2"></i>
            Event sudah berakhir, pembelian tiket tidak tersedia.
        </div>
        @endif
        @else
        <div class="alert alert-warning mb-0">
            <i class="fa fa-exclamation-triangle me-2"></i>
            @if($registrationAvailable)
            Event ini menggunakan sistem pendaftaran, tidak dengan penjualan tiket.
            @elseif($now > $endDate)
            Event sudah berakhir.
            @elseif($event->max_participants > 0 && $event->current_participants >= $event->max_participants)
            Kuota tiket telah habis.
            @else
            Belum ada tiket tersedia untuk event ini.
            @endif
        </div>
        @endif
    </div>
</div>
@endif <!-- Video Contest Card -->
@if($event->is_video_contest)
@php
$videoStartDate = $event->video_upload_start ? \Carbon\Carbon::parse($event->video_upload_start) : null;
$videoEndDate = $event->video_upload_end ? \Carbon\Carbon::parse($event->video_upload_end) : null;
$now = \Carbon\Carbon::now();

// More flexible logic for video contest active
$videoContestActive = false;
if ($videoStartDate && $videoEndDate) {
$videoContestActive = $now >= $videoStartDate && $now <= $videoEndDate;
    } elseif (!$videoStartDate && !$videoEndDate) {
    // If no specific dates set, allow submission during event period
    $videoContestActive=$now>= $event->start_date && $now <= $event->end_date;
        } elseif ($videoStartDate && !$videoEndDate) {
        // If only start date set, check if we're past start date
        $videoContestActive = $now >= $videoStartDate;
        } elseif (!$videoStartDate && $videoEndDate) {
        // If only end date set, check if we're before end date
        $videoContestActive = $now <= $videoEndDate;
            }
            @endphp



            <div class="card mb-4">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0">
                    <i class="fa fa-video me-2"></i>Video Contest
                </h5>
            </div>
            <div class="card-body">
                <!-- Video Contest Info -->
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="me-3">
                            <i class="fa fa-trophy video-contest-icon"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Kontes Video</h6>
                            <p class="text-muted mb-0">Ikuti kontes video untuk event ini dan menangkan hadiah menarik!</p>
                        </div>
                    </div>
                </div>

                <!-- Video Contest Period -->
                @if($videoStartDate && $videoEndDate)
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="text-center p-2 bg-light rounded">
                            <small class="text-muted d-block">Mulai Upload</small>
                            <strong class="text-primary">{{ $videoStartDate->format('d M Y') }}</strong>
                            <br>
                            <small class="text-muted">{{ $videoStartDate->format('H:i') }}</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-2 bg-light rounded">
                            <small class="text-muted d-block">Berakhir</small>
                            <strong class="text-danger">{{ $videoEndDate->format('d M Y') }}</strong>
                            <br>
                            <small class="text-muted">{{ $videoEndDate->format('H:i') }}</small>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Video Contest Categories -->
                @if($event->video_categories && count(json_decode($event->video_categories, true)) > 0)
                <div class="mb-3">
                    <h6 class="mb-2">Kategori Video:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(json_decode($event->video_categories, true) as $category)
                        <span class="badge video-contest-category-badge">{{ $category }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Video Contest Rules -->
                @if($event->video_contest_rules)
                <div class="mb-3">
                    <h6 class="mb-2">Aturan Kontes:</h6>
                    <div class="text-muted small">
                        {!! nl2br(e($event->video_contest_rules)) !!}
                    </div>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    <!-- Always show submit button if it's a video contest event -->
                    @if($event->is_video_contest)
                    @if($videoContestActive)
                    <!-- Contest is Active -->
                    <a href="{{ route('video-contest.submit', $event->slug) }}"
                        class="btn video-contest-btn btn-lg text-white"
                        style="pointer-events: auto !important; z-index: 1000; position: relative;">
                        <i class="fa fa-upload me-2"></i>Submit Video Saya
                    </a>
                    @else
                    <!-- Contest Not Active But Still Allow Submit -->
                    <a href="{{ route('video-contest.submit', $event->slug) }}"
                        class="btn btn-warning btn-lg text-white"
                        style="pointer-events: auto !important; z-index: 1000; position: relative;">
                        <i class="fa fa-upload me-2"></i>Submit Video Saya
                    </a>
                    @if($videoStartDate && $now < $videoStartDate)
                        <div class="alert alert-info mb-0 mt-2">
                        <i class="fa fa-clock me-2"></i>
                        Kontes video akan dimulai pada {{ $videoStartDate->format('d M Y, H:i') }}
                </div>
                @elseif($videoEndDate && $now > $videoEndDate)
                <div class="alert alert-secondary mb-0 mt-2">
                    <i class="fa fa-flag-checkered me-2"></i>
                    Kontes video telah berakhir pada {{ $videoEndDate->format('d M Y, H:i') }}
                </div>
                @else
                <div class="alert alert-warning mb-0 mt-2">
                    <i class="fa fa-exclamation-triangle me-2"></i>
                    Periode kontes video belum ditentukan
                </div>
                @endif
                @endif
                @else
                <!-- Not a video contest event -->
                <div class="alert alert-info mb-0">
                    <i class="fa fa-info-circle me-2"></i>
                    Event ini tidak memiliki kontes video
                </div>
                @endif

                <!-- View Gallery Button -->
                <a href="{{ route('video-contest.gallery', $event->slug) }}" class="btn video-contest-btn-outline">
                    <i class="fa fa-play-circle me-2"></i>Lihat Galeri Video
                </a>

                <!-- View Leaderboard Button -->
                <a href="{{ route('video-contest.leaderboard', $event->slug) }}" class="btn video-contest-btn-outline">
                    <i class="fa fa-trophy me-2"></i>Lihat Leaderboard
                </a>
            </div>
            </div>
            </div>
            @endif<!-- Stand Section -->
            @if($stands && $stands->isNotEmpty())
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Stand Tersedia</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <p class="text-muted">Berbagai pilihan stand yang dapat disewa untuk event ini:</p>
                    </div>
                    <div class="row row-cols-1 row-cols-md-2 g-3">
                        @foreach($stands as $stand)
                        <div class="col">
                            <div class="card h-100 stand-card">
                                @if($stand->image)
                                <img src="{{ asset('storage/' . $stand->image) }}" class="card-img-top" alt="{{ $stand->name }}" style="height: 140px; object-fit: cover;">
                                @else
                                <div class="bg-light text-center p-5">
                                    <i class="fa fa-store fa-3x text-muted"></i>
                                </div>
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title">{{ $stand->name }}</h6>
                                    <p class="text-primary fw-bold mb-1">Rp {{ number_format($stand->price, 0, ',', '.') }}</p>
                                    @if($stand->size)
                                    <small class="badge bg-light text-dark mb-2">{{ $stand->size }}</small>
                                    @endif
                                    <p class="card-text small">{{ Str::limit($stand->description, 60) }}</p>
                                </div>
                                <div class="card-footer bg-white">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            @if($stand->quantity > 0)
                                            {{ $stand->getAvailableCount() }} tersisa
                                            @else
                                            Tidak terbatas
                                            @endif
                                        </small>
                                        @if($now <= $endDate)
                                            <a href="{{ route('stands.show', $stand->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                            @else
                                            <span class="btn btn-sm btn-secondary disabled">Event Berakhir</span>
                                            @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-4">
                        @if($now <= $endDate)
                            <a href="{{ route('events.stands', $event->slug) }}" class="btn btn-primary">
                            Lihat Semua Stand <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                            @else
                            <button class="btn btn-secondary disabled">
                                Event Sudah Berakhir <i class="fa fa-ban ms-1"></i>
                            </button>
                            @endif
                    </div>
                </div>
            </div>
            @endif<!-- Contact Information -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Informasi Kontak</h5>
                </div>
                <div class="card-body">
                    @if(!$event->contact_email && !$event->contact_phone && !$event->website && !$event->facebook && !$event->instagram && !$event->twitter && !$event->tiktok)
                    <div class="text-center py-3">
                        <i class="fa fa-address-book text-muted mb-2" style="font-size: 2rem;"></i>
                        <p class="text-muted mb-0">Tidak ada informasi kontak tersedia</p>
                    </div>
                    @else
                    @if($event->website)
                    <div class="d-flex align-items-center mb-3">
                        <div class="event-info-icon bg-info-light text-info">
                            <i class="fa fa-globe"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Website</h6>
                            <a href="{{ $event->website }}" class="text-decoration-none text-info" target="_blank">
                                {{ $event->website }}
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($event->contact_email)
                    <div class="d-flex align-items-center mb-3">
                        <div class="event-info-icon bg-primary-light text-primary">
                            <i class="fa fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Email</h6>
                            <a href="mailto:{{ $event->contact_email }}" class="text-decoration-none text-primary">
                                {{ $event->contact_email }}
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($event->contact_phone)
                    <div class="d-flex align-items-center mb-3">
                        <div class="event-info-icon bg-success-light text-success">
                            <i class="fa fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Telepon</h6>
                            <a href="tel:{{ $event->contact_phone }}" class="text-decoration-none text-success">
                                {{ $event->contact_phone }}
                            </a>
                        </div>
                    </div>
                    @endif <!-- Social Media Links -->
                    @if($event->facebook || $event->instagram || $event->twitter || $event->tiktok)
                    <div class="mt-4">
                        <h6 class="mb-3">Media Sosial</h6>
                        <div class="d-flex gap-3">
                            @if($event->facebook)
                            <a href="{{ $event->facebook }}" class="social-icon-circle bg-light" target="_blank">
                                <i class="fab fa-facebook-f text-primary"></i>
                            </a>
                            @endif

                            @if($event->instagram)
                            <a href="https://instagram.com/{{ $event->instagram }}" class="social-icon-circle bg-light" target="_blank">
                                <i class="fab fa-instagram text-danger"></i>
                            </a>
                            @endif

                            @if($event->twitter)
                            <a href="https://twitter.com/{{ $event->twitter }}" class="social-icon-circle bg-light" target="_blank">
                                <i class="fab fa-twitter text-info"></i>
                            </a>
                            @endif

                            @if($event->tiktok)
                            <a href="https://tiktok.com/@{{ $event->tiktok }}" class="social-icon-circle bg-light" target="_blank">
                                <i class="fab fa-tiktok text-dark"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif
                    @endif
                </div>
            </div> <!-- Share Event -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Bagikan Event</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-around">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('events.show', $event->slug)) }}"
                            target="_blank" class="social-icon-circle bg-light">
                            <i class="fab fa-facebook-f text-primary"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($event->title) }}&url={{ urlencode(route('events.show', $event->slug)) }}"
                            target="_blank" class="social-icon-circle bg-light">
                            <i class="fab fa-twitter text-info"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($event->title . ' - ' . route('events.show', $event->slug)) }}"
                            target="_blank" class="social-icon-circle bg-light">
                            <i class="fab fa-whatsapp text-success"></i>
                        </a>
                        <a href="mailto:?subject={{ urlencode('Check out this event: ' . $event->title) }}&body={{ urlencode('I thought you might be interested in this event: ' . $event->title . '. Find out more at: ' . route('events.show', $event->slug)) }}"
                            class="social-icon-circle bg-light">
                            <i class="fa fa-envelope text-secondary"></i>
                        </a>
                    </div>
                </div>
            </div>
            </div>
            </div>
            </div>
            @endsection

            @section('scripts')
            <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
            <script>
                // Initialize Swiper for event images
                document.addEventListener('DOMContentLoaded', function() {
                    if (document.querySelector('.event-images-swiper')) {
                        const swiper = new Swiper('.event-images-swiper', {
                            // Optional parameters
                            loop: false,

                            // Enable pagination
                            pagination: {
                                el: '.swiper-pagination',
                                clickable: true
                            },

                            // Navigation arrows
                            navigation: {
                                nextEl: '.swiper-button-next',
                                prevEl: '.swiper-button-prev',
                                hideOnClick: false
                            },

                            // Enable keyboard control
                            keyboard: {
                                enabled: true
                            },

                            // Auto height
                            autoHeight: true,

                            // Better touch control
                            touchEventsTarget: 'container',
                            grabCursor: true
                        });
                    }
                });

                // Countdown Timer
                function updateCountdown() {
                    const startDate = new Date("{{ $event->start_date->toIso8601String() }}");
                    const now = new Date();

                    if (now >= startDate) {
                        document.getElementById('days').innerText = "0";
                        document.getElementById('hours').innerText = "0";
                        document.getElementById('minutes').innerText = "0";
                        document.getElementById('seconds').innerText = "0";
                        return;
                    }

                    const diff = startDate - now;

                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                    document.getElementById('days').innerText = days;
                    document.getElementById('hours').innerText = hours;
                    document.getElementById('minutes').innerText = minutes;
                    document.getElementById('seconds').innerText = seconds;
                }

                // Update countdown every second
                setInterval(updateCountdown, 1000);
                updateCountdown();
            </script>
            @endsection