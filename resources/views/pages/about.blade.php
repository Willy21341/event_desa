@extends('layouts.app')

@section('title', 'Tentang Kami - Desa Wisata Events & Tourism Portal')

@section('styles')
<style>
    /* Floating Animation */
    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    .stat-card {
        background: #fff;
        border-radius: 10px;
        padding: 30px 20px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        border: none;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 700;
        color: #007bff;
        margin-bottom: 10px;
        display: block;
    }

    .stat-label {
        font-size: 1.1rem;
        color: #6c757d;
        font-weight: 500;
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        background: #007bff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 2rem;
    }

    .team-card {
        background: #fff;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        border: none;
    }

    .team-card:hover {
        transform: translateY(-5px);
    }

    .team-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #007bff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 3rem;
    }

    .section-title {
        position: relative;
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: #007bff;
    }

    .mission-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 30px;
        margin-bottom: 20px;
        border-left: 5px solid #007bff;
    }

    .category-badge {
        display: inline-block;
        background: #007bff;
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        margin: 5px;
    }
</style>
@endsection

@section('content')
<!-- About Header -->
<div class="container-fluid bg-primary py-5 mb-5 position-relative overflow-hidden">
    <!-- Background Animation Elements -->
    <div class="position-absolute top-0 start-0 w-100 h-100">
        <div class="position-absolute" style="top: 10%; left: 10%; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
        <div class="position-absolute" style="top: 60%; right: 15%; width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 8s ease-in-out infinite reverse;"></div>
        <div class="position-absolute" style="top: 30%; left: 70%; width: 60px; height: 60px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 7s ease-in-out infinite;"></div>
    </div>

    <div class="container py-5 position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 text-white mb-3 fw-bold">
                    Tentang Desa Wisata
                </h1>
                <p class="text-white mb-4 lead fs-5">
                    Platform digital terdepan untuk mengelola dan mempromosikan event wisata desa di seluruh Indonesia. Mari bersama membangun pariwisata desa yang berkelanjutan.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Section -->
<div class="container-fluid py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <span class="stat-number">{{ $totalEvents }}</span>
                    <span class="stat-label">Event Aktif</span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <span class="stat-number">{{ number_format($totalParticipants) }}</span>
                    <span class="stat-label">Total Peserta</span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <span class="stat-number">{{ $totalStands }}</span>
                    <span class="stat-label">Stand Terbooking</span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <span class="stat-number">{{ $categories->count() }}</span>
                    <span class="stat-label">Kategori Event</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- About Us Section -->
<div class="container py-5">
    <div class="row">
        <div class="col-lg-6 mb-5">
            <h2 class="section-title">Tentang Kami</h2>
            <p class="text-justify">
                <strong>Desa Wisata</strong> adalah platform digital inovatif yang didedikasikan untuk mengembangkan dan mempromosikan potensi wisata desa di Indonesia. Kami menyediakan solusi lengkap untuk pengelolaan event, dari perencanaan hingga eksekusi, dengan teknologi modern yang mudah digunakan.
            </p>
            <p class="text-justify">
                Platform kami memungkinkan desa-desa di Indonesia untuk menyelenggarakan berbagai jenis event seperti festival budaya, konser musik, kompetisi, workshop, dan acara wisata lainnya dengan sistem manajemen yang terintegrasi dan profesional.
            </p>
            <div class="mission-card">
                <h5><i class="fas fa-bullseye text-primary mr-2"></i>Misi Kami</h5>
                <p class="mb-0">Memberdayakan desa-desa di Indonesia melalui teknologi digital untuk mengembangkan potensi wisata dan ekonomi kreatif masyarakat desa.</p>
            </div>
        </div>
        <div class="col-lg-6 mb-5">
            <img src="{{ asset('template/img/about.png') }}" alt="About Us" class="img-fluid rounded shadow">
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container-fluid py-5" style="background: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">Fitur Unggulan</h2>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h5>Manajemen Event</h5>
                    <p>Sistem lengkap untuk mengelola event dari A sampai Z, mulai dari pembuatan hingga pelaporan.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <h5>Sistem Tiket Digital</h5>
                    <p>Penjualan tiket online dengan QR code, payment gateway terintegrasi, dan validasi real-time.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <h5>Booking Stand</h5>
                    <p>Sistem reservasi stand untuk pameran, bazaar, dan acara dagang dengan manajemen lokasi.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h5>Payment Gateway</h5>
                    <p>Integrasi dengan Midtrans untuk pembayaran yang aman dan mudah melalui berbagai metode.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <h5>QR Code Scanner</h5>
                    <p>Sistem check-in otomatis dengan QR code untuk validasi tiket dan monitoring peserta.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h5>Analytics & Reports</h5>
                    <p>Dashboard analytics lengkap dengan laporan penjualan, peserta, dan performa event.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Categories Section -->
