@extends('layouts.app')

@section('title', 'Desa Wisata - Events & Tourism Portal')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">
<style>
    .featured-event-banner {
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
        url('{{ asset("template/img/carousel-1.jpg") }}');
        background-size: cover;
        background-position: center;
        min-height: 500px;
    }

    .category-card {
        transition: transform 0.3s ease;
        cursor: pointer;
    }

    .category-card:hover {
        transform: translateY(-5px);
    }

    .event-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    /* Event location scrolling styles */
    .location-container {
        display: flex;
        align-items: center;
        width: 100%;
        overflow: hidden;
        white-space: nowrap;
    }

    .location-text {
        display: inline-block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
    }

    .scrolling-animation {
        animation: scrollText 8s linear infinite;
        animation-play-state: paused;
    }

    .location-container:hover .scrolling-animation {
        animation-play-state: running;
    }

    @keyframes scrollText {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-100%);
        }
    }

    .event-info-row {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
    }

    .date-container {
        white-space: nowrap;
        flex: 0 0 auto;
        margin-right: 10px;
    }

    /* Homepage Calendar Styles */
    #homepage-calendar {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
        padding: 10px;
        margin-top: 20px;
        transition: all 0.3s ease;
        min-height: 400px;
        /* Ensure calendar has minimum height */
        display: block !important;
        /* Force display */
    }

    #homepage-calendar .fc-header-toolbar {
        margin-bottom: 1em !important;
        padding: 5px !important;
    }

    #homepage-calendar .fc-toolbar-title {
        font-size: 1.4rem !important;
        font-weight: 600 !important;
        color: #444 !important;
    }

    #homepage-calendar .fc-button-primary {
        background-color: #5A8DEE !important;
        border-color: #5A8DEE !important;
        color: white !important;
        padding: 5px 10px !important;
        font-weight: 500 !important;
        box-shadow: 0 2px 4px rgba(90, 141, 238, 0.3) !important;
        transition: all 0.2s ease !important;
    }

    #homepage-calendar .fc-button-primary:hover {
        background-color: #477BE3 !important;
        border-color: #477BE3 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 6px rgba(90, 141, 238, 0.4) !important;
    }

    #homepage-calendar .fc-button-active {
        background-color: #3A6CD1 !important;
        border-color: #3A6CD1 !important;
    }

    /* Today highlight styling */
    #homepage-calendar .fc-daygrid-day.fc-day-today {
        background-color: rgba(90, 141, 238, 0.1) !important;
        position: relative !important;
    }

    #homepage-calendar .fc-daygrid-day.fc-day-today::after {
        content: '' !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        border: 2px solid #5A8DEE !important;
        box-sizing: border-box !important;
        pointer-events: none !important;
        z-index: 1 !important;
    }

    #homepage-calendar .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
        font-weight: bold !important;
        color: #5A8DEE !important;
        background-color: rgba(90, 141, 238, 0.1) !important;
        border-radius: 50% !important;
        width: 28px !important;
        height: 28px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    /* Event styling */
    #homepage-calendar .fc-event {
        border-radius: 4px !important;
        padding: 2px 4px !important;
        margin: 1px 0 !important;
        border: none !important;
        cursor: pointer !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
    }

    #homepage-calendar .fc-event:hover {
        transform: translateY(-1px) scale(1.01) !important;
        box-shadow: 0 3px 5px rgba(0, 0, 0, 0.2) !important;
    }

    .calendar-event-category {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-right: 5px;
    }

    .calendar-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
        margin-bottom: 10px;
    }

    .calendar-legend-item {
        display: flex;
        align-items: center;
        margin-right: 10px;
        font-size: 0.85rem;
    }

    /* Event Tooltip */
    .event-mini-tooltip {
        position: absolute;
        z-index: 10000;
        background-color: white;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.2);
        border-radius: 6px;
        padding: 10px 15px;
        max-width: 250px;
        color: #333;
        font-size: 0.9rem;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.2s;
        border-left: 4px solid #5A8DEE;
    }

    .event-mini-tooltip h5 {
        margin-bottom: 5px;
        font-size: 1rem;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .event-mini-tooltip p {
        margin-bottom: 5px;
        font-size: 0.85rem;
        line-height: 1.3;
    }

    .event-mini-tooltip.show {
        opacity: 1;
    }

    @media (max-width: 768px) {
        #homepage-calendar {
            padding: 5px;
            max-height: 400px;
        }

        #homepage-calendar .fc-toolbar-title {
            font-size: 1.2rem !important;
        }

        #homepage-calendar .fc-button-primary {
            padding: 3px 8px !important;
            font-size: 0.85rem !important;
        }
    }
