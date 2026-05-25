@extends('admin.layouts.app')
@section('title', 'Danh sách sản phẩm')
@section('styles')
    @include('layouts.head-css')
    <style>
        .product-table-title {
            margin: 0;
        }

        .product-table {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .product-table table {
            margin-bottom: 0;
        }

        .product-table th {
            background-color: #e9ecef;
            font-weight: 700;
            font-size: 13px;
            color: #000;
            border: 1px solid #dee2e6;
            padding: 16px 8px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .product-table td {
            padding: 10px 8px;
            vertical-align: middle;
            font-size: 13px;
            border: 1px solid #dee2e6;
        }

        .product-table tbody tr {
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.2s;
        }

        .product-table tbody tr:hover {
            background-color: #f0f4ff;
        }

        .search-input {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 6px 10px;
            font-size: 13px;
            width: 100%;
        }

        .search-input:focus {
            outline: none;
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
        }

        .amount-cell {
            text-align: right;
            font-weight: 600;
            color: #e74c3c;
        }

        .toggle-switch {
            position: relative;
            width: 44px;
            height: 24px;
            display: inline-block;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            border-radius: 24px;
            transition: 0.3s;
        }

        .toggle-slider:before {
            content: "";
            position: absolute;
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background: white;
            border-radius: 50%;
            transition: 0.3s;
        }

        .toggle-switch input:checked+.toggle-slider {
            background-color: #28a745;
        }

        .toggle-switch input:checked+.toggle-slider:before {
            transform: translateX(20px);
        }

        .sync-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .sync-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding: 20px;
            background: white;
            flex-wrap: wrap;
            gap: 15px;
        }

        .pagination-info {
            color: #6c757d;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .per-page-selector {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .per-page-selector label {
            margin: 0;
            color: #495057;
            font-size: 14px;
            font-weight: 500;
        }

        .per-page-selector select {
            padding: 5px 30px 5px 10px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            background-color: white;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23495057' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 12px;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }

        .per-page-selector select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .per-page-selector select:hover {
            border-color: #667eea;
        }

        .pagination {
            display: flex;
            gap: 5px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .pagination li {
            display: inline-block;
        }

        .pagination button {
            padding: 6px 12px;
            border: 1px solid #dee2e6;
            background: white;
            color: #495057;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .pagination button:hover:not(:disabled) {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
        }

        .pagination button.active {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
        }

        .pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        #paginationWrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0;
        }

        /* Toast notification */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast-notification {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border-radius: 10px;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            min-width: 280px;
            max-width: 400px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            animation: toastSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            backdrop-filter: blur(10px);
        }

        .toast-notification.toast-out {
            animation: toastSlideOut 0.3s ease-in forwards;
        }

        .toast-notification.toast-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }

        .toast-notification.toast-error {
            background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
        }

        .toast-notification .toast-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
        }

        .toast-notification .toast-body {
            flex: 1;
            line-height: 1.4;
        }

        .toast-notification .toast-close {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
            cursor: pointer;
            padding: 0 0 0 8px;
            transition: color 0.2s;
        }

        .toast-notification .toast-close:hover {
            color: #fff;
        }

        .toast-notification .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: rgba(255, 255, 255, 0.4);
            border-radius: 0 0 10px 10px;
            animation: toastProgress 2s linear forwards;
        }

        @keyframes toastSlideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes toastSlideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        @keyframes toastProgress {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="product-table">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="product-table-title"><i class="fas fa-cube me-2"></i>Danh Sách Sản Phẩm</h3>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.product.sort-order') }}" class="btn sync-btn">
                        <i class="fas fa-sort-amount-down me-1"></i> Sắp xếp thứ tự
                    </a>
                    <button class="btn sync-btn" onclick="openBulkCategoryModal()">
                        <i class="fas fa-layer-group me-1"></i> Ẩn/Hiện theo nhóm
                    </button>
                    <button class="btn btn-success" onclick="openExportModal()">
                        <i class="fas fa-file-excel me-1"></i> Xuất Excel
                    </button>
                    <button class="btn sync-btn" id="btnSyncProducts">
                        <i class="fas fa-sync-alt me-1"></i> Đồng bộ sản phẩm
                    </button>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 mb-3">
                <input type="text" id="searchInput" class="search-input" style="max-width: 350px;"
                    placeholder="Tìm theo tên, mã, nhóm hàng, thương hiệu...">
                <select id="filterVisibility" class="search-input" style="max-width: 180px;" onchange="fetchProducts(1)">
                    <option value="">Tất cả trạng thái</option>
                    <option value="visible">Đang hiện</option>
                    <option value="hidden">Đang ẩn</option>
                </select>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0" id="productTable">
                    <thead>
                        <tr>
                            <th width="60px" class="text-center">STT</th>
                            <th class="text-center">Nhóm Hàng</th>
                            <th class="text-center">Tên Sản Phẩm</th>
                            <th class="text-center">Thương Hiệu</th>
                            <th class="text-center">Giá</th>
                            <th class="text-center">ĐVT</th>
                            <th width="100px" class="text-center">Hiện ở App</th>
                            <th width="170px" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="productTableBody">
                    </tbody>
                </table>
            </div>

            <div id="paginationWrapper">
                <div class="pagination-info">
                    <span id="paginationInfo">Đang tải...</span>
                    <div class="per-page-selector">
                        <label>Hiển thị</label>
                        <select id="perPageSelect" onchange="changePerPage(this.value)">
                            <option value="25" selected>25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="all">Tất cả</option>
                        </select>
                    </div>
                </div>
                <ul class="pagination" id="pagination"></ul>
            </div>
        </div>
    </div>

    <!-- Export Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
            <div class="modal-content">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="modal-title"><i class="fas fa-file-excel me-2"></i>Xuất Excel - Sản Phẩm</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">

                    <!-- Column selection -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="fw-semibold" style="font-size:14px;"><i class="fas fa-columns me-1"></i> Chọn cột
                                xuất</label>
                            <div class="d-flex gap-2">
                                <a href="#" onclick="selectAllColumns(); return false;" style="font-size:13px;">Chọn
                                    tất cả</a>
                                <span style="color:#ccc;">|</span>
                                <a href="#" onclick="deselectAllColumns(); return false;" style="font-size:13px;">Bỏ
                                    chọn</a>
                            </div>
                        </div>
                        <div style="background:#f8f9fa; border-radius:8px; padding:12px; border:1px solid #dee2e6;">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="d-flex align-items-center gap-2" style="cursor:pointer; font-size:13px;">
                                        <input type="checkbox" class="export-col" value="name" checked> Tên sản phẩm
                                    </label>
                                </div>
                                <div class="col-6">
                                    <label class="d-flex align-items-center gap-2"
                                        style="cursor:pointer; font-size:13px;">
                                        <input type="checkbox" class="export-col" value="category_name" checked> Nhóm
                                        hàng
                                    </label>
                                </div>
                                <div class="col-6">
                                    <label class="d-flex align-items-center gap-2"
                                        style="cursor:pointer; font-size:13px;">
                                        <input type="checkbox" class="export-col" value="brand_name" checked> Thương hiệu
                                    </label>
                                </div>
                                <div class="col-6">
                                    <label class="d-flex align-items-center gap-2"
                                        style="cursor:pointer; font-size:13px;">
                                        <input type="checkbox" class="export-col" value="price" checked> Giá bán
                                    </label>
                                </div>
                                <div class="col-6">
                                    <label class="d-flex align-items-center gap-2"
                                        style="cursor:pointer; font-size:13px;">
                                        <input type="checkbox" class="export-col" value="unit_name" checked> ĐVT
                                    </label>
                                </div>
                                <div class="col-6">
                                    <label class="d-flex align-items-center gap-2"
                                        style="cursor:pointer; font-size:13px;">
                                        <input type="checkbox" class="export-col" value="is_hidden_app" checked> Trạng
                                        thái App
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Visibility filter -->
                    <div class="mb-4">
                        <label class="fw-semibold d-block mb-2" style="font-size:14px;"><i
                                class="fas fa-filter me-1"></i> Phạm vi dữ liệu</label>
                        <div style="background:#f8f9fa; border-radius:8px; padding:12px; border:1px solid #dee2e6;">
                            <div class="d-flex flex-column gap-2">
                                <label class="d-flex align-items-center gap-2" style="cursor:pointer; font-size:13px;">
                                    <input type="radio" name="exportVisibility" value="all" checked> Tất cả sản phẩm
                                </label>
                                <label class="d-flex align-items-center gap-2" style="cursor:pointer; font-size:13px;">
                                    <input type="radio" name="exportVisibility" value="visible"> Chỉ sản phẩm đang hiện
                                </label>
                                <label class="d-flex align-items-center gap-2" style="cursor:pointer; font-size:13px;">
                                    <input type="radio" name="exportVisibility" value="hidden"> Chỉ sản phẩm đang ẩn
                                </label>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer" style="background:#f8f9fa;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-success" id="btnConfirmExport" onclick="confirmExport()">
                        <i class="fas fa-download me-1"></i> Xác nhận xuất
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Bulk Category Toggle Modal -->
    <div class="modal fade" id="bulkCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
            <div class="modal-content">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="modal-title"><i class="fas fa-layer-group me-2"></i>Ẩn/Hiện theo nhóm hàng</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">

                    <!-- Search -->
                    <div class="mb-4">
                        <label class="fw-semibold d-block mb-2" style="font-size:14px;"><i
                                class="fas fa-search me-1"></i> Tìm nhóm hàng</label>
                        <input type="text" id="categorySearchInput" class="search-input"
                            placeholder="Nhập tên nhóm hàng..." oninput="filterCategoryList()">
                    </div>

                    <!-- Category list -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="fw-semibold" style="font-size:14px;"><i class="fas fa-list me-1"></i> Chọn
                                nhóm hàng</label>
                            <div class="d-flex gap-2 align-items-center">
                                <a href="#" onclick="selectAllCategories(); return false;"
                                    style="font-size:13px;">Chọn tất cả</a>
                                <span style="color:#ccc;">|</span>
                                <a href="#" onclick="deselectAllCategories(); return false;"
                                    style="font-size:13px;">Bỏ chọn</a>
                            </div>
                        </div>
                        <div id="categoryListContainer"
                            style="max-height: 300px; overflow-y: auto; background:#f8f9fa; border-radius:8px; padding:12px; border:1px solid #dee2e6;">
                            <div class="text-center py-3">
                                <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                                <span class="ms-2 text-muted">Đang tải danh mục...</span>
                            </div>
                        </div>
                        <div class="mt-2 text-end">
                            <span id="categorySelectedCount" class="text-muted" style="font-size:13px;">Đã chọn:
                                0</span>
                        </div>
                    </div>

                </div>
                <div class="modal-footer" style="background:#f8f9fa;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-success" onclick="bulkToggleCategory('show')">
                        <i class="fas fa-eye me-1"></i> Hiện đã chọn
                    </button>
                    <button type="button" class="btn btn-danger" onclick="bulkToggleCategory('hide')">
                        <i class="fas fa-eye-slash me-1"></i> Ẩn đã chọn
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <div class="toast-container" id="toastContainer"></div>
    <script>
        function showToast(message, type) {
            type = type || 'success';
            var container = document.getElementById('toastContainer');
            var icon = type === 'success' ? 'fa-check' : 'fa-times';

            var toast = document.createElement('div');
            toast.className = 'toast-notification toast-' + type;
            toast.style.position = 'relative';
            toast.style.overflow = 'hidden';
            toast.innerHTML =
                '<div class="toast-icon"><i class="fas ' + icon + '"></i></div>' +
                '<div class="toast-body">' + message + '</div>' +
                '<button class="toast-close" onclick="this.parentElement.classList.add(\'toast-out\'); setTimeout(function(){ toast.remove(); }, 300);">×</button>' +
                '<div class="toast-progress"></div>';

            container.appendChild(toast);

            setTimeout(function() {
                if (toast.parentElement) {
                    toast.classList.add('toast-out');
                    setTimeout(function() {
                        toast.remove();
                    }, 300);
                }
            }, 2000);
        }

        let currentPage = 1;
        let totalPages = 1;
        let totalRecords = 0;
        let perPage = 25;
        let searchValue = '';

        function changePerPage(value) {
            if (value === 'all') {
                perPage = 9999;
            } else {
                perPage = parseInt(value);
            }
            fetchProducts(1);
        }

        function debounce(func, delay) {
            let timeoutId;
            return function(...args) {
                clearTimeout(timeoutId);
                timeoutId = setTimeout(() => func.apply(this, args), delay);
            };
        }

        function fetchProducts(page) {
            page = page || 1;
            currentPage = page;

            var tbody = document.getElementById('productTableBody');
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-5">' +
                '<div class="spinner-border text-primary" role="status">' +
                '<span class="visually-hidden">Đang tải...</span></div></td></tr>';

            var params = new URLSearchParams({
                draw: 1,
                start: (page - 1) * perPage,
                length: perPage,
                'search[value]': searchValue,
                'order[0][column]': 2,
                'order[0][dir]': 'asc',
                filter_visibility: document.getElementById('filterVisibility').value
            });

            $.ajax({
                url: '{{ route('admin.product.api.list') }}?' + params.toString(),
                type: 'GET',
                success: function(res) {
                    totalRecords = res.recordsFiltered;
                    totalPages = Math.ceil(totalRecords / perPage);

                    var html = '';
                    if (res.data.length === 0) {
                        html =
                            '<tr><td colspan="8" class="text-center py-4 text-muted">Không tìm thấy sản phẩm nào</td></tr>';
                    } else {
                        var startIndex = (page - 1) * perPage;
                        res.data.forEach(function(product, index) {
                            var price = parseFloat(product.price) || 0;
                            var priceFormatted = price === 0 ? '0' : price.toLocaleString('vi-VN');
                            var checked = parseInt(product.is_hidden_app) === 1 ? 'checked' : '';
                            var editUrl = '{{ route('admin.product.edit-detail', ':id') }}'.replace(
                                ':id', product.id);

                            html += '<tr>' +
                                '<td class="text-center">' + (startIndex + index + 1) + '</td>' +
                                '<td>' + (product.category_name || '') + '</td>' +
                                '<td>' + (product.name || '') + '</td>' +
                                '<td class="text-center">' + (product.brand_name || '') + '</td>' +
                                '<td class="amount-cell">' + priceFormatted + '</td>' +
                                '<td class="text-center">' + (product.unit_name || '') + '</td>' +
                                '<td class="text-center">' +
                                '<label class="toggle-switch">' +
                                '<input type="checkbox" class="toggle-app" data-id="' + product.id +
                                '" ' + checked + '>' +
                                '<span class="toggle-slider"></span>' +
                                '</label>' +
                                '</td>' +
                                '<td class="text-center">' +
                                (product.product_detail ?
                                    '<a href="' + editUrl +
                                    '" class="btn btn-sm btn-primary"><i class="fas fa-pen me-1"></i> Cập nhật chi tiết</a>' :
                                    '<a href="' + editUrl +
                                    '" class="btn btn-sm btn-secondary" style="background:#adb5bd;border:none;"><i class="fas fa-pen me-1"></i> Cập nhật chi tiết</a>'
                                ) +
                                '</td>' +
                                '</tr>';
                        });
                    }

                    tbody.innerHTML = html;
                    renderPagination();
                    updatePaginationInfo();
                },
                error: function() {
                    tbody.innerHTML =
                        '<tr><td colspan="8" class="text-center py-4 text-danger">Có lỗi xảy ra khi tải dữ liệu</td></tr>';
                }
            });
        }

        // ==================== PAGINATION ====================
        function renderPagination() {
            var pagination = document.getElementById('pagination');
            pagination.innerHTML = '';

            if (totalPages <= 1) return;

            addPaginationButton(pagination, 'Trước', currentPage === 1, function() {
                if (currentPage > 1) fetchProducts(currentPage - 1);
            });

            var startPage = Math.max(1, currentPage - 2);
            var endPage = Math.min(totalPages, currentPage + 2);

            if (startPage > 1) {
                addPageNumberButton(pagination, 1);
                if (startPage > 2) addEllipsis(pagination);
            }

            for (var i = startPage; i <= endPage; i++) {
                addPageNumberButton(pagination, i);
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) addEllipsis(pagination);
                addPageNumberButton(pagination, totalPages);
            }

            addPaginationButton(pagination, 'Sau', currentPage === totalPages, function() {
                if (currentPage < totalPages) fetchProducts(currentPage + 1);
            });
        }

        function addPaginationButton(container, text, disabled, onClick) {
            var li = document.createElement('li');
            var btn = document.createElement('button');
            btn.textContent = text;
            btn.disabled = disabled;
            if (onClick) btn.addEventListener('click', onClick);
            li.appendChild(btn);
            container.appendChild(li);
        }

        function addPageNumberButton(container, pageNum) {
            var li = document.createElement('li');
            var btn = document.createElement('button');
            btn.textContent = pageNum;
            if (pageNum === currentPage) btn.classList.add('active');
            btn.addEventListener('click', function() {
                fetchProducts(pageNum);
            });
            li.appendChild(btn);
            container.appendChild(li);
        }

        function addEllipsis(container) {
            var li = document.createElement('li');
            var btn = document.createElement('button');
            btn.textContent = '...';
            btn.disabled = true;
            li.appendChild(btn);
            container.appendChild(li);
        }

        function updatePaginationInfo() {
            var info = document.getElementById('paginationInfo');
            if (totalRecords === 0) {
                info.textContent = 'Không có bản ghi nào';
                return;
            }
            if (perPage >= totalRecords) {
                info.textContent = 'Hiển thị tất cả ' + totalRecords + ' sản phẩm';
            } else {
                var start = (currentPage - 1) * perPage + 1;
                var end = Math.min(start + perPage - 1, totalRecords);
                info.textContent = 'Hiển thị ' + start + ' đến ' + end + ' của ' + totalRecords + ' sản phẩm';
            }
        }

        // ==================== EVENTS ====================
        var debouncedSearch = debounce(function() {
            searchValue = document.getElementById('searchInput').value;
            fetchProducts(1);
        }, 500);

        $(document).ready(function() {
            // Search
            $('#searchInput').on('input', debouncedSearch);

            // Toggle hiện/ẩn app
            $(document).on('change', '.toggle-app', function() {
                var checkbox = $(this);
                var productId = checkbox.data('id');
                var newStatus = checkbox.is(':checked') ? 1 : 0;

                $.ajax({
                    url: '{{ route('admin.product.toggle-app', ':id') }}'.replace(':id', productId),
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        is_hidden_app: newStatus
                    },
                    success: function(res) {
                        if (res.success) {
                            showToast(res.message, 'success');
                        }
                    },
                    error: function() {
                        checkbox.prop('checked', !checkbox.is(':checked'));
                        showToast('Cập nhật thất bại!', 'error');
                    }
                });
            });

            // Sync products
            $('#btnSyncProducts').on('click', function() {
                var btn = $(this);
                Swal.fire({
                    title: 'Đồng bộ sản phẩm?',
                    text: 'Hệ thống sẽ đồng bộ sản phẩm từ ERP.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#667eea',
                    cancelButtonText: 'Hủy',
                    confirmButtonText: 'Đồng bộ'
                }).then(function(result) {
                    if (result.isConfirmed) {
                        btn.prop('disabled', true).html(
                            '<i class="fas fa-spinner fa-spin me-1"></i> Đang đồng bộ...');

                        $.ajax({
                            url: '{{ route('admin.sync-products') }}',
                            type: 'GET',
                            success: function(res) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Thành công',
                                    text: res.message
                                });
                                fetchProducts(currentPage);
                            },
                            error: function(xhr) {
                                var msg = xhr.responseJSON ? xhr.responseJSON.message :
                                    'Đồng bộ thất bại!';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Lỗi',
                                    text: msg
                                });
                            },
                            complete: function() {
                                btn.prop('disabled', false).html(
                                    '<i class="fas fa-sync-alt me-1"></i> Đồng bộ sản phẩm'
                                );
                            }
                        });
                    }
                });
            });

            // Load initial data
            fetchProducts(1);
        });

        // ==================== EXPORT ====================
        function openExportModal() {
            var currentVis = document.getElementById('filterVisibility').value;
            if (currentVis) {
                var radio = document.querySelector('input[name="exportVisibility"][value="' + currentVis + '"]');
                if (radio) radio.checked = true;
            } else {
                document.querySelector('input[name="exportVisibility"][value="all"]').checked = true;
            }
            var modal = new bootstrap.Modal(document.getElementById('exportModal'));
            modal.show();
        }

        function selectAllColumns() {
            document.querySelectorAll('.export-col').forEach(function(cb) {
                cb.checked = true;
            });
        }

        function deselectAllColumns() {
            document.querySelectorAll('.export-col').forEach(function(cb) {
                cb.checked = false;
            });
        }

        function confirmExport() {
            var columns = Array.from(document.querySelectorAll('.export-col:checked')).map(function(cb) {
                return cb.value;
            });
            if (columns.length === 0) {
                showToast('Vui lòng chọn ít nhất 1 cột!', 'error');
                return;
            }
            var visibility = document.querySelector('input[name="exportVisibility"]:checked').value;
            var btn = document.getElementById('btnConfirmExport');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang tạo file...';
            var params = new URLSearchParams();
            columns.forEach(function(col) {
                params.append('columns[]', col);
            });
            params.set('visibility', visibility);
            var exportUrl = '{{ route('admin.product.export') }}?' + params.toString();
            window.location.href = exportUrl;
            setTimeout(function() {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-download me-1"></i> Xác nhận xuất';
                bootstrap.Modal.getInstance(document.getElementById('exportModal')).hide();
                showToast('File đang được tải xuống!', 'success');
            }, 1500);
        }
        // ==================== BULK CATEGORY TOGGLE ====================
        let allCategories = [];

        function openBulkCategoryModal() {
            var modal = new bootstrap.Modal(document.getElementById('bulkCategoryModal'));
            modal.show();
            loadCategories();
        }

        function loadCategories() {
            var container = document.getElementById('categoryListContainer');
            container.innerHTML = '<div class="text-center py-3">' +
                '<div class="spinner-border spinner-border-sm text-primary" role="status"></div>' +
                '<span class="ms-2 text-muted">Đang tải danh mục...</span></div>';

            $.ajax({
                url: '{{ route('admin.product.api.categories') }}',
                type: 'GET',
                success: function(res) {
                    allCategories = res.data || [];
                    renderCategoryList(allCategories);
                },
                error: function() {
                    container.innerHTML =
                        '<div class="text-center py-3 text-danger">Không thể tải danh mục</div>';
                }
            });
        }

        function renderCategoryList(categories) {
            var container = document.getElementById('categoryListContainer');
            if (categories.length === 0) {
                container.innerHTML = '<div class="text-center py-3 text-muted">Không tìm thấy nhóm hàng nào</div>';
                updateCategorySelectedCount();
                return;
            }

            var html = '';
            categories.forEach(function(cat) {
                var hiddenCount = cat.total - cat.visible_count;
                var statusBadge = '';
                if (cat.visible_count == cat.total) {
                    statusBadge = '<span class="badge bg-success" style="font-size:11px;">Hiện tất cả</span>';
                } else if (cat.visible_count == 0) {
                    statusBadge = '<span class="badge bg-danger" style="font-size:11px;">Ẩn tất cả</span>';
                } else {
                    statusBadge = '<span class="badge bg-warning text-dark" style="font-size:11px;">Hiện ' + cat
                        .visible_count + '/' + cat.total + '</span>';
                }

                html +=
                    '<label class="d-flex align-items-center gap-2 py-2 category-item" style="cursor:pointer; font-size:13px; border-bottom: 1px solid #e9ecef;">' +
                    '<input type="checkbox" class="category-cb" value="' + escapeHtml(cat.category_name) +
                    '" onchange="updateCategorySelectedCount()">' +
                    '<div class="flex-grow-1">' +
                    '<span class="fw-semibold">' + escapeHtml(cat.category_name) + '</span>' +
                    '<span class="text-muted ms-1">(' + cat.total + ' SP)</span>' +
                    '</div>' +
                    statusBadge +
                    '</label>';
            });

            container.innerHTML = html;
            updateCategorySelectedCount();
        }

        function escapeHtml(str) {
            var div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        function filterCategoryList() {
            var keyword = document.getElementById('categorySearchInput').value.toLowerCase().trim();
            var filtered = allCategories.filter(function(cat) {
                return cat.category_name.toLowerCase().includes(keyword);
            });
            renderCategoryList(filtered);
        }

        function selectAllCategories() {
            document.querySelectorAll('.category-cb').forEach(function(cb) {
                cb.checked = true;
            });
            updateCategorySelectedCount();
        }

        function deselectAllCategories() {
            document.querySelectorAll('.category-cb').forEach(function(cb) {
                cb.checked = false;
            });
            updateCategorySelectedCount();
        }

        function updateCategorySelectedCount() {
            var count = document.querySelectorAll('.category-cb:checked').length;
            document.getElementById('categorySelectedCount').textContent = 'Đã chọn: ' + count;
        }

        function bulkToggleCategory(action) {
            var selected = Array.from(document.querySelectorAll('.category-cb:checked')).map(function(cb) {
                return cb.value;
            });

            if (selected.length === 0) {
                showToast('Vui lòng chọn ít nhất 1 nhóm hàng!', 'error');
                return;
            }

            var actionText = action === 'show' ? 'HIỆN' : 'ẨN';
            Swal.fire({
                title: actionText + ' sản phẩm theo nhóm?',
                html: 'Bạn sắp <strong>' + actionText + '</strong> tất cả sản phẩm thuộc <strong>' + selected
                    .length + ' nhóm hàng</strong> đã chọn trên app.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: action === 'show' ? '#28a745' : '#dc3545',
                cancelButtonText: 'Hủy',
                confirmButtonText: 'Xác nhận ' + actionText
            }).then(function(result) {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('admin.product.bulk-toggle-category') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            category_names: selected,
                            action: action
                        },
                        success: function(res) {
                            if (res.success) {
                                showToast(res.message, 'success');
                                loadCategories();
                                fetchProducts(currentPage);
                            } else {
                                showToast(res.message || 'Có lỗi xảy ra!', 'error');
                            }
                        },
                        error: function(xhr) {
                            var msg = xhr.responseJSON ? xhr.responseJSON.message :
                                'Cập nhật thất bại!';
                            showToast(msg, 'error');
                        }
                    });
                }
            });
        }
    </script>
@endsection
