<!-- resources/views/layouts/public.blade.php -->
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kim Đô - Hệ thống phân phối dược phẩm')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.jpg') }}">

    @include('layouts.head-css')

    {{-- owl carousel CSS --}}
    <link href="{{ URL::asset('assets/css/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/css/owl.theme.default.min.css') }}" rel="stylesheet">

    @stack('css')

    <style>
        /* CRITICAL: Override any CSS that breaks scrolling */
        html,
        body {
            overflow-x: hidden !important;
            overflow-y: auto !important;
            height: auto !important;
            max-height: none !important;
            position: static !important;
        }

        html {
            scroll-behavior: smooth;
        }

        :root {
            --primary-color: #2563EB;
            /* --primary-color: rgb(195, 0, 255); */
        }

        body {
            margin: 0;
            padding: 0;
            padding-top: 80px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
        }

        /* Ensure main content doesn't break layout */
        .main-content {
            width: 100%;
            position: relative;
            overflow: visible !important;
            height: auto !important;
        }

        /* Gradient backgrounds */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-gradient-light {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        /* Text gradient */
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5568d3 0%, #653a8b 100%);
        }

        /* Section spacing */
        .section-padding {
            padding: 80px 0;
        }

        /* Carousel container fix */
        .carousel-wrapper {
            margin: 0 !important;
            padding: 0 !important;
        }

        @media (max-width: 768px) {
            .section-padding {
                padding: 50px 0;
            }
        }

        /* Card hover effects */
        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        /* Button styles */
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* Back to top button */
        #backToTop {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 999;
        }

        .owl-carousel {
            position: relative;
            margin: 0 !important;
            padding: 0 !important;
        }

        .owl-carousel .owl-stage {
            margin: 0 !important;
            padding: 0 !important;
        }

        .owl-carousel .item {
            margin: 0 !important;
            padding: 0 !important;
        }

        .owl-carousel .owl-nav {
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
        }

        .owl-nav button {
            color: var(--primary-color) !important;
            border-radius: 50% !important;
            width: 45px;
            height: 45px;
            font-size: 20px !important;
        }

        .owl-nav button:hover {
            background:
                color-mix(in srgb, var(--primary-color) 12%, transparent) !important;
        }



        .owl-nav button span {
            display: none;
        }

        .owl-dots {
            position: absolute;
            bottom: 15px;
            width: 100%;
            text-align: center;
            margin: 0 !important;
        }

        .owl-theme .owl-dots .owl-dot span {
            width: 12px;
            height: 12px;
            border: 1px solid var(--primary-color) !important;
            background: transparent !important;
            border-radius: 50%;
            margin: 5px;
            transition: 0.3s;
        }

        .owl-theme .owl-dots .owl-dot.active span {
            background: var(--primary-color) !important;
        }

        .owl-theme .owl-dots .owl-dot:hover span {
            background: color-mix(in srgb, var(--primary-color) 80%, transparent) !important;
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Public Navbar -->
    @include('layouts.public-navbar')

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-gradient rounded-circle d-none" style="width: 50px; height: 50px;">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Owl Carousel JS -->
    <script src="{{ URL::asset('assets/js/owl.carousel.min.js') }}"></script>

    <!-- Scripts -->
    <script>
        // Wait for DOM to be ready
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS if available
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 800,
                    easing: 'ease-in-out',
                    once: true,
                    offset: 100
                });
            }

            // Back to top button
            const backToTopBtn = document.getElementById('backToTop');

            if (backToTopBtn) {
                window.addEventListener('scroll', function() {
                    if (window.scrollY > 300) {
                        backToTopBtn.classList.remove('d-none');
                    } else {
                        backToTopBtn.classList.add('d-none');
                    }
                });

                backToTopBtn.addEventListener('click', function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            // Navbar scroll effect
            const navbar = document.querySelector('.navbar');
            if (navbar) {
                window.addEventListener('scroll', function() {
                    if (window.scrollY > 50) {
                        navbar.classList.add('shadow');
                    } else {
                        navbar.classList.remove('shadow');
                    }
                });
            }
        });
    </script>

    @stack('scripts')
    @stack('js')
</body>

</html>
