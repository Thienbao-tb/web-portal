<!-- resources/views/layouts/public-navbar.blade.php -->
<nav class="navbar navbar-expand-lg navbar-light bg-white navbar-fixed-top">
    <div class="container">
        <!-- Logo & Brand -->
        {{-- <a class="navbar-brand d-flex align-items-center fw-bold" href="{{ url('/') }}">
            <div class="logo-wrapper me-2">
                <i class="fas fa-pills fa-2x text-white"></i>
            </div>
            <div class="d-flex flex-column">
                <span class="brand-name">Kim Đô</span>
                <small class="brand-subtitle">Hệ thống phân phối dược</small>
            </div>
        </a> --}}
        <div style="height: 60px">
            <a style="display: block; height: 100%; " class="navbar-brand d-flex align-items-center fw-bold"
                href="{{ url('/') }}">
                <img style="height: 100%;" src="{{ asset('images/kimdo.png') }}" alt="Kim Đô">
            </a>
        </div>


        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#publicNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">
            <!-- Center Menu -->
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a style="color: var(--primary-color); font-size: 1.1rem; font-weight: 500;"
                        class="nav-link text-uppercase {{ request()->is('/') ? 'active' : '' }}"
                        href="{{ url('/') }}">
                        Trang Chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a style="color: var(--primary-color); font-size: 1.1rem; font-weight: 500;"
                        class="nav-link text-uppercase {{ request()->is('products*') ? 'active' : '' }}"
                        href="{{ url('/products') }}">
                        Sản Phẩm
                    </a>
                </li>
                <li class="nav-item">
                    <a style="color: var(--primary-color); font-size: 1.1rem; font-weight: 500;"
                        class="nav-link text-uppercase {{ request()->is('about') ? 'active' : '' }}"
                        href="{{ url('/about') }}">
                        Về Chúng Tôi
                    </a>
                </li>
                <li class="nav-item">
                    <a style="color: var(--primary-color); font-size: 1.1rem; font-weight: 500;"
                        class="nav-link text-uppercase {{ request()->is('contact') ? 'active' : '' }}"
                        href="{{ url('/contact') }}">
                        Liên Hệ
                    </a>
                </li>
            </ul>

            <!-- Right Menu - Login/Register Buttons -->
            <div class="d-flex gap-2 align-items-center">
                <a class="btn btn-outline-primary px-4" href="{{ url('/login') }}">
                    <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
    /* Fixed navbar at the top - Always visible */
    .navbar-fixed-top {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        z-index: 1030 !important;
        background-color: #ffffff !important;
        transition: all 0.3s ease;
        border-bottom: 1px solid #e9ecef;
        padding: 0.75rem 0;
    }

    /* Add shadow when scrolled */
    .navbar-fixed-top.scrolled {
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1) !important;
        border-bottom-color: #e9ecef;
    }

    .logo-wrapper {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .brand-name {
        font-size: 1.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 700;
    }

    .brand-subtitle {
        font-size: 0.7rem;
        color: #6c757d;
        font-weight: 400;
        margin-top: -3px;
    }

    .navbar-nav .nav-link {
        padding: 0.5rem 1rem;
        color: #6c757d;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
    }

    .navbar-nav .nav-link:hover {
        color: #667eea;
    }

    .navbar-nav .nav-link.active {
        color: #667eea;
        font-weight: 600;
    }

    .navbar-nav .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 50%;
        transform: translateX(-50%);
        width: 60%;
        height: 3px;
        background: var(--primary-color);
        border-radius: 2px;
    }

    .btn-outline-primary {
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        background: var(--primary-color);
        border-color: transparent;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        color: white;
        background: linear-gradient(135deg, #5568d3 0%, #653a8b 100%);
    }

    @media (max-width: 991.98px) {
        .navbar-nav .nav-link.active::after {
            display: none;
        }

        .navbar-collapse {
            margin-top: 1rem;
        }

        .d-flex.gap-2 {
            margin-top: 1rem;
            flex-direction: column;
            width: 100%;
        }

        .d-flex.gap-2 .btn {
            width: 100%;
        }
    }
</style>

<script>
    // Add scrolled class to navbar on scroll
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.querySelector('.navbar-fixed-top');

        if (navbar) {
            function handleScroll() {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }

            // Initial check
            handleScroll();

            // Listen to scroll event
            window.addEventListener('scroll', handleScroll);
        }
    });
</script>
