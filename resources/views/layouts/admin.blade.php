<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin')</title>

    <link rel="shortcut icon" href="{{ asset('mazer/assets/compiled/svg/favicon.svg') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('mazer/assets/compiled/png/favicon.png') }}" type="image/png">

    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/iconly.css') }}"> <!-- DataTable CSS -->
    <link rel="stylesheet"
        href="{{ asset('mazer/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/table-datatable-jquery.css') }}">

    <!-- HTML5 QR Code Scanner Library (CDN) - com fallback -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        // Verificar se a biblioteca foi carregada corretamente
        window.addEventListener('DOMContentLoaded', function() {
            if (typeof Html5QrcodeScanner !== 'function') {
                console.warn("HTML5QrcodeScanner não foi carregado pelo CDN principal, tentando alternativa");
                const script = document.createElement('script');
                script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js';
                script.async = true;
                document.head.appendChild(script);
            } else {
                console.log("HTML5QrcodeScanner carregado com sucesso");
            }
        });
    </script>

    <!-- Layout Fix Styles -->
    <style>
        /* Ensure proper layout structure */
        #app {
            display: flex;
            min-height: 100vh;
        }

        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 300px;
            height: 100vh;
            z-index: 1000;
            transform: translateX(0);
            transition: transform 0.3s ease;
        }

        #main {
            flex: 1;
            margin-left: 300px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        .page-heading {
            padding: 1.5rem 1.5rem 1rem;

        }

        .page-content {
            padding: 1.5rem;
        }

        /* Mobile responsiveness */
        @media (max-width: 1199.98px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.active {
                transform: translateX(0);
            }

            #main {
                margin-left: 0;
            }
        }

        /* Dark mode support */
        body.theme-dark .page-heading {
            background: #25396f;
            border-bottom-color: #3e5085;
        }
    </style>

    @yield('styles')
</head>

<body>
    <script src="{{ asset('mazer/assets/static/js/initTheme.js') }}"></script>
    <div id="app">
        @include('layouts.parts.sidebar_admin')

        <div id="main">
            @yield('content')

            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>{{ date('Y') }} &copy; Desa Wisata Event Management</p>
                    </div>
                    <div class="float-end">
                        <p>Crafted with <span class="text-danger"><i class="bi bi-heart-fill icon-mid"></i></span>
                            by <a href="#">Desa Wisata Team</a></p>
                    </div>
                </div>
            </footer>
        </div>
    </div> <!-- jQuery -->
    <script src="{{ asset('mazer/assets/extensions/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('mazer/assets/static/js/components/dark.js') }}"></script>
    <script src="{{ asset('mazer/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('mazer/assets/compiled/js/app.js') }}"></script>

    <!-- DataTable JS -->
    <script src="{{ asset('mazer/assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('mazer/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>

    <script>
        // Debug script to check if jQuery and DataTables are loaded
        document.addEventListener('DOMContentLoaded', function() {
            console.log('jQuery loaded:', typeof jQuery !== 'undefined');
            console.log('DataTables loaded:', typeof jQuery !== 'undefined' && typeof jQuery.fn.DataTable !== 'undefined');
            console.log('HTML5QrcodeScanner loaded:', typeof Html5QrcodeScanner === 'function');

            // Se a biblioteca QR não estiver carregada, verificar e tentar carregar novamente
            if (typeof Html5QrcodeScanner !== 'function' && !window.qrLibraryLoaded) {
                console.warn("QR library not loaded properly, trying again");
                loadQrLibrary('https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js');
            }
        });
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Facebook SDK -->
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>
    <script>
        window.fbAsyncInit = function() {
            FB.init({
                appId: '1663836094268406',
                cookie: true,
                xfbml: true,
                version: 'v18.0'
            });
        };
    </script>

    @yield('scripts')
    @stack('scripts')
</body>

</html>