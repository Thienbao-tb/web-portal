<!-- resources\views\history\history.blade.php -->

@extends('layouts.main')

@section('title', 'Lịch sử đơn hàng')

@section('content')
    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Lịch Sử Đơn Hàng</h2>
                <p class="text-muted mb-0">
                    <i class="fas fa-clock me-1"></i>
                    Xem lại các đơn hàng gần đây
                </p>
            </div>
            <div>
                <button class="btn btn-export-excel me-2">
                    <i class="fas fa-file-export me-1"></i> Xuất Excel
                </button>
                <button
                    style="background-color: var(--primary-color)!important ; border-color: var(--primary-color)!important;"
                    class="btn btn-primary">
                    <i class="fas fa-shopping-cart me-2"></i> Tạo Đơn Hàng Mới
                </button>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div style="padding: 16px !important" class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-primary-subtle">
                                <i class="fas fa-shopping-cart text-primary"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0 ">Tổng Đơn Hàng</p>
                                <h5 class="mb-0 fw-bold">{{ number_format($total_orders) }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div style="padding: 16px !important" class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-success-subtle ">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0 text-capitalize">Đã hoàn thành</p>
                                <h5 class="mb-0 fw-bold">{{ number_format($total_order_completed) }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div style="padding: 16px !important" class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-warning-subtle ">
                                <i class="fas fa-times-circle text-danger"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0 text-capitalize">Đã thất bại</p>
                                <h5 class="mb-0 fw-bold">{{ number_format($total_order_failed) }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div style="padding: 16px !important" class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-info-subtle ">
                                <i class="fas fa-dollar-sign text-info"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0 text-capitalize">Tổng giá trị (VNĐ)</p>
                                <h5 class="mb-0 fw-bold">{{ $total_value_formatted }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form id="filterForm" action="{{ route('customer.history.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-capitalize">Tìm kiếm</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control" placeholder="Mã đơn, chi nhánh..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-capitalize">Từ ngày</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-capitalize">Đến ngày</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-capitalize">Trạng thái</label>
                            <select name="status" class="form-select">
                                <option value="">Tất cả</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Đang xử lý
                                </option>
                                <option value="delivering" {{ request('status') == 'delivering' ? 'selected' : '' }}>Đang
                                    vận chuyển</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Hoàn
                                    thành</option>
                                <option value="delivery_failed"
                                    {{ request('status') == 'delivery_failed' ? 'selected' : '' }}>Thất bại</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>



        <!-- Order History Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-capitalize">Danh sách đơn hàng</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" id="ordersTableContainer">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 ps-4 text-center text-capitalize">Mã đơn</th>
                                <th class="border-0 text-center text-capitalize">Ngày đặt</th>
                                <th class="border-0 text-center text-capitalize">Sản phẩm</th>
                                <th class="border-0 text-center text-capitalize">Tổng tiền</th>
                                <th class="border-0 text-center text-capitalize">Trạng thái</th>
                                <th class="border-0 text-center text-capitalize">Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody">
                            @include('customer.history.partials.table_rows')
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="card-footer bg-white border-0 py-3" id="paginationContainer">
                @include('customer.history.partials.pagination')
            </div>
        </div>


        <!-- Sản phẩm thường mua -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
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
                                <strong id="modal-product-code"></strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Đơn vị</small>
                                <strong id="modal-product-unit"></strong>
                            </div>
                            <div class="col-12" id="modal-brand-container" style="display: none;">
                                <small class="text-muted d-block">Nhà sản xuất</small>
                                <strong id="modal-product-brand"></strong>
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
                            <input type="number" class="form-control text-center" id="modal-quantity" value="1"
                                min="1" onchange="calculateModalTotal()">
                            <button class="btn btn-outline-secondary" type="button" onclick="changeModalQuantity(1)">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Tổng tiền:</span>
                            <h4 style="color: var(--primary-color) !important;" class="text-primary mb-0"
                                id="modal-total-price">0đ</h4>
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

    <style>
        .btn-export-excel {
            color: var(--primary-color);
            border-color: var(--primary-color);
            background-color: transparent;
        }

        .btn-export-excel:hover {
            color: white !important;
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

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

        .hover-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .hover-card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .table tbody tr {
            transition: background-color 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        #ordersTableContainer {
            position: relative;
            min-height: 400px;
        }

        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        .btn-view-detail {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
            transition: all 0.3s ease;
        }

        .btn-view-detail:hover {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: white !important;
        }

        .btn-view-detail i {
            transition: color 0.3s ease;
        }

        /* Product column styling */
        .product-cell {
            max-width: 300px;
            width: 300px;
        }

        .product-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 280px;
        }

        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .product-cell {
                max-width: 200px;
                width: 200px;
            }

            .product-name {
                max-width: 180px;
            }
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

        .product-body {
            padding: 14px 14px 10px;
            flex: 1;
        }

        .product-card .product-name {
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
            text-overflow: clip;
            white-space: normal;
            max-width: none;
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
    </style>
@endsection

@push('js')
    <script>
        const defaultProductImage = @json(asset('images/no_image.png'));
        const erpProductImageBaseUrl = @json('https://deverp.kimdopharma.com/assets/uploads/');

        $(document).ready(function() {
            console.log('History page script loaded');
            console.log('jQuery version:', $.fn.jquery);

            let currentPage = 1;
            let searchTimeout = null;

            // Hàm load dữ liệu với AJAX
            function loadOrders(page = 1) {
                const formData = $('#filterForm').serialize() + '&page=' + page;

                console.log('Loading orders - Page:', page);
                console.log('Form data:', formData);

                // Hiển thị loading
                showLoading();

                $.ajax({
                    url: '{{ route('customer.history.index') }}',
                    type: 'GET',
                    data: formData,
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        console.log('✓ Success response:', response);
                        if (response.success) {
                            // Cập nhật table body
                            $('#ordersTableBody').html(response.html);

                            // Cập nhật pagination
                            $('#paginationContainer').html(response.pagination_html);

                            currentPage = response.pagination_data.current_page;

                            // Re-bind pagination events
                            bindPaginationEvents();

                            console.log('✓ Table updated successfully');
                        } else {
                            console.error('✗ Response success = false');
                            showError(response.message || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('✗ AJAX Error:', {
                            status: status,
                            error: error,
                            response: xhr.responseText
                        });
                        showError('Không thể tải dữ liệu. Vui lòng thử lại.');
                    },
                    complete: function() {
                        hideLoading();
                    }
                });
            }

            // Xử lý submit form filter - PREVENT DEFAULT
            $('#filterForm').on('submit', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('→ Form submitted (prevented default)');
                loadOrders(1);
                return false;
            });

            // Xử lý search input với debounce
            $('#filterForm input[name="search"]').on('input', function() {
                const searchValue = $(this).val();
                console.log('→ Search typing:', searchValue);

                if (searchTimeout) {
                    clearTimeout(searchTimeout);
                }

                searchTimeout = setTimeout(function() {
                    console.log('→ Search debounce triggered');
                    loadOrders(1);
                }, 500);
            });

            // Xử lý thay đổi date fields
            $('#filterForm input[type="date"]').on('change', function() {
                const fieldName = $(this).attr('name');
                const value = $(this).val();
                console.log('→ Date changed:', fieldName, '=', value);
                loadOrders(1);
            });

            // Xử lý thay đổi select status
            $('#filterForm select[name="status"]').on('change', function() {
                const value = $(this).val();
                console.log('→ Status changed:', value);
                loadOrders(1);
            });

            // Bind pagination click events
            function bindPaginationEvents() {
                $('#paginationContainer .page-link[data-page]').off('click').on('click', function(e) {
                    e.preventDefault();
                    const page = $(this).data('page');
                    console.log('→ Pagination clicked, page:', page);

                    if (page && page != currentPage) {
                        loadOrders(page);

                        // Scroll to top of table
                        $('html, body').animate({
                            scrollTop: $('#ordersTableContainer').offset().top - 100
                        }, 300);
                    }
                });
                console.log('✓ Pagination events bound');
            }

            // Hiển thị loading overlay
            function showLoading() {
                if ($('#ordersTableContainer .loading-overlay').length === 0) {
                    $('#ordersTableContainer').append(
                        '<div class="loading-overlay">' +
                        '<div class="spinner-border text-primary" role="status">' +
                        '<span class="visually-hidden">Đang tải...</span>' +
                        '</div>' +
                        '</div>'
                    );
                }
                console.log('→ Loading shown');
            }

            // Ẩn loading overlay
            function hideLoading() {
                $('#ordersTableContainer .loading-overlay').remove();
                console.log('→ Loading hidden');
            }

            // Hiển thị thông báo lỗi
            function showError(message) {
                console.error('✗ Error:', message);
                alert(message);
            }

            // Initial setup
            console.log('Checking elements:');
            console.log('- Filter form:', $('#filterForm').length ? '✓' : '✗');
            console.log('- Search input:', $('#filterForm input[name="search"]').length ? '✓' : '✗');
            console.log('- Date inputs:', $('#filterForm input[type="date"]').length);
            console.log('- Status select:', $('#filterForm select[name="status"]').length ? '✓' : '✗');
            console.log('- Orders table:', $('#ordersTableBody').length ? '✓' : '✗');
            console.log('- Pagination:', $('#paginationContainer').length ? '✓' : '✗');

            // Bind pagination events on page load
            bindPaginationEvents();

            console.log('✓ History page ready');

            // Load frequent products
            loadFrequentProducts();
        });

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

                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 10000);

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
                                    onclick="addToCartFromHistory(${productId}, decodeURIComponent('${encodedProductName}'), ${rawPrice}, decodeURIComponent('${encodedProductCode}'), decodeURIComponent('${encodedUnitName}'), decodeURIComponent('${encodedBrandName}'))">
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

        let isAddingToCart = false; // Flag to prevent multiple clicks

        // Add to cart from history page - Open modal
        function addToCartFromHistory(productId, productName, price, productCode = 'N/A', unitName = 'Hộp',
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