</style>
@endsection

@section('content') <!-- Featured Event Banner Start -->
<div class="featured-event-banner d-flex align-items-center" @if(isset($popularEvents[0]->image))
    style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('storage/' . $popularEvents[0]->image) }}'); background-size: cover; background-position: center;"
    @endif>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="text-white">
                    @if(isset($popularEvents[0])) <h6 class="text-uppercase text-warning mb-3">Event Unggulan</h6>
                    <h1 class="display-4 mb-4 text-white">{{ $popularEvents[0]->title }}</h1>
                    <p class="mb-4 lead">{{ Str::limit($popularEvents[0]->description, 150) }}</p>
                    <div class="event-info-row mb-4" style="padding: 0;">
                        <div class="date-container">
                            <i class="fa fa-calendar text-warning mr-2"></i>
                            <span>{{ $popularEvents[0]->start_date->format('d M Y') }} -
                                {{ $popularEvents[0]->end_date->format('d M Y') }}</span>
                        </div>
                        <div class="location-container">
                            <i class="fa fa-map-marker text-warning mr-2"></i>
                            <span class="location-text scrolling-animation">{{ $popularEvents[0]->location }}</span>
                        </div>
                    </div>
                    <a href="{{ route('events.show', $popularEvents[0]->slug) }}"
                        class="btn btn-warning btn-lg px-5 py-3">Lihat Detail</a>
                    @else
                    <h1 class="display-4 mb-4">Tidak Ada Event Unggulan</h1>
                    <p class="mb-4 lead">Saat ini tidak ada event unggulan. Silakan cek kembali nanti untuk melihat
                        event-event menarik.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Featured Event Banner End -->

