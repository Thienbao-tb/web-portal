<!-- resources\views\layouts\sidebar.blade.php -->
<div class="sidebar bg-white border-end shadow-sm" id="customerSidebar">
    <div class="sidebar-header">
        <!-- Menu Title -->
        <a class="navbar-brand d-flex align-items-center justify-content-center fw-bold" href="{{ url('/') }}">
            <img class="sidebar-logo-img" src="{{ asset('images/kimdo.png') }}" alt="Kim Đô">
        </a>
    </div>
    <div class="sidebar-content">

        <!-- Navigation Menu -->
        <ul class="nav flex-column sidebar-nav">
            <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer') || request()->is('customer/') ? 'active' : '' }}"
                    href="{{ url('customer/') }}">
                    <i class="fas fa-home "></i>
                    <span class="text-capitalize">Tổng quan</span>
                    {{-- @if (request()->is('customer') || request()->is('customer/'))
                        <div class="active-indicator"></div>
                    @endif --}}
                </a>
            </li>

            <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/products*') ? 'active' : '' }}"
                    href="{{ url('customer/products') }}">
                    <i class="fas fa-pills "></i>
                    <span class="text-capitalize">Danh mục sản phẩm</span>
                    @if (request()->is('auth/products*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/cart*') ? 'active' : '' }}"
                    href="{{ url('customer/cart') }}">
                    <i class="fas fa-shopping-cart "></i>
                    <span class="text-capitalize">Giỏ hàng</span>
                    <span class="badge rounded-pill ms-auto cart-count"
                        style="{{ $cartCount > 0 ? 'background-color: var(--primary-color);' : 'display:none;' }}">
                        {{ $cartCount }}
                    </span>
                    @if (request()->is('cart*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li>

            <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/orders*') ? 'active' : '' }}"
                    href="{{ url('customer/orders') }}">
                    <i class="fas fa-clipboard-list "></i>
                    <span class="text-capitalize">Đơn hàng</span>
                    @if (request()->is('orders*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li>

            <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/history*') ? 'active' : '' }}"
                    href="{{ url('customer/history') }}">
                    <i class="fas fa-history "></i>
                    <span class="text-capitalize">Lịch sử đơn hàng</span>
                    @if (request()->is('history*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li>


            {{-- Tab này là chương trình khuyến mãi --}}
            {{-- <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/promotions*') ? 'active' : '' }}"
                    href="{{ url('customer/promotions') }}">

                    <i class="fas fa-tags "></i>
                    <span class="text-capitalize">Chương trình khuyến mãi</span>
                    @if (request()->is('promotions*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li> --}}

            <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/promotion-text*') ? 'active' : '' }}"
                    href="{{ url('customer/promotion-text') }}">

                    <i class="fas fa-tags "></i>
                    <span class="text-capitalize">Khuyến mãi</span>
                    @if (request()->is('customer/promotion-text*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li>

            {{-- <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/contracts*') ? 'active' : '' }}"
                    href="{{ url('customer/contracts') }}">
                    <i class="fas fa-file-contract "></i>
                    <span>Hợp đồng & Phụ lục</span>
                    @if (request()->is('contracts*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li> --}}

            <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/invoices*') ? 'active' : '' }}"
                    href="{{ url('customer/invoices') }}">
                    <i class="fas fa-file-invoice-dollar "></i>
                    <span class="text-capitalize">Thống kê công nợ</span>
                    @if (request()->is('invoices*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li>

            <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/profile*') ? 'active' : '' }}"
                    href="{{ url('customer/profile') }}">
                    <i class="fas fa-user-circle "></i>
                    <span class="text-capitalize">Thông tin cá nhân</span>
                    @if (request()->is('profile*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li>


            {{-- //Sửa lại thông tin tab góp ý --}}
            <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/feedback*') ? 'active' : '' }}"
                    href="{{ url('customer/feedback') }}">
                    <i class="fas fa-comment-dots "></i>
                    <span class="text-capitalize">Góp ý</span>
                    @if (request()->is('feedback*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li>

            <li class="nav-item mb-1">
                <a class="nav-link {{ request()->is('customer/support*') ? 'active' : '' }}"
                    href="{{ url('customer/support') }}">
                    <i class="fas fa-headset "></i>
                    <span class="text-capitalize">Hỗ trợ</span>
                    @if (request()->is('support*'))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            </li>
        </ul>
    </div>
</div>

<style>
    .sidebar {
        width: 280px;
        height: 100vh;
        overflow-y: overlay;
        overflow-x: hidden !important;
        transition: width 0.3s ease;
        position: relative;
    }

    /* Fallback for browsers that don't support overlay */
    @supports not (overflow-y: overlay) {
        .sidebar {
            overflow-y: auto;
        }

        .sidebar:hover {
            overflow-y: auto;
        }
    }

    .sidebar.collapsed {
        width: 86px !important;
        height: 100vh;
    }

    .sidebar.collapsed:hover {
        width: 280px !important;
        height: 100vh;
        position: fixed;
        box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
        z-index: 1001;
        overflow-y: overlay;
        overflow-x: hidden !important;
    }

    .sidebar-header {
        padding: 17px;
        text-align: center;
        border-bottom: 1px solid #e9ecef;
        min-height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sidebar-logo-img {
        width: 180px;
        transition: width 0.3s ease;
    }

    .sidebar.collapsed .sidebar-logo-img {
        width: 40px;
    }

    .sidebar.collapsed:hover .sidebar-logo-img {
        width: 180px;
    }

    .sidebar-content {
        padding: 1rem 0;
        overflow: visible;
    }

    .sidebar-nav {
        padding: 0 0.75rem 0 1rem;
    }

    .bg-gradient-info {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .sidebar-nav .nav-link {
        color: #6c757d;
        padding: 0.75rem 16px;
        border-radius: 0.5rem;
        position: relative;
        display: flex;
        align-items: center;
        font-weight: 500;
        white-space: nowrap;
        min-height: 49px;
        box-sizing: border-box;
        margin: 0;
    }

    .sidebar.collapsed .nav-link span {
        opacity: 0;
        visibility: hidden;
        position: absolute;
        pointer-events: none;
    }

    .sidebar.collapsed:hover .nav-link span {
        opacity: 1;
        visibility: visible;
        position: relative;
        pointer-events: auto;
    }

    .sidebar.collapsed .nav-link .badge {
        opacity: 1;
        visibility: visible;
        position: absolute;
        right: 10px;
        top: 4px;
        pointer-events: auto;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        font-size: 10px;
    }

    .sidebar.collapsed:hover .nav-link .badge {
        opacity: 1;
        visibility: visible;
        position: relative;
        right: auto;
        top: auto;
        min-width: 18px;
        height: 18px;
        padding: 0 6px;
        font-size: 10px;
        pointer-events: auto;
    }

    .sidebar-nav .nav-link .badge {
        min-width: 18px;
        height: 18px;
        padding: 0 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 600;
        line-height: 1;
        border-radius: 10px !important;
        transition: all 0.3s ease;
    }

    .sidebar.collapsed .nav-link {
        padding: 0.75rem 16px;
        justify-content: flex-start;
    }

    .sidebar.collapsed .nav-link i {
        margin-right: 0;
    }

    .sidebar.collapsed:hover .nav-link {
        padding: 0.75rem 16px;
        justify-content: flex-start;
    }

    .sidebar.collapsed:hover .nav-link i {
        margin-right: 0.5rem;
    }

    /* .sidebar.collapsed:hover .nav-link span {
        padding-right: 1rem;
    } */

    .sidebar-nav .nav-link:hover {
        background-color: #f8f9fa;
        color: var(--primary-color);
    }

    .sidebar-nav .nav-link.active {
        background: color-mix(in srgb, var(--primary-color) 12%, transparent);
        color: var(--primary-color);
        font-weight: 600;
    }

    .sidebar-nav .nav-link i {
        width: 20px;
        min-width: 20px;
        font-size: 1.1rem;
        text-align: center;
        margin-right: 0.5rem;
    }

    .sidebar-nav .nav-item {
        margin-bottom: 0.25rem;
    }

    /* .active-indicator {
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 70%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 0 4px 4px 0;
    } */

    /* .sidebar.collapsed .active-indicator {
        opacity: 0;
    }

    .sidebar.collapsed:hover .active-indicator {
        opacity: 1;
    } */

    /* Ẩn scrollbar mặc định */
    .sidebar::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: transparent;
        border-radius: 10px;
    }

    /* Hiện scrollbar khi hover */
    .sidebar:hover::-webkit-scrollbar-thumb {
        background: rgba(102, 126, 234, 0.3);
    }

    .sidebar:hover::-webkit-scrollbar-thumb:hover {
        background: rgba(102, 126, 234, 0.5);
    }

    /* Firefox */
    .sidebar {
        scrollbar-width: thin;
        scrollbar-color: transparent transparent;
    }

    .sidebar:hover {
        scrollbar-color: rgba(102, 126, 234, 0.3) transparent;
    }

    .sidebar.collapsed h6 {
        opacity: 0;
        height: 0;
        margin: 0;
        padding: 0;
        overflow: hidden;
    }

    .sidebar.collapsed:hover h6 {
        opacity: 1;
        height: auto;
        margin-bottom: 0.75rem;
        padding: 0 0.5rem;
    }

    .sidebar.collapsed hr {
        margin: 0.5rem 0;
    }

    .sidebar.collapsed:hover hr {
        margin: 1rem 0;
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

    @media (max-width: 991.98px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative !important;
        }
    }
</style>
