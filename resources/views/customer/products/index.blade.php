@extends('layouts.main')

@section('title', 'Danh mục sản phẩm')


@section('content')

    @php
        $user = Auth::user();
        $raw = $user->customerProfile->list_nhanvien;
        $list = !empty($raw) ? json_decode($raw, true) : [];

        $warehouse_id = $user->customerProfile->warehouse_id ?? 1;
        $customer_id = $user->id_customer;
        $sales_user_id = is_array($list) && count($list) === 1 ? (int) $list[0] : null;
        $defaultProductImage = asset('images/no_image.png');
        $erpProductImageBaseUrl = 'https://erp.kimdopharma.com/assets/uploads/';

    @endphp
    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1 text-capitalize">Danh mục sản phẩm</h2>
                <p class="text-muted mb-0">
                    <i class="fas fa-pills me-1"></i>
                    Tổng số: <strong>{{ number_format($total) }}</strong> sản phẩm
                </p>
            </div>
            <div>
                <button class="btn btn-outline-primary me-2 text-capitalize" data-bs-toggle="modal" data-bs-target="#cartModal"
                    style="border-color: var(--primary-color); color: var(--primary-color);">
                    <i class="fas fa-shopping-cart me-1"></i>
                    Giỏ hàng
                    <span class="badge rounded-pill ms-1" id="cart-count"
                        style="background-color: var(--primary-color);">{{ $cartCount }}</span>
                </button>
                <button class="btn btn-primary text-capitalize" onclick="showConfirmOrder()"
                    style="background-color: var(--primary-color); border-color: var(--primary-color);">
                    <i class="fas fa-file-invoice me-1"></i> Tạo đơn hàng
                </button>
            </div>
        </div>

        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1;">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-filter me-2" style="color: var(--primary-color);"></i>Bộ lọc
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="filterForm" method="GET" action="{{ route('customer.products.index') }}">
                            <!-- Search -->
                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Tìm kiếm</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control border-start-0"
                                        placeholder="Tên sản phẩm..." value="{{ request('search') }}">
                                </div>
                            </div>

                            <!-- Categories -->
                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Danh mục</label>
                                <div class="category-list">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input category-filter" type="radio" name="category_id"
                                            value="" id="cat_all"
                                            {{ empty(request('category_id')) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="cat_all">
                                            Tất cả
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input category-filter" type="radio" name="category_id"
                                            value="2" id="cat2"
                                            {{ request('category_id') == '2' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="cat2">
                                            Thuốc
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input category-filter" type="radio" name="category_id"
                                            value="3" id="cat3"
                                            {{ request('category_id') == '3' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="cat3">
                                            Thực phẩm chức năng
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input category-filter" type="radio" name="category_id"
                                            value="5" id="cat5"
                                            {{ request('category_id') == '5' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="cat5">
                                            Mỹ phẩm
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input category-filter" type="radio" name="category_id"
                                            value="4" id="cat4"
                                            {{ request('category_id') == '4' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="cat4">
                                            Vật tư y tế
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input category-filter" type="radio" name="category_id"
                                            value="1" id="cat1"
                                            {{ request('category_id') == '1' ? 'checked' : '' }}>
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

                            <!-- Action Button -->
                            <button style="background-color: var(--primary-color);border-color: var(--primary-color);"
                                type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-2"></i>Áp dụng
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <!-- Toolbar -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <span class="text-muted me-3"><i class="fas fa-th me-1"></i>Hiển thị dạng lưới</span>
                                </div>
                            </div>
                            <div class="col-md-6 text-end">
                                <div class="d-flex justify-content-end align-items-center">
                                    <span class="text-muted me-2">Sắp xếp:</span>
                                    <select class="form-select form-select-sm" style="width: auto;"
                                        onchange="sortProducts(this.value)">
                                        <option value="">Mặc định
                                        </option>
                                        <option value="asc" {{ request('price_sort') == 'asc' ? 'selected' : '' }}>
                                            Giá thấp đến cao</option>
                                        <option value="desc" {{ request('price_sort') == 'desc' ? 'selected' : '' }}>Giá
                                            cao đến thấp
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if (isset($error))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>{{ $error }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Products Grid -->
                <div class="products-grid-container" id="products-grid">
                    @forelse($products as $index => $product)
                        <div class="product-item">
                            <div class="product-card">
                                <div class="product-image-wrapper">
                                    <img src="{{ empty($product['image']) || $product['image'] === 'no_image.png' ? $defaultProductImage : $erpProductImageBaseUrl . ltrim($product['image'], '/') }}"
                                        alt="{{ $product['name'] }}" class="product-img" loading="lazy"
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
                                                <span class="info-label">NSX </span>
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
                                            <span class="info-value text-price">
                                                {{ $product['price'] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-footer">
                                    <button
                                        style="background-color: var(--primary-color);border-color: var(--primary-color);"
                                        class="btn btn-primary btn-sm w-100"
                                        onclick='openAddToCartModal({{ $product['id'] }}, "{{ addslashes($product['name']) }}", "{{ $product['price'] }}", "{{ $product['code'] }}", "{{ addslashes($product['unit_name']) }}", "{{ addslashes($product['brand_name'] ?? '') }}", {{ $product['total_stock'] }})'>
                                        <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info text-center py-5">
                                <i class="fas fa-info-circle fa-3x mb-3"></i>
                                <h5>Không tìm thấy sản phẩm</h5>
                                <p class="mb-0">Vui lòng thử lại với bộ lọc khác</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if ($products->isNotEmpty())
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div class="text-muted small">
                                    Hiển thị
                                    {{ ($currentPage - 1) * $perPage + 1 }}-{{ min($currentPage * $perPage, $total) }}
                                    trong tổng số {{ number_format($total) }} sản phẩm
                                </div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0">
                                        @php
                                            $totalPages = ceil($total / $perPage);
                                            $startPage = max(1, $currentPage - 2);
                                            $endPage = min($totalPages, $currentPage + 2);

                                            // Preserve all query parameters
                                            $queryParams = request()->except('page');
                                            $queryString = http_build_query($queryParams);
                                            $queryPrefix = $queryString ? '&' . $queryString : '';
                                        @endphp

                                        <li class="page-item {{ $currentPage == 1 ? 'disabled' : '' }}">
                                            <a class="page-link" href="?page={{ $currentPage - 1 }}{{ $queryPrefix }}">
                                                <i class="fas fa-chevron-left"></i>
                                            </a>
                                        </li>

                                        @if ($startPage > 1)
                                            <li class="page-item"><a class="page-link"
                                                    href="?page=1{{ $queryPrefix }}">1</a></li>
                                            @if ($startPage > 2)
                                                <li class="page-item disabled"><span class="page-link">...</span></li>
                                            @endif
                                        @endif

                                        @for ($i = $startPage; $i <= $endPage; $i++)
                                            <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                                                <a class="page-link"
                                                    href="?page={{ $i }}{{ $queryPrefix }}">{{ $i }}</a>
                                            </li>
                                        @endfor

                                        @if ($endPage < $totalPages)
                                            @if ($endPage < $totalPages - 1)
                                                <li class="page-item disabled"><span class="page-link">...</span></li>
                                            @endif
                                            <li class="page-item"><a class="page-link"
                                                    href="?page={{ $totalPages }}{{ $queryPrefix }}">{{ $totalPages }}</a>
                                            </li>
                                        @endif

                                        <li class="page-item {{ $currentPage >= $totalPages ? 'disabled' : '' }}">
                                            <a class="page-link" href="?page={{ $currentPage + 1 }}{{ $queryPrefix }}">
                                                <i class="fas fa-chevron-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                @endif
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
                                <div class="border rounded p-2">
                                    <small class="text-muted d-block">Mã sản phẩm</small>
                                    <strong id="modal-product-code"></strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded p-2">
                                    <small class="text-muted d-block">Đơn vị</small>
                                    <strong id="modal-product-unit"></strong>
                                </div>
                            </div>
                            <div class="col-12" id="modal-brand-container">
                                <div class="border rounded p-2">
                                    <small class="text-muted d-block">Nhà sản xuất</small>
                                    <strong id="modal-product-brand"></strong>
                                </div>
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
                            <button class="btn btn-outline-secondary" type="button" onclick="changeModalQuantity(-1)">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" class="form-control text-center fw-bold" id="modal-quantity"
                                value="1" min="1" onchange="calculateModalTotal()">
                            <button class="btn btn-outline-secondary" type="button" onclick="changeModalQuantity(1)">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Tổng tiền:</span>
                            <span style="color: var(--primary-color) !important" class="h4 text-danger mb-0"
                                id="modal-total-price">0đ</span>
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

    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-shopping-cart me-2"></i>Giỏ hàng của bạn
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="cart-items">
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-shopping-cart fa-3x mb-3 opacity-25"></i>
                            <p>Giỏ hàng trống</p>
                        </div>
                    </div>

                    <div id="cart-summary" style="display: none;">
                        <div class="border-top pt-3 mt-3">
                            <div class="row border-top pt-3">
                                <div class="col-6">
                                    <h5 class="mb-0 fw-bold">Tổng cộng:</h5>
                                </div>
                                <div class="col-6 text-end">
                                    <h4 style="color: var(--primary-color) !important" class="mb-0 fw-bold text-primary"
                                        id="total">0đ</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-arrow-left me-1"></i>Tiếp tục mua hàng
                    </button>
                    <button style="background-color: var(--primary-color);border-color: var(--primary-color);"
                        type="button" class="btn btn-primary" onclick="showConfirmOrder()" id="create-order-btn"
                        disabled>
                        <i class="fas fa-check me-1"></i>Tạo đơn hàng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Order Modal -->
    <div class="modal fade" id="confirmOrderModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div style="background-color: var(--primary-color) !important;"
                    class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-clipboard-check me-2"></i>Xác Nhận Đặt Hàng
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Customer Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-user me-2"></i>Thông Tin Khách Hàng</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="d-flex">
                                        <strong class="text-muted" style="min-width: 140px;">Tên khách hàng:</strong>
                                        <span>{{ $user->customerProfile->name ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex">
                                        <strong class="text-muted" style="min-width: 140px;">Số điện thoại:</strong>
                                        <span>{{ $user->customerProfile->phone ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="d-flex">
                                        <strong class="text-muted" style="min-width: 140px;">Địa chỉ:</strong>
                                        <span>{{ $user->customerProfile->address ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="d-flex">
                                        <strong class="text-muted" style="min-width: 140px;">Tên công ty:</strong>
                                        <span>{{ $user->customerProfile->company ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex">
                                        <strong class="text-muted" style="min-width: 140px;">Mã số thuế:</strong>
                                        <span>{{ $user->customerProfile->vat_no ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Details -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-shopping-bag me-2"></i>Thông Tin Đơn Hàng</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>STT</th>
                                            <th class="text-center">Tên Sản Phẩm</th>
                                            <th class="text-center">Đơn Vị</th>
                                            <th class="text-end">Đơn Giá</th>
                                            <th class="text-center">Số Lượng</th>
                                            <th class="text-end">Thành Tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody id="confirm-order-items">
                                        <!-- Items will be inserted here by JavaScript -->
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="5" class="text-end fw-bold">Tổng Tiền:</td>
                                            <td class="text-end">
                                                <h5 style="color: var(--primary-color) !important;"
                                                    class="mb-0 text-primary fw-bold" id="confirm-total">0đ</h5>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Order Note -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-sticky-note me-2"></i>Ghi Chú Đơn Hàng</h6>
                        </div>
                        <div class="card-body">
                            <textarea class="form-control" id="confirm-order-note" rows="3"
                                placeholder="Nhập ghi chú cho đơn hàng (nếu có)..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Hủy
                    </button>
                    <button style="background-color: var(--primary-color); border-color: var(--primary-color);"
                        type="button" class="btn btn-primary" onclick="showPaymentMethodModal()"
                        id="confirm-order-btn">
                        <i class="fas fa-arrow-right me-1"></i>Tiếp Tục
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Method Modal -->
    <div class="modal fade" id="paymentMethodModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div style="background-color: var(--primary-color) !important;"
                    class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-credit-card me-2"></i>Chọn Phương Thức Thanh Toán
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Order Summary -->
                    <div class="alert alert-info mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-box me-2"></i>Tổng số sản phẩm:</span>
                            <strong id="payment-total-items">0 sản phẩm</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-money-bill-wave me-2"></i>Tổng tiền:</span>
                            <strong style="color: var(--primary-color) !important;" class="text-primary h5 mb-0"
                                id="payment-total-amount">0đ</strong>
                        </div>
                    </div>

                    <!-- Notice -->
                    <div class="alert alert-warning mb-4" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Lưu ý:</strong> Chỉ giao tận nơi với đơn hàng từ 1.000.000đ.
                    </div>

                    <!-- Payment Methods -->
                    <div class="payment-methods">
                        <input type="radio" name="payment_method" id="payment_cash" value="cash" checked
                            class="payment-radio">
                        <label class="payment-option mb-3 p-4 border rounded" for="payment_cash">
                            <div class="d-flex align-items-center">
                                <div class="payment-icon me-3">
                                    <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold fs-6 mb-1">Thanh toán tiền mặt khi nhận hàng</div>
                                    <small class="text-muted">Thanh toán trực tiếp cho người giao hàng</small>
                                </div>
                                <div class="payment-check ms-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                            </div>
                        </label>

                        <input type="radio" name="payment_method" id="payment_transfer" value="transfer"
                            class="payment-radio">
                        <label class="payment-option mb-3 p-4 border rounded" for="payment_transfer">
                            <div class="d-flex align-items-center">
                                <div class="payment-icon me-3">
                                    <i class="fas fa-university fa-2x text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold fs-6 mb-1">Thanh toán bằng chuyển khoản</div>
                                    <small class="text-muted">Chuyển khoản qua ngân hàng</small>
                                </div>
                                <div class="payment-check ms-2">
                                    <i class="fas fa-check-circle text-primary"></i>
                                </div>
                            </div>
                        </label>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="backToConfirmOrder()">
                            <i class="fas fa-arrow-left me-1"></i>Quay Lại
                        </button>
                        <button style="background-color: var(--primary-color);border-color: var(--primary-color);"
                            type="button" class="btn btn-primary" onclick="confirmAndCreateOrder()"
                            id="final-confirm-btn">
                            <i class="fas fa-check-circle me-1"></i>Xác Nhận Đặt Hàng
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* Products Grid Container */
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

            .quantity-controls {
                margin-top: 16px;
            }

            .quantity-controls .input-group {
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                border-radius: 8px;
                overflow: hidden;
            }

            .quantity-controls .btn {
                border-radius: 0;
                border: none;
                background: #f3f4f6;
                color: #374151;
            }

            .quantity-controls .btn:hover {
                background: #e5e7eb;
            }

            .quantity-controls .form-control {
                border: none;
                border-left: 1px solid #e5e7eb;
                border-right: 1px solid #e5e7eb;
                font-weight: 600;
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

            /* Radio button checked color */
            .form-check-input:checked {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
            }

            .form-check-input:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 0.25rem rgba(var(--primary-color-rgb), 0.25);
            }

            /* Cart button hover */
            .btn-outline-primary:hover {
                background-color: var(--primary-color) !important;
                border-color: var(--primary-color) !important;
                color: #ffffff !important;
            }

            .btn-outline-primary:hover .badge {
                background-color: #ffffff !important;
                color: var(--primary-color) !important;
            }

            .z-1 {
                z-index: 1;
            }

            /* Payment Options */
            .payment-radio {
                display: none;
            }

            .payment-option {
                cursor: pointer;
                transition: all 0.3s ease;
                display: block;
                border: 2px solid #e5e7eb !important;
                background: #ffffff;
                position: relative;
            }

            .payment-option:hover {
                background-color: #f9fafb;
                border-color: #667eea !important;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            }

            .payment-check {
                opacity: 0;
                transition: opacity 0.2s ease;
            }

            .payment-radio:checked+.payment-option {
                background-color: #f0f4ff;
                border-color: #667eea !important;
                box-shadow: 0 4px 16px rgba(102, 126, 234, 0.25);
            }

            .payment-radio:checked+.payment-option .payment-check {
                opacity: 1;
            }

            .payment-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                min-width: 50px;
            }

            /* Pagination Active State */
            .pagination .page-item.active .page-link {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
            }

            .free-shipping-highlight {
                display: inline-block;
                margin-left: 4px;
                padding: 1px 8px;
                border-radius: 999px;
                background: linear-gradient(135deg, #ffe066, #ffd43b);
                color: #7a4b00;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.3px;
            }
        </style>

        <script>
            // Shopping Cart Management (using API)
            let cart = [];
            let isAddingToCart = false; // Flag to prevent multiple clicks
            let isLoadingProducts = false; // Flag to prevent multiple product loads

            // Current filters state
            let currentFilters = {
                search: '{{ request('search') }}',
                category_id: '{{ request('category_id') }}',
                price_sort: '{{ request('price_sort') }}',
                page: {{ $currentPage }}
            };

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

            const defaultProductImage = @json($defaultProductImage);
            const erpProductImageBaseUrl = @json($erpProductImageBaseUrl);
            const isDebugMode = @json(config('app.debug'));
            const MIN_ORDER_AMOUNT = 1000000;

            function calculateSelectedTotal() {
                return cart
                    .filter(item => item.is_selected == 1 || item.is_selected === true)
                    .reduce((sum, item) => sum + (item.price * item.quantity), 0);
            }

            function getMinimumOrderWarningMessage() {
                return 'Quý khách vui lòng đặt thêm cho đủ số tiền 1.000.000đ để được giao hàng <span class="free-shipping-highlight">miễn phí</span>';
            }

            function ensureMinimumOrderAmount(totalAmount) {
                if (totalAmount < MIN_ORDER_AMOUNT) {
                    showToast('warning', getMinimumOrderWarningMessage());
                    return false;
                }

                return true;
            }

            // Load cart from API
            async function loadCart() {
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
                        const errorText = await response.text();
                        console.error('Cart API error:', errorText);
                        throw new Error('Failed to load cart: ' + response.status);
                    }

                    const data = await response.json();

                    if (data.success && data.data) {
                        // Transform API response to cart format
                        cart = data.data.items.map(item => ({
                            id: item.id,
                            cart_id: item.cart_id,
                            product_id: item.product_id,
                            product_code: item.product_code,
                            product_name: item.product_name,
                            unit_name: item.unit_name,
                            quantity: parseInt(item.quantity),
                            price: parseFloat(item.price),
                            subtotal: item.subtotal,
                            is_selected: item.is_selected,
                            created_at: item.created_at,
                            updated_at: item.updated_at

                        }));
                        updateCartUI();
                    } else {
                        console.warn('Cart API response not successful or no data');
                    }

                } catch (error) {
                    console.error('Error loading cart:', error);
                    // Initialize empty cart on error
                    cart = [];
                    updateCartUI();
                }
            }

            // Load products from API with AJAX
            async function loadProducts(showLoading = true) {
                if (isLoadingProducts) return;

                isLoadingProducts = true;

                const productsGrid = document.getElementById('products-grid');

                if (showLoading) {
                    productsGrid.innerHTML = `
                        <div style="grid-column: 1 / -1;">
                            <div class="text-center py-5">
                                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="text-muted mt-3">Đang tải sản phẩm...</p>
                            </div>
                        </div>
                    `;
                }

                try {
                    // Build query params
                    const params = new URLSearchParams();
                    if (currentFilters.search) params.append('search', currentFilters.search);
                    if (currentFilters.category_id) params.append('category_id', currentFilters.category_id);
                    if (currentFilters.price_sort) params.append('price_sort', currentFilters.price_sort);
                    params.append('page', currentFilters.page);

                    const response = await fetch(`/customer/products/api/list?${params.toString()}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }

                    const result = await response.json();

                    if (result.success) {
                        renderProducts(result.data);
                        renderPagination(result.pagination);
                        updateURL();
                    } else {
                        throw new Error(result.error || 'Failed to load products');
                    }

                } catch (error) {
                    console.error('Error loading products:', error);
                    productsGrid.innerHTML = `
                        <div class="col-12">
                            <div class="alert alert-danger text-center">
                                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                                <h5>Có lỗi xảy ra</h5>
                                <p class="mb-0">${error.message}</p>
                            </div>
                        </div>
                    `;
                } finally {
                    isLoadingProducts = false;
                }
            }

            // Render products to grid
            function renderProducts(products) {
                const productsGrid = document.getElementById('products-grid');

                if (!products || products.length === 0) {
                    productsGrid.innerHTML = `
                        <div style="grid-column: 1 / -1;">
                            <div class="alert alert-info text-center py-5">
                                <i class="fas fa-info-circle fa-3x mb-3"></i>
                                <h5>Không tìm thấy sản phẩm</h5>
                                <p class="mb-0">Vui lòng thử lại với bộ lọc khác</p>
                            </div>
                        </div>
                    `;
                    return;
                }

                let html = '';
                products.forEach(product => {
                    const productImage = escapeHtml(getProductImage(product.image));
                    const brandHtml = product.brand_name ? `
                        <div class="info-item">
                            <span class="info-label">NSX </span>
                            <span class="info-value text-truncate" style="max-width: 150px;"
                                title="${escapeHtml(product.brand_name)}">
                                ${escapeHtml(product.brand_name)}
                            </span>
                        </div>
                    ` : '';

                    html += `
                        <div class="product-item">
                            <div class="product-card">
                                <div class="product-image-wrapper">
                                    <img src="${productImage}" alt="${escapeHtml(product.name)}" class="product-img" loading="lazy"
                                        onerror="this.onerror=null;this.src='${defaultProductImage}';">
                                </div>
                                <div class="product-body">
                                    <h6 class="product-name">${escapeHtml(product.name)}</h6>
                                    <div class="product-info">
                                        ${brandHtml}
                                        <div class="info-item">
                                            <span class="info-label">Đơn vị</span>
                                            <span class="info-value">${escapeHtml(product.unit_name)}</span>
                                        </div>

                                        <div class="info-item">
                                            <span class="info-label">Giá</span>
                                            <span class="info-value text-price">${escapeHtml(product.price)}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-footer">
                                    <button
                                        style="background-color: var(--primary-color);border-color: var(--primary-color);"
                                        class="btn btn-primary btn-sm w-100"
                                        onclick='openAddToCartModal(${product.id}, "${escapeHtml(product.name).replace(/'/g, "\\'")}", "${escapeHtml(product.price)}", "${escapeHtml(product.code)}", "${escapeHtml(product.unit_name)}", "${escapeHtml(product.brand_name || '').replace(/'/g, "\\'")}", ${product.total_stock})'>
                                        <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                });

                productsGrid.innerHTML = html;
                logProductImages(products);
                logProductImages();
            }

            // Render pagination
            function renderPagination(pagination) {
                const paginationCard = document.querySelector('.pagination')?.closest('.card');
                if (!paginationCard) return;

                if (!pagination || pagination.total_records === 0) {
                    paginationCard.style.display = 'none';
                    return;
                }

                paginationCard.style.display = 'block';

                const {
                    total_records,
                    current_page,
                    per_page,
                    total_pages
                } = pagination;

                // Update product count text
                const countText = paginationCard.querySelector('.text-muted.small');
                if (countText) {
                    const start = (current_page - 1) * per_page + 1;
                    const end = Math.min(current_page * per_page, total_records);
                    countText.innerHTML = `Hiển thị ${start}-${end} trong tổng số ${formatNumber(total_records)} sản phẩm`;
                }

                // Update total in header
                const totalElement = document.querySelector('.text-muted.mb-0 strong');
                if (totalElement) {
                    totalElement.textContent = formatNumber(total_records);
                }

                const paginationContainer = paginationCard.querySelector('.pagination');
                if (!paginationContainer) return;

                const startPage = Math.max(1, current_page - 2);
                const endPage = Math.min(total_pages, current_page + 2);

                let html = `
                    <li class="page-item ${current_page === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" onclick="goToPage(${current_page - 1}); return false;">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                `;

                if (startPage > 1) {
                    html +=
                        `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(1); return false;">1</a></li>`;
                    if (startPage > 2) {
                        html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                    }
                }

                for (let i = startPage; i <= endPage; i++) {
                    html += `
                        <li class="page-item ${i === current_page ? 'active' : ''}">
                            <a class="page-link" href="#" onclick="goToPage(${i}); return false;">${i}</a>
                        </li>
                    `;
                }

                if (endPage < total_pages) {
                    if (endPage < total_pages - 1) {
                        html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                    }
                    html +=
                        `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(${total_pages}); return false;">${total_pages}</a></li>`;
                }

                html += `
                    <li class="page-item ${current_page >= total_pages ? 'disabled' : ''}">
                        <a class="page-link" href="#" onclick="goToPage(${current_page + 1}); return false;">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                `;

                paginationContainer.innerHTML = html;
            }

            // Go to specific page
            function goToPage(page) {
                if (page < 1 || isLoadingProducts) return;
                currentFilters.page = page;
                loadProducts();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            // Update URL without reload
            function updateURL() {
                const params = new URLSearchParams();
                if (currentFilters.search) params.append('search', currentFilters.search);
                if (currentFilters.category_id) params.append('category_id', currentFilters.category_id);
                if (currentFilters.price_sort) params.append('price_sort', currentFilters.price_sort);
                if (currentFilters.page > 1) params.append('page', currentFilters.page);

                const newURL = params.toString() ? `?${params.toString()}` : window.location.pathname;
                window.history.pushState({}, '', newURL);
            }

            // Debounce function
            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            // Handle search input
            const handleSearchInput = debounce(function(value) {
                currentFilters.search = value;
                currentFilters.page = 1; // Reset to first page
                loadProducts();
            }, 500); // 500ms delay

            // Helper function to escape HTML
            function escapeHtml(text) {
                if (!text) return '';
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            // Helper function to format number
            function formatNumber(num) {
                return new Intl.NumberFormat('vi-VN').format(num);
            }

            function getProductImage(image) {
                if (!image || image === 'no_image.png') {
                    return defaultProductImage;
                }

                return `${erpProductImageBaseUrl}${String(image).replace(/^\/+/, '')}`;
            }

            function logProductImages(products = null) {
                if (!isDebugMode) {
                    return;
                }

                if (Array.isArray(products)) {
                    console.log('Product image data:', products.map(product => ({
                        id: product.id,
                        code: product.code,
                        rawImage: product.image ?? null,
                        resolvedImage: getProductImage(product.image)
                    })));
                    return;
                }

                const renderedImages = Array.from(document.querySelectorAll('#products-grid .product-img')).map((img,
                    index) => ({
                    index: index + 1,
                    alt: img.alt,
                    src: img.currentSrc || img.src
                }));

                console.log('Rendered product images:', renderedImages);
            }

            // Open add to cart modal
            function openAddToCartModal(id, name, price, code, unit, brand, maxStock) {
                // Store product data
                modalProductData = {
                    id: id,
                    name: name,
                    price: parseFloat(price.replace(/[^\d]/g, '')),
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
                    const response = await fetch('/api/web/cart/items/add', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify({
                            product_id: modalProductData.id,
                            product_name: modalProductData.name,
                            product_code: modalProductData.code,
                            quantity: quantity,
                            price: modalProductData.price,
                            unit_name: modalProductData.unit
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        showToast('success', `Đã thêm ${modalProductData.name} vào giỏ hàng`);
                        await loadCart();

                        // Close modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('addToCartModal'));
                        if (modal) modal.hide();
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

            // Change quantity (deprecated - kept for compatibility)
            function changeQuantity(productId, change) {
                const input = document.getElementById(`qty-${productId}`);
                if (!input) return;

                let newValue = parseInt(input.value) + change;
                const max = parseInt(input.max);
                const min = parseInt(input.min) || 1;

                if (newValue < min) newValue = min;
                if (newValue > max) newValue = max;

                input.value = newValue;
            }

            // Add to cart (deprecated - now opens modal)
            async function addToCart(id, name, price, code, maxStock) {
                // This function is now redirected to modal
                openAddToCartModal(id, name, price, code, 'Hộp', '', maxStock);
            }

            // Update cart UI
            function updateCartUI() {
                const cartCountElement = document.getElementById('cart-count');
                const cartItems = document.getElementById('cart-items');
                const cartSummary = document.getElementById('cart-summary');
                const createOrderBtn = document.getElementById('create-order-btn');

                // Update all cart badges on page (including sidebar)
                document.querySelectorAll('.cart-count, #cart-count').forEach(el => {
                    el.textContent = cart.length;
                    // Show badge if cart has items, hide if empty
                    if (cart.length > 0) {
                        el.style.display = '';
                        el.style.backgroundColor = 'var(--primary-color)';
                    } else {
                        el.style.display = 'none';
                    }
                });

                if (!cartCountElement || !cartItems || !cartSummary || !createOrderBtn) return;

                // Show number of items (not total quantity)
                cartCountElement.textContent = cart.length;

                if (cart.length === 0) {
                    cartItems.innerHTML = `
            <div class="text-center py-5 text-muted">
                <i class="fas fa-shopping-cart fa-3x mb-3 opacity-25"></i>
                <p>Giỏ hàng trống</p>
            </div>
        `;
                    cartSummary.style.display = 'none';
                    createOrderBtn.disabled = true;
                    return;
                }

                let html =
                    '<div class="table-responsive"><table class="table align-middle"><thead class="table-light"><tr><th width="40"><input type="checkbox" class="form-check-input" id="select-all-checkbox" onchange="toggleAllItems(this.checked)"></th><th>Sản phẩm</th><th class="text-center">Đơn giá</th><th class="text-center">Số lượng</th><th class="text-end">Thành tiền</th><th></th></tr></thead><tbody>';

                let subtotal = 0;
                let selectedSubtotal = 0;
                let allSelected = cart.length > 0;

                cart.forEach((item, index) => {
                    const itemTotal = item.price * item.quantity;
                    subtotal += itemTotal;

                    const isSelected = item.is_selected == 1 || item.is_selected === true;
                    if (isSelected) {
                        selectedSubtotal += itemTotal;
                    } else {
                        allSelected = false;
                    }

                    html += `
            <tr>
                <td>
                    <input type="checkbox" class="form-check-input item-checkbox"
                           data-item-id="${item.id}"
                           ${isSelected ? 'checked' : ''}
                           onchange="toggleItemSelection(${item.id}, this.checked)">
                </td>
                <td>
                    <div>
                        <div class="fw-semibold">${item.product_name}</div>
                        ${item.unit_name ? `<small class="text-muted">Đơn vị: ${item.unit_name}</small>` : ''}
                    </div>
                </td>
                <td class="text-center">${formatPrice(item.price)}</td>
                <td>
                    <div class="input-group input-group-sm justify-content-center" style="width: 120px; margin: 0 auto;">
                        <button class="btn btn-outline-secondary" type="button" onclick="updateCartItem(${index}, -1)">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="text" class="form-control text-center" value="${item.quantity}" readonly>
                        <button class="btn btn-outline-secondary" type="button" onclick="updateCartItem(${index}, 1)">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </td>
                <td class="text-end fw-bold">${formatPrice(itemTotal)}</td>
                <td>
                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
                });

                html += '</tbody></table></div>';
                cartItems.innerHTML = html;

                // Update select all checkbox
                const selectAllCheckbox = document.getElementById('select-all-checkbox');
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = allSelected;
                }

                // Count selected items
                const selectedCount = cart.filter(item => item.is_selected == 1 || item.is_selected === true).length;

                document.getElementById('total').textContent = formatPrice(selectedSubtotal);

                cartSummary.style.display = 'block';
                createOrderBtn.disabled = selectedCount === 0;
            }

            // Update cart item quantity
            async function updateCartItem(index, change) {
                if (!cart[index]) return;

                const item = cart[index];
                const newQuantity = item.quantity + change;

                if (newQuantity < 1) {
                    return;
                }

                try {
                    const response = await fetch(`/api/web/cart/items/${item.id}/update`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify({
                            quantity: newQuantity
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        await loadCart();
                    } else {
                        throw new Error(data.message || 'Không thể cập nhật giỏ hàng');
                    }
                } catch (error) {
                    console.error('Error updating cart:', error);
                    showToast('error', error.message || 'Không thể cập nhật giỏ hàng');
                }
            }

            // Remove from cart
            async function removeFromCart(index) {
                if (!cart[index]) return;

                if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
                    return;
                }

                const item = cart[index];

                try {
                    const response = await fetch(`/api/web/cart/items/${item.id}/remove`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        showToast('info', 'Đã xóa sản phẩm khỏi giỏ hàng');
                        await loadCart();
                    } else {
                        throw new Error(data.message || 'Không thể xóa sản phẩm');
                    }
                } catch (error) {
                    console.error('Error removing from cart:', error);
                    showToast('error', error.message || 'Không thể xóa sản phẩm');
                }
            }

            // Toggle item selection
            async function toggleItemSelection(itemId, isSelected) {
                try {
                    const response = await fetch(`/api/web/cart/items/${itemId}/toggle-select`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify({
                            is_selected: isSelected
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Update local cart data
                        const item = cart.find(item => item.id === itemId);
                        if (item) {
                            item.is_selected = isSelected;
                        }
                        updateCartUI();
                    } else {
                        throw new Error(data.message || 'Không thể cập nhật lựa chọn');
                    }
                } catch (error) {
                    console.error('Error toggling item selection:', error);
                    showToast('error', error.message || 'Không thể cập nhật lựa chọn');
                    // Reload cart to ensure consistency
                    await loadCart();
                }
            }

            // Toggle all items selection
            async function toggleAllItems(isSelected) {
                try {
                    const response = await fetch('/api/web/cart/items/toggle-select-all', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify({
                            is_selected: isSelected
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Update local cart data
                        cart.forEach(item => {
                            item.is_selected = isSelected;
                        });
                        updateCartUI();
                    } else {
                        throw new Error(data.message || 'Không thể cập nhật lựa chọn');
                    }
                } catch (error) {
                    console.error('Error toggling all items:', error);
                    showToast('error', error.message || 'Không thể cập nhật lựa chọn');
                    // Reload cart to ensure consistency
                    await loadCart();
                }
            }

            // Format price
            function formatPrice(price) {
                return new Intl.NumberFormat('vi-VN', {
                    style: 'currency',
                    currency: 'VND'
                }).format(price);
            }

            // View product detail
            function viewProductDetail(productId) {
                // TODO: Implement product detail modal or page
                showToast('info', 'Tính năng đang được phát triển');
            }

            // Sort products
            function sortProducts(sortBy) {
                currentFilters.price_sort = sortBy;
                currentFilters.page = 1; // Reset to first page
                loadProducts();
            }

            // Show payment method modal
            function showPaymentMethodModal() {
                // Get selected items only
                const selectedItems = cart.filter(item => item.is_selected == 1 || item.is_selected === true);

                if (selectedItems.length === 0) {
                    showToast('warning', 'Vui lòng chọn ít nhất một sản phẩm để đặt hàng!');
                    return;
                }

                // Calculate totals
                let total = 0;
                selectedItems.forEach(item => {
                    total += item.price * item.quantity;
                });

                if (!ensureMinimumOrderAmount(total)) {
                    return;
                }

                // Update payment modal info
                document.getElementById('payment-total-items').textContent = `${selectedItems.length} sản phẩm`;
                document.getElementById('payment-total-amount').textContent = formatPrice(total);

                // Close confirm modal and open payment modal
                const confirmModalElement = document.getElementById('confirmOrderModal');
                const confirmModal = bootstrap.Modal.getInstance(confirmModalElement);
                if (confirmModal) {
                    confirmModal.hide();
                }

                const paymentModal = new bootstrap.Modal(document.getElementById('paymentMethodModal'));
                paymentModal.show();
            }

            // Back to confirm order modal
            function backToConfirmOrder() {
                const paymentModalElement = document.getElementById('paymentMethodModal');
                const paymentModal = bootstrap.Modal.getInstance(paymentModalElement);
                if (paymentModal) {
                    paymentModal.hide();
                }

                const confirmModal = new bootstrap.Modal(document.getElementById('confirmOrderModal'));
                confirmModal.show();
            }

            // Show confirm order modal
            function showConfirmOrder() {
                // Get selected items only
                const selectedItems = cart.filter(item => item.is_selected == 1 || item.is_selected === true);

                if (selectedItems.length === 0) {
                    showToast('warning', 'Vui lòng chọn ít nhất một sản phẩm để đặt hàng!');
                    return;
                }

                const totalAmount = calculateSelectedTotal();
                if (!ensureMinimumOrderAmount(totalAmount)) {
                    return;
                }

                // Populate order items in confirm modal
                const confirmItemsTable = document.getElementById('confirm-order-items');
                let itemsHtml = '';
                let total = 0;

                selectedItems.forEach((item, index) => {
                    const itemTotal = item.price * item.quantity;
                    total += itemTotal;

                    itemsHtml += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>
                            <div class="fw-semibold">${item.product_name}</div>
                        </td>
                        <td class="text-center">${item.unit_name || 'N/A'}</td>
                        <td class="text-end">${formatPrice(item.price)}</td>
                        <td class="text-center">${item.quantity}</td>
                        <td class="text-end fw-bold">${formatPrice(itemTotal)}</td>
                    </tr>
                `;
                });

                confirmItemsTable.innerHTML = itemsHtml;
                document.getElementById('confirm-total').textContent = formatPrice(total);

                // Close cart modal and open confirm modal
                const cartModalElement = document.getElementById('cartModal');
                const cartModal = bootstrap.Modal.getInstance(cartModalElement);
                if (cartModal) {
                    cartModal.hide();
                }

                const confirmModal = new bootstrap.Modal(document.getElementById('confirmOrderModal'));
                confirmModal.show();
            }

            // Confirm and create order
            async function confirmAndCreateOrder() {
                // Get selected items only
                const selectedItems = cart.filter(item => item.is_selected == 1 || item.is_selected === true);

                if (selectedItems.length === 0) {
                    showToast('warning', 'Vui lòng chọn ít nhất một sản phẩm để đặt hàng!');
                    return;
                }

                const totalAmount = calculateSelectedTotal();
                if (!ensureMinimumOrderAmount(totalAmount)) {
                    return;
                }

                // Get payment method and note
                const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'cash';
                const note = document.getElementById('confirm-order-note')?.value || '';

                // Disable button to prevent double submission
                const confirmBtn = document.getElementById('final-confirm-btn');
                if (!confirmBtn) return;

                const originalHtml = confirmBtn.innerHTML;
                confirmBtn.disabled = true;
                confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Đang xử lý...';

                try {
                    // STEP 1: Prepare products data from selected items
                    const products = selectedItems.map(item => ({
                        product_id: item.product_id,
                        product_code: item.product_code || null,
                        product_name: item.product_name,
                        product_unit_code: item.unit_name || null,
                        quantity: item.quantity,
                        unit_price: item.price
                    }));

                    // Get user auth data from PHP
                    const userAuth = {
                        warehouse_id: {{ $warehouse_id }},
                        customer_id: {{ $customer_id }},
                        sales_user_id: {{ json_encode($sales_user_id) }}
                    };

                    // STEP 2: Create order FIRST (most important step)
                    console.log('Creating order...');
                    const orderResponse = await fetch('/api/web/orders/create', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify({
                            warehouse_id: userAuth.warehouse_id,
                            customer_id: userAuth.customer_id,
                            sales_user_id: userAuth.sales_user_id,
                            note: note,
                            payment_method: paymentMethod,
                            products: products
                        })
                    });

                    const orderData = await orderResponse.json();

                    // Check if order creation failed
                    if (!orderResponse.ok || !orderData.success) {
                        throw new Error(orderData.message || 'Không thể tạo đơn hàng. Vui lòng thử lại!');
                    }

                    console.log('Order created successfully:', orderData);

                    // STEP 3: Only checkout cart if order was created successfully
                    console.log('Processing cart checkout...');
                    try {
                        const checkoutResponse = await fetch('/api/web/cart/checkout', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                            },
                            body: JSON.stringify({
                                note: note
                            })
                        });

                        const checkoutData = await checkoutResponse.json();

                        if (!checkoutData.success) {
                            console.warn('Cart checkout failed, but order was created:', checkoutData.message);
                            // Don't throw error here - order is already created successfully
                        } else {
                            console.log('Cart checkout successful');
                        }
                    } catch (checkoutError) {
                        console.error('Cart checkout error (order already created):', checkoutError);
                        // Don't throw - order creation is what matters most
                    }

                    // SUCCESS: Order created successfully (cart checkout is secondary)
                    const orderCode = orderData.data?.order_code || orderData.data?.code || 'N/A';
                    showToast('success', `Đơn hàng đã được tạo thành công!`);

                    // Reload cart to reflect changes
                    await loadCart();

                    // Close all modals
                    const paymentModalElement = document.getElementById('paymentMethodModal');
                    if (paymentModalElement) {
                        const modal = bootstrap.Modal.getInstance(paymentModalElement);
                        if (modal) modal.hide();
                    }

                    const confirmModalElement = document.getElementById('confirmOrderModal');
                    if (confirmModalElement) {
                        const modal = bootstrap.Modal.getInstance(confirmModalElement);
                        if (modal) modal.hide();
                    }

                    // Redirect to orders page
                    setTimeout(() => {
                        window.location.href = '/customer/orders';
                    }, 1500);

                } catch (error) {
                    console.error('Order creation error:', error);
                    showToast('error', error.message || 'Có lỗi xảy ra khi tạo đơn hàng. Vui lòng thử lại!');

                    // Re-enable button so user can try again
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = originalHtml;
                }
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



            // Initialize on page load
            document.addEventListener('DOMContentLoaded', function() {
                loadCart();
                logProductImages();

                // Setup search input with debounce
                const searchInput = document.querySelector('input[name="search"]');
                if (searchInput) {
                    searchInput.addEventListener('input', function(e) {
                        handleSearchInput(e.target.value);
                    });
                }

                // Setup category filters
                const categoryFilters = document.querySelectorAll('.category-filter');
                categoryFilters.forEach(filter => {
                    filter.addEventListener('change', function(e) {
                        currentFilters.category_id = e.target.value;
                        currentFilters.page = 1; // Reset to first page
                        loadProducts();
                    });
                });

                // Prevent form submit (we use AJAX instead)
                const filterForm = document.getElementById('filterForm');
                if (filterForm) {
                    filterForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        // Trigger search manually if user presses Enter
                        const searchInput = filterForm.querySelector('input[name="search"]');
                        if (searchInput) {
                            currentFilters.search = searchInput.value;
                            currentFilters.page = 1;
                            loadProducts();
                        }
                    });
                }

                // Handle browser back/forward buttons
                window.addEventListener('popstate', function(e) {
                    // Reload products when user navigates with browser buttons
                    const params = new URLSearchParams(window.location.search);
                    currentFilters.search = params.get('search') || '';
                    currentFilters.category_id = params.get('category_id') || '';
                    currentFilters.price_sort = params.get('price_sort') || '';
                    currentFilters.page = parseInt(params.get('page')) || 1;

                    // Update form inputs
                    const searchInput = document.querySelector('input[name="search"]');
                    if (searchInput) searchInput.value = currentFilters.search;

                    const categoryFilter = document.querySelector(
                        `.category-filter[value="${currentFilters.category_id}"]`);
                    if (categoryFilter) categoryFilter.checked = true;
                    else {
                        const allFilter = document.querySelector('.category-filter[value=""]');
                        if (allFilter) allFilter.checked = true;
                    }

                    const sortSelect = document.querySelector('select[onchange*="sortProducts"]');
                    if (sortSelect) sortSelect.value = currentFilters.price_sort;

                    loadProducts(false); // Load without showing loading spinner
                });
            });

            // Simple AOS (Animate On Scroll) implementation - DISABLED
            /*
            function initAOS() {
                const observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('aos-animate');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('[data-aos]').forEach(el => {
                    observer.observe(el);
                });
            }
            */
        </script>
    @endsection
