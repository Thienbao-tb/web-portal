{{-- resources/views/customer/orders/index.blade.php --}}
@extends('layouts.main')

@section('title', 'Giỏ hàng của tôi')

@section('content')
    @php
        $user = Auth::user();
        $raw = $user->customerProfile->list_nhanvien;
        $list = !empty($raw) ? json_decode($raw, true) : [];
        $warehouse_id = $user->customerProfile->warehouse_id ?? 1;
        $customer_id = $user->id_customer;
        $sales_user_id = is_array($list) && count($list) === 1 ? (int) $list[0] : null;
    @endphp

    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Giỏ Hàng</h2>
                <p class="text-muted mb-0">
                    <i class="fas fa-shopping-cart me-1"></i>
                    Quản lý giỏ hàng của bạn
                </p>
            </div>
            <div>
                <a href="{{ url('/customer/products') }}" class="btn btn-outline-primary me-2"
                    style="color: var(--primary-color); border-color: var(--primary-color);">
                    <i class="fas fa-pills me-1"></i> Tiếp Tục Mua Hàng
                </a>
                <button class="btn btn-primary"
                    style="background-color: var(--primary-color); border-color: var(--primary-color);" id="checkoutBtn"
                    onclick="showConfirmOrder()" disabled>
                    <i class="fas fa-check me-1"></i> Xác Nhận Đặt Hàng
                </button>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- GIỎ HÀNG -->
        <!-- ============================================ -->
        <div class="row g-4">
            <!-- Cart Items Table -->
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-shopping-basket me-2"></i>
                                Sản phẩm trong giỏ hàng (<span id="cart-item-count">0</span>)
                            </h5>
                            <button class="btn btn-sm btn-outline-danger" onclick="clearAllCart()">
                                <i class="fas fa-trash me-1"></i>Xóa Tất Cả
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0" id="cart-content">
                        <!-- Loading State -->
                        <div class="text-center py-5" id="loading-state">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-3 text-muted">Đang tải giỏ hàng...</p>
                        </div>

                        <!-- Cart Items -->
                        <div class="table-responsive d-none" id="cart-table">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 ps-4" style="width: 50px;">
                                            <input type="checkbox" class="form-check-input" id="selectAll"
                                                onchange="toggleAllItems(this.checked)">
                                        </th>
                                        <th class="border-0 text-center">Sản Phẩm</th>
                                        <th class="border-0 text-center" style="width: 160px;">Số lượng</th>
                                        <th class="border-0 text-center" style="width: 120px;">Đơn Giá</th>
                                        <th class="border-0 text-end" style="width: 120px;">Thành Tiền</th>
                                        <th class="border-0 text-center" style="width: 80px;">Xóa</th>
                                    </tr>
                                </thead>
                                <tbody id="cartItemsList">
                                    <!-- Items will be loaded by JavaScript -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Empty Cart State -->
                        <div class="text-center py-5 d-none" id="emptyCartState">
                            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted mb-3">Giỏ hàng của bạn đang trống</h5>
                            <a href="{{ url('/customer/products') }}" class="btn btn-primary"
                                style="background-color: var(--primary-color); border-color: var(--primary-color);">
                                <i class="fas fa-pills me-2"></i>Khám phá sản phẩm
                            </a>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="card-footer bg-white border-top d-none" id="cart-summary">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <p class="mb-1 text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Đã chọn <strong id="selected-count">0</strong> sản phẩm
                                </p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <div class="d-flex justify-content-md-end align-items-center gap-3">
                                    <div>
                                        <small class="text-muted d-block">Tổng cộng:</small>
                                        <h4 class="mb-0 text-primary fw-bold" id="total-price">0đ</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Order Modal -->
    <div class="modal fade" id="confirmOrderModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div style="background-color: var(--primary-color) !important;" class="modal-header bg-primary text-white">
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
                                                <h5 class="mb-0 text-primary fw-bold" id="confirm-total">0đ</h5>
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
                            <span><i class="fas fa-money-bill-wave me-2"></i>Tổng Tiền:</span>
                            <strong class="text-primary h5 mb-0" id="payment-total-amount">0đ</strong>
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
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="backToConfirmOrder()">
                        <i class="fas fa-arrow-left me-1"></i>Quay Lại
                    </button>
                    <button style="background-color: var(--primary-color); border-color: var(--primary-color);"
                        type="button" class="btn btn-primary" onclick="confirmAndCreateOrder()" id="final-confirm-btn">
                        <i class="fas fa-check-circle me-1"></i>Xác Nhận Đặt Hàng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .icon-box-sm {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cart-item {
            transition: background-color 0.2s ease;
        }

        .cart-item:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .input-group-sm .btn {
            padding: 0.25rem 0.5rem;
        }

        .input-group-sm input[type="number"] {
            width: 60px;
        }

        /* Remove number input arrows */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        .sticky-top {
            position: sticky;
        }

        @media (max-width: 991px) {
            .sticky-top {
                position: relative !important;
                top: 0 !important;
            }
        }

        .table tbody tr {
            transition: background-color 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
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

        /* Primary color customization */
        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #fff !important;
        }

        h4.text-primary,
        h5.text-primary {
            color: var(--primary-color) !important;
        }

        .free-shipping-highlight {
            display: inline-block;
            margin-left: 4px;
            padding: 1px 13px;
            white-space: nowrap;
            border-radius: 999px;
            background: linear-gradient(135deg, #ffe066, #ffd43b);
            color: #7a4b00;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .free-shipping-inline {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
        }

        .toast.order-min-warning {
            width: min(520px, calc(100vw - 24px));
            max-width: min(520px, calc(100vw - 24px));
        }

        .toast.order-min-warning .toast-body {
            line-height: 1.45;
        }
    </style>

    <script>
        // ============================================
        // GLOBAL VARIABLES
        // ============================================
        let cart = [];
        const warehouseId = {{ $warehouse_id }};
        const customerId = {{ $customer_id }};
        const salesUserId = {{ json_encode($sales_user_id) }};
        const MIN_ORDER_AMOUNT = 1000000;

        function calculateSelectedTotal() {
            return cart
                .filter(item => item.is_selected == 1 || item.is_selected === true)
                .reduce((sum, item) => sum + (parseFloat(item.subtotal) || 0), 0);
        }

        function getMinimumOrderWarningMessage() {
            return 'Quý khách vui lòng đặt thêm cho đủ số tiền 1.000.000 đ để được <span class="free-shipping-inline">giao hàng <span class="free-shipping-highlight">miễn phí</span></span>';
        }

        function ensureMinimumOrderAmount(totalAmount) {
            if (totalAmount < MIN_ORDER_AMOUNT) {
                showToast('warning', getMinimumOrderWarningMessage());
                return false;
            }

            return true;
        }

        // ============================================
        // HELPER: UPDATE ALL CART BADGES
        // ============================================
        function updateAllCartBadges(count) {
            // Update all cart badges on page (including sidebar)
            document.querySelectorAll('.cart-count, #cart-count').forEach(el => {
                el.textContent = count;
                // Show badge if cart has items, hide if empty
                if (count > 0) {
                    el.style.display = '';
                    el.style.backgroundColor = 'var(--primary-color)';
                } else {
                    el.style.display = 'none';
                }
            });
        }

        // ============================================
        // INITIALIZE
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            loadCart();
        });

        // ============================================
        // LOAD CART FROM API
        // ============================================
        async function loadCart() {
            try {
                const response = await fetch('/api/web/cart/', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    credentials: 'same-origin'
                });

                const data = await response.json();

                if (data.success) {
                    cart = data.data.items || [];
                    updateCartUI();
                } else {
                    throw new Error(data.message || 'Không thể tải giỏ hàng');
                }
            } catch (error) {
                console.error('Error loading cart:', error);
                showToast('error', 'Không thể tải giỏ hàng');
                showEmptyCart();
            }
        }

        // ============================================
        // UPDATE CART UI
        // ============================================
        function updateCartUI() {
            const loadingState = document.getElementById('loading-state');
            const emptyState = document.getElementById('emptyCartState');
            const cartTable = document.getElementById('cart-table');
            const cartSummary = document.getElementById('cart-summary');
            const cartItemsList = document.getElementById('cartItemsList');
            const cartItemCount = document.getElementById('cart-item-count');

            // Hide loading
            if (loadingState) loadingState.classList.add('d-none');

            // Check if cart is empty
            if (cart.length === 0) {
                showEmptyCart();
                return;
            }

            // Show cart table
            if (emptyState) emptyState.classList.add('d-none');
            if (cartTable) cartTable.classList.remove('d-none');
            if (cartSummary) cartSummary.classList.remove('d-none');

            // Update item count
            if (cartItemCount) cartItemCount.textContent = cart.length;

            // Update all cart badges (including sidebar)
            updateAllCartBadges(cart.length);

            // Generate cart items HTML
            let html = '';
            let totalPrice = 0;
            let selectedCount = 0;
            let allSelected = true;

            cart.forEach((item) => {
                const isSelected = item.is_selected == 1 || item.is_selected === true;
                const subtotal = parseFloat(item.subtotal) || 0;

                if (isSelected) {
                    totalPrice += subtotal;
                    selectedCount++;
                } else {
                    allSelected = false;
                }

                html += `
                    <tr class="cart-item">
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input item-checkbox"
                                   data-item-id="${item.id}"
                                   ${isSelected ? 'checked' : ''}
                                   onchange="toggleItemSelection(${item.id}, this.checked)">
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <div class="fw-semibold">${item.product_name || 'Sản phẩm'}</div>
                                    <small class="text-muted">
                                        ${item.product_code ? 'Mã: ' + item.product_code : ''}
                                        ${item.unit_name ? ' | ' + item.unit_name : ''}
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="input-group input-group-sm mx-auto" style="max-width: 130px;">
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="updateCartItemQuantity(${item.id}, ${item.quantity - 1})">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" class="form-control text-center" value="${item.quantity}"
                                    min="1" readonly>
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="updateCartItemQuantity(${item.id}, ${item.quantity + 1})">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </td>
                        <td class="text-center">
                            <div>
                                <span class="fw-semibold text-primary">${formatPrice(item.price)}</span>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="fw-bold text-primary">${formatPrice(subtotal)}</div>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-danger" onclick="removeCartItem(${item.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            // Update DOM
            if (cartItemsList) cartItemsList.innerHTML = html;

            // Update select all checkbox
            const selectAll = document.getElementById('selectAll');
            if (selectAll) {
                selectAll.checked = allSelected && cart.length > 0;
            }

            // Update summary
            const selectedCountEl = document.getElementById('selected-count');
            const totalPriceEl = document.getElementById('total-price');
            const checkoutBtn = document.getElementById('checkoutBtn');

            if (selectedCountEl) selectedCountEl.textContent = selectedCount;
            if (totalPriceEl) totalPriceEl.textContent = formatPrice(totalPrice);
            if (checkoutBtn) checkoutBtn.disabled = selectedCount === 0;
        }

        // ============================================
        // SHOW EMPTY CART
        // ============================================
        function showEmptyCart() {
            const loadingState = document.getElementById('loading-state');
            const emptyState = document.getElementById('emptyCartState');
            const cartTable = document.getElementById('cart-table');
            const cartSummary = document.getElementById('cart-summary');
            const checkoutBtn = document.getElementById('checkoutBtn');
            const cartItemCount = document.getElementById('cart-item-count');

            if (loadingState) loadingState.classList.add('d-none');
            if (emptyState) emptyState.classList.remove('d-none');
            if (cartTable) cartTable.classList.add('d-none');
            if (cartSummary) cartSummary.classList.add('d-none');
            if (checkoutBtn) checkoutBtn.disabled = true;
            if (cartItemCount) cartItemCount.textContent = '0';

            // Update all cart badges (including sidebar)
            updateAllCartBadges(0);
        }

        // ============================================
        // TOGGLE ITEM SELECTION
        // ============================================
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
                    await loadCart();
                } else {
                    throw new Error(data.message || 'Không thể cập nhật');
                }
            } catch (error) {
                console.error('Error toggling selection:', error);
                showToast('error', 'Không thể cập nhật lựa chọn');
                await loadCart(); // Reload to restore correct state
            }
        }

        // ============================================
        // TOGGLE ALL ITEMS
        // ============================================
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
                    await loadCart();
                } else {
                    throw new Error(data.message || 'Không thể cập nhật');
                }
            } catch (error) {
                console.error('Error toggling all:', error);
                showToast('error', 'Không thể cập nhật lựa chọn');
                await loadCart();
            }
        }

        // ============================================
        // UPDATE CART ITEM QUANTITY
        // ============================================
        async function updateCartItemQuantity(itemId, newQuantity) {
            if (newQuantity < 1) {
                showToast('warning', 'Số lượng phải lớn hơn 0');
                return;
            }

            try {
                const response = await fetch(`/api/web/cart/items/${itemId}/update`, {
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
                    throw new Error(data.message || 'Không thể cập nhật số lượng');
                }
            } catch (error) {
                console.error('Error updating quantity:', error);
                showToast('error', error.message || 'Không thể cập nhật số lượng');
            }
        }

        // ============================================
        // REMOVE CART ITEM
        // ============================================
        async function removeCartItem(itemId) {
            if (!confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) {
                return;
            }

            try {
                const response = await fetch(`/api/web/cart/items/${itemId}/remove`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                });

                const data = await response.json();

                if (data.success) {
                    showToast('success', 'Đã xóa sản phẩm khỏi giỏ hàng');
                    await loadCart();
                } else {
                    throw new Error(data.message || 'Không thể xóa sản phẩm');
                }
            } catch (error) {
                console.error('Error removing item:', error);
                showToast('error', error.message || 'Không thể xóa sản phẩm');
            }
        }

        // ============================================
        // CLEAR ALL CART
        // ============================================
        async function clearAllCart() {
            if (!confirm('Bạn có chắc muốn xóa tất cả sản phẩm trong giỏ hàng?')) {
                return;
            }

            try {
                const response = await fetch('/api/web/cart/clear', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                });

                const data = await response.json();

                if (data.success) {
                    showToast('success', 'Đã xóa tất cả sản phẩm');
                    await loadCart();
                } else {
                    throw new Error(data.message || 'Không thể xóa giỏ hàng');
                }
            } catch (error) {
                console.error('Error clearing cart:', error);
                showToast('error', error.message || 'Không thể xóa giỏ hàng');
            }
        }

        // ============================================
        // SHOW CONFIRM ORDER MODAL
        // ============================================
        function showConfirmOrder() {
            const selectedItems = cart.filter(item => item.is_selected == 1 || item.is_selected === true);

            if (selectedItems.length === 0) {
                showToast('warning', 'Vui lòng chọn ít nhất 1 sản phẩm');
                return;
            }

            const totalAmount = calculateSelectedTotal();
            if (!ensureMinimumOrderAmount(totalAmount)) {
                return;
            }

            // Build order items table
            let html = '';
            let total = 0;

            selectedItems.forEach((item, index) => {
                const subtotal = parseFloat(item.subtotal) || 0;
                total += subtotal;

                html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>
                            <div class="fw-semibold">${item.product_name}</div>
                            <small class="text-muted">${item.product_code || ''}</small>
                        </td>
                        <td class="text-center">${item.unit_name || 'N/A'}</td>
                        <td class="text-end">${formatPrice(item.price)}</td>
                        <td class="text-center">${item.quantity}</td>
                        <td class="text-end">${formatPrice(subtotal)}</td>
                    </tr>
                `;
            });

            document.getElementById('confirm-order-items').innerHTML = html;
            document.getElementById('confirm-total').textContent = formatPrice(total);

            const modal = new bootstrap.Modal(document.getElementById('confirmOrderModal'));
            modal.show();
        }

        // ============================================
        // SHOW PAYMENT METHOD MODAL
        // ============================================
        function showPaymentMethodModal() {
            const selectedItems = cart.filter(item => item.is_selected == 1 || item.is_selected === true);

            if (selectedItems.length === 0) {
                showToast('warning', 'Vui lòng chọn ít nhất 1 sản phẩm');
                return;
            }

            // Calculate totals
            let total = 0;
            selectedItems.forEach(item => {
                total += parseFloat(item.subtotal) || 0;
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

        // ============================================
        // BACK TO CONFIRM ORDER MODAL
        // ============================================
        function backToConfirmOrder() {
            const paymentModalElement = document.getElementById('paymentMethodModal');
            const paymentModal = bootstrap.Modal.getInstance(paymentModalElement);
            if (paymentModal) {
                paymentModal.hide();
            }

            const confirmModal = new bootstrap.Modal(document.getElementById('confirmOrderModal'));
            confirmModal.show();
        }

        // ============================================
        // CONFIRM AND CREATE ORDER
        // ============================================
        async function confirmAndCreateOrder() {
            const selectedItems = cart.filter(item => item.is_selected == 1 || item.is_selected === true);

            if (selectedItems.length === 0) {
                showToast('warning', 'Vui lòng chọn ít nhất 1 sản phẩm');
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
                        warehouse_id: warehouseId,
                        customer_id: customerId,
                        sales_user_id: salesUserId,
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

                // Close all modals
                const paymentModalElement = document.getElementById('paymentMethodModal');
                if (paymentModalElement) {
                    const paymentModal = bootstrap.Modal.getInstance(paymentModalElement);
                    if (paymentModal) paymentModal.hide();
                }

                const confirmModalElement = document.getElementById('confirmOrderModal');
                if (confirmModalElement) {
                    const confirmModal = bootstrap.Modal.getInstance(confirmModalElement);
                    if (confirmModal) confirmModal.hide();
                }

                // Reload cart to reflect changes
                await loadCart();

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

        // ============================================
        // FORMAT PRICE
        // ============================================
        function formatPrice(amount) {
            const num = parseFloat(amount) || 0;
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(num).replace('₫', 'đ');
        }

        // ============================================
        // SHOW TOAST
        // ============================================
        function showToast(type, message) {
            const bgColor = type === 'success' ? 'success' :
                type === 'error' ? 'danger' :
                type === 'warning' ? 'warning' : 'info';

            const icon = type === 'success' ? 'check-circle' :
                type === 'error' ? 'exclamation-circle' :
                type === 'warning' ? 'exclamation-triangle' : 'info-circle';

            const customToastClass = message.includes('free-shipping-highlight') ? 'order-min-warning' : '';

            const toastHtml = `
                <div class="toast align-items-center text-white bg-${bgColor} border-0 ${customToastClass}" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas fa-${icon} me-2"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            `;

            let container = document.getElementById('toastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toastContainer';
                container.className = 'toast-container position-fixed top-0 end-0 p-3';
                container.style.zIndex = '9999';
                document.body.appendChild(container);
            }

            const div = document.createElement('div');
            div.innerHTML = toastHtml;
            const toastElement = div.firstElementChild;
            container.appendChild(toastElement);

            const toast = new bootstrap.Toast(toastElement, {
                autohide: true,
                delay: 3000
            });
            toast.show();

            toastElement.addEventListener('hidden.bs.toast', function() {
                toastElement.remove();
            });
        }
    </script>

@endsection
