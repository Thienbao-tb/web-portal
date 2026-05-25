@extends('admin.layouts.app')
@section('title', 'Quản lý đơn hàng')

@section('styles')
    <style>
        .order-table-title {
            margin: 0;
        }

        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .order-table {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .order-table table {
            margin-bottom: 0;
        }

        .order-table th {
            background-color: #e9ecef;
            font-weight: 700;
            font-size: 13px;
            color: #000;
            border: 1px solid #dee2e6;
            padding: 16px 8px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .order-table td {
            padding: 10px 8px;
            vertical-align: middle;
            font-size: 13px;
            border: 1px solid #dee2e6;
        }

        .order-table tbody tr {
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.2s;
        }

        .order-table tbody tr:hover {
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

        .badge-coordinator {
            background-color: #28a745;
            color: white;
            padding: 6px 16px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .badge-status {
            color: white;
            padding: 6px 16px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .badge-status.pending {
            background-color: #ffc107;
            color: #000;
        }

        .badge-status.processing {
            background-color: #007bff;
        }

        .badge-status.delivering {
            background-color: #17a2b8;
        }

        .badge-status.completed {
            background-color: #28a745;
        }

        .badge-status.failed {
            background-color: #dc3545;
        }

        .badge-status.delivery_failed {
            background-color: #dc3545;
        }

        .btn-payment {
            padding: 6px 16px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            border: none;
            cursor: pointer;
        }

        .btn-payment.paid {
            background-color: #28a745;
            color: white;
        }

        .btn-payment.unpaid {
            background-color: #dc3545;
            color: white;
        }

        .btn-payment.partial {
            background-color: #ffc107;
            color: #000;
        }

        .btn-actions {
            background-color: #ffc107;
            color: #000;
            padding: 6px 20px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            border: none;
            cursor: pointer;
        }

        .btn-actions:hover {
            background-color: #e0a800;
        }

        .order-code {
            color: #007bff;
            font-weight: 500;
            cursor: pointer;
        }

        .order-code:hover {
            text-decoration: underline;
        }

        .checkbox-cell {
            width: 40px;
            text-align: center;
        }

        .checkbox-cell input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .location-cell {
            min-width: 100px;
        }

        .date-cell {
            min-width: 130px;
            font-size: 12px;
        }

        .amount-cell {
            text-align: right;
            font-weight: 600;
            color: #212529;
        }

        .customer-cell {
            min-width: 150px;
            max-width: 200px;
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
            margin: 20px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Order Table -->
        <div class="order-table">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="order-table-title"><i class="fas fa-shopping-cart me-2"></i>Danh Sách Đơn Hàng</h3>
                <button class="btn btn-success" onclick="exportOrders()">
                    <i class="fas fa-file-excel me-2"></i>Xuất Excel
                </button>
            </div>
            <form method="GET" action="{{ route('admin.order.index') }}" id="filterForm">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead>
                            <tr>
                                <th class="checkbox-cell text-center">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th class="text-center">Kho</th>
                                <th class="text-center">Ngày</th>
                                <th class="text-center">Mã Đơn Hàng</th>
                                <th class="text-center">Nhân Viên</th>
                                <th class="text-center">Điều Phối</th>
                                <th class="text-center">Khách Hàng</th>
                                <th class="text-center">Trạng Thái Đơn</th>
                                <th class="text-center">Tổng Tiền</th>
                                <th class="text-center">Thanh Toán</th>

                            </tr>
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th class="text-center">
                                    <input type="text" class="search-input" id="search_code" name="search_code"
                                        placeholder="Tìm mã..." value="{{ request('search_code') }}">
                                </th>
                                <th class="text-center">
                                    <input type="text" class="search-input" id="search_employee" name="search_employee"
                                        placeholder="Tìm NV..." value="{{ request('search_employee') }}">
                                </th>
                                <th class="text-center">
                                    <input type="text" class="search-input" id="search_coordinator"
                                        name="search_coordinator" placeholder="Tìm ĐP..."
                                        value="{{ request('search_coordinator') }}">
                                </th>
                                <th class="text-center">
                                    <input type="text" class="search-input" id="search_customer" name="search_customer"
                                        placeholder="Tìm KH..." value="{{ request('search_customer') }}">
                                </th>
                                <th class="text-center">
                                    <select class="search-input" id="filter_status" name="filter_status">
                                        <option value="">-- Tất cả --</option>
                                        <option value="cus_pending"
                                            {{ request('filter_status') === 'cus_pending' ? 'selected' : '' }}>Đơn tạm
                                        </option>
                                        <option value="cus_completed"
                                            {{ request('filter_status') === 'cus_completed' ? 'selected' : '' }}>Đơn mới
                                        </option>
                                        <option value="erp_pending"
                                            {{ request('filter_status') === 'erp_pending' ? 'selected' : '' }}>Đang xử lý
                                        </option>
                                        <option value="erp_delivering"
                                            {{ request('filter_status') === 'erp_delivering' ? 'selected' : '' }}>Đang vận
                                            chuyển</option>
                                        <option value="erp_completed"
                                            {{ request('filter_status') === 'erp_completed' ? 'selected' : '' }}>Giao hàng
                                            thành công</option>
                                        <option value="erp_delivery_failed"
                                            {{ request('filter_status') === 'erp_delivery_failed' ? 'selected' : '' }}>Giao
                                            hàng thất bại</option>
                                    </select>
                                </th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody">
                            @include('admin.orders.partials.order_table_rows')
                        </tbody>
                    </table>
                </div>
            </form>

            <div id="paginationWrapper">
                @include('admin.orders.partials.pagination')
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // ==================== STATE ====================
        let currentPage = {{ $orders->currentPage() }};
        let totalPages = {{ $orders->lastPage() }};
        let totalRecords = {{ $orders->total() }};
        let perPage = {{ $orders->perPage() }};

        // ==================== CHANGE PER PAGE ====================
        function changePerPage(value) {
            if (value === 'all') {
                perPage = 9999; // Set a very large number to get all records
            } else {
                perPage = parseInt(value);
            }
            fetchOrders(1); // Reset to page 1 when changing per page
        }

        // ==================== DEBOUNCE ====================
        function debounce(func, delay) {
            let timeoutId;
            return function(...args) {
                clearTimeout(timeoutId);
                timeoutId = setTimeout(() => func.apply(this, args), delay);
            };
        }

        // ==================== FETCH ORDERS ====================
        function fetchOrders(page = 1) {
            currentPage = page;
            const formData = new FormData(document.getElementById('filterForm'));
            const params = new URLSearchParams(formData);
            params.set('page', page);
            params.set('per_page', perPage);

            // Show loading state
            const tbody = document.getElementById('ordersTableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="11" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                    </td>
                </tr>
            `;

            // Make AJAX request
            fetch(`{{ route('admin.order.index') }}?${params.toString()}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update table rows
                        tbody.innerHTML = data.html;

                        // Update pagination data
                        if (data.pagination_data) {
                            currentPage = data.pagination_data.current_page;
                            totalPages = data.pagination_data.last_page;
                            totalRecords = data.pagination_data.total;
                            perPage = data.pagination_data.per_page;
                        }

                        // Render pagination
                        renderPagination();
                        updatePaginationInfo();
                    } else {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="11" class="text-center py-5 text-danger">
                                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                                    <p>Lỗi khi tải dữ liệu</p>
                                </td>
                            </tr>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="11" class="text-center py-5 text-danger">
                                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                                <p>Có lỗi xảy ra: ${error.message}</p>
                            </td>
                        </tr>
                    `;
                });
        }

        // ==================== PAGINATION ====================
        function renderPagination() {
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';

            if (totalPages <= 1) return;

            // Previous button
            addPaginationButton(pagination, 'Trước', currentPage === 1, () => {
                if (currentPage > 1) fetchOrders(currentPage - 1);
            });

            // Page numbers with ellipsis
            const startPage = Math.max(1, currentPage - 2);
            const endPage = Math.min(totalPages, currentPage + 2);

            if (startPage > 1) {
                addPageNumberButton(pagination, 1);
                if (startPage > 2) {
                    addEllipsis(pagination);
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                addPageNumberButton(pagination, i);
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    addEllipsis(pagination);
                }
                addPageNumberButton(pagination, totalPages);
            }

            // Next button
            addPaginationButton(pagination, 'Sau', currentPage === totalPages, () => {
                if (currentPage < totalPages) fetchOrders(currentPage + 1);
            });
        }

        function addPaginationButton(container, text, disabled, onClick) {
            const li = document.createElement('li');
            const btn = document.createElement('button');
            btn.textContent = text;
            btn.disabled = disabled;
            if (onClick) btn.addEventListener('click', onClick);
            li.appendChild(btn);
            container.appendChild(li);
        }

        function addPageNumberButton(container, pageNum) {
            const li = document.createElement('li');
            const btn = document.createElement('button');
            btn.textContent = pageNum;
            btn.classList.toggle('active', pageNum === currentPage);
            btn.addEventListener('click', () => fetchOrders(pageNum));
            li.appendChild(btn);
            container.appendChild(li);
        }

        function addEllipsis(container) {
            const li = document.createElement('li');
            const btn = document.createElement('button');
            btn.textContent = '...';
            btn.disabled = true;
            li.appendChild(btn);
            container.appendChild(li);
        }

        function updatePaginationInfo() {
            const info = document.getElementById('paginationInfo');
            if (totalRecords === 0) {
                info.textContent = 'Không có bản ghi nào';
                return;
            }

            if (perPage >= totalRecords) {
                info.textContent = `Hiển thị tất cả ${totalRecords} bản ghi`;
            } else {
                const start = (currentPage - 1) * perPage + 1;
                const end = Math.min(start + perPage - 1, totalRecords);
                info.textContent = `Hiển thị ${start} đến ${end} của ${totalRecords} bản ghi`;
            }
        }

        // ==================== INITIALIZATION ====================
        // Debounced fetch function (wait 500ms after user stops typing)
        const debouncedFetchOrders = debounce(() => fetchOrders(1), 500);

        // Attach debounced event listeners to search inputs
        document.addEventListener('DOMContentLoaded', function() {
            // Search inputs with debounce
            const searchInputs = ['search_code', 'search_employee', 'search_coordinator', 'search_customer'];

            searchInputs.forEach(inputId => {
                const input = document.getElementById(inputId);
                if (input) {
                    input.addEventListener('input', debouncedFetchOrders);
                }
            });

            // Status filter
            const statusFilter = document.getElementById('filter_status');
            if (statusFilter) {
                statusFilter.addEventListener('change', () => fetchOrders(1));
            }

            // Initial pagination render
            renderPagination();
            updatePaginationInfo();
        });

        // ==================== TABLE ACTIONS ====================
        // Select all checkboxes
        document.getElementById('selectAll')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.order-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // View order
        function viewOrder(id, source) {
            // Redirect to detail page with source parameter
            window.location.href = `/admin/order/${id}/detail/${source}`;
        }

        // Edit order
        function editOrder(id, source) {
            if (source === 'erp') {
                window.location.href = `/admin/orders/erp/${id}/edit`;
            } else {
                window.location.href = `/admin/orders/customer/${id}/edit`;
            }
        }

        // Print order
        function printOrder(id, source) {
            if (source === 'erp') {
                window.open(`/admin/orders/erp/${id}/print`, '_blank');
            } else {
                window.open(`/admin/orders/customer/${id}/print`, '_blank');
            }
        }

        // Delete order
        function deleteOrder(id, source) {
            if (confirm('Bạn có chắc chắn muốn xóa đơn hàng này?')) {
                const url = source === 'erp' ?
                    `/admin/orders/erp/${id}` :
                    `/admin/orders/customer/${id}`;

                fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Xóa đơn hàng thành công!');
                            fetchOrders(currentPage); // Refresh list without reload
                        } else {
                            alert('Lỗi: ' + data.message);
                        }
                    })
                    .catch(error => {
                        alert('Có lỗi xảy ra: ' + error);
                    });
            }
        }

        // Update payment status
        function updatePaymentStatus(id, currentStatus) {
            const statuses = ['unpaid', 'partial', 'paid'];
            const currentIndex = statuses.indexOf(currentStatus);
            const nextStatus = statuses[(currentIndex + 1) % statuses.length];

            fetch('/admin/orders/update-status', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        order_id: id,
                        status_type: 'payment_status',
                        status_value: nextStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        fetchOrders(currentPage); // Refresh list without reload
                    } else {
                        alert('Lỗi: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Có lỗi xảy ra: ' + error);
                });
        }

        // Export orders
        function exportOrders() {
            const selectedIds = Array.from(document.querySelectorAll('.order-checkbox:checked'))
                .map(cb => cb.value);

            if (selectedIds.length === 0) {
                alert('Vui lòng chọn ít nhất 1 đơn hàng để xuất');
                return;
            }

            const params = new URLSearchParams({
                ids: selectedIds.join(',')
            });
            window.location.href = `{{ route('admin.order.export') }}?${params}`;
        }
    </script>
@endsection
