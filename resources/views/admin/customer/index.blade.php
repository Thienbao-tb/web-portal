@extends('admin.layouts.app')
@section('title', 'Quản lý khách hàng')

@section('styles')
    <style>
        .page-header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .page-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: #333;
        }

        .table-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .table-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            max-width: 400px;
        }

        .search-box input {
            width: 100%;
            padding: 8px 15px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            font-size: 14px;
        }

        .entries-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .entries-control select {
            padding: 6px 12px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            font-size: 14px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
            font-size: 13px;
        }

        .table-bordered {
            border: 1px solid #dee2e6;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6;
            padding: 10px 8px;
            vertical-align: middle;
        }

        .table thead th {
            background-color: #e9ecef;
            font-weight: 700;
            color: #000;
            font-size: 13px;
            padding: 16px 8px;
            cursor: pointer;
            user-select: none;
            position: relative;
        }

        .table thead th.sortable:hover {
            background-color: #d8dce0;
        }

        .table thead th .sort-icon {
            margin-left: 5px;
            font-size: 10px;
            opacity: 0.5;
        }

        .table thead th.sort-asc .sort-icon::after {
            content: '▲';
            opacity: 1;
        }

        .table thead th.sort-desc .sort-icon::after {
            content: '▼';
            opacity: 1;
        }

        .table tbody tr {
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.2s;
        }

        .table tbody tr:hover {
            background-color: #f0f4ff;
        }

        .table tbody td {
            vertical-align: middle;
            padding: 10px 8px;
            font-size: 13px;
            white-space: nowrap;
        }

        .table tbody td.text-wrap {
            white-space: normal;
            word-wrap: break-word;
            max-width: 150px;
        }

        .badge {
            padding: 4px 8px;
            font-weight: 500;
            border-radius: 4px;
            font-size: 11px;
        }

        .action-btn {
            width: 28px;
            height: 28px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            margin: 0 1px;
            border: 1px solid;
            transition: all 0.3s;
            font-size: 12px;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .customer-checkbox {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .amount-text {
            font-weight: 600;
            color: #2c3e50;
            font-size: 13px;
        }

        .amount-positive {
            color: #27ae60;
        }

        .amount-negative {
            color: #e74c3c;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .pagination-info {
            color: #6c757d;
            font-size: 14px;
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

        .selected-count {
            padding: 8px 15px;
            background-color: #e7f3ff;
            border-radius: 8px;
            font-size: 14px;
            color: #0056b3;
            display: none;
        }

        .selected-count.show {
            display: block;
        }

        /* Modal Styles */
        .modal-dialog {
            max-width: 1000px;
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
        }

        .modal-header h5 {
            font-weight: 600;
            font-size: 16px;
            margin: 0;
        }

        .modal-body {
            padding: 0;
        }

        .nav-tabs {
            border-bottom: 1px solid #dee2e6;
            padding: 0;
            background: white;
            margin: 0;
        }

        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            padding: 12px 20px;
            font-weight: 500;
            font-size: 13px;
            transition: all 0.3s;
            border-bottom: 2px solid transparent;
        }

        .nav-tabs .nav-link:hover {
            color: #667eea;
            background: #f8f9fa;
        }

        .nav-tabs .nav-link.active {
            color: #667eea;
            background: white;
            border-bottom: 2px solid #667eea;
        }

        .tab-content {
            padding: 0;
            max-height: 500px;
            overflow-y: auto;
        }

        /* Info Row Style - 2 columns layout */
        .info-row {
            display: flex;
            border-bottom: 1px solid #e9ecef;
            min-height: 40px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-row:hover {
            background-color: #f8f9fa;
        }

        .info-label {
            width: 30%;
            padding: 10px 20px;
            background: #f8f9fa;
            border-right: 1px solid #e9ecef;
            font-weight: 500;
            color: #495057;
            font-size: 13px;
            display: flex;
            align-items: center;
        }

        .info-value {
            width: 60%;
            padding: 10px 20px;
            color: #212529;
            font-size: 13px;
            display: flex;
            align-items: center;
            word-break: break-word;
        }


        .info-value.empty {
            color: #adb5bd;
        }

        .info-value.multiline {
            align-items: flex-start;
            white-space: pre-wrap;
            min-height: 80px;
        }

        .modal-footer {
            padding: 12px 20px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }

        .btn-modal {
            padding: 8px 16px;
            font-weight: 500;
            font-size: 13px;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .loading-spinner {
            text-align: center;
            padding: 40px;
        }

        .loading-spinner .spinner-border {
            width: 3rem;
            height: 3rem;
            color: #667eea;
        }

        /* Scrollbar styling */
        .tab-content::-webkit-scrollbar {
            width: 8px;
        }

        .tab-content::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .tab-content::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .tab-content::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* History tab styles */
        #historyTableBody tr:hover {
            background-color: #f8f9fa;
        }

        .history-date {
            font-weight: 500;
            color: #495057;
        }

        .history-order-id {
            font-weight: 600;
            color: #667eea;
        }

        .history-warehouse {
            font-size: 12px;
            padding: 3px 8px;
        }

        .history-product {
            font-weight: 500;
            color: #2c3e50;
        }

        .history-amount {
            font-weight: 600;
            color: #27ae60;
        }

        .history-discount {
            color: #e74c3c;
            font-weight: 500;
        }

        #historyContent {
            padding: 20px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Table -->
        <div class="table-card">
            {{-- Table title  --}}
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3><i class="fas fa-users me-2"></i>Danh Sách Khách Hàng</h3>
                </div>
            </div>
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <!-- Controls -->
            <div class="table-controls">
                <div class="entries-control">
                    <label>Hiển thị</label>
                    <select id="entriesPerPage">
                        <option value="10">10</option>
                        <option value="25" selected>25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="200">200</option>
                    </select>
                    <label>bản ghi</label>
                </div>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Tìm kiếm khách hàng...">
                </div>
            </div>

            <div class="selected-count mb-1" id="selectedCount">
                Đã chọn <strong>0</strong> khách hàng
            </div>

            <!-- Table -->
            <div class="table-wrapper">
                <table class="table table-hover table-bordered" id="customerTable">
                    <thead>
                        <tr>
                            <th style="text-align: center" width="60px">
                                <input type="checkbox" id="selectAll" class="customer-checkbox">
                            </th>
                            <th width="80px" class="sortable" data-column="customer_code">
                                Mã Khách Hàng<span class="sort-icon"></span>
                            </th>
                            <th width="250px" class="sortable" data-column="name" style="text-align: center;">
                                Tên<span class="sort-icon"></span>

                            <th width="70px" style="text-align: center;">Chi Nhánh</th>
                            <th width="100px" style="text-align: center;">Nhóm</th>
                            <th width="100px" style="text-align: center;">Số VAT</th>
                            <th width="150px" style="text-align: center;">Địa Chỉ Cũ</th>
                            <th width="150px" style="text-align: center;">Địa Chỉ Mới</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <!-- Data will be loaded via JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper">
                <div class="pagination-info" id="paginationInfo">
                    Đang tải...
                </div>
                <ul class="pagination" id="pagination"></ul>
            </div>
        </div>
    </div>

    <!-- Modal Chi tiết khách hàng -->
    <div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="customerModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="customerModalLabel">
                        <i class="fas fa-user-circle me-2"></i>
                        <span style="text-transform: uppercase" id="modalCustomerName">Thông tin khách hàng</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <!-- Loading spinner -->
                    <div class="loading-spinner" id="modalLoading">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Đang tải dữ liệu...</p>
                    </div>

                    <!-- Content -->
                    <div id="modalContent" style="display: none;">
                        <!-- Tabs -->
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabInfo"
                                    type="button">
                                    Thông Tin
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabHistory" type="button">
                                    Lịch Sử Mua Hàng
                                </button>
                            </li>
                            {{-- <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabOrders"
                                    type="button">
                                    Đơn hàng cũ
                                </button>
                            </li> --}}
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content">
                            <!-- Tab Thông tin -->
                            <div class="tab-pane fade show active" id="tabInfo" role="tabpanel">
                                <div class="info-row">
                                    <div class="info-label">Nhóm Khách Hàng</div>
                                    <div class="info-value" id="infoCustomerGroup"></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Mã Khách Hàng</div>
                                    <div class="info-value" id="infoCustomerCode"></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Tên Khách Hàng</div>
                                    <div class="info-value" id="infoCustomerName"></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Chi Nhánh</div>
                                    <div class="info-value" id="infoWarehouse"></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Mã Số Thuế</div>
                                    <div class="info-value" id="infoVatNo"></div>
                                </div>

                                {{-- <div class="info-row">
                                    <div class="info-label">Loại khách</div>
                                    <div class="info-value" id="infoCustomerType">-</div>
                                </div> --}}
                                {{-- <div class="info-row">
                                    <div class="info-label">Ngày sinh</div>
                                    <div class="info-value" id="infoBirthday">-</div>
                                </div> --}}

                                {{-- <div class="info-row">
                                    <div class="info-label">Giới tính</div>
                                    <div class="info-value" id="infoGender">-</div>
                                </div> --}}

                                {{-- <div class="info-row">
                                    <div class="info-label">Facebook</div>
                                    <div class="info-value" id="infoFacebook">-</div>
                                </div> --}}

                                <div class="info-row">
                                    <div class="info-label">Email</div>
                                    <div class="info-value" id="infoEmail"></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Điện Thoại</div>
                                    <div class="info-value" id="infoPhone"></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Địa Chỉ Cũ</div>
                                    <div class="info-value" id="infoOldAddress"></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Địa Chỉ Mới</div>
                                    <div class="info-value" id="infoNewAddress"></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Địa Chỉ Xuất VAT</div>
                                    <div class="info-value" id="infoVatAddress"></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Ghi Chú</div>
                                    <div class="info-value multiline" id="infoNote"></div>
                                </div>
                                {{--
                                <div class="info-row">
                                    <div class="info-label">Nợ ban đầu</div>
                                    <div class="info-value" id="infoDebt">0</div>
                                </div> --}}

                                {{-- <div class="info-row">
                                    <div class="info-label">Điểm thưởng</div>
                                    <div class="info-value" id="infoPoints">0</div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Trường học chính 1</div>
                                    <div class="info-value" id="infoSchool1">-</div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Trường học chính 2</div>
                                    <div class="info-value" id="infoSchool2">-</div>
                                </div> --}}
                            </div>

                            <!-- Tab Lịch sử mua hàng -->
                            <div class="tab-pane fade" id="tabHistory" role="tabpanel">
                                <div id="historyLoading" style="padding: 20px; text-align: center; display: none;">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mt-2 text-muted">Đang tải lịch sử mua hàng...</p>
                                </div>

                                <div id="historyContent" style="display: none;">
                                    <div style="padding: 15px; background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                                        <div class="row align-items-center">
                                            <div class="col-md-6">
                                                <label class="me-2">Hiển thị:</label>
                                                <select id="historyEntriesPerPage"
                                                    class="form-select form-select-sm d-inline-block"
                                                    style="width: auto;">
                                                    <option value="10" selected>10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                    <option value="-1">Tất cả</option>
                                                </select>
                                                <span class="ms-2 text-muted">bản ghi</span>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" id="historySearch"
                                                    class="form-control form-control-sm"
                                                    placeholder="Tìm kiếm sản phẩm, mã đơn hàng...">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                        <table class="table table-bordered table-hover mb-0" style="font-size: 13px;">
                                            <thead style="position: sticky; top: 0; background: #e9ecef; z-index: 1;">
                                                <tr>
                                                    <th style="width: 120px;">Ngày</th>
                                                    <th style="width: 100px;">Mã đơn hàng</th>
                                                    <th style="width: 120px;">Kho</th>
                                                    <th>Sản phẩm</th>
                                                    <th style="width: 80px;" class="text-center">Số lượng</th>
                                                    <th style="width: 100px;" class="text-end">Giá bán</th>
                                                    <th style="width: 80px;" class="text-end">Giảm</th>
                                                    <th style="width: 100px;" class="text-end">Tổng cộng</th>
                                                </tr>
                                            </thead>
                                            <tbody id="historyTableBody">
                                                <!-- Data will be inserted here -->
                                            </tbody>
                                        </table>
                                    </div>

                                    <div style="padding: 15px; background: #f8f9fa; border-top: 1px solid #dee2e6;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div id="historyPaginationInfo" class="text-muted" style="font-size: 14px;">
                                                <!-- Pagination info -->
                                            </div>
                                            <ul class="pagination pagination-sm mb-0" id="historyPagination">
                                                <!-- Pagination buttons -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div id="historyError" style="padding: 20px; display: none;">
                                    <div class="alert alert-danger mb-0">
                                        <i class="fas fa-exclamation-circle me-2"></i>
                                        <span id="historyErrorMessage">Không thể tải lịch sử mua hàng</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab Đơn hàng cũ -->
                            <div class="tab-pane fade" id="tabOrders" role="tabpanel">
                                <div style="padding: 20px;">
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Chức năng đang được phát triển
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-modal" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Đóng
                    </button>
                    <button type="button" class="btn btn-warning btn-modal" onclick="editCustomerFromModal()">
                        <i class="fas fa-edit me-2"></i>Thống kê KH
                    </button>
                    <button type="button" class="btn btn-primary btn-modal" onclick="editInvoicesFromModal()">
                        <i class="fas fa-file-invoice me-2"></i>Sửa khách hàng
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // ==================== CONSTANTS & STATE ====================
        const API_URL = '{{ route('admin.customer.api.list') }}';

        // Main table state
        let customers = [];
        let currentPage = 1;
        let entriesPerPage = 25;
        let totalRecords = 0;
        let totalPages = 1;
        let sortColumn = 'id';
        let sortDirection = 'desc';
        let searchTerm = '';
        let searchTimeout = null;
        let isLoading = false;

        // Modal state
        let currentCustomerId = null;

        // History tab state
        let historyData = [];
        let filteredHistoryData = [];
        let historyCurrentPage = 1;
        let historyEntriesPerPage = 10;

        // ==================== INITIALIZATION ====================
        document.addEventListener('DOMContentLoaded', function() {
            initializeMainTable();
            initializeModal();
            loadCustomers();
        });

        function initializeMainTable() {
            // Search functionality with debounce
            document.getElementById('searchInput').addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    searchTerm = e.target.value.trim();
                    currentPage = 1;
                    loadCustomers();
                }, 300);
            });

            // Entries per page
            document.getElementById('entriesPerPage').addEventListener('change', (e) => {
                entriesPerPage = parseInt(e.target.value);
                currentPage = 1;
                loadCustomers();
            });

            // Select all checkbox
            document.getElementById('selectAll').addEventListener('change', (e) => {
                const visibleCheckboxes = document.querySelectorAll('.customer-select');
                visibleCheckboxes.forEach(cb => cb.checked = e.target.checked);
                updateSelectedCount();
            });

            // Sort headers
            document.querySelectorAll('.sortable').forEach(header => {
                header.addEventListener('click', function() {
                    handleSort(this.dataset.column);
                });
            });

            // Event delegation for individual checkboxes
            document.getElementById('tableBody').addEventListener('change', (e) => {
                if (e.target.classList.contains('customer-select')) {
                    updateSelectAllState();
                    updateSelectedCount();
                }
            });
        }

        function initializeModal() {
            // History tab click handler
            const historyTab = document.querySelector('button[data-bs-target="#tabHistory"]');
            if (historyTab) {
                historyTab.addEventListener('click', function() {
                    if (currentCustomerId && historyData.length === 0) {
                        loadCustomerHistory(currentCustomerId);
                    }
                });
            }

            // Reset data when modal closes
            document.getElementById('customerModal').addEventListener('hidden.bs.modal', function() {
                resetModalState();
            });
        }

        function resetModalState() {
            currentCustomerId = null;
            historyData = [];
            filteredHistoryData = [];
            historyCurrentPage = 1;

            const searchInput = document.getElementById('historySearch');
            if (searchInput) searchInput.value = '';

            const tbody = document.getElementById('historyTableBody');
            if (tbody) tbody.innerHTML = '';
        }

        // ==================== API FUNCTIONS ====================
        async function loadCustomers() {
            if (isLoading) return;
            isLoading = true;

            showTableLoading();

            try {
                const params = new URLSearchParams({
                    page: currentPage,
                    per_page: entriesPerPage,
                    search: searchTerm,
                    sort_column: sortColumn,
                    sort_direction: sortDirection
                });

                const response = await fetch(`${API_URL}?${params}`);
                const result = await response.json();
                console.log('Debug Info:', {
                    success: result.success,
                    message: result.message,
                    pagination: result.pagination,
                    data: result.data
                });

                if (result.success) {
                    customers = result.data;
                    totalRecords = result.pagination.total;
                    totalPages = result.pagination.last_page;
                    renderTable();
                } else {
                    showTableError(result.message || 'Không thể tải dữ liệu');
                }
            } catch (error) {
                console.error('Error loading customers:', error);
                showTableError('Lỗi kết nối. Vui lòng thử lại.');
            } finally {
                isLoading = false;
            }
        }

        function showTableLoading() {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                        <div class="mt-2 text-muted">Đang tải dữ liệu...</div>
                    </td>
                </tr>
            `;
        }

        function showTableError(message) {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="text-center py-4 text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>${message}
                        <br><button class="btn btn-sm btn-outline-primary mt-2" onclick="loadCustomers()">Thử lại</button>
                    </td>
                </tr>
            `;
        }

        // ==================== MAIN TABLE FUNCTIONS ====================
        function handleSort(column) {
            if (sortColumn === column) {
                sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                sortColumn = column;
                sortDirection = 'asc';
            }

            // Update sort icons
            document.querySelectorAll('.sortable').forEach(th => {
                th.classList.remove('sort-asc', 'sort-desc');
            });

            const sortedHeader = document.querySelector(`.sortable[data-column="${column}"]`);
            if (sortedHeader) {
                sortedHeader.classList.add(`sort-${sortDirection}`);
            }

            currentPage = 1;
            loadCustomers();
        }

        function formatNumber(num) {
            if (num === null || num === undefined) return '0';
            return new Intl.NumberFormat('vi-VN').format(num);
        }

        function renderTable() {
            const tbody = document.getElementById('tableBody');

            if (customers.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox me-2"></i>Không có dữ liệu
                        </td>
                    </tr>
                `;
                updatePaginationInfo();
                renderPagination();
                return;
            }

            tbody.innerHTML = customers.map((customer, index) => `
                <tr data-id="${customer.id}">
                    <td class="text-center">
                        <input type="checkbox" class="customer-checkbox customer-select"
                            value="${customer.id}" data-customer-code="${customer.customer_code || ''}">
                    </td>
                    <td style="color:blue; cursor:pointer;" onclick="viewCustomer(${customer.id})">${customer.customer_code || ''}</td>
                    <td class="text-wrap">${customer.name || ''}</td>


                    <td class="text-center">
                        ${customer.warehouse_id
                            ? `<span>${customer.warehouse_name || ''}</span>`
                            : '<span class="text-muted"></span>'}
                    </td>
                    <td class="text-center">
                        ${customer.customer_group_name
                            ? `<span>${customer.customer_group_name}</span>`
                            : '<span class="text-muted"></span>'}
                    </td>
                    <td class="text-center">${customer.vat_no || ''}</td>
                    <td class="text-wrap">${customer.address || ''}</td>
                    <td class="text-wrap">${customer.address_new || ''}</td>
                </tr>
            `).join('');

            updatePaginationInfo();
            renderPagination();
            updateSelectAllState();
        }

        function renderPagination() {
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';

            if (totalPages <= 1) return;

            // Previous button
            addPaginationButton(pagination, 'Trước', currentPage === 1, () => {
                if (currentPage > 1) {
                    currentPage--;
                    loadCustomers();
                }
            });

            // Page numbers with ellipsis
            const startPage = Math.max(1, currentPage - 2);
            const endPage = Math.min(totalPages, currentPage + 2);

            if (startPage > 1) {
                addPageNumberButton(pagination, 1);
                if (startPage > 2) {
                    addPaginationButton(pagination, '...', true, null);
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                addPageNumberButton(pagination, i);
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    addPaginationButton(pagination, '...', true, null);
                }
                addPageNumberButton(pagination, totalPages);
            }

            // Next button
            addPaginationButton(pagination, 'Sau', currentPage === totalPages, () => {
                if (currentPage < totalPages) {
                    currentPage++;
                    loadCustomers();
                }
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
            btn.addEventListener('click', () => {
                currentPage = pageNum;
                loadCustomers();
            });
            li.appendChild(btn);
            container.appendChild(li);
        }

        function updatePaginationInfo() {
            const info = document.getElementById('paginationInfo');

            if (totalRecords === 0) {
                info.textContent = 'Không có dữ liệu';
                return;
            }

            const start = entriesPerPage === -1 ? 1 : (currentPage - 1) * entriesPerPage + 1;
            const end = entriesPerPage === -1 ? totalRecords : Math.min(currentPage * entriesPerPage, totalRecords);

            info.textContent = `Hiển thị ${start} đến ${end} của ${totalRecords} bản ghi`;
        }

        function updateSelectAllState() {
            const visibleCheckboxes = Array.from(document.querySelectorAll('.customer-select'));

            const checkedCount = visibleCheckboxes.filter(cb => cb.checked).length;
            const selectAll = document.getElementById('selectAll');

            selectAll.checked = visibleCheckboxes.length > 0 && checkedCount === visibleCheckboxes.length;

            updateSelectedCount();
        }

        function updateSelectedCount() {
            const selectedCount = document.querySelectorAll('.customer-select:checked').length;
            const countElement = document.getElementById('selectedCount');
            const strongElement = countElement.querySelector('strong');

            if (selectedCount > 0) {
                strongElement.textContent = selectedCount;
                countElement.classList.add('show');
            } else {
                countElement.classList.remove('show');
            }
        }

        // ==================== MODAL FUNCTIONS ====================
        function viewCustomer(id) {
            currentCustomerId = id;

            // Open modal
            const modal = new bootstrap.Modal(document.getElementById('customerModal'));
            modal.show();

            // Reset to first tab
            const firstTab = document.querySelector('#customerModal .nav-link');
            if (firstTab && !firstTab.classList.contains('active')) {
                firstTab.click();
            }

            // Show loading state
            showModalLoading();

            // Fetch customer data
            fetch(`/admin/customer/${id}`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    hideModalLoading();
                    populateCustomerModal(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                    showModalError('Không thể tải dữ liệu khách hàng. Vui lòng thử lại.');
                });
        }

        function showModalLoading() {
            document.getElementById('modalLoading').style.display = 'block';
            document.getElementById('modalContent').style.display = 'none';
        }

        function hideModalLoading() {
            document.getElementById('modalLoading').style.display = 'none';
            document.getElementById('modalContent').style.display = 'block';
        }

        function showModalError(message) {
            document.getElementById('modalLoading').innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                ${message}
            </div>
        `;
        }

        function populateCustomerModal(customer) {
            // Update title
            document.getElementById('modalCustomerName').textContent = `${customer.company} ( ${customer.name} )` ||
                'Thông tin khách hàng';

            // Populate info fields
            const fields = {
                'infoCustomerGroup': customer.customer_group_name,
                'infoWarehouse': customer.warehouse_name,
                'infoCustomerCode': customer.customer_code,
                'infoCustomerName': customer.name,
                'infoVatNo': customer.vat_no,
                'infoEmail': customer.email,
                'infoPhone': customer.phone,
                'infoOldAddress': customer.address,
                'infoNewAddress': customer.address_new,
                'infoVatAddress': customer.vat_address,
                'infoNote': customer.ghichu
            };

            Object.entries(fields).forEach(([id, value]) => {
                const element = document.getElementById(id);
                if (element) {
                    element.textContent = value || '';
                    element.className = value ? 'info-value' : 'info-value empty';
                }
            });

            // Store current customer ID
            window.currentCustomerId = customer.id;
        }

        // ==================== HISTORY TAB FUNCTIONS ====================
        function loadCustomerHistory(customerId) {
            showHistoryLoading();

            fetch(`/admin/customer/${customerId}/history-orders`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(response => {
                    if (!response.success) {
                        throw new Error(response.error || 'Unknown error');
                    }

                    historyData = response.data;
                    filteredHistoryData = [...historyData];
                    historyCurrentPage = 1;

                    hideHistoryLoading();
                    initializeHistoryControls();
                    renderHistoryTable();
                })
                .catch(error => {
                    console.error('Error loading history:', error);
                    showHistoryError('Không thể tải lịch sử mua hàng: ' + error.message);
                });
        }

        function showHistoryLoading() {
            document.getElementById('historyLoading').style.display = 'block';
            document.getElementById('historyContent').style.display = 'none';
            document.getElementById('historyError').style.display = 'none';
        }

        function hideHistoryLoading() {
            document.getElementById('historyLoading').style.display = 'none';
            document.getElementById('historyContent').style.display = 'block';
            document.getElementById('historyError').style.display = 'none';
        }

        function showHistoryError(message) {
            document.getElementById('historyLoading').style.display = 'none';
            document.getElementById('historyContent').style.display = 'none';
            document.getElementById('historyError').style.display = 'block';
            document.getElementById('historyErrorMessage').textContent = message;
        }

        function initializeHistoryControls() {
            // Search
            const searchInput = document.getElementById('historySearch');
            searchInput.removeEventListener('input', handleHistorySearchEvent);
            searchInput.addEventListener('input', handleHistorySearchEvent);

            // Entries per page
            const entriesSelect = document.getElementById('historyEntriesPerPage');
            entriesSelect.removeEventListener('change', handleHistoryEntriesChange);
            entriesSelect.addEventListener('change', handleHistoryEntriesChange);
        }

        function handleHistorySearchEvent(e) {
            handleHistorySearch(e.target.value);
        }

        function handleHistoryEntriesChange(e) {
            historyEntriesPerPage = parseInt(e.target.value);
            historyCurrentPage = 1;
            renderHistoryTable();
        }

        function handleHistorySearch(searchTerm) {
            searchTerm = searchTerm.toLowerCase().trim();

            filteredHistoryData = searchTerm ? historyData.filter(item => {
                return (
                    (item.reference_no?.toLowerCase().includes(searchTerm)) ||
                    (item.product_name?.toLowerCase().includes(searchTerm)) ||
                    (item.warehouse_name?.toLowerCase().includes(searchTerm))
                );
            }) : [...historyData];

            historyCurrentPage = 1;
            renderHistoryTable();
        }

        function renderHistoryTable() {
            const tbody = document.getElementById('historyTableBody');
            const start = historyEntriesPerPage === -1 ? 0 : (historyCurrentPage - 1) * historyEntriesPerPage;
            const end = historyEntriesPerPage === -1 ? filteredHistoryData.length : start + historyEntriesPerPage;
            const pageData = filteredHistoryData.slice(start, end);

            if (pageData.length === 0) {
                tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-muted" style="padding: 30px;">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>Không có dữ liệu</p>
                    </td>
                </tr>
            `;
                updateHistoryPaginationInfo();
                document.getElementById('historyPagination').innerHTML = '';
                return;
            }

            tbody.innerHTML = pageData.map(item => {
                const date = new Date(item.date);
                const formattedDate = date.toLocaleDateString('vi-VN', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
                const formattedTime = date.toLocaleTimeString('vi-VN', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                return `
                <tr>
                    <td>
                        <div class="history-date">${formattedDate}</div>
                        <div class="text-muted" style="font-size: 11px;">${formattedTime}</div>
                    </td>
                    <td><span class="history-order-id">${item.reference_no || 'N/A'}</span></td>
                    <td><span class="badge bg-info history-warehouse">${item.warehouse_name || 'N/A'}</span></td>
                    <td><div class="history-product">${item.product_name}</div></td>
                    <td class="text-center"><strong>${parseFloat(item.quantity).toLocaleString('vi-VN')}</strong></td>
                    <td class="text-end">${parseFloat(item.unit_price).toLocaleString('vi-VN')}</td>
                    <td class="text-end">
                        ${item.discount ? `<span class="history-discount">${parseFloat(item.discount).toLocaleString('vi-VN')}</span>` : '0'}
                    </td>
                    <td class="text-end">
                        <span class="history-amount">${parseFloat(item.grand_total).toLocaleString('vi-VN')}</span>
                    </td>
                </tr>
            `;
            }).join('');

            updateHistoryPaginationInfo();
            renderHistoryPagination();
        }

        function updateHistoryPaginationInfo() {
            const info = document.getElementById('historyPaginationInfo');
            const total = filteredHistoryData.length;

            if (total === 0) {
                info.textContent = 'Không có dữ liệu';
                return;
            }

            const start = historyEntriesPerPage === -1 ? 1 : (historyCurrentPage - 1) * historyEntriesPerPage + 1;
            const end = historyEntriesPerPage === -1 ? total : Math.min(start + historyEntriesPerPage - 1, total);

            info.textContent = `Hiển thị ${start} đến ${end} của ${total} bản ghi`;

            if (total < historyData.length) {
                info.textContent += ` (lọc từ ${historyData.length} bản ghi)`;
            }
        }

        function renderHistoryPagination() {
            const totalPages = historyEntriesPerPage === -1 ? 1 : Math.ceil(filteredHistoryData.length /
                historyEntriesPerPage);
            const pagination = document.getElementById('historyPagination');
            pagination.innerHTML = '';

            if (totalPages <= 1) return;

            // Previous button
            addHistoryPaginationButton(pagination, 'Trước', historyCurrentPage === 1, () => {
                if (historyCurrentPage > 1) {
                    historyCurrentPage--;
                    renderHistoryTable();
                }
            });

            // Page numbers
            const startPage = Math.max(1, historyCurrentPage - 2);
            const endPage = Math.min(totalPages, historyCurrentPage + 2);

            for (let i = startPage; i <= endPage; i++) {
                addHistoryPageButton(pagination, i);
            }

            // Next button
            addHistoryPaginationButton(pagination, 'Sau', historyCurrentPage === totalPages, () => {
                if (historyCurrentPage < totalPages) {
                    historyCurrentPage++;
                    renderHistoryTable();
                }
            });
        }

        function addHistoryPaginationButton(container, text, disabled, onClick) {
            const li = document.createElement('li');
            li.className = 'page-item' + (disabled ? ' disabled' : '');
            const btn = document.createElement('button');
            btn.className = 'page-link';
            btn.textContent = text;
            btn.disabled = disabled;
            if (onClick) btn.addEventListener('click', onClick);
            li.appendChild(btn);
            container.appendChild(li);
        }

        function addHistoryPageButton(container, pageNum) {
            const li = document.createElement('li');
            li.className = 'page-item' + (pageNum === historyCurrentPage ? ' active' : '');
            const btn = document.createElement('button');
            btn.className = 'page-link';
            btn.textContent = pageNum;
            btn.addEventListener('click', () => {
                historyCurrentPage = pageNum;
                renderHistoryTable();
            });
            li.appendChild(btn);
            container.appendChild(li);
        }

        // ==================== MODAL ACTION FUNCTIONS ====================
        function editCustomerFromModal() {
            if (window.currentCustomerId) {
                window.location.href = `/admin/customer/report/${window.currentCustomerId}`;
            }
        }

        function editInvoicesFromModal() {
            if (window.currentCustomerId) {
                console.log('Edit invoices for customer:', window.currentCustomerId);
                // TODO: Implement edit invoices logic
            }
        }

        // ==================== UTILITY FUNCTIONS ====================
        window.getSelectedCustomers = function() {
            return Array.from(document.querySelectorAll('.customer-select:checked'))
                .map(cb => ({
                    id: cb.value,
                    code: cb.dataset.customerCode
                }));
        };

        // Make functions globally accessible
        window.viewCustomer = viewCustomer;
        window.editCustomerFromModal = editCustomerFromModal;
        window.editInvoicesFromModal = editInvoicesFromModal;
    </script>
@endsection