<div class="container py-5">
    <h2 class="section-title">Kategori Event</h2>
    <div class="row">
        <div class="col-lg-12 text-center">
            <p class="lead mb-4">Kami mendukung berbagai jenis event untuk mengembangkan potensi desa wisata:</p>
            <div class="mb-4">
                @foreach($categories as $category)
                <span class="category-badge">
                    {{ ucfirst($category->category) }} ({{ $category->total }})
                </span>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-lg-6 mb-4">
            <div class="mission-card">
                <h5><i class="fas fa-music text-primary mr-2"></i>Festival & Konser</h5>
                <p class="mb-0">Event musik, festival budaya, dan pertunjukan seni untuk mempromosikan kekayaan budaya desa.</p>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="mission-card">
                <h5><i class="fas fa-trophy text-primary mr-2"></i>Kompetisi & Lomba</h5>
                <p class="mb-0">Berbagai perlombaan dan kompetisi untuk meningkatkan partisipasi masyarakat dan wisatawan.</p>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="mission-card">
                <h5><i class="fas fa-graduation-cap text-primary mr-2"></i>Workshop & Training</h5>
                <p class="mb-0">Pelatihan dan workshop untuk pengembangan keterampilan masyarakat desa.</p>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="mission-card">
                <h5><i class="fas fa-camera text-primary mr-2"></i>Wisata & Rekreasi</h5>
                <p class="mb-0">Event wisata, tour, dan aktivitas rekreasi untuk menarik pengunjung ke desa.</p>
            </div>
        </div>
    </div>
</div>

<!-- Vision & Mission Section -->
<div class="container-fluid py-5" style="background: #007bff; color: white;">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <h3><i class="fas fa-eye mr-3"></i>Visi</h3>
                <p class="lead">Menjadi platform digital terdepan dalam pemberdayaan desa wisata Indonesia melalui teknologi inovatif dan berkelanjutan.</p>
            </div>
            <div class="col-lg-6 mb-4">
                <h3><i class="fas fa-rocket mr-3"></i>Misi</h3>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check mr-2"></i>Menyediakan platform teknologi yang mudah digunakan untuk pengelolaan event desa</li>
                    <li class="mb-2"><i class="fas fa-check mr-2"></i>Memfasilitasi promosi dan pemasaran potensi wisata desa</li>
                    <li class="mb-2"><i class="fas fa-check mr-2"></i>Mendukung ekonomi kreatif dan UMKM di desa-desa Indonesia</li>
                    <li class="mb-2"><i class="fas fa-check mr-2"></i>Membangun ekosistem digital yang berkelanjutan untuk desa wisata</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Contact Info Section -->
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto text-center">
            <h2 class="section-title">Hubungi Kami</h2>
            <p class="lead mb-4">Siap membantu desa Anda mengembangkan potensi wisata? Mari bergabung dengan kami!</p>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-icon mx-auto" style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h5>Telepon</h5>
                    <p>+62 812 3456 7890</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon mx-auto" style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h5>Email</h5>
                    <p>info@desawisata.com</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon mx-auto" style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h5>Alamat</h5>
                    <p>Indonesia</p>
                </div>
            </div>

            <div class="mt-4">
                <a href="/events" class="btn btn-primary btn-lg mr-3">Lihat Event</a>
                <a href="/contact" class="btn btn-outline-primary btn-lg">Kontak Kami</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Animate statistics numbers
        $('.stat-number').each(function() {
            const $this = $(this);
            const countTo = parseInt($this.text().replace(/,/g, ''));

            $({
                countNum: 0
            }).animate({
                countNum: countTo
            }, {
                duration: 2000,
                easing: 'swing',
                step: function() {
                    $this.text(Math.floor(this.countNum).toLocaleString());
                },
                complete: function() {
                    $this.text(countTo.toLocaleString());
                }
            });
        });
    });
</script>
@endsection