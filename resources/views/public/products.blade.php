<!-- resources/views/public/products.blade.php -->
@extends('layouts.public')

@section('title', 'Danh mục sản phẩm - Kim Đô')

@section('content')
    @php
        $defaultProductImage = asset('images/no_image.png');
        $erpProductImageBaseUrl = 'https://erp.kimdopharma.com/assets/uploads/';
        $resolveProductImageUrl = static function (array $product) use ($defaultProductImage, $erpProductImageBaseUrl) {
            $imageCandidates = [
                $product['image_url'] ?? null,
                $product['image'] ?? null,
                $product['product_image'] ?? null,
                $product['thumbnail'] ?? null,
                $product['thumb'] ?? null,
                $product['product']['image_url'] ?? null,
                $product['product']['image'] ?? null,
                $product['product']['product_image'] ?? null,
                $product['images'][0] ?? null,
            ];

            foreach ($imageCandidates as $candidate) {
                if (!is_string($candidate)) {
                    continue;
                }

                $candidate = trim($candidate);

                if ($candidate === '' || preg_match('/(?:^|\/)no_image\.png$/i', $candidate)) {
                    continue;
                }

                if (preg_match('/^(https?:)?\/\//i', $candidate) || str_starts_with($candidate, 'data:')) {
                    return $candidate;
                }

                return $erpProductImageBaseUrl . ltrim($candidate, '/');
            }

            return $defaultProductImage;
        };
    @endphp

    <!-- Page Header -->
    <section class="page-header bg-gradient-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb text-white-50">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Trang chủ</a></li>
                            <li class="breadcrumb-item active text-white">Sản phẩm</li>
                        </ol>
                    </nav>
                    <h1 class="display-4 fw-bold mb-3 ">Danh mục sản phẩm</h1>
                    <p class="lead mb-0">Khám phá hơn 1000+ sản phẩm dược phẩm chính hãng</p>
                </div>
                <div class="col-lg-4 text-lg-end" data-aos="fade-left">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Products" class="img-fluid rounded-circle shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row">
                <!-- Sidebar Filters -->
                <div class="col-lg-3 mb-4" data-aos="fade-right">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-filter me-2 text-primary"></i>Bộ lọc
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('public.products.index') }}" id="filterForm">
                                <!-- Search -->
                                <div class="mb-4">
                                    <label class="form-label small fw-semibold">Tìm kiếm</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0">
                                            <i class="fas fa-search text-muted"></i>
                                        </span>
                                        <input type="text" name="search" class="form-control border-start-0"
                                            placeholder="Tên sản phẩm..." value="{{ $filters['search'] ?? '' }}">
                                    </div>
                                </div>

                                <!-- Categories -->
                                <div class="mb-4">
                                    <label class="form-label small fw-semibold">Danh mục</label>
                                    <div class="category-list">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input category-filter" type="radio"
                                                name="category_id" value="" id="cat_all"
                                                {{ empty($filters['category_id']) ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="cat_all">
                                                Tất cả
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input category-filter" type="radio"
                                                name="category_id" value="2" id="cat2"
                                                {{ ($filters['category_id'] ?? '') == '2' ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="cat2">
                                                Thuốc
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input category-filter" type="radio"
                                                name="category_id" value="3" id="cat3"
                                                {{ ($filters['category_id'] ?? '') == '3' ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="cat3">
                                                Thực phẩm chức năng
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input category-filter" type="radio"
                                                name="category_id" value="5" id="cat5"
                                                {{ ($filters['category_id'] ?? '') == '5' ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="cat5">
                                                Mỹ phẩm
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input category-filter" type="radio"
                                                name="category_id" value="4" id="cat4"
                                                {{ ($filters['category_id'] ?? '') == '4' ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="cat4">
                                                Vật tư y tế
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input category-filter" type="radio"
                                                name="category_id" value="1" id="cat1"
                                                {{ ($filters['category_id'] ?? '') == '1' ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="cat1">
                                                Khuyến mãi
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Brand -->
                                {{-- <div class="mb-4">
                                    <label class="form-label small fw-semibold">Thương hiệu</label>
                                    <select class="form-select form-select-sm" disabled>
                                        <option>Tất cả</option>
                                    </select>
                                    <small class="text-muted">Sắp ra mắt</small>
                                </div> --}}
                                <button type="submit" class="btn btn-gradient w-100">
                                    <i class="fas fa-filter me-2"></i>Áp dụng
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="col-lg-9">
                    <!-- Toolbar -->
                    <div class="card border-0 shadow-sm mb-4" data-aos="fade-left">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <p class="mb-0 text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Hiển thị
                                        <strong>{{ ($currentPage - 1) * $perPage + 1 }}-{{ min($currentPage * $perPage, $total) }}</strong>
                                        trong tổng số <strong>{{ number_format($total) }}</strong> sản phẩm
                                    </p>
                                </div>
                                {{-- <div class="col-md-6 text-end">
                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        @if ($products->count() > 0)
                                            <a href="{{ url('/login') }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-sign-in-alt me-1"></i>Đăng nhập để xem giá
                                            </a>
                                        @endif
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>

                    <!-- Info Alert -->
                    <div class="alert alert-info border-0 shadow-sm mb-4" data-aos="fade-up">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Thông báo</h6>
                                <p class="mb-0 small">
                                    Để đặt hàng, vui lòng
                                    <a href="{{ url('/login') }}" class="fw-bold">đăng nhập</a>.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="products-grid-container">
                        @forelse($products as $index => $product)
                            @php
                                $productImage = $resolveProductImageUrl($product);
                            @endphp
                            <div class="product-item" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                                <div class="product-card">
                                    <div class="product-image-wrapper">
                                        <img src="{{ $productImage }}" alt="{{ $product['name'] }}" class="product-img"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ $defaultProductImage }}';">
                                    </div>
                                    <div class="product-body">
                                        <h6 class="product-name">{{ $product['name'] }}</h6>

                                        <div class="product-info">
                                            {{-- <div class="info-item">
                                                <span class="info-label">Mã SP</span>
                                                <span class="info-value">{{ $product['code'] }}</span>
                                            </div> --}}
                                            @if (!empty($product['brand_name']))
                                                <div class="info-item">
                                                    <span class="info-label">NSX</span>
                                                    <span class="info-value text-truncate" style="max-width: 150px;"
                                                        title="{{ $product['brand_name'] }}">
                                                        {{ $product['brand_name'] }}
                                                    </span>
                                                </div>
                                            @endif
                                            <div class="info-item">
                                                <span class="info-label">Đơn vị</span>
                                                <span class="info-value">{{ $product['unit_name'] }}</span>
                                            </div>

                                            <div class="info-item">
                                                <span class="info-label">Giá</span>
                                                <span class="info-value text-price">{{ $product['price'] }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="product-footer">
                                        <button type="button" class="btn btn-outline-primary btn-sm w-100"
                                            data-bs-toggle="modal" data-bs-target="#loginRequiredModal">
                                            <i class="fas fa-shopping-cart me-2"></i>
                                            Chọn mua
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div style="grid-column: 1 / -1;">
                                <div class="alert alert-warning text-center" role="alert">
                                    <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                                    <h5>Không tìm thấy sản phẩm</h5>
                                    <p class="mb-0">Vui lòng thử tìm kiếm với từ khóa khác hoặc bỏ lọc</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if ($totalPages > 1)
                        <div class="d-flex justify-content-center mt-5" data-aos="fade-up">
                            <nav>
                                <ul class="pagination">
                                    {{-- Previous Button --}}
                                    <li class="page-item {{ !$hasPrev ? 'disabled' : '' }}">
                                        <a class="page-link"
                                            href="{{ $hasPrev ? request()->fullUrlWithQuery(['page' => $currentPage - 1]) : '#' }}">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>

                                    {{-- Page Numbers --}}
                                    @php
                                        $start = max(1, $currentPage - 2);
                                        $end = min($totalPages, $currentPage + 2);
                                    @endphp

                                    @if ($start > 1)
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ request()->fullUrlWithQuery(['page' => 1]) }}">1</a>
                                        </li>
                                        @if ($start > 2)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                    @endif

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                                            <a class="page-link"
                                                href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    @if ($end < $totalPages)
                                        @if ($end < $totalPages - 1)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ request()->fullUrlWithQuery(['page' => $totalPages]) }}">{{ $totalPages }}</a>
                                        </li>
                                    @endif

                                    {{-- Next Button --}}
                                    <li class="page-item {{ !$hasNext ? 'disabled' : '' }}">
                                        <a class="page-link"
                                            href="{{ $hasNext ? request()->fullUrlWithQuery(['page' => $currentPage + 1]) : '#' }}">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Login Required Modal -->
    <div class="modal fade" id="loginRequiredModal" tabindex="-1" aria-labelledby="loginRequiredModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="loginRequiredModalLabel">
                        <i class="fas fa-lock text-primary me-2"></i>Yêu cầu đăng nhập
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-4">
                        <i class="fas fa-user-lock fa-4x text-primary mb-3"></i>
                        <h4 class="fw-bold mb-3">Bạn cần đăng nhập trước khi mua hàng</h4>
                        <p class="text-muted mb-0">
                            Vui lòng đăng nhập vào hệ thống.
                            <br>Nếu chưa có tài khoản, hãy liên hệ với chúng tôi để được hỗ trợ.
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-center pb-4">
                    <a href="{{ url('/login') }}" class="btn btn-primary px-4 py-2">
                        <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập ngay
                    </a>
                    <a href="{{ url('/contact') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="fas fa-phone me-2"></i>Liên hệ hỗ trợ
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <section class="section-padding bg-gradient-primary text-white">
        <div class="container text-center" data-aos="zoom-in">
            <h2 class="display-5 fw-bold mb-3">Bạn muốn đặt hàng?</h2>
            <p class="lead mb-4">Liên hệ với chúng tôi để được cấp tài khoản và bắt đầu đặt hàng</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="{{ url('/contact') }}" class="btn btn-outline-light btn-lg px-5">
                    <i class="fas fa-phone me-2"></i>Liên hệ tư vấn
                </a>
            </div>
        </div>
    </section>

    <style>
        .breadcrumb-item+.breadcrumb-item::before {
            color: rgba(255, 255, 255, 0.5);
        }

        .breadcrumb-item a {
            text-decoration: none;
        }

        .category-list {
            max-height: 300px;
            overflow-y: auto;
        }

        .category-list::-webkit-scrollbar {
            width: 4px;
        }

        .category-list::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .category-list::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 2px;
        }

        .products-grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 1.5rem;
            width: 100%;
        }

        .product-item {
            display: flex;
            justify-content: flex-start;
        }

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

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: #667eea;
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
            color: #2563EB;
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

        @media (max-width: 991.98px) {
            .sticky-top {
                position: relative !important;
                top: 0 !important;
            }
        }
    </style>
@endsection