<!-- Search Section Start -->
<div class="container-fluid bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 rounded shadow">
                    <h4 class="text-center mb-4">Cari Event Favoritmu</h4>
                    <form action="{{ route('events.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-4 mb-3"> <select class="form-control" name="category">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                        {{ ucfirst($category) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control" name="search" placeholder="Cari nama event...">
                            </div>
                            <div class="col-md-2 mb-3">
                                <button class="btn btn-primary btn-block" type="submit">Cari</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Search Section End -->

<!-- Popular Categories Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="section-title text-center position-relative mb-5">
            <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Kategori Populer</h6>
            <h1 class="display-4">Jenis Event Favorit</h1>
        </div>
        <div class="row justify-content-center">
            @php
            $bgColors = ['primary', 'success', 'warning', 'info', 'danger', 'secondary'];
            $icons = [
            'competition' => 'trophy',
            'exhibition' => 'images',
            'concert' => 'music',
            'seminar' => 'chalkboard-teacher',
            'festival' => 'star',
            // Default icon for unknown categories
            'default' => 'calendar'
            ];
            $categoryCount = 0;
            @endphp

            @foreach($categories as $category)
            @php
            $count = \App\Models\Event::where('is_active', true)->where('category', $category)->count();
            @endphp
            <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                <div class="category-card bg-{{ $bgColors[$categoryCount % count($bgColors)] }} text-white text-center p-4 rounded" data-category="{{ $category }}">
                    <i class="fa fa-{{ $icons[strtolower($category)] ?? $icons['default'] }} fa-3x mb-3"></i>
                    <h5>{{ ucfirst($category) }}</h5>
                    <p class="mb-0">{{ $count }} Event</p>
                </div>
            </div>
            @php $categoryCount++; @endphp
            @endforeach
        </div>
    </div>
</div>
<!-- Popular Categories End -->

<!-- Latest Events Start -->
<div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title position-relative mb-4">
                    <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Event Terbaru</h6>
                    <h1 class="display-4">Event Yang Baru Ditambahkan</h1>
                </div>
            </div>
            <div class="col-lg-6 text-right">
                <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg">Lihat Semua Event Terbaru</a>
            </div>
        </div>
        <div class="row">
            @if(count($latestEvents) > 0)
            @foreach($latestEvents as $event)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="event-card bg-white rounded overflow-hidden">
                    @if($event->image)
                    <img class="img-fluid w-100" src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                        style="height: 200px; object-fit: cover;">
                    @else
                    <div class="bg-{{ ['primary', 'success', 'warning', 'info', 'danger', 'secondary'][array_rand(['primary', 'success', 'warning', 'info', 'danger', 'secondary'])] }} d-flex align-items-center justify-content-center"
                        style="height: 200px;">
                        <i class="fa fa-calendar fa-3x text-white"></i>
                    </div>
                    @endif
                    <div class="p-4">
                        <h5 class="mb-3">{{ $event->title }}</h5>
                        <div class="event-info-row mb-3 px-0">
                            <small class="text-muted date-container">
                                <i class="fa fa-calendar mr-1"></i>{{ $event->start_date->format('d M Y') }}
                            </small>
                            <small class="text-muted location-container">
                                <i class="fa fa-map-marker mr-1"></i>
                                <span class="location-text scrolling-animation">{{ $event->location }}</span>
                            </small>
                        </div>
                        <a class="btn btn-primary btn-block" href="{{ route('events.show', $event->slug) }}">Lihat
                            Detail</a>
                    </div>
                </div>
            </div>
            @endforeach
            @else
            <div class="col-12 text-center">
                <p>Belum ada event terbaru.</p>
            </div>
            @endif
        </div>
    </div>
</div>
<!-- Latest Events End -->

<!-- Popular Events Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title position-relative mb-4">
                    <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Event Populer</h6>
                    <h1 class="display-4">Event Dengan Peserta Terbanyak</h1>
                </div>
            </div>
            <div class="col-lg-6 text-right">
                <a href="{{ route('events.index') }}" class="btn btn-warning btn-lg">Lihat Semua Event Populer</a>
            </div>
        </div>
        <div class="owl-carousel courses-carousel">
            @forelse($popularEvents as $event)
            <div class="courses-item position-relative">
                @if($event->image)
                <img class="img-fluid" src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                    style="height: 300px; object-fit: cover;">
                @else
                <div class="bg-{{ ['primary', 'success', 'warning', 'info', 'danger', 'secondary'][array_rand(['primary', 'success', 'warning', 'info', 'danger', 'secondary'])] }} d-flex align-items-center justify-content-center"
                    style="height: 300px;">
                    <i class="fa fa-calendar fa-3x text-white"></i>
                </div>
                @endif <div class="courses-text">
                    <h4 class="text-center text-white px-3">{{ $event->title }}</h4>
                    <div class="border-top w-100 mt-3">
                        <div class="event-info-row p-3">
                            <div class="date-container text-white">
                                <i class="fa fa-calendar mr-2"></i>{{ $event->start_date->format('d M Y') }} - {{ $event->end_date->format('d M Y') }}
                            </div>
                            <div class="location-container text-white">
                                <i class="fa fa-map-marker mr-2"></i>
                                <span class="location-text scrolling-animation">{{ $event->location }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="w-100 bg-white text-center p-4">
                        <a class="btn btn-primary" href="{{ route('events.show', $event->slug) }}">Detail Event</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="courses-item position-relative">
                <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 300px;">
                    <i class="fa fa-calendar fa-3x text-white"></i>
                </div>
                <div class="courses-text">
                    <h4 class="text-center text-white px-3">Belum Ada Event Populer</h4>
                    <div class="w-100 bg-white text-center p-4">
                        <span class="text-muted">Nantikan event menarik yang akan datang</span>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
<!-- Popular Events End -->

<!-- Event Calendar Widget Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mb-5 mb-lg-0">
                <div class="section-title position-relative mb-4">
                    <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Event Calendar</h6>
                    <h1 class="display-4">Jadwal Event Desa Wisata</h1>
                </div>
                <p class="mb-4">Rencanakan kunjungan Anda dengan melihat kalender event yang tersedia. Pilih tanggal terbaik untuk menghadiri acara-acara menarik di desa wisata kami.</p>

                <div class="card border-0">
                    <div class="card-body p-0">
                        <div class="calendar-legend">
                            <div class="calendar-legend-item">
                                <span class="calendar-event-category" style="background-color: #0d6efd;"></span>
                                <span>Festival</span>
                            </div>
                            <div class="calendar-legend-item">
                                <span class="calendar-event-category" style="background-color: #28a745;"></span>
                                <span>Concert</span>
                            </div>
                            <div class="calendar-legend-item">
                                <span class="calendar-event-category" style="background-color: #dc3545;"></span>
                                <span>Exhibition</span>
                            </div>
                            <div class="calendar-legend-item">
                                <span class="calendar-event-category" style="background-color: #6f42c1;"></span>
                                <span>Workshop</span>
                            </div>
                            <div class="calendar-legend-item">
                                <span class="calendar-event-category" style="background-color: #fd7e14;"></span>
                                <span>Bazaar</span>
                            </div>
                        </div>
                        <div id="homepage-calendar" class="shadow-sm rounded overflow-hidden"></div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('calendar') }}" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold">Lihat Kalender Lengkap</a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="bg-primary mb-4 py-4 px-5 text-center rounded">
                    <h3 class="text-white mb-3">Butuh Informasi?</h3>
                    <p class="text-white">Hubungi kami untuk informasi lebih lanjut mengenai jadwal event dan kegiatan di desa wisata</p>
                    <a href="{{ route('contact') }}" class="btn btn-secondary py-md-2 px-md-4 font-weight-semi-bold">Kontak Kami</a>
                </div>

                <div class="bg-secondary mb-4 py-4 px-5 text-center rounded">
                    <h3 class="text-white mb-3">Kategori Event</h3>
                    <div class="d-flex flex-column">
                        <a class="text-white mb-2" href="/events?category=Festival"><i class="fas fa-angle-right mr-2"></i>Festival</a>
                        <a class="text-white mb-2" href="/events?category=Bazaar"><i class="fas fa-angle-right mr-2"></i>Bazaar</a>
                        <a class="text-white mb-2" href="/events?category=Concert"><i class="fas fa-angle-right mr-2"></i>Concert</a>
                        <a class="text-white mb-2" href="/events?category=Exhibition"><i class="fas fa-angle-right mr-2"></i>Exhibition</a>
                        <a class="text-white mb-2" href="/events?category=Workshop"><i class="fas fa-angle-right mr-2"></i>Workshop</a>
                        <a class="text-white" href="/events"><i class="fas fa-angle-right mr-2"></i>All Events</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Event Calendar Widget End -->

<!-- Call to Action Start -->
<div class="container-fluid bg-dark text-white py-5 px-sm-3 px-lg-5" style="margin-top: 90px;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="text-white mb-3">Jangan Lewatkan Event Menarik Lainnya!</h2>
                <p class="text-white mb-0">Temukan berbagai event seru dan menarik yang akan segera berlangsung di desa
                    wisata kami.</p>
            </div>
            <div class="col-lg-4 text-right">
                <a href="{{ route('events.index') }}" class="btn btn-warning btn-lg px-5 py-3">Lihat Semua Event</a>
            </div>
        </div>
    </div>
</div>
<!-- Call to Action End -->

<!-- Testimonial Start -->
<div class="container-fluid bg-image py-5" style="margin: 90px 0;">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <div class="section-title position-relative mb-4">
                    <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Testimonial</h6>
                    <h1 class="display-4">Apa Kata Mereka?</h1>
                </div>
                <p class="m-0">Pengalaman pengunjung yang telah merasakan event-event menarik di desa wisata kami. Dari
                    pertunjukan tradisional hingga kuliner lokal, mereka berbagi cerita tak terlupakan.</p>
            </div>
            <div class="col-lg-7">
                <div class="owl-carousel testimonial-carousel">
                    <div class="bg-white p-5">
                        <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                        <p>Festival budayanya luar biasa! Saya berkesempatan belajar tari tradisional, mencicipi makanan
                            khas, dan bertemu dengan penduduk desa yang ramah. Pengalaman yang sangat otentik dan tak
                            terlupakan.</p>
                        <div class="d-flex flex-shrink-0 align-items-center mt-4">
                            <img class="img-fluid mr-4" src="{{ asset('template/img/testimonial-2.jpg') }}" alt="">
                            <div>
                                <h5>Budi Pratama</h5>
                                <span>Pengunjung dari Jakarta</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-5">
                        <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                        <p>Mengikuti kompetisi memasak adalah highlight kunjungan kami. Menggunakan bahan-bahan lokal
                            dan belajar resep tradisional dari tetua desa adalah pengalaman yang sangat berharga. Tahun
                            depan pasti akan kembali!</p>
                        <div class="d-flex flex-shrink-0 align-items-center mt-4">
                            <img class="img-fluid mr-4" src="{{ asset('template/img/testimonial-1.jpg') }}" alt="">
                            <div>
                                <h5>Siti Rahayu</h5>
                                <span>Food Blogger</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Testimonial End -->

<!-- Quick Registration Start -->
<div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-5 rounded shadow">
                    <h2 class="text-center mb-4">Daftar Event Sekarang</h2>
                    <p class="text-center text-muted mb-4">Isi form di bawah untuk mendaftar event pilihan Anda</p>
                    <form>
                        <div class="form-row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input type="text" class="form-control bg-light border-0" placeholder="Nama Lengkap"
                                        style="padding: 20px;">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input type="email" class="form-control bg-light border-0" placeholder="Email"
                                        style="padding: 20px;">
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input type="tel" class="form-control bg-light border-0" placeholder="No. Telepon"
                                        style="padding: 20px;">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <select class="custom-select bg-light border-0"
                                        style="height: 60px; padding: 20px;">
                                        <option selected>Pilih Event</option>
                                        @foreach($latestEvents as $event)
                                        <option value="{{ $event->id }}">{{ $event->title }}</option>
                                        @endforeach
                                        @foreach($popularEvents as $event)
                                        @if(!$latestEvents->contains('id', $event->id))
                                        <option value="{{ $event->id }}">{{ $event->title }}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg px-5 py-3">Lihat Semua
                                Event</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Quick Registration End -->

<div id="event-mini-tooltip" class="event-mini-tooltip"></div>

@endsection

@section('scripts')
<!-- FullCalendar Library -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<script>
    $(document).ready(function() {
        // Carousel initialization for popular events
        $(".courses-carousel").owlCarousel({
            autoplay: true,
            smartSpeed: 1500,
            loop: true,
            dots: false,
            nav: true,
            navText: [
                '<i class="fa fa-angle-left" aria-hidden="true"></i>',
                '<i class="fa fa-angle-right" aria-hidden="true"></i>'
            ],
            responsive: {
                0: {
                    items: 1
                },
                576: {
                    items: 2
                },
                768: {
                    items: 3
                },
                992: {
                    items: 4
                }
            }
        });

        // Testimonial carousel
        $(".testimonial-carousel").owlCarousel({
            autoplay: true,
            smartSpeed: 1500,
            items: 1,
            dots: true,
            loop: true,
        }); // Category card click handlers
        $('.category-card').click(function() {
            // Get category from data attribute
            var category = $(this).data('category');
            // Redirect to events page with category filter
            var baseUrl = "{{ route('events.index') }}";
            window.location.href = baseUrl + '?category=' + category;
        });

        // Initialize location text scrolling for long texts
        $('.location-text').each(function() {
            if (this.scrollWidth > this.clientWidth) {
                $(this).addClass('scrolling-animation');
            } else {
                $(this).removeClass('scrolling-animation');
            }
        });

        // Initialize homepage calendar
        const calendarEl = document.getElementById('homepage-calendar');
        const tooltipEl = document.getElementById('event-mini-tooltip');

        console.log('Calendar element found:', calendarEl);
        console.log('FullCalendar available:', typeof FullCalendar !== 'undefined');

        // Make sure FullCalendar is available
        if (calendarEl && typeof FullCalendar !== 'undefined') {
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: ''
                },
                buttonText: {
                    today: 'Hari Ini'
                },
                themeSystem: 'bootstrap',
                events: "{{ route('calendar.events') }}",
                height: 'auto',
                aspectRatio: 1.35,
                dayMaxEvents: 2, // allow "more" link when too many events
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
                eventDisplay: 'block',
                eventClick: function(info) {
                    info.jsEvent.preventDefault();
                    window.location.href = info.event.url;
                },
                eventDidMount: function(info) {
                    // Enhanced custom tooltip
                    const event = info.event;

                    // Add mouseover event
                    info.el.addEventListener('mouseover', function(e) {
                        // Create tooltip content
                        let tooltipContent = `
                                <h5>${event.title}</h5>
                                <p><i class="fa fa-calendar mr-1"></i> ${new Date(event.start).toLocaleDateString('id-ID', {day: 'numeric', month: 'short'})}</p>
                            `;

                        if (event.extendedProps.location) {
                            tooltipContent += `<p><i class="fa fa-map-marker mr-1"></i> ${event.extendedProps.location}</p>`;
                        }

                        if (event.extendedProps.category) {
                            tooltipContent += `<p><i class="fa fa-tag mr-1"></i> ${event.extendedProps.category}</p>`;
                        }

                        // Set content and position
                        tooltipEl.innerHTML = tooltipContent;

                        const rect = info.el.getBoundingClientRect();
                        tooltipEl.style.top = (rect.top + window.scrollY - 5) + 'px';
                        tooltipEl.style.left = (rect.right + window.scrollX + 10) + 'px';

                        // Apply category color as border color
                        if (event.backgroundColor) {
                            tooltipEl.style.borderLeftColor = event.backgroundColor;
                        }

                        // Show tooltip with a small delay
                        setTimeout(() => {
                            tooltipEl.classList.add('show');
                        }, 50);
                    });

                    // Add mouseout event
                    info.el.addEventListener('mouseout', function() {
                        tooltipEl.classList.remove('show');
                    });
                },
                datesSet: function(dateInfo) {
                    // Adjust height based on number of weeks displayed
                    const weekCount = dateInfo.end.getDate() > 28 ? 6 : 5;
                    const newHeight = (weekCount * 80) + 80; // 80px per week plus header
                    calendarEl.style.minHeight = newHeight + 'px';
                }
            });

            calendar.render();

            // Hide tooltip when clicking elsewhere
            document.addEventListener('click', function() {
                tooltipEl.classList.remove('show');
            });

            // Handle window resize for responsive behavior
            window.addEventListener('resize', function() {
                calendar.updateSize();
            });
        } else {
            console.error('FullCalendar library is not available');
            // Display a fallback message if the calendar can't be initialized
            if (calendarEl) {
                calendarEl.innerHTML = '<div class="alert alert-info p-4 text-center">' +
                    '<i class="fas fa-calendar-alt fa-2x mb-3"></i>' +
                    '<p>Kalender tidak dapat dimuat. Silakan lihat halaman kalender lengkap.</p>' +
                    '<a href="{{ route("calendar") }}" class="btn btn-primary mt-2">Lihat Kalender</a>' +
                    '</div>';
            }
        }
    });
</script>
@endsection