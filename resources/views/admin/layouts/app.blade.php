<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Kim Đô</title>
    <link rel="icon" type="image/x-icon" href="{{ URL::asset('images/logo.png') }}">
    @include('layouts.head-css')

    @stack('css')
    <style>
        :root {
            --primary-color: #2563EB;
            --sidebar-width: 290px;
            --header-height: 50px;
            --secondary-color: #764ba2;
        }

        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            overflow-x: hidden !important;
            overflow-y: auto !important;
            height: auto !important;
            max-height: none !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 16rem !important;
            height: 100vh;
            background: #fff;
            color: #6c757d;
            overflow-y: auto;
            overflow-x: hidden;
            transition: width 0.3s ease;
            z-index: 1000;
        }

        .sidebar.collapsed {
            width: 70px !important;
        }

        .sidebar.collapsed:hover {
            width: 16rem !important;
        }

        .sidebar.collapsed .sidebar-logo h4,
        .sidebar.collapsed .sidebar-logo small {
            opacity: 0;
            visibility: hidden;
        }

        .sidebar.collapsed:hover .sidebar-logo h4,
        .sidebar.collapsed:hover .sidebar-logo small {
            opacity: 1;
            visibility: visible;
        }

        .sidebar.collapsed .menu-item span {
            max-width: 0;
            overflow: hidden;
            opacity: 0;
            transition: max-width 0.3s ease, opacity 0.2s ease;
            white-space: nowrap;
        }

        .sidebar.collapsed:hover .menu-item span {
            max-width: 200px;
            opacity: 1;
        }

        .sidebar.collapsed:hover .menu-section {
            padding: 10px 20px;
            height: auto;
        }

        .sidebar-logo {
            padding: 20px 20px 0 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            overflow: hidden;
            min-height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-logo-img {
            width: 140px;
            transition: width 0.3s ease;
        }

        .sidebar.collapsed .sidebar-logo-img {
            width: 40px;
        }

        .sidebar.collapsed:hover .sidebar-logo-img {
            width: 150px;
        }

        .sidebar-logo h4 {
            font-weight: bold;
            margin: 0;
            white-space: nowrap;
        }

        .sidebar-logo small {
            opacity: 0.8;
            white-space: nowrap;
            display: block;
        }

        .sidebar-menu {
            padding: 0 8px;
        }

        .menu-item {
            font-size: 14px;
            padding: 12px 12px 12px 14.5px;
            color: #6c757d;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s;
            white-space: nowrap;
            min-height: 49px;
            box-sizing: border-box;
            border-radius: 0.5rem;
        }

        .menu-item:hover,
        .menu-item.active {
            background:
                color-mix(in srgb, var(--primary-color) 12%, transparent);
            color: var(--primary-color);
            font-weight: 600;
        }

        .menu-item i {
            width: 25px;
            min-width: 25px;
            margin-right: 10px;
            font-size: 16px;
            text-align: center;
        }

        /* icon ở vị trí cố định 35px từ trái sidebar trong cả 2 trạng thái
           expanded:  sidebar-menu(8) + padding-left(14.5) + icon/2(12.5) = 35px
           collapsed: sidebar-menu(8) + padding-left(14.5) + icon/2(12.5) = 35px */
        .sidebar.collapsed .menu-item,
        .sidebar.collapsed:hover .menu-item {
            padding: 11px 14.5px;
            justify-content: flex-start;
        }

        .sidebar.collapsed .menu-item:hover,
        .sidebar.collapsed .menu-item.active,
        .sidebar.collapsed:hover .menu-item:hover,
        .sidebar.collapsed:hover .menu-item.active {
            background: color-mix(in srgb, var(--primary-color) 12%, transparent);
        }

        .menu-item span {
            transition: max-width 0.3s ease, opacity 0.2s ease;
        }

        .sidebar:not(.collapsed) .menu-item span {
            max-width: 200px;
            overflow: hidden;
            opacity: 1;
        }

        .sidebar.collapsed:hover .menu-item span {
            transition: max-width 0.3s ease, opacity 0.2s ease;
        }

        .menu-section {
            padding: 10px 20px;
            font-size: 12px;
            text-transform: uppercase;
            opacity: 0.6;
            font-weight: 600;
            letter-spacing: 1px;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity 0.2s;
        }

        .sidebar.collapsed .menu-section {
            padding: 0;
            height: 0;
            margin: 0;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Header */
        .main-header {
            position: fixed;
            top: 0;
            left: 16rem;
            right: 0;
            height: var(--header-height);
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 999;
            transition: left 0.3s ease;
        }

        .sidebar.collapsed~.main-header {
            left: 70px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            font-size: 20px;
            cursor: pointer;
            color: #333;
            transition: all 0.3s ease;
        }

        .menu-toggle:hover {
            color: var(--primary-color);
            transform: scale(1.1);
        }

        .sidebar-logo h4,
        .sidebar-logo small {
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 5px 15px;
            border-radius: 20px;
            transition: background 0.3s;
        }

        .user-profile:hover {
            background: #f8f9fa;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .user-info {
            text-align: left;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: #333;
        }

        .user-role {
            font-size: 12px;
            color: #999;
        }

        /* Dropdown */
        .user-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            /* transition: all 0.3s; */
            z-index: 1000;
        }

        .user-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 8px 16px;
        }

        .dropdown-header-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }

        .dropdown-header-email {
            font-size: 12px;
            color: #999;
        }



        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: #333;
            text-decoration: none;
            transition: background 0.3s;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background: #f8f9fa;
        }

        .dropdown-item i {
            width: 18px;
            font-size: 14px;
            color: #666;
        }

        .dropdown-divider {
            height: 1px;
            background: #e0e0e0;
            margin: 8px 0;
        }

        .dropdown-item.logout {
            color: #dc3545;
        }

        .dropdown-item.logout i {
            color: #dc3545;
        }

        .dropdown-item.logout:hover {
            background: #fff5f5;
        }

        /* Main content */
        .main-content {
            margin-left: 16rem;
            padding-top: calc(var(--header-height) + 30px);
            padding-left: 30px;
            padding-right: 30px;
            padding-bottom: 30px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        .sidebar.collapsed~.main-content {
            margin-left: 70px;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 20px;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width:768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-header {
                left: 0 !important;
            }

            .main-content {
                margin-left: 0;
            }

            .header-search input {
                width: 200px;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        .main-header.scrolled {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
        }
    </style>

    @yield('styles')
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/kimdo.png') }}" alt="Kim Đô" class="sidebar-logo-img">
        </div>

        <!-- Cập nhật sidebar menu -->
        <div class="sidebar-menu">
            {{-- <a href="{{ route('admin.dashboard') }}"
                class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
            </a> --}}

            {{-- <div class="menu-section">Khách hàng</div> --}}

            {{-- Danh sách khách hàng lấy từ kho  --}}
            {{-- <a href="{{ route('admin.customer.index') }}"
                class="menu-item {{ request()->routeIs('admin.customer.index') ? 'active' : '' }}">
                <i class="fas fa-users"></i><span>Danh sách khách hàng</span>
            </a> --}}


            <a href="{{ route('admin.customer.index') }}"
                class="menu-item mb-1 {{ request()->routeIs('admin.customer.index') ? 'active' : '' }}">
                <i class="fas fa-users"></i><span>Danh Sách Khách Hàng</span>
            </a>

            {{--
            <a href="{{ route('admin.account.index') }}"
                class="menu-item {{ request()->routeIs('admin.account.*') ? 'active' : '' }}">
                <i class="fas fa-user-lock"></i><span>Quản lý tài khoản</span>
            </a> --}}
            {{-- <div class="menu-section">Đơn hàng</div> --}}
            <a href="{{ route('admin.order.index') }}"
                class="menu-item mb-1 {{ request()->routeIs('admin.order.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i><span>Danh Sách Đơn Hàng</span>
            </a>
            {{-- <div class="menu-section">Khuyến mãi</div> --}}
            {{-- <a href="{{ route('admin.promotion.index') }}"
                class="menu-item mb-1 {{ request()->routeIs('admin.promotion.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i><span>Danh Sách Khuyến Mãi</span>
            </a> --}}
            <a href="{{ route('admin.promotion-text.index') }}" class="menu-item ">
                <i class="fas fa-tags"></i><span>Khuyến mãi</span>
            </a>

            {{-- <div class="menu-section">Góp ý</div> --}}
            <a href="{{ route('admin.product.index') }}"
                class="menu-item mb-1 {{ request()->routeIs('admin.product.*') ? 'active' : '' }}">
                <i class="fas fa-cube"></i><span>Danh Sách Sản Phẩm</span>
            </a>

            <a href="{{ route('admin.feedback.index') }}"
                class="menu-item mb-1 {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}">
                <i class="fas fa-comments"></i><span>Danh Sách Góp Ý</span>
            </a>



        </div>
    </div>

    <!-- Header -->
    <div class="main-header" id="mainHeader">
        <div class="header-left">
            <i class="fas fa-chevron-left menu-toggle" id="menuToggle"></i>
        </div>

        <div class="header-right">
            <div class="user-profile" id="userProfile">
                <div class="user-avatar">AD</div>
                <div class="user-info">
                    <div class="user-name">Admin</div>
                    <div class="user-role">Quản trị viên</div>
                </div>
                <i class="fas fa-chevron-down" style="color:#999; font-size:12px;"></i>
            </div>
            <div class="user-dropdown">
                <div class="dropdown-header">
                    <div class="dropdown-header-name">Admin</div>
                    <div class="dropdown-header-email">admin@kimdopharma.com</div>
                </div>
                <div class="dropdown-menu-list">
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}" class="dropdown-item logout"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> <span>Đăng xuất</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>

    <!-- Main Content -->
    <div class="main-content fade-in">
        @yield('content')
    </div>

    <!-- Scripts -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const menuToggle = document.getElementById('menuToggle');
        const header = document.getElementById('mainHeader');
        const userProfile = document.getElementById('userProfile');
        const userDropdown = document.querySelector('.user-dropdown');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Load trạng thái sidebar từ localStorage
        const savedSidebarState = localStorage.getItem('sidebarCollapsed');
        if (savedSidebarState === 'true') {
            sidebar.classList.add('collapsed');
            menuToggle.className = 'fas fa-bars menu-toggle';
        }

        // Sidebar toggle
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');

            // Đổi icon và lưu trạng thái
            if (sidebar.classList.contains('collapsed')) {
                menuToggle.className = 'fas fa-bars menu-toggle';
                localStorage.setItem('sidebarCollapsed', 'true');
            } else {
                menuToggle.className = 'fas fa-chevron-left menu-toggle';
                localStorage.setItem('sidebarCollapsed', 'false');
            }
        });

        // Header scroll shadow
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) header.classList.add('scrolled');
            else header.classList.remove('scrolled');
        });

        // User dropdown toggle
        userProfile.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('active');
        });
        document.addEventListener('click', function(e) {
            if (!userProfile.contains(e.target) && !userDropdown.contains(e.target)) {
                userDropdown.classList.remove('active');
            }
        });
        userDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Global fetch wrapper with CSRF
        window.apiFetch = function(url, options = {}) {
            options.headers = {
                ...options.headers,
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            };
            return fetch(url, options);
        };
    </script>

    @yield('scripts')
    @stack('js')
</body>

</html>
