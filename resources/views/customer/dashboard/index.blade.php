@extends('layouts.main')

@section('title', 'Trang chủ')

@push('css')
    <link href="{{ URL::asset('assets/css/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/css/owl.theme.default.min.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                @php
                    $user = Auth::user();
                @endphp
                <h2 class="fw-bold mb-1">Xin chào, {{ $user->username ?? 'Khách hàng' }} !</h2>
                <p class="text-muted mb-0">
                    <i class="fas fa-calendar-alt me-1"></i>
                    Hôm nay là {{ date('d/m/Y') }} - Chúc bạn một ngày tốt lành!
                </p>
            </div>
            <div>
                <a href="{{ url('/customer/products') }}" class="text-capitalize btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Tạo đơn hàng mới
                </a>
            </div>
        </div>

        <!-- Promotion Banner -->
        <div class="promotion-banner-wrapper mb-4" id="promotionBannerWrapper" style="display: none;">
            <div class="owl-carousel owl-theme" id="promotionBannerCarousel">
                {{-- Items loaded via JS --}}
            </div>
        </div>

        <!-- Quick Stats Cards -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="text-muted mb-1 small text-capitalize">Đơn hàng tháng này</p>
                                <h3 class="mb-0 fw-bold">{{ $stats['orders_this_month'] ?? 0 }}</h3>
                            </div>
                            <div class="icon-box bg-primary-subtle">
                                <i class="fas fa-shopping-cart text-primary"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            @php
                                $ordersDiff = $stats['orders_diff'] ?? 0;
                            @endphp
                            @if ($ordersDiff > 0)
                                <span class="badge bg-success-subtle text-success me-2">
                                    <i class="fas fa-arrow-up"></i> +{{ $ordersDiff }} đơn
                                </span>
                            @elseif($ordersDiff < 0)
                                <span class="badge bg-danger-subtle text-danger me-2">
                                    <i class="fas fa-arrow-down"></i> {{ $ordersDiff }} đơn
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary me-2">
                                    <i class="fas fa-minus"></i> 0 đơn
                                </span>
                            @endif
                            <small class="text-muted">So với tháng trước</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="text-muted mb-1 small text-capitalize">Tổng mua tháng này</p>
                                <h3 class="mb-0 fw-bold">{{ $stats['total_this_month_formatted'] ?? '0' }}</h3>
                            </div>
                            <div class="icon-box bg-success-subtle">
                                <i class="fas fa-chart-line text-success"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-info-subtle text-info me-2 ">
                                <i class="fas fa-info-circle"></i> Trung bình
                            </span>
                            <small class="text-muted">{{ $stats['avg_per_order_formatted'] ?? '0' }}/đơn</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="text-muted mb-1 small text-capitalize">Công nợ hiện tại</p>
                                <h3 class="mb-0 fw-bold text-warning">{{ $stats['current_debt_formatted'] ?? '0' }}</h3>
                            </div>
                            <div class="icon-box bg-warning-subtle">
                                <i class="fas fa-file-invoice-dollar text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="text-muted mb-1 small text-capitalize">Đơn đang xử lý</p>
                                <h3 class="mb-0 fw-bold text-info">
                                    {{ ($stats['order_status_counts']['pending'] ?? 0) + ($stats['order_status_counts']['delivering'] ?? 0) }}
                                </h3>
                            </div>
                            <div class="icon-box bg-info-subtle">
                                <i class="fas fa-truck text-info"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <small class="text-muted">
                                <span class="text-warning">{{ $stats['order_status_counts']['pending'] ?? 0 }} chờ xử
                                    lý</span> |
                                <span class="text-info">{{ $stats['order_status_counts']['delivering'] ?? 0 }} đang
                                    giao</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Row -->
        <div class="row g-3 mb-4" style="min-height: 380px;">
            <!-- Recent Orders -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">Đơn Hàng Gần Đây</h5>
                            <a href="{{ route('customer.orders.index') }}" class="text-decoration-none">
                                Xem tất cả <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 ps-3 text-center">Mã Đơn</th>
                                        <th class="border-0 text-center">Ngày Đặt</th>
                                        <th style="text-align:right" class="border-0 ">Tổng Tiền</th>
                                        <th class="border-0 text-center">Trạng Thái</th>
                                        <th class="border-0 text-center pe-3">Chi Tiết</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders ?? [] as $order)
                                        <tr>
                                            <td class="fw-semibold ps-3 text-center">{{ $order->reference_no }}</td>
                                            <td class="text-center">{{ $order->formatted_date }}</td>
                                            <td style="text-align:right" class="fw-bold text-right">
                                                {{ $order->formatted_total }}
                                            </td>
                                            <td class="text-center"><span
                                                    class="badge {{ $order->status_class }}">{{ $order->status_text }}</span>
                                            </td>
                                            <td class="text-center pe-3">
                                                <a href="{{ route('customer.orders.detail', ['id' => $order->id, 'source' => $order->order_type]) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                                <span>Chưa có đơn hàng nào</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Status Summary -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="text-capitalize mb-0 fw-bold">Tình trạng đơn hàng</h5>
                    </div>
                    <div class="card-body d-flex flex-column">
                        @php
                            $statusCounts = $stats['order_status_counts'] ?? [];
                            $pending = $statusCounts['pending'] ?? 0;
                            $delivering = $statusCounts['delivering'] ?? 0;
                            $completed = $statusCounts['completed'] ?? 0;
                            $failed = $statusCounts['delivery_failed'] ?? 0;
                        @endphp

                        <div class="flex-grow-1">
                            {{-- Đơn đang hoạt động --}}
                            <div class="mb-2">
                                <small class="text-muted text-uppercase fw-semibold">Đang hoạt
                                    động</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-clock text-warning me-2"></i>
                                    <span class="">Đang xử lý</span>
                                </div>
                                <span class="badge bg-warning text-dark">{{ $pending }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-truck text-info me-2"></i>
                                    <span class="">Đang giao hàng</span>
                                </div>
                                <span class="badge bg-info">{{ $delivering }}</span>
                            </div>

                            {{-- Đơn đã kết thúc --}}
                            <div class="mb-2 mt-3">
                                <small class="text-muted text-uppercase fw-semibold">Đã kết
                                    thúc</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <span class="">Đã hoàn thành</span>
                                </div>
                                <span class="badge bg-success">{{ $completed }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-times-circle text-danger me-2"></i>
                                    <span class="">Giao thất bại</span>
                                </div>
                                <span class="badge bg-danger">{{ $failed }}</span>
                            </div>
                        </div>

                        @if ($pending + $delivering > 0)
                            <div class="alert alert-info border-0 mb-0 mt-auto py-2">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <small>Bạn có <strong>{{ $pending + $delivering }} đơn</strong> đang chờ xử lý</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders & Frequently Purchased -->
        <div class="row g-3 mb-12">
            <!-- Frequently Purchased Products -->
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-capitalize">
                                <i class="fas fa-star text-warning me-2"></i>
                                Sản phẩm bạn thường mua
                            </h5>
                            <a href="{{ route('customer.products.index') }}" class="text-decoration-none"
                                style="color: var(--primary-color);">
                                Tất cả sản phẩm <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="products-grid-container" id="frequentProductsGrid">
                            <div class="text-center py-5 w-100">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Đang tải...</span>
                                </div>
                                <p class="text-muted mt-3">Đang tải sản phẩm thường mua...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add to Cart Modal -->
        <div class="modal fade" id="addToCartModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ hàng
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="product-detail-info mb-3">
                            <h6 class="fw-bold mb-3" id="modal-product-name"></h6>

                            <div class="row g-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">Mã sản phẩm</small>
                                    <span class="fw-semibold" id="modal-product-code"></span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Đơn vị</small>
                                    <span class="fw-semibold" id="modal-product-unit"></span>
                                </div>
                                <div class="col-12" id="modal-brand-container" style="display: none;">
                                    <small class="text-muted d-block">Thương hiệu</small>
                                    <span class="fw-semibold" id="modal-product-brand"></span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Đơn giá</label>
                            <div style="color: var(--primary-color) !important;" class="h4 text-primary mb-0"
                                id="modal-product-price">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Số lượng</label>
                            <div class="input-group input-group-lg">
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="changeModalQuantity(-1)">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" class="form-control text-center" id="modal-quantity"
                                    value="1" min="1" oninput="calculateModalTotal()">
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="changeModalQuantity(1)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Thành tiền:</span>
                                <span class="h4 mb-0" style="color: var(--primary-color);" id="modal-total-price"></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Hủy
                        </button>
                        <button type="button" class="btn btn-primary" onclick="confirmAddToCart()" id="confirm-add-btn"
                            style="background-color: var(--primary-color); border-color: var(--primary-color);">
                            <i class="fas fa-check me-1"></i>Thêm vào giỏ
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Promotions & Quick Actions -->
        {{-- <div class="row g-3">
            <!-- Promotions -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-gift text-danger me-2"></i>
                            Ưu đãi & Khuyến mãi dành cho bạn
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="promotion-card">
                                    <div class="promotion-badge">GIẢM 15%</div>
                                    <h6 class="fw-bold mb-2">Khuyến mãi tháng 11</h6>
                                    <p class="text-muted small mb-2">Giảm 15% cho đơn hàng từ 10 triệu đồng</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            Còn 22 ngày
                                        </small>
                                        <button class="btn btn-sm btn-outline-primary">Áp dụng</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="promotion-card">
                                    <div class="promotion-badge bg-success">MIỄN PHÍ</div>
                                    <h6 class="fw-bold mb-2">Freeship đơn hàng</h6>
                                    <p class="text-muted small mb-2">Miễn phí vận chuyển đơn từ 5 triệu đồng</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            Còn 15 ngày
                                        </small>
                                        <button class="btn btn-sm btn-outline-success">Áp dụng</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Support -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold">Hỗ trợ & Liên hệ</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 p-3 bg-light rounded">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-user-tie text-primary me-3 mt-1"></i>
                                <div>
                                    <div class="fw-semibold">Nhân viên phụ trách</div>
                                    <div class="text-muted small">Nguyễn Văn A</div>
                                    <div class="mt-2">
                                        <a href="tel:0901234567" class="btn btn-sm btn-outline-primary me-2">
                                            <i class="fas fa-phone"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-comments"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ url('/support') }}" class="btn btn-outline-info">
                                <i class="fas fa-headset me-2"></i>Liên hệ hỗ trợ
                            </a>
                            <a href="{{ url('/feedback') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-comment-dots me-2"></i>Gửi phản hồi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>

    <style>
        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .icon-box-sm {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
        }

        .promotion-card {
            position: relative;
            padding: 1.25rem;
            border: 2px dashed #e0e0e0;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .promotion-card:hover {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }

        .promotion-badge {
            position: absolute;
            top: -10px;
            right: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .promotion-badge.bg-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .progress {
            background-color: #e9ecef;
        }

        .table tbody tr {
            transition: background-color 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        /* Products Grid Container */
        .products-grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 1.5rem;
            width: 100%;
        }

        /* Center loading spinner */
        .products-grid-container>.text-center {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .product-item {
            display: flex;
            justify-content: flex-start;
        }

        .product-image-wrapper {
            aspect-ratio: 1 / 1;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            overflow: hidden;
        }

        .product-img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
        }

        /* Product Card Styles */
        .product-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.15s ease;
            min-height: 270px;
            width: 100%;
            max-width: 270px;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-color);
        }

        .product-header {
            padding: 12px 16px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
        }

        .product-body {
            padding: 14px 14px 10px;
            flex: 1;
        }

        .product-name {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 10px;
            line-height: 1.4;
            min-height: 38px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-info {
            background: #f9fafb;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 0;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            align-items: center;
            padding: 4px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-label {
            font-size: 12px;
            color: #6b7280;
            font-weight: 500;
        }

        .info-value {
            font-size: 12px;
            color: #1f2937;
            font-weight: 600;
            text-align: right;
        }

        .info-value.text-price {
            font-size: 15px;
            color: var(--primary-color);
            font-weight: 700;
            text-align: right;
        }

        .product-footer {
            padding: 10px 14px 14px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
        }

        .product-footer .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 12px;
        }

        /* Promotion Banner Styles */
        .promotion-banner-wrapper {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        .promotion-banner-wrapper .owl-carousel .owl-stage-outer {
            border-radius: 12px;
        }

        .promotion-banner-wrapper .owl-carousel {
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
        }

        .promotion-banner-item {
            display: flex;
            align-items: center;
            padding: 20px 28px;
            min-height: 100px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            cursor: pointer;
            transition: opacity 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .promotion-banner-has-image {
            height: 200px;
            padding: 0;
            background: #f0f0f0;
        }

        .promotion-banner-img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
        }

        .promotion-banner-item:hover {
            opacity: 0.95;
        }

        .promotion-banner-icon {
            width: 56px;
            height: 56px;
            min-width: 56px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 20px;
        }

        .promotion-banner-content {
            flex: 1;
            min-width: 0;
        }

        .promotion-banner-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .promotion-banner-desc {
            font-size: 0.85rem;
            opacity: 0.9;
            margin-bottom: 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .promotion-banner-badge {
            background: rgba(255, 255, 255, 0.25);
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 16px;
            white-space: nowrap;
        }

        .promotion-banner-wrapper .owl-dots {
            position: absolute;
            bottom: 8px;
            left: 50%;
            transform: translateX(-50%);
        }

        .promotion-banner-wrapper .owl-dots .owl-dot span {
            background: rgba(255, 255, 255, 0.5);
            width: 8px;
            height: 8px;
        }

        .promotion-banner-wrapper .owl-dots .owl-dot.active span {
            background: #fff;
        }

        .promotion-banner-wrapper .owl-nav button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.3) !important;
            width: 32px;
            height: 32px;
            border-radius: 50% !important;
            color: #fff !important;
            font-size: 1rem !important;
            line-height: 32px !important;
        }

        .promotion-banner-wrapper .owl-nav button.owl-prev {
            left: 8px;
        }

        .promotion-banner-wrapper .owl-nav button.owl-next {
            right: 8px;
        }
    </style>

    @push('js')
        <script src="{{ URL::asset('assets/js/owl.carousel.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const defaultProductImage = @json(asset('images/no_image.png'));
            const erpProductImageBaseUrl = @json('https://deverp.kimdopharma.com/assets/uploads/');

            // Purchase History Chart
            const ctx = document.getElementById('purchaseHistoryChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11'],
                        datasets: [{
                            label: 'Giá trị đơn hàng (triệu đồng)',
                            data: [12.5, 15.2, 10.8, 18.5, 14.3, 15.5],
                            borderColor: 'rgb(75, 192, 192)',
                            backgroundColor: 'rgba(75, 192, 192, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return value + 'M';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Load promotion banner
            async function loadPromotionBanner() {
                try {
                    const response = await fetch('/api/promotion-text?per_page=10&is_show_home=1');
                    if (!response.ok) return;

                    const result = await response.json();
                    if (!result.success || !result.data || result.data.length === 0) return;

                    const gradients = [
                        'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                        'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                        'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
                        'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
                        'linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%)',
                    ];

                    const carousel = document.getElementById('promotionBannerCarousel');
                    let html = '';

                    result.data.forEach((promo, index) => {
                        const bg = gradients[index % gradients.length];
                        const title = escapeHtml(promo.title || '');
                        // Strip HTML tags for description preview
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = promo.content_html || '';
                        const desc = tempDiv.textContent || tempDiv.innerText || '';
                        const truncatedDesc = desc.length > 120 ? desc.substring(0, 120) + '...' : desc;

                        const dateInfo = promo.end_date ?
                            formatPromotionDate(promo.end_date) :
                            '';

                        const hasThumbnail = promo.thumbnail_url && promo.thumbnail_url.trim() !== '';

                        if (hasThumbnail) {
                            html += `
                                <div class="item">
                                    <a href="/customer/promotion-text/${promo.id}" class="text-decoration-none">
                                        <div class="promotion-banner-item promotion-banner-has-image">
                                            <img src="${promo.thumbnail_url}" alt="${title}" class="promotion-banner-img">
                                        </div>
                                    </a>
                                </div>
                            `;
                        } else {
                            html += `
                                <div class="item">
                                    <a href="/customer/promotion-text/${promo.id}" class="text-decoration-none">
                                        <div class="promotion-banner-item" style="background: ${bg};">
                                            <div class="promotion-banner-icon">
                                                <i class="fas fa-gift"></i>
                                            </div>
                                            <div class="promotion-banner-content">
                                                <div class="promotion-banner-title">${title}</div>
                                                <p class="promotion-banner-desc">${escapeHtml(truncatedDesc)}</p>
                                            </div>
                                            ${dateInfo ? `<div class="promotion-banner-badge"><i class="fas fa-clock me-1"></i>${dateInfo}</div>` : ''}
                                        </div>
                                    </a>
                                </div>
                            `;
                        }
                    });

                    carousel.innerHTML = html;
                    document.getElementById('promotionBannerWrapper').style.display = 'block';

                    // Initialize Owl Carousel
                    $(carousel).owlCarousel({
                        items: 1,
                        loop: result.data.length > 1,
                        nav: result.data.length > 1,
                        dots: result.data.length > 1,
                        autoplay: true,
                        autoplayTimeout: 5000,
                        autoplaySpeed: 800,
                        smartSpeed: 800,
                        autoplayHoverPause: true,
                        animateOut: 'fadeOut',
                        mouseDrag: true,
                        touchDrag: true,
                        navText: [
                            '<i class="fas fa-chevron-left"></i>',
                            '<i class="fas fa-chevron-right"></i>'
                        ]
                    });
                } catch (error) {
                    console.error('Error loading promotion banner:', error);
                }
            }

            function formatPromotionDate(dateStr) {
                try {
                    const date = new Date(dateStr);
                    const now = new Date();
                    const diff = Math.ceil((date - now) / (1000 * 60 * 60 * 24));
                    if (diff > 0) return `Còn ${diff} ngày`;
                    if (diff === 0) return 'Hôm nay';
                    return 'Đã kết thúc';
                } catch {
                    return '';
                }
            }

            // Load on page ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => {
                    loadPromotionBanner();
                    loadFrequentProducts();
                });
            } else {
                loadPromotionBanner();
                loadFrequentProducts();
            }

            // Load frequent products from API
            async function loadFrequentProducts() {
                const customerId = {{ Auth::user()->id_customer ?? 0 }};
                const gridElement = document.getElementById('frequentProductsGrid');

                if (!gridElement) {
                    console.error('Grid element not found');
                    return;
                }

                if (!customerId) {
                    console.error('Customer ID not found');
                    gridElement.innerHTML =
                        '<div class="w-100 text-center py-5"><p class="text-muted mb-0">Không tìm thấy thông tin khách hàng</p></div>';
                    return;
                }

                try {
                    console.log('Loading frequent products for customer:', customerId);

                    // Set timeout để tránh loading vô hạn
                    const controller = new AbortController();
                    const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 seconds timeout

                    const response = await fetch(`/customer/api/frequent-products?customer_id=${customerId}&limit=6`, {
                        signal: controller.signal
                    });
                    clearTimeout(timeoutId);

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();
                    console.log('Frequent products response:', data);

                    if (data.status === 'success' && data.data && data.data.length > 0) {
                        renderFrequentProducts(data.data);
                    } else {
                        gridElement.innerHTML =
                            '<div class="w-100 text-center py-5"><p class="text-muted mb-0">Chưa có sản phẩm thường mua</p></div>';
                    }
                } catch (error) {
                    console.error('Error loading frequent products:', error);
                    if (error.name === 'AbortError') {
                        gridElement.innerHTML =
                            '<div class="w-100 text-center py-5"><p class="text-warning mb-0">Không thể tải sản phẩm (timeout)</p></div>';
                    } else {
                        gridElement.innerHTML =
                            '<div class="w-100 text-center py-5"><p class="text-danger mb-0">Không thể tải danh sách sản phẩm</p></div>';
                    }
                }
            }

            // Render frequent products
            function renderFrequentProducts(products) {
                let html = '';

                products.forEach(product => {
                    const rawPrice = typeof product.price === 'number' ? product.price : parseFloat(String(product
                            .price ?? '')
                        .replace(/[^\d.]/g, '')) || 0;
                    const price = rawPrice > 0 ? formatNumber(rawPrice) + 'đ' : 'Liên hệ';
                    const productId = Number(product.product_id ?? product.id ?? 0);
                    const productName = product.name || '';
                    const productCode = product.code || 'N/A';
                    const unitName = product.unit?.name || product.unit_name || 'Hộp';
                    const brandName = product.brand?.name || product.brand_name || '';
                    const productImageUrl = resolveProductImageUrl(product);
                    const encodedProductName = encodeURIComponent(productName);
                    const encodedProductCode = encodeURIComponent(productCode);
                    const encodedUnitName = encodeURIComponent(unitName);
                    const encodedBrandName = encodeURIComponent(brandName);
                    const brandHtml = brandName ? `
                        <div class="info-item">
                            <span class="info-label">NSX </span>
                            <span class="info-value text-truncate" style="max-width: 150px;"
                                title="${escapeHtml(brandName)}">
                                ${escapeHtml(brandName)}
                            </span>
                        </div>
                    ` : '';

                    html += `
                        <div class="product-item">
                            <div class="product-card">
                                <div class="product-image-wrapper">
                                    <img src="${escapeHtml(productImageUrl)}" alt="${escapeHtml(productName)}"
                                        class="product-img" loading="lazy" decoding="async"
                                        onerror="this.onerror=null;this.src='${defaultProductImage}';">
                                </div>
                                <div class="product-body">
                                    <h6 class="product-name" title="${escapeHtml(productName)}">${escapeHtml(productName)}</h6>
                                    <div class="product-info">
                                        ${brandHtml}
                                        <div class="info-item">
                                            <span class="info-label">Đơn vị</span>
                                            <span class="info-value">${escapeHtml(unitName)}</span>
                                        </div>

                                        <div class="info-item">
                                            <span class="info-label">Giá</span>
                                            <span class="info-value text-price">${price}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-footer">
                                    <button style="background-color: var(--primary-color);border-color: var(--primary-color);"
                                        class="btn btn-primary btn-sm w-100"
                                        onclick="addToCartFromDashboard(${productId}, decodeURIComponent('${encodedProductName}'), ${rawPrice}, decodeURIComponent('${encodedProductCode}'), decodeURIComponent('${encodedUnitName}'), decodeURIComponent('${encodedBrandName}'))">
                                        <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                });

                const gridElement = document.getElementById('frequentProductsGrid');
                if (gridElement) {
                    gridElement.innerHTML = html;
                }
                console.log('✓ Rendered', products.length, 'frequent products');
            }

            // Helper: Format number
            function formatNumber(num) {
                return new Intl.NumberFormat('vi-VN').format(num || 0);
            }

            function resolveProductImageUrl(product) {
                const imageCandidates = [
                    product?.image_url,
                    product?.image,
                    product?.product_image,
                    product?.thumbnail,
                    product?.thumb,
                    product?.product?.image_url,
                    product?.product?.image,
                    product?.product?.product_image,
                    Array.isArray(product?.images) ? product.images[0] : null,
                ];

                const rawImage = imageCandidates.find(candidate => {
                    return typeof candidate === 'string' && candidate.trim() !== '' && candidate !== 'no_image.png';
                });

                if (!rawImage) {
                    return defaultProductImage;
                }

                if (/^(https?:)?\/\//i.test(rawImage) || rawImage.startsWith('data:')) {
                    return rawImage;
                }

                return `${erpProductImageBaseUrl}${rawImage.replace(/^\/+/, '')}`;
            }

            // Helper: Escape HTML
            function escapeHtml(text) {
                if (!text) return '';
                const map = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };
                return String(text).replace(/[&<>"']/g, m => map[m]);
            }

            // Helper: Truncate text
            // Update cart badge from API (load actual cart item count)
            async function updateCartBadge() {
                try {
                    const response = await fetch('/api/web/cart', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) {
                        console.error('Failed to load cart for badge update');
                        return;
                    }

                    const data = await response.json();

                    if (data.success && data.data) {
                        const cartItemCount = data.data.items ? data.data.items.length : 0;

                        // Update all cart badges on page (including sidebar)
                        document.querySelectorAll('.cart-count, #cart-count').forEach(el => {
                            el.textContent = cartItemCount;
                            if (cartItemCount > 0) {
                                el.style.display = 'inline-flex';
                                el.style.backgroundColor = 'var(--primary-color)';
                            } else {
                                el.style.display = 'none';
                            }
                        });

                        console.log('Cart badge updated:', cartItemCount, 'items');
                    }
                } catch (error) {
                    console.error('Error updating cart badge:', error);
                }
            }

            // Modal product data
            let modalProductData = {
                id: 0,
                name: '',
                price: 0,
                priceFormatted: '',
                code: '',
                unit: '',
                brand: '',
                maxStock: 0
            };

            let isAddingToCart = false;

            // Add to cart from dashboard - Open modal
            function addToCartFromDashboard(productId, productName, price, productCode = 'N/A', unitName = 'Hộp',
                brandName = '') {
                // Extract price number from formatted string (e.g., "168,000đ" -> 168000)
                const priceNumber = typeof price === 'string' ? parseFloat(price.replace(/[^\d]/g, '')) : price;
                const priceFormatted = formatPrice(priceNumber);

                openAddToCartModal(productId, productName, priceFormatted, productCode, unitName, brandName, 9999);
            }

            // Open add to cart modal
            function openAddToCartModal(id, name, price, code, unit, brand, maxStock) {
                // Store product data
                modalProductData = {
                    id: id,
                    name: name,
                    price: typeof price === 'string' ? parseFloat(price.replace(/[^\d]/g, '')) : price,
                    priceFormatted: price,
                    code: code,
                    unit: unit,
                    brand: brand,
                    maxStock: maxStock
                };

                // Update modal content
                document.getElementById('modal-product-name').textContent = name;
                document.getElementById('modal-product-code').textContent = code;
                document.getElementById('modal-product-unit').textContent = unit;
                document.getElementById('modal-product-price').textContent = price;

                // Show/hide brand section
                const brandContainer = document.getElementById('modal-brand-container');
                if (brand && brand.trim() !== '') {
                    document.getElementById('modal-product-brand').textContent = brand;
                    brandContainer.style.display = 'block';
                } else {
                    brandContainer.style.display = 'none';
                }

                // Reset quantity
                document.getElementById('modal-quantity').value = 1;

                // Calculate initial total
                calculateModalTotal();

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('addToCartModal'));
                modal.show();
            }

            // Change quantity in modal
            function changeModalQuantity(change) {
                const input = document.getElementById('modal-quantity');
                if (!input) return;

                let newValue = parseInt(input.value) + change;
                const min = parseInt(input.min) || 1;

                if (newValue < min) newValue = min;

                input.value = newValue;
                calculateModalTotal();
            }

            // Calculate total price in modal
            function calculateModalTotal() {
                const quantity = parseInt(document.getElementById('modal-quantity').value) || 1;
                const total = modalProductData.price * quantity;
                document.getElementById('modal-total-price').textContent = formatPrice(total);
            }

            // Confirm add to cart from modal
            async function confirmAddToCart() {
                if (isAddingToCart) {
                    showToast('warning', 'Đang xử lý, vui lòng đợi...');
                    return;
                }

                const quantity = parseInt(document.getElementById('modal-quantity').value);

                if (quantity < 1) {
                    showToast('warning', 'Số lượng không hợp lệ');
                    return;
                }

                // Set flag and disable button
                isAddingToCart = true;
                const confirmBtn = document.getElementById('confirm-add-btn');
                if (confirmBtn) {
                    confirmBtn.disabled = true;
                    confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Đang thêm...';
                }

                try {
                    const requestData = {
                        product_id: parseInt(modalProductData.id),
                        product_code: modalProductData.code,
                        product_name: modalProductData.name,
                        quantity: quantity,
                        price: parseFloat(modalProductData.price),
                        unit_name: modalProductData.unit
                    };

                    console.log('Sending cart data:', requestData);

                    const response = await fetch('/api/web/cart/items/add', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify(requestData)
                    });

                    const data = await response.json();
                    console.log('Cart API response:', data);

                    if (data.success) {
                        showToast('success', `Đã thêm ${modalProductData.name} vào giỏ hàng`);

                        // Close modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('addToCartModal'));
                        if (modal) modal.hide();

                        // Load cart count from API to update badge correctly
                        await updateCartBadge();
                    } else {
                        throw new Error(data.message || 'Không thể thêm vào giỏ hàng');
                    }
                } catch (error) {
                    console.error('Error adding to cart:', error);
                    showToast('error', error.message || 'Không thể thêm vào giỏ hàng');
                } finally {
                    // Reset flag and button
                    isAddingToCart = false;
                    if (confirmBtn) {
                        confirmBtn.disabled = false;
                        confirmBtn.innerHTML = '<i class="fas fa-check me-1"></i>Thêm vào giỏ';
                    }
                }
            }

            // Format price
            function formatPrice(price) {
                return new Intl.NumberFormat('vi-VN', {
                    style: 'currency',
                    currency: 'VND'
                }).format(price);
            }

            // Show toast notification
            function showToast(type, message) {
                const bgColor = {
                    'success': 'bg-success',
                    'error': 'bg-danger',
                    'warning': 'bg-warning',
                    'info': 'bg-info'
                };

                const icon = {
                    'success': 'fa-check-circle',
                    'error': 'fa-times-circle',
                    'warning': 'fa-exclamation-triangle',
                    'info': 'fa-info-circle'
                };

                const toastHtml = `
                    <div class="toast align-items-center text-white ${bgColor[type]} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                <i class="fas ${icon[type]} me-2"></i>${message}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                `;

                let toastContainer = document.getElementById('toast-container');
                if (!toastContainer) {
                    toastContainer = document.createElement('div');
                    toastContainer.id = 'toast-container';
                    toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
                    toastContainer.style.zIndex = '9999';
                    document.body.appendChild(toastContainer);
                }

                const toastElement = document.createElement('div');
                toastElement.innerHTML = toastHtml;
                toastContainer.appendChild(toastElement.firstElementChild);

                const toast = new bootstrap.Toast(toastContainer.lastElementChild, {
                    autohide: true,
                    delay: 3000
                });
                toast.show();

                // Remove toast element after hidden
                toastContainer.lastElementChild.addEventListener('hidden.bs.toast', function() {
                    this.remove();
                });
            }
        </script>
    @endpush
@endsection
