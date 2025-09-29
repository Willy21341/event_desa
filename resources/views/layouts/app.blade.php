<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Edukate - Online Education Website')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Meta Tags -->
    @stack('meta')

    <!-- Favicon -->
    <link href="{{ asset('template/img/favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('template/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('template/css/style.css') }}" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('template/css/custom.css') }}" rel="stylesheet">

    <!-- Custom User Dropdown Styles -->
    <style>
        /* User Dropdown Styles - Simple Version */
        .user-dropdown .user-profile-link {
            padding: 8px 15px !important;
            border-radius: 25px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            text-decoration: none !important;
            color: #495057 !important;
        }

        /* Hide default Bootstrap dropdown arrow */
        .user-dropdown .dropdown-toggle::after {
            display: none !important;
        }

        .user-dropdown .user-profile-link:hover {
            background: #e9ecef;
            border-color: #2878EB;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(40, 120, 235, 0.15);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #2878EB;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
        }

        .user-avatar i {
            font-size: 16px;
            color: white;
        }

        .user-avatar-large {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #2878EB;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }

        .user-avatar-large i {
            font-size: 28px;
            color: white;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: #495057;
            line-height: 1.2;
            margin-bottom: 2px;
        }

        .user-role {
            font-size: 11px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .user-dropdown-menu {
            min-width: 250px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 0;
            margin-top: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .user-dropdown-menu .dropdown-header {
            background: #f8f9fa;
            color: #495057;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
        }

        .user-dropdown-menu .dropdown-header h6 {
            color: #495057;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .user-dropdown-menu .dropdown-header small {
            color: #6c757d;
            font-size: 12px;
        }

        .user-dropdown-menu .dropdown-item {
            padding: 12px 20px;
            font-size: 14px;
            transition: all 0.2s ease;
            border-bottom: 1px solid #f8f9fa;
        }

        .user-dropdown-menu .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #2878EB;
            padding-left: 25px;
        }

        .user-dropdown-menu .dropdown-item i {
            width: 20px;
            text-align: center;
            color: #6c757d;
            margin-right: 10px;
        }

        .user-dropdown-menu .dropdown-item:hover i {
            color: #2878EB;
        }

        .user-dropdown-menu .dropdown-item.text-danger:hover {
            background-color: #fff5f5;
            color: #dc3545 !important;
        }

        .user-dropdown-menu .dropdown-item.text-danger i {
            color: #dc3545;
        }

        .user-dropdown-menu .dropdown-divider {
            margin: 0;
            border-top: 1px solid #dee2e6;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .user-info {
                display: none;
            }

            .user-dropdown-menu {
                min-width: 220px;
            }
        }

        /* Chevron icon styling */
        .user-dropdown .fa-chevron-down {
            transition: transform 0.2s ease;
            font-size: 10px;
            color: #6c757d;
            margin-left: 8px;
        }

        .user-dropdown.show .fa-chevron-down {
            transform: rotate(180deg);
        }
    </style>

    <!-- Custom User Dashboard Styles -->
    <style>
        .text-purple {
            color: #7b1fa2 !important;
        }

        .dashboard-card .card-header {
            background: transparent;
            border-bottom: 2px solid #f8f9fa;
            padding: 1.5rem;
        }

        .dashboard-card .card-body {
            padding: 1.5rem;
        }

        .user-dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .user-dropdown-menu .dropdown-item {
            padding: 0.75rem 1.25rem;
            transition: background-color 0.2s ease;
        }

        .user-dropdown-menu .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .user-dropdown-menu .dropdown-item i {
            width: 20px;
            margin-right: 10px;
        }

        .navbar-brand {
            font-weight: bold;
            color: #2878EB !important;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #2878EB !important;
        }

        .btn-primary {
            background-color: #2878EB;
            border: none;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #1c5aa8;
            transform: translateY(-1px);
        }

        /* Video Contest Dropdown Styles */
        .navbar-nav .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            min-width: 280px;
        }

        .navbar-nav .dropdown-header {
            background: linear-gradient(135deg, #2878EB 0%, #1c5aa8 100%);
            color: white;
            font-weight: 600;
            padding: 12px 16px;
            margin: 0;
            border-radius: 8px 8px 0 0;
        }

        .navbar-nav .dropdown-item {
            padding: 10px 16px;
            font-size: 14px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }

        .navbar-nav .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #2878EB;
            transform: translateX(2px);
        }

        .navbar-nav .dropdown-item i {
            color: #2878EB;
            width: 20px;
            margin-right: 8px;
        }

        .navbar-nav .dropdown-item-text {
            padding: 12px 16px;
            color: #6c757d;
            font-style: italic;
        }

        .navbar-nav .dropdown-divider {
            margin: 8px 0;
            border-color: #e9ecef;
        }

        /* Video Contest Button Styling */
        .navbar-nav .nav-link.dropdown-toggle::after {
            margin-left: 8px;
            font-size: 12px;
        }

        .navbar-nav .nav-link.dropdown-toggle.active {
            color: #2878EB !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {

            .welcome-section,
            .transaction-header {
                padding: 1.5rem;
            }

            .welcome-section h1,
            .transaction-header h1 {
                font-size: 1.5rem;
            }

            .stat-card {
                margin-bottom: 1rem;
            }

            .dashboard-card {
                margin-bottom: 1rem;
            }

            .transaction-card .row {
                text-align: center;
            }

            .transaction-card .col-md-1 {
                margin-bottom: 1rem;
            }

            .transaction-actions {
                justify-content: center;
            }
        }

        /* Animation keyframes */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.5s ease-out;
        }

        .animate-fade-in-delay {
            animation: fadeInUp 0.5s ease-out 0.2s both;
        }

        /* Loading states */
        .loading-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }
    </style>

    @yield('styles')
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid bg-dark">
        <div class="row py-2 px-lg-5">
            <div class="col-lg-6 text-center text-lg-left mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center text-white">
                    <small><i class="fa fa-phone-alt mr-2"></i>+62 813 1453 0246</small>
                    <small class="px-3">|</small>
                    <small><i class="fa fa-envelope mr-2"></i>info@desawisata.com</small>
                </div>
            </div>
            <div class="col-lg-6 text-center text-lg-right">
                <div class="d-inline-flex align-items-center">
                    <a class="text-white px-2" href="">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a class="text-white px-2" href="">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a class="text-white px-2" href="">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a class="text-white px-2" href="">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a class="text-white pl-2" href="">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0 px-lg-5">
            <a href="/" class="navbar-brand ml-lg-3">
                <h1 class="m-0 text-uppercase text-primary"><i class="fa fa-mountain mr-3"></i>Desa Wisata</h1>
            </a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-lg-3" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href="/" class="nav-item nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
                    <a href="/about" class="nav-item nav-link {{ request()->is('about') ? 'active' : '' }}">About</a>
                    <a href="/events" class="nav-item nav-link {{ request()->is('events') ? 'active' : '' }}">Events</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ request()->is('events/*/video-contest*') || request()->is('video-contest*') ? 'active' : '' }}"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Video Contest
                        </a>
                        <div class="dropdown-menu">
                            <h6 class="dropdown-header">Video Contest Events</h6>
                            @php
                            $videoContestEvents = \App\Models\Event::where('is_video_contest', true)
                            ->where('is_active', true)
                            ->orderBy('created_at', 'desc')
                            ->limit(3)
                            ->get();

                            $totalVideoContestEvents = \App\Models\Event::where('is_video_contest', true)
                            ->where('is_active', true)
                            ->count();
                            @endphp
                            @forelse($videoContestEvents as $event)
                            <a href="{{ route('video-contest.gallery', $event->slug) }}" class="dropdown-item">
                                <i class="fas fa-video mr-2"></i>{{ Str::limit($event->title, 30) }}
                            </a>
                            @empty
                            <span class="dropdown-item-text text-muted">
                                <i class="fas fa-info-circle mr-2"></i>No video contests available
                            </span>
                            @endforelse
                            @if($totalVideoContestEvents > 3)
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('video-contest.all.index') }}" class="dropdown-item">
                                <i class="fas fa-list mr-2"></i>Lihat Semua Video Contest ({{ $totalVideoContestEvents }})
                            </a>
                            @elseif($totalVideoContestEvents > 0 && $totalVideoContestEvents <= 3)
                                <div class="dropdown-divider">
                        </div>
                        <a href="{{ route('video-contest.all.index') }}" class="dropdown-item">
                            <i class="fas fa-list mr-2"></i>Lihat Semua Video Contest
                        </a>
                        @endif
                    </div>
                </div>
                <a href="{{ route('calendar') }}" class="nav-item nav-link {{ request()->routeIs('calendar') ? 'active' : '' }}">Calendar</a>
                <a href="{{ route('contact') }}"
                    class="nav-item nav-link {{ request()->is('contact') ? 'active' : '' }}">Contact</a>
            </div>
            <div class="navbar-nav">
                @guest
                <a href="{{ route('login') }}" class="btn btn-primary py-2 px-4 ml-auto d-none d-lg-block">Login</a>
                @else
                <div class="nav-item dropdown user-dropdown">
                    <a href="#" class="nav-link dropdown-toggle user-profile-link" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="user-info d-none d-md-block">
                                <span class="user-name">{{ Auth::user()->name }}</span>
                                <small class="user-role">{{ ucfirst(Auth::user()->role ?? 'User') }}</small>
                            </div>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu">
                        <li class="dropdown-header">
                            <div class="user-avatar-large">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h6>{{ Auth::user()->name }}</h6>
                            <small>{{ Auth::user()->email }}</small>
                        </li>

                        @if(Auth::user()->role !== 'admin' && Auth::user()->role !== 'super_admin')
                        <li>
                            <a href="{{ route('dashboard') }}" class="dropdown-item">
                                <i class="fas fa-tachometer-alt"></i>My Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('user.transactions') }}" class="dropdown-item">
                                <i class="fas fa-receipt"></i>My Transactions
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('user.video-submissions') }}" class="dropdown-item">
                                <i class="fas fa-video"></i>My Video Submissions
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.show') }}" class="dropdown-item">
                                <i class="fas fa-user"></i>My Profile
                            </a>
                        </li>
                        @endif

                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'super_admin')
                        <li>
                            <a href="{{ route('admin.profile.show') }}" class="dropdown-item">
                                <i class="fas fa-user-shield"></i>Admin Profile
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                                <i class="fas fa-tachometer-alt"></i>Admin Dashboard
                            </a>
                        </li>
                        @endif

                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a href="#" class="dropdown-item text-danger"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>Logout
                            </a>
                        </li>
                    </ul>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
                @endguest
            </div>
    </div>
    </nav>
    </div>
    <!-- Navbar End -->

    <!-- Content -->
    @yield('content')

    <!-- Footer Start -->
    <div class="container-fluid position-relative overlay-top bg-dark text-white-50 py-5" style="margin-top: 90px;">
        <div class="container mt-5 pt-5">
            <div class="row">
                <div class="col-md-6 mb-5">
                    <a href="/" class="navbar-brand">
                        <h1 class="mt-n2 text-uppercase text-white"><i class="fa fa-mountain mr-3"></i>Desa Wisata</h1>
                    </a>
                    <p class="m-0">Nikmati pengalaman budaya yang autentik di desa wisata kami. Dari festival
                        tradisional
                        hingga kuliner khas, kami menawarkan berbagai event menarik yang memperkenalkan kekayaan budaya
                        lokal kepada pengunjung.</p>
                </div>
                <div class="col-md-6 mb-5">
                    <h3 class="text-white mb-4">Newsletter</h3>
                    <div class="w-100">
                        <div class="input-group">
                            <input type="text" class="form-control border-light" style="padding: 30px;"
                                placeholder="Your Email Address">
                            <div class="input-group-append">
                                <button class="btn btn-primary px-4">Sign Up</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-5">
                    <h3 class="text-white mb-4">Kontak Kami</h3>
                    <p><i class="fa fa-map-marker-alt mr-2"></i>Jalan Desa Wisata No. 123, Kabupaten Sleman, Yogyakarta, Indonesia
                    </p>
                    <p><i class="fa fa-phone-alt mr-2"></i>+62 813 1453 0246</p>
                    <p><i class="fa fa-envelope mr-2"></i>info@desawisata.com</p>
                    <div class="d-flex justify-content-start mt-4">
                        <a class="text-white mr-4" href="https://twitter.com/desawisata" target="_blank" rel="noopener"><i class="fab fa-2x fa-twitter"></i></a>
                        <a class="text-white mr-4" href="https://facebook.com/desawisata" target="_blank" rel="noopener"><i class="fab fa-2x fa-facebook-f"></i></a>
                        <a class="text-white mr-4" href="https://instagram.com/desawisata" target="_blank" rel="noopener"><i class="fab fa-2x fa-instagram"></i></a>
                        <a class="text-white" href="https://youtube.com/desawisata" target="_blank" rel="noopener"><i class="fab fa-2x fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-5">
                    <h3 class="text-white mb-4">Kategori Event</h3>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-white-50 mb-2" href="{{ route('events.index') }}?category=competition"><i
                                class="fa fa-angle-right mr-2"></i>Kompetisi</a>
                        <a class="text-white-50 mb-2" href="{{ route('events.index') }}?category=exhibition"><i
                                class="fa fa-angle-right mr-2"></i>Pameran</a>
                        <a class="text-white-50 mb-2" href="{{ route('events.index') }}?category=concert"><i
                                class="fa fa-angle-right mr-2"></i>Konser</a>
                        <a class="text-white-50 mb-2" href="{{ route('events.index') }}?category=seminar"><i
                                class="fa fa-angle-right mr-2"></i>Seminar</a>
                        <a class="text-white-50 mb-2" href="{{ route('events.index') }}?category=festival"><i
                                class="fa fa-angle-right mr-2"></i>Festival</a>
                        <a class="text-white-50" href="{{ route('events.index') }}"><i class="fa fa-angle-right mr-2"></i>Semua Event</a>
                    </div>
                </div>
                <div class="col-md-4 mb-5">
                    <h3 class="text-white mb-4">Tautan Cepat</h3>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-white-50 mb-2" href="{{ route('home') }}"><i class="fa fa-angle-right mr-2"></i>Beranda</a>
                        <a class="text-white-50 mb-2" href="{{ route('about') }}"><i class="fa fa-angle-right mr-2"></i>Tentang Kami</a>
                        <a class="text-white-50 mb-2" href="{{ route('events.index') }}"><i class="fa fa-angle-right mr-2"></i>Event</a>
                        <a class="text-white-50 mb-2" href="{{ route('calendar') }}"><i class="fa fa-angle-right mr-2"></i>Kalender</a>
                        @guest
                        <a class="text-white-50 mb-2" href="{{ route('login') }}"><i class="fa fa-angle-right mr-2"></i>Login</a>
                        <a class="text-white-50" href="{{ route('register') }}"><i class="fa fa-angle-right mr-2"></i>Daftar</a>
                        @else
                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'super_admin')
                        <a class="text-white-50 mb-2" href="{{ route('admin.dashboard') }}"><i class="fa fa-angle-right mr-2"></i>Dashboard Admin</a>
                        @endif
                        <a class="text-white-50" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-angle-right mr-2"></i>Logout</a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-white-50 border-top py-4"
        style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-left mb-3 mb-md-0">
                    <p class="m-0">Copyright &copy; <a class="text-white" href="#">Desa Wisata</a>. All Rights Reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <p class="m-0">Developed with ❤️ for our village community</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('template/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('template/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('template/js/main.js') }}"></script>
    <script src="{{ asset('template/js/custom.js') }}"></script>


    <!-- Video Contest Functions -->
    <script src="{{ asset('template/js/video-contest.js') }}"></script>

    <!-- Bootstrap Dropdown Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function(dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });

            const userDropdown = document.querySelector('.user-dropdown');
            if (userDropdown) {
                const dropdownToggle = userDropdown.querySelector('.dropdown-toggle');
                dropdownToggle.addEventListener('show.bs.dropdown', function() {
                    userDropdown.classList.add('show');
                });
                dropdownToggle.addEventListener('hide.bs.dropdown', function() {
                    userDropdown.classList.remove('show');
                });
            }
        });
    </script>

    @yield('scripts')
    @stack('scripts')
</body>

</html>