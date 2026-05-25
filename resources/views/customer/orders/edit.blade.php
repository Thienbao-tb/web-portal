@extends('layouts.main')

@section('title', 'Chỉnh sửa đơn hàng tạm')

@section('content')
    @php
        $user = Auth::user();
        $warehouse_id = $user->customerProfile->warehouse_id ?? 1;
        $customer_id = $user->id_customer;
    @endphp

    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Chỉnh sửa đơn hàng</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}">Đơn hàng</a></li>
                        <li class="breadcrumb-item active">Chỉnh sửa</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Order Info Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-file-invoice me-2" style="color: var(--primary-color);"></i>
                        Mã đơn hàng: #{{ $order->id }}
                    </h5>
                    <span class="badge bg-warning text-dark px-3 py-2">
                        <i class="fas fa-clock me-1"></i>Đơn tạm
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="text-muted mb-2">
                            <i class="fas fa-calendar-alt me-2"></i>
                            Ngày tạo: <strong>{{ date('d/m/Y H:i', strtotime($order->created_at)) }}</strong>
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="text-muted mb-2">
                            <i class="fas fa-clock me-2"></i>
                            Đồng bộ vào: <strong>{{ date('d/m/Y H:i', strtotime($order->scheduled_sync_at)) }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products List -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-box me-2" style="color: var(--primary-color);"></i>
                        Danh sách sản phẩm
                    </h5>
                    <button class="btn btn-outline-primary btn-sm" onclick="openProductSelectModal()">
                        <i class="fas fa-plus me-1"></i>Thêm sản phẩm
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="order-items-container">
                    <!-- Items will be rendered here -->
                </div>
            </div>
        </div>

        <!-- Total Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">Tổng tiền:</h5>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h3 class="mb-0 fw-bold" style="color: var(--primary-color);" id="grand-total">0đ</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('customer.orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-times me-1"></i>Hủy
            </a>
            <button class="btn btn-primary" onclick="updateOrder()" id="update-btn"
                style="background-color: var(--primary-color); border-color: var(--primary-color);">
                <i class="fas fa-save me-1"></i>Cập nhật
            </button>
        </div>
    </div>

    <!-- Product Select Modal -->
    <div class="modal fade" id="productSelectModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background-color: var(--primary-color); color: white;">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-box-open me-2"></i>Chọn sản phẩm
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Search and Filter -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control" id="product-search"
                                    placeholder="Tìm kiếm sản phẩm...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-select" id="category-filter" onchange="filterProducts()">
                                <option value="">Tất cả danh mục</option>
                                <option value="2">Thuốc</option>
                                <option value="3">Thực phẩm chức năng</option>
                                <option value="5">Mỹ phẩm</option>
                                <option value="4">Vật tư y tế</option>
                                <option value="1">Khuyến mãi</option>
                            </select>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div id="products-container" class="row g-3">
                        <div class="col-12 text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Đang tải...</span>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div id="products-pagination" class="mt-4"></div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .order-item-card {
            border-bottom: 1px solid #e5e7eb;
            padding: 20px;
            transition: background-color 0.2s;
        }

        .order-item-card:hover {
            background-color: #f9fafb;
        }

        .order-item-card:last-child {
            border-bottom: none;
        }

        /* Product Card Styles */
        .product-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.15s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-color);
        }

        .product-card.selected {
            border-color: var(--primary-color);
            background-color: #f0f4ff;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }

        .product-body {
            padding: 20px;
            flex: 1;
        }

        .product-name {
            font-size: 15px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 16px;
            line-height: 1.4;
            min-height: 42px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-info {
            background: #f9fafb;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 16px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
        }

        .info-value {
            font-size: 13px;
            color: #1f2937;
            font-weight: 600;
            text-align: right;
        }

        .info-value.text-price {
            font-size: 16px;
            color: var(--primary-color);
            font-weight: 700;
            text-align: right;
        }

        .product-footer {
            padding: 16px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
        }

        .product-footer .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 16px;
        }

        .badge-added {
            position: absolute;
            top: 12px;
            right: 12px;
            background-color: #10b981;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .quantity-btn:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .quantity-input {
            width: 60px;
            text-align: center;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 8px;
            font-weight: 600;
        }

        .remove-btn {
            color: #dc3545;
            cursor: pointer;
            transition: all 0.2s;
        }

        .remove-btn:hover {
            color: #bb2d3b;
            transform: scale(1.1);
        }

        .text-price {
            color: var(--primary-color);
            font-weight: 700;
        }

        .badge-stock {
            background-color: #e8f5e9;
            color: #2e7d32;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
        }

        #products-container .spinner-border {
            color: var(--primary-color) !important;
        }

        .pagination {
            justify-content: center;
        }

        .page-link {
            color: var(--primary-color);
        }

        .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
    </style>

    <script>
        // Global variables
        let orderItems = [];
        let allProducts = [];
        let filteredProducts = [];
        let currentPage = 1;
        let productsPerPage = 12;
        const orderId = {{ $order->id }};
        const warehouseId = {{ $warehouse_id }};
        const customerId = {{ $customer_id }};
        let searchDebounceTimer = null;

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadOrderItems();
            loadLocalStorage();

            // Setup search with debounce
            const searchInput = document.getElementById('product-search');
            if (searchInput) {
                searchInput.removeAttribute('onkeyup');
                searchInput.addEventListener('input', function() {
                    debounceSearch();
                });
            }
        });

        // Load order items from database
        function loadOrderItems() {
            const items = @json($orderItems);
            orderItems = items.map(item => ({
                id: item.id,
                product_id: item.product_id,
                product_name: item.product_name,
                product_code: item.product_code,
                unit_name: item.product_unit_code || item.unit_name || 'Hộp',
                quantity: parseInt(item.quantity),
                unit_price: parseFloat(item.unit_price),
                total: parseFloat(item.quantity) * parseFloat(item.unit_price)
            }));
            renderOrderItems();
            calculateTotal();
        }

        // Load from localStorage
        function loadLocalStorage() {
            const saved = localStorage.getItem(`order_edit_${orderId}`);
            if (saved) {
                try {
                    const data = JSON.parse(saved);
                    if (data.orderItems && data.orderItems.length > 0) {
                        orderItems = data.orderItems;
                        renderOrderItems();
                        calculateTotal();
                    }
                } catch (e) {
                    console.error('Error loading from localStorage:', e);
                }
            }
        }

        // Save to localStorage
        function saveToLocalStorage() {
            try {
                localStorage.setItem(`order_edit_${orderId}`, JSON.stringify({
                    orderItems: orderItems,
                    timestamp: new Date().toISOString()
                }));
            } catch (e) {
                console.error('Error saving to localStorage:', e);
            }
        }

        // Render order items
        function renderOrderItems() {
            const container = document.getElementById('order-items-container');

            if (orderItems.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i>
                        <p>Chưa có sản phẩm nào</p>
                        <button class="btn btn-primary btn-sm" onclick="openProductSelectModal()"
                            style="background-color: var(--primary-color); border-color: var(--primary-color);">
                            <i class="fas fa-plus me-1"></i>Thêm sản phẩm
                        </button>
                    </div>
                `;
                return;
            }

            let html = '';
            orderItems.forEach((item, index) => {
                html += `
                    <div class="order-item-card">
                        <div class="row align-items-center">
                            <div class="col-md-5">
                                <h6 class="mb-1 fw-bold">${item.product_name}</h6>
                                <small class="text-muted">
                                    Mã: ${item.product_code} | Đơn vị: ${item.unit_name}
                                </small>
                            </div>
                            <div class="col-md-2 text-center">
                                <div class="text-muted small">Đơn giá</div>
                                <div class="text-price">${formatPrice(item.unit_price)}</div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="quantity-controls justify-content-center">
                                    <button class="quantity-btn" onclick="updateItemQuantity(${index}, -1)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" class="quantity-input" value="${item.quantity}"
                                        min="1" onchange="setItemQuantity(${index}, this.value)">
                                    <button class="quantity-btn" onclick="updateItemQuantity(${index}, 1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-2 text-end">
                                <div class="d-flex align-items-center justify-content-end gap-3">
                                    <div>
                                        <div class="text-muted small">Thành tiền</div>
                                        <div class="text-price fw-bold">${formatPrice(item.quantity * item.unit_price)}</div>
                                    </div>
                                    <i class="fas fa-trash remove-btn" onclick="removeItem(${index})"
                                        title="Xóa sản phẩm"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        // Update item quantity
        function updateItemQuantity(index, change) {
            if (orderItems[index]) {
                orderItems[index].quantity = Math.max(1, orderItems[index].quantity + change);
                renderOrderItems();
                calculateTotal();
                saveToLocalStorage();
            }
        }

        // Set item quantity directly
        function setItemQuantity(index, value) {
            const quantity = parseInt(value) || 1;
            if (orderItems[index]) {
                orderItems[index].quantity = Math.max(1, quantity);
                renderOrderItems();
                calculateTotal();
                saveToLocalStorage();
            }
        }

        // Remove item
        function removeItem(index) {
            if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
                orderItems.splice(index, 1);
                renderOrderItems();
                calculateTotal();
                saveToLocalStorage();
                showToast('success', 'Đã xóa sản phẩm');
            }
        }

        // Calculate total
        function calculateTotal() {
            const total = orderItems.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
            document.getElementById('grand-total').textContent = formatPrice(total);
        }

        // Open product select modal
        async function openProductSelectModal() {
            const modal = new bootstrap.Modal(document.getElementById('productSelectModal'));
            modal.show();

            if (allProducts.length === 0) {
                await loadProducts();
            } else {
                renderProducts();
            }
        }

        // Load products from API
        async function loadProducts(page = 1) {
            try {
                const searchTerm = document.getElementById('product-search')?.value || '';
                const categoryId = document.getElementById('category-filter')?.value || '';

                let url = `/api/web/products?warehouse_id=${warehouseId}&page=${page}&per_page=${productsPerPage}`;

                if (searchTerm) {
                    url += `&search=${encodeURIComponent(searchTerm)}`;
                }
                if (categoryId) {
                    url += `&category_id=${categoryId}`;
                }

                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                });

                if (!response.ok) throw new Error('Không thể tải danh sách sản phẩm');

                const data = await response.json();

                if (data.success) {
                    allProducts = data.data || [];
                    currentPage = page;
                    renderProducts();
                    renderPagination(data.pagination || {});
                } else {
                    throw new Error(data.message || 'Không thể tải danh sách sản phẩm');
                }
            } catch (error) {
                console.error('Error loading products:', error);
                document.getElementById('products-container').innerHTML = `
                    <div class="col-12 text-center py-5 text-danger">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <p>${error.message}</p>
                    </div>
                `;
            }
        }

        // Render products
        function renderProducts() {
            const container = document.getElementById('products-container');

            if (allProducts.length === 0) {
                container.innerHTML = `
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i>
                        <p>Không tìm thấy sản phẩm</p>
                    </div>
                `;
                return;
            }

            let html = '';
            allProducts.forEach(product => {
                const isInOrder = orderItems.some(item => item.product_id === product.id);
                const selectedClass = isInOrder ? 'selected' : '';

                html += `
                    <div class="col-md-4 col-lg-3">
                        <div class="product-card ${selectedClass}">
                            <div class="product-body">
                                <h6 class="product-name">${escapeHtml(product.name)}</h6>

                                <div class="product-info">
                                    <div class="info-item">
                                        <span class="info-label">Mã SP</span>
                                        <span class="info-value">${product.code}</span>
                                    </div>

                                    <div class="info-item">
                                        <span class="info-label">Đơn vị</span>
                                        <span class="info-value">${product.unit_name}</span>
                                    </div>

                                    ${product.brand_name ? `
                                                        <div class="info-item">
                                                            <span class="info-label">NSX</span>
                                                            <span class="info-value text-truncate" style="max-width: 150px;" title="${escapeHtml(product.brand_name)}">${escapeHtml(product.brand_name)}</span>
                                                        </div>
                                                        ` : ''}

                                    <div class="info-item">
                                        <span class="info-label">Giá</span>
                                        <span class="info-value text-price">${formatPrice(product.price)}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="product-footer">
                                <button class="btn btn-primary btn-sm w-100" onclick="addProductToOrder(${product.id}, '${escapeHtml(product.name)}', '${product.code}', '${product.unit_name}', ${product.price}); event.stopPropagation();" style="background-color: var(--primary-color); border-color: var(--primary-color);">
                                    <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ
                                </button>
                            </div>

                            ${isInOrder ? '<div class="badge-added"><i class="fas fa-check-circle me-1"></i>Đã thêm</div>' : ''}
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        // Render pagination
        function renderPagination(pagination) {
            const container = document.getElementById('products-pagination');

            if (!pagination.total_pages || pagination.total_pages <= 1) {
                container.innerHTML = '';
                return;
            }

            let html = '<nav><ul class="pagination mb-0">';

            // Previous button
            html += `
                <li class="page-item ${pagination.current_page <= 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" onclick="loadProducts(${pagination.current_page - 1}); return false;">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            `;

            // Page numbers
            const startPage = Math.max(1, pagination.current_page - 2);
            const endPage = Math.min(pagination.total_pages, pagination.current_page + 2);

            if (startPage > 1) {
                html +=
                    `<li class="page-item"><a class="page-link" href="#" onclick="loadProducts(1); return false;">1</a></li>`;
                if (startPage > 2) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                html += `
                    <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                        <a class="page-link" href="#" onclick="loadProducts(${i}); return false;">${i}</a>
                    </li>
                `;
            }

            if (endPage < pagination.total_pages) {
                if (endPage < pagination.total_pages - 1) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
                html +=
                    `<li class="page-item"><a class="page-link" href="#" onclick="loadProducts(${pagination.total_pages}); return false;">${pagination.total_pages}</a></li>`;
            }

            // Next button
            html += `
                <li class="page-item ${pagination.current_page >= pagination.total_pages ? 'disabled' : ''}">
                    <a class="page-link" href="#" onclick="loadProducts(${pagination.current_page + 1}); return false;">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            `;

            html += '</ul></nav>';
            container.innerHTML = html;
        }

        // Filter products
        function filterProducts() {
            currentPage = 1;
            loadProducts(1);
        }

        // Debounce search function
        function debounceSearch() {
            // Clear previous timer
            if (searchDebounceTimer) {
                clearTimeout(searchDebounceTimer);
            }

            // Show loading state
            const container = document.getElementById('products-container');
            if (container && container.children.length > 0) {
                // Add a subtle loading indicator without replacing content
                container.style.opacity = '0.6';
            }

            // Set new timer
            searchDebounceTimer = setTimeout(function() {
                if (container) {
                    container.style.opacity = '1';
                }
                filterProducts();
            }, 500); // Wait 500ms after user stops typing
        }

        // Add product to order
        function addProductToOrder(productId, productName, productCode, unitName, price) {
            const existingIndex = orderItems.findIndex(item => item.product_id === productId);

            if (existingIndex >= 0) {
                // Increase quantity if already exists
                orderItems[existingIndex].quantity += 1;
                showToast('success', 'Đã tăng số lượng sản phẩm');
            } else {
                // Add new item
                orderItems.push({
                    id: null, // New item, not saved yet
                    product_id: productId,
                    product_name: productName,
                    product_code: productCode,
                    unit_name: unitName,
                    quantity: 1,
                    unit_price: price,
                    total: price
                });
                showToast('success', 'Đã thêm sản phẩm vào đơn hàng');
            }

            renderOrderItems();
            calculateTotal();
            saveToLocalStorage();
            renderProducts(); // Re-render to show selected state
        }

        // Update order
        async function updateOrder() {
            if (orderItems.length === 0) {
                showToast('warning', 'Vui lòng thêm ít nhất một sản phẩm');
                return;
            }

            // Validate items
            for (let i = 0; i < orderItems.length; i++) {
                const item = orderItems[i];
                if (!item.product_id || !item.product_name || !item.product_code || !item.unit_name) {
                    showToast('error', `Sản phẩm thứ ${i + 1} thiếu thông tin`);
                    return;
                }
                if (item.quantity <= 0) {
                    showToast('error', `Sản phẩm "${item.product_name}" phải có số lượng lớn hơn 0`);
                    return;
                }
                if (item.unit_price < 0) {
                    showToast('error', `Sản phẩm "${item.product_name}" có giá không hợp lệ`);
                    return;
                }
            }

            const updateBtn = document.getElementById('update-btn');
            updateBtn.disabled = true;
            updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Đang cập nhật...';

            try {
                const response = await fetch(`/api/web/orders/temp/${orderId}/update`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        items: orderItems.map(item => ({
                            product_id: parseInt(item.product_id),
                            product_name: item.product_name.trim(),
                            product_code: item.product_code.trim(),
                            unit_name: item.unit_name.trim(),
                            quantity: parseFloat(item.quantity),
                            unit_price: parseFloat(item.unit_price)
                        }))
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Clear localStorage after successful update
                    localStorage.removeItem(`order_edit_${orderId}`);
                    showToast('success', 'Cập nhật đơn hàng thành công');
                    setTimeout(() => {
                        window.location.href = '{{ route('customer.orders.index') }}';
                    }, 1000);
                } else {
                    throw new Error(data.message || 'Không thể cập nhật đơn hàng');
                }
            } catch (error) {
                console.error('Error updating order:', error);
                showToast('error', error.message || 'Không thể cập nhật đơn hàng');
                updateBtn.disabled = false;
                updateBtn.innerHTML = '<i class="fas fa-save me-1"></i>Cập nhật';
            }
        }

        // Format price
        function formatPrice(price) {
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(price);
        }

        // Escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Show toast notification
        function showToast(type, message) {
            // Using Bootstrap toast or simple alert
            const colors = {
                success: '#28a745',
                error: '#dc3545',
                warning: '#ffc107',
                info: '#17a2b8'
            };

            const icons = {
                success: 'check-circle',
                error: 'exclamation-circle',
                warning: 'exclamation-triangle',
                info: 'info-circle'
            };

            // Create toast element
            const toastHtml = `
                <div class="toast align-items-center border-0 show" role="alert" aria-live="assertive" aria-atomic="true"
                    style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; background-color: ${colors[type]}; color: white;">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas fa-${icons[type]} me-2"></i>${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            `;

            const toastContainer = document.createElement('div');
            toastContainer.innerHTML = toastHtml;
            document.body.appendChild(toastContainer);

            setTimeout(() => {
                toastContainer.remove();
            }, 3000);
        }

        // Clean up localStorage on page unload if order was successfully updated
        window.addEventListener('beforeunload', function() {
            // Keep localStorage for accidental navigation
        });
    </script>
@endsection
