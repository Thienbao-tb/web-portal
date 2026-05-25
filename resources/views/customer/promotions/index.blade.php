@extends('layouts.main')

@section('title', 'Khuyến mãi')

@push('css')
    <style>
        .badge-promotion-active {
            background-color: #e8fadf;
            color: #71dd37;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-promotion-inactive {
            background-color: #ffe0db;
            color: #ff3e1d;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-promotion-upcoming {
            background-color: #EFF6FF;
            color: #3B82F6;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-promotion-expired {
            background-color: #ebeef0;
            color: #8592a3;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-type-product {
            background-color: #F5F3FF;
            color: #8B5CF6;
            font-weight: 500;
            padding: 4px 8px;
            display: inline-block;
            font-size: 0.85rem;
        }

        .badge-type-total {
            background-color: #fff2d6;
            color: #ffab00;
            font-weight: 500;
            padding: 4px 8px;
            display: inline-block;
            font-size: 0.85rem;
        }

        /* Pagination styles */
        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-item .page-link {
            border: 1px solid #dee2e6;
            color: #6c757d;
            padding: 0.5rem 0.75rem;
            margin: 0 2px;
            border-radius: 0.25rem;
            font-size: 0.875rem;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            font-weight: 600;
        }

        .pagination .page-item.disabled .page-link {
            background-color: #f8f9fa;
            border-color: #dee2e6;
            color: #adb5bd;
            cursor: not-allowed;
        }

        .pagination .page-item .page-link:hover:not(.active):not(.disabled) {
            cursor: pointer;
        }

        /* Modal Styles */
        .modal-content {
            border: none;
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .modal-header {
            background: var(--primary-color);
            color: white;
            padding: 20px;
            border: none;
        }

        .modal-body {
            padding: 30px;
            background: #f8f9fa;
        }

        .info-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            padding: 14px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            min-width: 180px;
            font-weight: 600;
            color: #495057;
            display: flex;
            align-items: center;
            font-size: 14px;
        }

        .info-label i {
            margin-right: 10px;
            color: var(--primary-color);
            font-size: 16px;
        }

        .info-value {
            flex: 1;
            color: #212529;
            font-size: 14px;
            line-height: 1.6;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #212529;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 3px solid var(--primary-color);
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: var(--primary-color);
            font-size: 20px;
        }

        .product-group {
            background: white;
            border-left: 4px solid var(--primary-color);
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .product-header {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e9ecef;
        }

        .product-icon {
            font-size: 28px;
            margin-right: 12px;
        }

        .product-info {
            flex: 1;
        }

        .product-name {
            font-size: 17px;
            font-weight: 600;
            color: #212529;
            margin-bottom: 6px;
        }

        .product-code {
            font-size: 13px;
            color: #6c757d;
            background: #f8f9fa;
            padding: 3px 10px;
            border-radius: 6px;
            display: inline-block;
        }

        .level-details {
            background: #f8f9fa;
            padding: 16px 18px;
            border-radius: 8px;
            margin-top: 12px;
            border: 1px solid #e9ecef;
        }

        .level-details p {
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.6;
        }

        .level-details p:last-child {
            margin-bottom: 0;
        }

        .level-details strong {
            color: var(--primary-color);
        }

        .gift-list {
            background: linear-gradient(135deg, #fff9e6 0%, #fff3cd 100%);
            padding: 14px 18px;
            border-radius: 8px;
            margin-top: 12px;
            border-left: 4px solid #ffab00;
            box-shadow: 0 2px 4px rgba(255, 171, 0, 0.1);
        }

        .gift-list p {
            margin-bottom: 8px;
            font-size: 14px;
        }

        .gift-list ul {
            margin: 8px 0 0 0;
            padding-left: 22px;
        }

        .gift-list li {
            color: #856404;
            margin-bottom: 6px;
            font-size: 14px;
            line-height: 1.5;
        }

        .status-badge-large {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        .status-active-large {
            background: linear-gradient(135deg, #71dd37 0%, #20c997 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(113, 221, 55, 0.3);
        }

        .status-inactive-large {
            background: linear-gradient(135deg, #ff3e1d 0%, #dc3545 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(255, 62, 29, 0.3);
        }

        .badge-modal {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 13px;
            display: inline-block;
        }

        .total-level-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border-left: 4px solid var(--primary-color);
        }

        .total-level-card h6 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 16px;
            font-size: 16px;
        }

        .total-level-card p {
            margin-bottom: 12px;
            font-size: 14px;
            line-height: 1.6;
        }

        .total-level-card p:last-child {
            margin-bottom: 0;
        }

        .total-level-card strong {
            color: #212529;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-1 text-capitalize">Chương trình khuyến mãi</h2>
                        <p class="text-muted mb-0">Theo dõi các chương trình khuyến mãi hiện có</p>
                    </div>
                    <div>
                        <a style=" background-color: var(--primary-color) !important; border-color: var(--primary-color) !important;"
                            href="{{ url('/customer/products') }}" class="btn btn-primary text-capitalize">
                            <i class="fas fa-shopping-cart me-2"></i>Tạo đơn hàng mới
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if (isset($error))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>{{ $error }}
            </div>
        @endif

        @if (isset($message))
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>{{ $message }}
            </div>
        @endif

        <!-- Filters -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('customer.promotions.index') }}" id="filterForm">
                    <div class="row g-3">
                        <!-- Search -->
                        <div class="col-md-3">
                            <label class="form-label small text-capitalize">Tìm kiếm</label>
                            <input type="text" name="search" class="form-control"
                                placeholder="Tìm theo tên hoặc mã chương trình..." value="{{ request('search') }}">
                        </div>

                        <!-- Type Filter -->
                        <div class="col-md-3">
                            <label class="form-label small text-capitalize">Loại chương trình</label>
                            <select name="filter_type" class="form-select">
                                <option value="">Tất cả</option>
                                <option value="product" {{ request('filter_type') == 'product' ? 'selected' : '' }}>
                                    Khuyến mãi theo sản phẩm</option>
                                <option value="total" {{ request('filter_type') == 'total' ? 'selected' : '' }}>
                                    Khuyến mãi theo hóa đơn</option>
                            </select>
                        </div>

                        <!-- Status Filter -->
                        {{-- <div class="col-md-3">
                            <label class="form-label small">Trạng thái</label>
                            <select name="filter_status" class="form-select">
                                <option value="">Tất cả</option>
                                <option value="active" {{ request('filter_status') == 'active' ? 'selected' : '' }}>
                                    Đang hoạt động</option>
                                <option value="upcoming" {{ request('filter_status') == 'upcoming' ? 'selected' : '' }}>
                                    Sắp diễn ra</option>
                                <option value="expired" {{ request('filter_status') == 'expired' ? 'selected' : '' }}>
                                    Đã hết hạn</option>
                            </select>
                        </div> --}}

                        <!-- Date From -->
                        <div class="col-md-3">
                            <label class="form-label small text-capitalize">Ngày bắt đầu (từ)</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>

                        <!-- Date To -->
                        <div class="col-md-3">
                            <label class="form-label small text-capitalize">Ngày kết thúc (đến)</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Promotions Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="promotionsTable">
                        <thead class="table-light">
                            <tr>
                                <th width="5%" class="text-center">STT</th>
                                <th width="20%">Tên chương trình</th>
                                <th width="15%" class="text-center text-capitalize">Mã chương trình</th>
                                <th width="15%" class="text-center text-capitalize">Loại</th>
                                <th width="13%" class="text-center text-capitalize">Ngày bắt đầu</th>
                                <th width="13%" class="text-center text-capitalize">Ngày kết thúc</th>
                                <th width="12%" class="text-center text-capitalize">Trạng thái</th>
                                <th width="7%" class="text-center text-capitalize">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody id="promotionsTableBody">
                            @include('customer.promotions.partials.table-rows', [
                                'promotions' => $promotions ?? [],
                                'pagination' => $pagination ?? ['page' => 1, 'per_page' => 20],
                            ])
                        </tbody>
                    </table>

                    <!-- Loading Overlay -->
                    <div id="tableLoadingOverlay"
                        style="display: none; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.8); z-index: 1000; align-items: center; justify-content: center;">
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Đang tải...</span>
                            </div>
                            <p class="mt-2 text-muted">Đang tải dữ liệu...</p>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div id="paginationContainer">
                    @if (isset($pagination) && $pagination['total_pages'] > 1)
                        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                            <div class="text-muted small">
                                Hiển thị {{ ($pagination['page'] - 1) * $pagination['per_page'] + 1 }} -
                                {{ min($pagination['page'] * $pagination['per_page'], $pagination['total']) }}
                                trong tổng số {{ $pagination['total'] }} chương trình khuyến mãi
                            </div>
                            <nav>
                                <ul class="pagination mb-0">
                                    {{-- Previous button --}}
                                    @if ($pagination['page'] > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $pagination['page'] - 1 }}">
                                                <i class="fas fa-chevron-left"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                                        </li>
                                    @endif

                                    {{-- Page numbers --}}
                                    @php
                                        $startPage = max(1, $pagination['page'] - 1);
                                        $endPage = min($pagination['total_pages'], $pagination['page'] + 1);
                                    @endphp

                                    @if ($startPage > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="?page=1">1</a>
                                        </li>
                                        @if ($startPage > 2)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @endif
                                    @endif

                                    @for ($i = $startPage; $i <= $endPage; $i++)
                                        @if ($i == $pagination['page'])
                                            <li class="page-item active">
                                                <span class="page-link">{{ $i }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link"
                                                    href="?page={{ $i }}">{{ $i }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    @if ($endPage < $pagination['total_pages'])
                                        @if ($endPage < $pagination['total_pages'] - 1)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @endif
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="?page={{ $pagination['total_pages'] }}">{{ $pagination['total_pages'] }}</a>
                                        </li>
                                    @endif

                                    {{-- Next button --}}
                                    @if ($pagination['page'] < $pagination['total_pages'])
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $pagination['page'] + 1 }}">
                                                <i class="fas fa-chevron-right"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div style="background-color: var(--primary-color) !important;"
                    class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold text-capitalize">
                        <i class="fas fa-gift me-2"></i><span id="modalPromotionName">Chi tiết chương trình khuyến
                            mãi</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                        <p class="mt-3 text-muted">Đang tải thông tin chi tiết...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        let searchDebounceTimer = null;
        let currentPage = 1;

        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing promotions page...');

            // Auto submit with AJAX when filter changes
            document.querySelectorAll('#filterForm select, #filterForm input[type="date"]').forEach(element => {
                element.addEventListener('change', function() {
                    currentPage = 1;
                    loadPromotions();
                });
            });

            // Debounce search functionality
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    if (searchDebounceTimer) {
                        clearTimeout(searchDebounceTimer);
                    }
                    searchDebounceTimer = setTimeout(function() {
                        currentPage = 1;
                        loadPromotions();
                    }, 500);
                });

                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        if (searchDebounceTimer) {
                            clearTimeout(searchDebounceTimer);
                        }
                        currentPage = 1;
                        loadPromotions();
                    }
                });
            }

            // Handle pagination clicks
            document.addEventListener('click', function(e) {
                if (e.target.matches('.pagination a')) {
                    e.preventDefault();
                    const url = new URL(e.target.href);
                    const page = url.searchParams.get('page');
                    if (page) {
                        currentPage = parseInt(page);
                        loadPromotions();
                    }
                }
            });
        });

        function loadPromotions() {
            const form = document.getElementById('filterForm');
            const formData = new FormData(form);
            formData.append('page', currentPage);

            // Show loading overlay
            const tableContainer = document.querySelector('.table-responsive');
            const loadingOverlay = document.getElementById('tableLoadingOverlay');
            loadingOverlay.style.display = 'flex';
            tableContainer.style.position = 'relative';

            // Build query string
            const params = new URLSearchParams(formData);

            fetch(`{{ route('customer.promotions.index') }}?${params.toString()}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    loadingOverlay.style.display = 'none';

                    if (data.success) {
                        // Update table body
                        document.getElementById('promotionsTableBody').innerHTML = data.html;

                        // Update pagination
                        updatePagination(data.pagination_data);
                    } else {
                        showError(data.message || 'Có lỗi xảy ra khi tải dữ liệu');
                    }
                })
                .catch(error => {
                    loadingOverlay.style.display = 'none';
                    console.error('Error loading promotions:', error);
                    showError('Có lỗi xảy ra khi tải dữ liệu');
                });
        }

        function updatePagination(data) {
            const container = document.getElementById('paginationContainer');

            if (data.last_page <= 1) {
                container.innerHTML = '';
                return;
            }

            const firstItem = (data.current_page - 1) * data.per_page + 1;
            const lastItem = Math.min(data.current_page * data.per_page, data.total);

            let html = '<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">';
            html += '<div class="text-muted small">';
            html += `Hiển thị ${firstItem} - ${lastItem} trong tổng số ${data.total} chương trình khuyến mãi`;
            html += '</div>';
            html += '<nav><ul class="pagination mb-0">';

            // Previous button
            if (data.current_page > 1) {
                html +=
                    `<li class="page-item"><a class="page-link" href="?page=${data.current_page - 1}"><i class="fas fa-chevron-left"></i></a></li>`;
            } else {
                html +=
                    '<li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-left"></i></span></li>';
            }

            // Page numbers
            const startPage = Math.max(1, data.current_page - 1);
            const endPage = Math.min(data.last_page, data.current_page + 1);

            if (startPage > 1) {
                html += '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                if (startPage > 2) {
                    html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                if (i === data.current_page) {
                    html += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
                } else {
                    html += `<li class="page-item"><a class="page-link" href="?page=${i}">${i}</a></li>`;
                }
            }

            if (endPage < data.last_page) {
                if (endPage < data.last_page - 1) {
                    html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
                html +=
                    `<li class="page-item"><a class="page-link" href="?page=${data.last_page}">${data.last_page}</a></li>`;
            }

            // Next button
            if (data.current_page < data.last_page) {
                html +=
                    `<li class="page-item"><a class="page-link" href="?page=${data.current_page + 1}"><i class="fas fa-chevron-right"></i></a></li>`;
            } else {
                html +=
                    '<li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-right"></i></span></li>';
            }

            html += '</ul></nav></div>';
            container.innerHTML = html;
        }

        function showError(message) {
            alert(message);
        }

        function viewPromotionDetail(promotionId) {
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('detailModal'));
            modal.show();

            // Load detail via AJAX
            fetch(`/customer/promotions/${promotionId}/detail`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderDetail(data.data);
                    } else {
                        document.getElementById('detailContent').innerHTML =
                            '<div class="alert alert-danger">Không thể tải chi tiết</div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading detail:', error);
                    document.getElementById('detailContent').innerHTML =
                        '<div class="alert alert-danger">Có lỗi xảy ra khi tải chi tiết</div>';
                });
        }

        function renderDetail(data) {
            // Update modal title
            document.getElementById('modalPromotionName').textContent = data.name;

            let html = '';
            // Thông tin chung
            html += '<div class="card mb-4">';
            html += '<div class="card-header bg-light">';
            html +=
                '<h6 class="mb-0 fw-bold text-capitalize"><i class="fas fa-info-circle me-2"></i>Thông tin chương trình</h6>';
            html += '</div>';
            html += '<div class="card-body">';
            html += '<div class="row g-3">';

            html += '<div class="col-md-6">';
            html += '<div class="d-flex">';
            html += '<strong class="text-muted" style="min-width: 150px;">Tên chương trình:</strong>';
            html += '<span>' + data.name + '</span>';
            html += '</div></div>';

            html += '<div class="col-md-6">';
            html += '<div class="d-flex">';
            html += '<strong class="text-muted" style="min-width: 150px;">Mã CTKM:</strong>';
            html +=
                '<span style="font-family:  background: #f8f9fa; padding: 4px 10px; border-radius: 6px; font-weight: 600;">';
            html += data.code;
            html += '</span></div></div>';

            html += '<div class="col-md-6">';
            html += '<div class="d-flex">';
            html += '<strong class="text-muted" style="min-width: 150px;">Loại khuyến mãi:</strong>';
            html += '<span class="badge ' + (data.type.value === 'product' ? 'badge-type-product' : 'badge-type-total') +
                '">';
            html += data.type.value === 'product' ? 'Theo sản phẩm' : 'Theo hóa đơn';
            html += '</span></div></div>';

            // Check if promotion is expired
            const endDate = new Date(data.date_range.end);
            const now = new Date();
            const isExpired = endDate < now;

            html += '<div class="col-md-6">';
            html += '<div class="d-flex">';
            html += '<strong class="text-muted" style="min-width: 150px;">Trạng thái:</strong>';
            if (isExpired) {
                html += '<span class="badge bg-secondary"><i class="fas fa-clock me-1"></i>Đã hết hạn</span>';
            } else {
                html += '<span class="badge ' + (data.status.value == 1 ? 'bg-success' : 'bg-danger') + '">';
                html += data.status.value == 1 ? '✓ Đang áp dụng' : '✗ Ngừng áp dụng';
                html += '</span>';
            }
            html += '</div></div>';

            html += '<div class="col-md-6">';
            html += '<div class="d-flex">';
            html += '<strong class="text-muted" style="min-width: 150px;">Thời gian bắt đầu:</strong>';
            html += '<span>' + formatDate(data.date_range.start) + '</span>';
            html += '</div></div>';

            html += '<div class="col-md-6">';
            html += '<div class="d-flex">';
            html += '<strong class="text-muted" style="min-width: 150px;">Thời gian kết thúc:</strong>';
            html += '<span>' + formatDate(data.date_range.end) + '</span>';
            html += '</div></div>';

            if (data.note) {
                html += '<div class="col-md-12">';
                html += '<div class="d-flex">';
                html += '<strong class="text-muted" style="min-width: 150px;">Ghi chú:</strong>';
                html += '<span>' + data.note + '</span>';
                html += '</div></div>';
            }

            html += '</div>'; // close row
            html += '</div>'; // close card-body
            html += '</div>'; // close card



            // XỬ LÝ KHUYẾN MÃI THEO SẢN PHẨM
            if (data.type.value === 'product' && data.details && data.details.levels && data.details.levels.length > 0) {
                html += '<div class="card mb-4">';
                html += '<div class="card-header bg-light">';
                html +=
                    '<h6 class="mb-0 fw-bold text-capitalize"><i class="fas fa-list-ul me-2"></i>Điều kiện áp dụng theo sản phẩm</h6>';
                html += '</div>';
                html += '<div class="card-body">';

                // Group levels theo product_id
                const productGroups = {};
                data.details.levels.forEach(level => {
                    const productId = level.item.product_id;
                    if (!productGroups[productId]) {
                        productGroups[productId] = {
                            product_name: level.item.product_name,
                            product_code: level.item.product_code,
                            levels: []
                        };
                    }
                    productGroups[productId].levels.push(level);
                });

                // Render từng nhóm sản phẩm
                Object.keys(productGroups).forEach(productId => {
                    const group = productGroups[productId];

                    html += '<div class="product-group">';
                    html += '<div class="product-header">';
                    html += '<div class="product-icon">📦</div>';
                    html += '<div class="product-info">';
                    html += '<div class="product-name">' + group.product_name + '</div>';
                    html += '<div class="product-code">Mã: ' + (group.product_code || 'N/A') + '</div>';
                    html += '</div></div>';

                    // Render các level của sản phẩm này
                    group.levels.forEach((level, idx) => {
                        html += '<div class="level-details">';
                        html += '<p><strong>Điều kiện ' + (idx + 1) + ':</strong></p>';
                        html += '<p>• Số lượng: ' + (level.condition.operator || '≥') + ' ' + level
                            .condition.quantity + '</p>';

                        if (level.discount.percent) {
                            html += '<p>• Giảm giá: ' + level.discount.percent + '%</p>';
                        }
                        if (level.discount.amount) {
                            html += '<p>• Giảm tiền: ' + formatMoney(level.discount.amount) + '</p>';
                        }
                        if (level.custom_price) {
                            html += '<p>• Giá khuyến mãi: ' + formatMoney(level.custom_price) + '</p>';
                        }

                        // Quà tặng
                        if (level.gifts && level.gifts.length > 0) {
                            const giftMode = level.gift_mode || 'multiple';
                            const giftModeText = giftMode === 'choose_one' ?
                                '<span style="color: #d97706; font-weight: 600;">📌 Chọn 1 trong các quà sau:</span>' :
                                '<span style="color: #28a745; font-weight: 600;">✅ Tặng tất cả các quà sau:</span>';

                            html += '<div class="gift-list">';
                            html +=
                                '<p style="margin:0; font-weight: 600; color: #856404;"><i class="fas fa-gift me-1"></i>Quà tặng:</p>';
                            html += '<p style="margin: 5px 0;">' + giftModeText + '</p>';
                            html += '<ul>';
                            level.gifts.forEach(g => {
                                html += '<li>' + g.name + ' - SL: ' + g.quantity + (g.price ?
                                    ' - Giá: ' + formatMoney(g.price) : '') + '</li>';
                            });
                            html += '</ul></div>';
                        }

                        html += '</div>';
                    });

                    html += '</div>'; // close product-group
                });

                html += '</div>'; // close card-body
                html += '</div>'; // close card
            }

            // XỬ LÝ KHUYẾN MÃI THEO HÓA ĐƠN
            else if (data.type.value === 'total') {
                if (data.details && data.details.items && data.details.items.length > 0) {
                    html += '<div class="card mb-4">';
                    html += '<div class="card-header bg-light">';
                    html +=
                        '<h6 class="mb-0 fw-bold text-capitalize"><i class="fas fa-box-open me-2 "></i>Sản phẩm áp dụng</h6>';
                    html += '</div>';
                    html += '<div class="card-body"><ul style="margin: 0; padding-left: 20px;">';
                    data.details.items.forEach(p => {
                        html += '<li style="margin-bottom: 8px;">' + p.product_name +
                            ' <span style="color: #6c757d; font-size: 13px;"></span></li>';
                    });
                    html += '</ul></div>'; // close card-body
                    html += '</div>'; // close card
                }

                if (data.details && data.details.levels && data.details.levels.length > 0) {
                    html += '<div class="card mb-4">';
                    html += '<div class="card-header bg-light">';
                    html +=
                        '<h6 class="mb-0 fw-bold text-capitalize"><i class="fas fa-calculator me-2"></i>Điều kiện áp dụng theo tổng hóa đơn</h6>';
                    html += '</div>';
                    html += '<div class="card-body">';

                    data.details.levels.forEach((level, index) => {
                        html += '<div class="total-level-card">';
                        html += '<h6><i class="fas fa-layer-group me-2"></i>Bậc ' + (index + 1) + '</h6>';
                        html +=
                            '<p><strong><i class="fas fa-money-bill-wave me-2" style="color: #28a745;"></i>Tổng tiền:</strong> ' +
                            formatMoney(level.condition.min_total) + ' - ' + (level.condition.max_total ?
                                formatMoney(level.condition.max_total) : 'Không giới hạn') + '</p>';
                        html +=
                            '<p><strong><i class="fas fa-percent me-2" style="color: #ff3e1d;"></i>Giảm giá:</strong> ' +
                            level.discount + '%</p>';

                        if (level.gifts && level.gifts.length > 0) {
                            const giftMode = level.gift_mode || 'multiple';
                            const giftModeText = giftMode === 'choose_one' ?
                                '<span style="color: #ffab00; font-weight: 600;">📌 Chọn 1 trong các quà sau:</span>' :
                                '<span style="color: #71dd37; font-weight: 600;">✅ Tặng tất cả các quà sau:</span>';

                            html += '<div class="gift-list">';
                            html +=
                                '<p style="margin: 0 0 8px 0; font-weight: 600; color: #856404;"><i class="fas fa-gift me-2"></i>Quà tặng</p>';
                            html += '<p style="margin: 0 0 8px 0;">' + giftModeText + '</p>';
                            html += '<ul>';
                            level.gifts.forEach(g => {
                                html += '<li>' + g.name + ' - SL: ' + g.quantity + '</li>';
                            });
                            html += '</ul></div>';
                        }

                        html += '</div>'; // close total-level-card
                    });

                    html += '</div>'; // close card-body
                    html += '</div>'; // close card
                }
            }

            document.getElementById('detailContent').innerHTML = html;
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            return `${day}/${month}/${year} ${hours}:${minutes}`;
        }

        function formatMoney(amount) {
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(amount);
        }
    </script>
@endpush
