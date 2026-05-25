@extends('admin.layouts.app')
@section('title', 'Quản lý khuyến mãi')

@section('styles')
    <style>
        .promotion-table-title {
            margin: 0;
        }

        .promotion-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 25px;
        }

        .table-wrapper {
            overflow-x: auto;
            white-space: nowrap;
            padding-bottom: 10px;
        }

        .promotion-table {
            width: 100%;
            margin-bottom: 0;
        }

        .promotion-table th {
            background-color: #e9ecef;
            font-weight: 700;
            font-size: 13px;
            color: #000;
            border: 1px solid #dee2e6;
            padding: 16px 8px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .promotion-table td {
            padding: 10px 8px;
            vertical-align: middle;
            font-size: 13px;
            border: 1px solid #dee2e6;
        }

        .promotion-table td input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .promotion-table tbody tr {
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.2s;
        }

        .promotion-table tbody tr:hover {
            background-color: #f0f4ff;
            cursor: pointer;
        }

        .promotion-table tbody tr td:last-child {
            cursor: default;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-active {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-inactive {
            background-color: #f8d7da;
            color: #721c24;
        }



        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background-color: #0d6efd;
            color: white;
            border: none;
        }

        .btn-edit:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
        }

        .btn-delete:hover {
            background-color: #bb2d3b;
            transform: translateY(-2px);
        }

        .btn-sync {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            border: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
        }

        .btn-sync:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(40, 167, 69, 0.5);
        }

        .btn-reset {
            background-color: #6c757d;
            color: white;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            background-color: #5a6268;
            color: white;
        }


        .created-info {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .filter-divider {
            border: 0;
            border-top: 1px solid #dee2e6;
            margin: 20px 0;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }

        /* Customer scope styling */
        .customer-scope {
            font-size: 0.85rem;
            padding: 4px 8px;
            border-radius: 4px;
            display: inline-block;
        }

        .scope-all {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .scope-group {
            background-color: #fff3cd;
            color: #856404;
        }

        .scope-specific {
            background-color: #f8d7da;
            color: #721c24;
        }

        .warehouse-badge {
            background-color: #e7f3ff;
            color: #0056b3;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* Custom Pagination Styles */
        .custom-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding: 20px 0;
            border-top: 1px solid #e9ecef;
        }

        .pagination-info {
            color: #6c757d;
            font-size: 14px;
        }

        .pagination-info strong {
            color: #212529;
            font-weight: 600;
        }

        .pagination-links {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .pagination-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 8px 12px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            background-color: white;
            color: #495057;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .pagination-btn:hover:not(.disabled):not(.active) {
            background-color: #f8f9fa;
            border-color: #0d6efd;
            color: #0d6efd;
            text-decoration: none;
        }

        .pagination-btn.active {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: white;
            font-weight: 600;
            cursor: default;
        }

        .pagination-btn.disabled {
            background-color: #f8f9fa;
            border-color: #dee2e6;
            color: #6c757d;
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .pagination-btn svg {
            width: 16px;
            height: 16px;
        }

        .pagination-ellipsis {
            padding: 8px 12px;
            color: #6c757d;
            font-weight: 500;
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            .custom-pagination {
                flex-direction: column;
                gap: 15px;
            }

            .pagination-links {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        /* Styles cho product group */
        .product-group {
            background: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .product-header {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 2px solid #dee2e6;
        }

        .product-icon {
            font-size: 24px;
            margin-right: 10px;
            color: #0d6efd;
        }

        .product-info {
            flex: 1;
        }

        .product-name {
            font-size: 16px;
            font-weight: 600;
            color: #212529;
            margin-bottom: 4px;
        }

        .product-code {
            font-size: 13px;
            color: #6c757d;
            font-family: 'Courier New', monospace;
            background: white;
            padding: 2px 8px;
            border-radius: 4px;
            display: inline-block;
        }

        .level-details {
            background: white;
            padding: 12px 15px;
            border-radius: 6px;
            margin-top: 10px;
            border: 1px solid #e9ecef;
        }

        .level-details p {
            margin-bottom: 8px;
        }

        .level-details p:last-child {
            margin-bottom: 0;
        }

        .gift-list {
            background: #fff3cd;
            padding: 10px 15px;
            border-radius: 6px;
            margin-top: 8px;
            border-left: 3px solid #ffc107;
        }

        .gift-list ul {
            margin: 5px 0 0 0;
            padding-left: 20px;
        }

        .gift-list li {
            color: #856404;
            margin-bottom: 4px;
        }

        /* Modal styling */
        .info-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            min-width: 140px;
            font-weight: 600;
            color: #495057;
            display: flex;
            align-items: center;
        }

        .info-label i {
            margin-right: 8px;
            color: #6c757d;
        }

        .info-value {
            flex: 1;
            color: #212529;
        }

        .status-badge-large {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        .status-active-large {
            background-color: #28a745;
            color: white;
        }

        .status-inactive-large {
            background-color: #dc3545;
            color: white;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #212529;
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 8px;
            color: #495057;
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

        <!-- Promotions Table -->
        <div class="promotion-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="promotion-table-title"><i class="fas fa-tags me-2"></i>Quản lý Khuyến Mãi</h3>
            </div>

            <!-- Search and Filter Section -->
            <form method="GET" action="{{ route('admin.promotion.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên hoặc mã..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="type" class="form-select">
                            <option value="">Tất cả loại khuyến mãi</option>
                            <option value="product" {{ request('type') == 'product' ? 'selected' : '' }}>
                                Khuyến mãi sản phẩm
                            </option>
                            <option value="total" {{ request('type') == 'total' ? 'selected' : '' }}>
                                Khuyến mãi hóa đơn
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Tất cả trạng thái</option>
                            <option value="1"
                                {{ request('status') !== null && request('status') == '1' ? 'selected' : '' }}>
                                Đang áp dụng
                            </option>
                            <option value="0"
                                {{ request('status') !== null && request('status') == '0' ? 'selected' : '' }}>
                                Ngừng áp dụng
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="fas fa-search me-1"></i>Tìm
                            </button>
                            <button type="button" class="btn btn-reset" id="btnReset" title="Xóa bộ lọc">
                                <i class="fas fa-redo"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="form-label small text-muted mb-1"><i class="fas fa-calendar-check me-1"></i>Ngày bắt
                            đầu</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted mb-1"><i class="fas fa-calendar-times me-1"></i>Ngày kết
                            thúc</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                </div>
            </form>
            <hr class="filter-divider">

            <div class="table-wrapper">
                <table class="promotion-table table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 22%">Tên Chương Trình</th>
                            <th class="text-center" style="width: 12%">Mã CTKM</th>
                            <th class="text-center" style="width: 10%">Loại</th>
                            <th class="text-center" style="width: 10%">Ngày Bắt Đầu</th>
                            <th class="text-center" style="width: 10%">Ngày Kết Thúc</th>
                            <th class="text-center" style="width: 10%">Trạng Thái</th>
                            <th class="text-center" style="width: 10%">Tạo Bởi</th>
                            <th class="text-center" style="width: 6%">Hiện App KH</th>
                            <th class="text-center" style="width: 7%">Hiện Web KH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promotions as $index => $promotion)
                            <tr data-id="{{ $promotion->id }}">
                                <td
                                    style="text-align: left; max-width: 250px; white-space: normal; word-break: break-word; line-height: 1.4;">
                                    {{ $promotion->name }}
                                </td>

                                <td class="text-center">
                                    <span class="promotion-code">{{ $promotion->promotion_code }}</span>
                                </td>

                                <td class="text-center">
                                    <span
                                        class="badge-type {{ $promotion->promotion_type === 'product' ? 'type-product' : 'type-total' }}">
                                        {{ $promotion->promotion_type === 'product' ? 'Theo sản phẩm' : 'Theo hóa đơn' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($promotion->start_date)->format('d/m/Y H:i') }}</td>

                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($promotion->end_date)->format('d/m/Y H:i') }}</td>

                                <td class="text-center">
                                    <span
                                        class="badge-status {{ $promotion->is_active ? 'badge-active' : 'badge-inactive' }}">
                                        {{ $promotion->is_active ? 'Đang áp dụng' : 'Ngừng áp dụng' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <div class="created-info">
                                        <div>{{ $promotion->created_by }}</div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <input type="checkbox" class="checkbox-display" data-field="app_customer"
                                        data-id="{{ $promotion->id }}"
                                        {{ $promotion->show_in_customer_app ? 'checked' : '' }}>
                                </td>

                                <td class="text-center">
                                    <input type="checkbox" class="checkbox-display" data-field="web_customer"
                                        data-id="{{ $promotion->id }}"
                                        {{ $promotion->show_in_customer_web ? 'checked' : '' }}>
                                </td>


                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Không có dữ liệu khuyến mãi</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Custom Pagination -->
            @if ($promotions->hasPages())
                <div class="custom-pagination">
                    <div class="pagination-info">
                        Hiển thị <strong>{{ $promotions->firstItem() }}</strong> đến
                        <strong>{{ $promotions->lastItem() }}</strong>
                        trong tổng số <strong>{{ $promotions->total() }}</strong> kết quả
                    </div>

                    <div class="pagination-links">
                        {{-- Previous Button --}}
                        @if ($promotions->onFirstPage())
                            <span class="pagination-btn disabled">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </span>
                        @else
                            <a href="{{ $promotions->previousPageUrl() }}&search={{ request('search') }}&type={{ request('type') }}&status={{ request('status') }}&start_date={{ request('start_date') }}&end_date={{ request('end_date') }}"
                                class="pagination-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </a>
                        @endif

                        {{-- Page Numbers --}}
                        @php
                            $start = max($promotions->currentPage() - 2, 1);
                            $end = min($start + 4, $promotions->lastPage());
                            $start = max($end - 4, 1);
                        @endphp

                        @if ($start > 1)
                            <a href="{{ $promotions->url(1) }}&search={{ request('search') }}&type={{ request('type') }}&status={{ request('status') }}&start_date={{ request('start_date') }}&end_date={{ request('end_date') }}"
                                class="pagination-btn">1</a>
                            @if ($start > 2)
                                <span class="pagination-ellipsis">...</span>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            @if ($i == $promotions->currentPage())
                                <span class="pagination-btn active">{{ $i }}</span>
                            @else
                                <a href="{{ $promotions->url($i) }}&search={{ request('search') }}&type={{ request('type') }}&status={{ request('status') }}&start_date={{ request('start_date') }}&end_date={{ request('end_date') }}"
                                    class="pagination-btn">{{ $i }}</a>
                            @endif
                        @endfor

                        @if ($end < $promotions->lastPage())
                            @if ($end < $promotions->lastPage() - 1)
                                <span class="pagination-ellipsis">...</span>
                            @endif
                            <a href="{{ $promotions->url($promotions->lastPage()) }}&search={{ request('search') }}&type={{ request('type') }}&status={{ request('status') }}&start_date={{ request('start_date') }}&end_date={{ request('end_date') }}"
                                class="pagination-btn">{{ $promotions->lastPage() }}</a>
                        @endif

                        {{-- Next Button --}}
                        @if ($promotions->hasMorePages())
                            <a href="{{ $promotions->nextPageUrl() }}&search={{ request('search') }}&type={{ request('type') }}&status={{ request('status') }}&start_date={{ request('start_date') }}&end_date={{ request('end_date') }}"
                                class="pagination-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @else
                            <span class="pagination-btn disabled">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Detail Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background: #fff; border-bottom: 1px solid #dee2e6; padding: 16px 20px;">
                    <div>
                        <h5 class="text-uppercase modal-title mb-1"
                            style="font-weight: 700; font-size: 16px; color: #212529;">
                            <i class="fas fa-tags me-2 text-muted"></i><span id="modalPromotionName">Chi tiết chương trình
                                khuyến mãi</span>
                        </h5>
                        <p class="mb-0" style="font-size: 13px; color: #6c757d;" id="modalPromotionCode"></p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailContent" style="padding: 20px; background: #f8f9fa;">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {

            // ==================== HANDLE FORM SUBMIT - XÓA PARAM RỖNG ====================
            $('#filterForm').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const url = form.attr('action');
                const params = new URLSearchParams();

                // Chỉ thêm các param có giá trị
                const search = $('input[name="search"]').val().trim();
                const type = $('select[name="type"]').val();
                const status = $('select[name="status"]').val();
                const startDate = $('input[name="start_date"]').val();
                const endDate = $('input[name="end_date"]').val();

                if (search) params.append('search', search);
                if (type) params.append('type', type);
                if (status !== '') params.append('status', status);
                if (startDate) params.append('start_date', startDate);
                if (endDate) params.append('end_date', endDate);

                // Redirect với URL clean
                const queryString = params.toString();
                window.location.href = queryString ? `${url}?${queryString}` : url;
            });

            // ==================== CLICK ROW TO VIEW DETAIL ====================
            $('tbody tr').on('click', function(e) {
                if ($(e.target).is('input[type="checkbox"]') ||
                    $(e.target).closest('button').length > 0 ||
                    $(e.target).is('button')) {
                    return;
                }

                const id = $(this).data('id');
                if (id) {
                    openDetailModal(id);
                }
            });

            // ==================== RESET FILTER ====================
            $('#btnReset').on('click', function() {
                window.location.href = "{{ route('admin.promotion.index') }}";
            });

            // ==================== UPDATE DISPLAY STATUS ====================
            $('.checkbox-display').on('change', function() {
                const checkbox = $(this);
                const id = checkbox.data('id');
                const field = checkbox.data('field');
                const value = checkbox.is(':checked') ? 1 : 0;

                const fieldNames = {
                    'app_customer': 'hiển thị trên App khách hàng',
                    'app_internal': 'hiển thị trên App nội bộ',
                    'web_customer': 'hiển thị trên Web khách hàng'
                };

                const action = value ? 'bật' : 'tắt';
                const confirmMessage = `Bạn có chắc muốn ${action} ${fieldNames[field]}?`;

                if (!confirm(confirmMessage)) {
                    checkbox.prop('checked', !value);
                    return;
                }

                checkbox.prop('disabled', true);

                $.ajax({
                    url: `/admin/promotion/${id}/display-status`,
                    type: 'POST',
                    data: {
                        field: field,
                        value: value,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        if (!response.success) {
                            alert('Có lỗi: ' + (response.message || 'Unknown error'));
                            checkbox.prop('checked', !value);
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'Có lỗi khi cập nhật';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        alert(errorMsg);
                        checkbox.prop('checked', !value);
                    },
                    complete: function() {
                        checkbox.prop('disabled', false);
                    }
                });
            });

            // ==================== VIEW DETAIL ====================
            function openDetailModal(id) {
                $('#detailContent').html(`
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                `);
                $('#detailModal').modal('show');

                $.ajax({
                    url: `/admin/promotion/${id}/detail`,
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            renderDetail(response.data);
                        } else {
                            $('#detailContent').html(
                                '<div class="alert alert-danger">Không thể tải chi tiết</div>'
                            );
                        }
                    },
                    error: function(xhr) {
                        $('#detailContent').html(
                            '<div class="alert alert-danger">Có lỗi xảy ra</div>'
                        );
                    }
                });
            }

            $('.btn-edit').on('click', function() {
                openDetailModal($(this).data('id'));
            });

            // ==================== RENDER DETAIL ====================
            function renderDetail(data) {
                // Update modal title
                $('#modalPromotionName').text(data.name);

                let html = `
            <!-- Thông tin chung -->
            <div class="info-card">
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-tag"></i> Tên Chương Trình:
                    </div>
                    <div class="info-value">${data.name}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-barcode"></i> Mã CTKM:
                    </div>
                    <div class="info-value">
                        <span style="">
                            ${data.promotion_code}
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-layer-group"></i> Loại Khuyến Mãi
                    </div>
                    <div class="info-value">
                        <span style="background: ${data.promotion_type === 'product' ? '#e7f3ff' : '#fff0e6'}; color: ${data.promotion_type === 'product' ? '#0056b3' : '#d97706'}; padding: 4px 12px; border-radius: 15px; font-weight: 500; font-size: 13px;">
                            ${data.promotion_type === 'product' ? 'Theo Sản Phẩm' : 'Theo Hóa Đơn'}
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-warehouse"></i> Kho Áp Dụng
                    </div>
                    <div class="info-value">
                        <span style="background: #e7f3ff; color: #0056b3; padding: 4px 12px; border-radius: 15px; font-weight: 500;">
                            ${data.warehouse_name || 'N/A'}
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-users"></i> Phạm Vi Khách Hàng
                    </div>
                    <div class="info-value">
                        <span style="background: ${data.customer_scope_display.type === 'all' ? '#d1ecf1' : data.customer_scope_display.type === 'group' ? '#fff3cd' : '#f8d7da'};
                                     color: ${data.customer_scope_display.type === 'all' ? '#0c5460' : data.customer_scope_display.type === 'group' ? '#856404' : '#721c24'};
                                     padding: 6px 12px; border-radius: 6px; font-weight: 500; display: inline-block;">
                            ${data.customer_scope_display.full_display || data.customer_scope_display.display}
                        </span>

                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-calendar-alt"></i> Thời Gian
                    </div>
                    <div class="info-value">
                        <div><strong>Bắt đầu:</strong> ${formatDate(data.start_date)}</div>
                        <div style="margin-top: 4px;"><strong>Kết thúc:</strong> ${formatDate(data.end_date)}</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-toggle-on"></i> Trạng Thái
                    </div>
                    <div class="info-value">
                        <span class="status-badge-large ${data.status == 1 ? 'status-active-large' : 'status-inactive-large'}">
                            ${data.status == 1 ? 'Đang Áp Dụng' : 'Ngừng Áp Dụng'}
                        </span>
                    </div>
                </div>
                ${data.note ? `
                                                                                                                                                                                                            <div class="info-row">
                                                                                                                                                                                                                <div class="info-label">
                                                                                                                                                                                                                    <i class="fas fa-sticky-note"></i> Ghi chú
                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                <div class="info-value">${data.note}</div>
                                                                                                                                                                                                            </div>
                                                                                                                                                                                                        ` : ''}
            </div>
        `;

                // XỬ LÝ KHUYẾN MÃI THEO SẢN PHẨM
                if (data.promotion_type === 'product' && data.levels && data.levels.length > 0) {
                    html +=
                        '<div class="section-title"><i class="fas fa-list-ul"></i>Điều kiện áp dụng theo sản phẩm</div>';

                    // Group levels theo product_id
                    const productGroups = {};

                    data.levels.forEach(level => {
                        const productId = level.product_id;
                        if (!productGroups[productId]) {
                            productGroups[productId] = {
                                product_name: level.product_name,
                                product_code: level.product_code,
                                levels: []
                            };
                        }
                        productGroups[productId].levels.push(level);
                    });

                    // Render từng nhóm sản phẩm
                    Object.keys(productGroups).forEach(productId => {
                        const group = productGroups[productId];

                        html += `
                            <div class="product-group">
                                <div class="product-header">
                                    <div class="product-icon">📦</div>
                                    <div class="product-info">
                                        <div class="product-name">${group.product_name}</div>
                                        <div class="product-code">Mã: ${group.product_code || 'N/A'}</div>
                                    </div>
                                </div>
                        `;

                        // Render các level của sản phẩm này
                        group.levels.forEach((level, idx) => {
                            html += `<div class="level-details">`;
                            html += `<p><strong>Điều kiện ${idx + 1}:</strong></p>`;
                            html +=
                                `<p>• Số lượng: ${level.operator && level.operator != 'none' ? level.operator : '>'} ${level.quantity}</p>`;

                            if (level.discount_percent) {
                                html += `<p>• Giảm giá: ${level.discount_percent}%</p>`;
                            }
                            if (level.discount_amount) {
                                html += `<p>• Giảm tiền: ${formatMoney(level.discount_amount)}</p>`;
                            }
                            if (level.custom_price) {
                                html += `<p>• Giá đặc biệt: ${formatMoney(level.custom_price)}</p>`;
                            }

                            // Quà tặng
                            if (level.gifts && level.gifts.length > 0) {
                                const giftMode = level.gift_mode || 'multiple';
                                const giftModeText = giftMode === 'choose_one' ?
                                    '<span style="color: #d97706; font-weight: 600;">📌 Chọn 1 trong các quà sau:</span>' :
                                    '<span style="color: #28a745; font-weight: 600;">✅ Tặng tất cả các quà sau:</span>';

                                html += `<div class="gift-list">`;
                                html +=
                                    `<p style="margin:0; font-weight: 600; color: #856404;"><i class="fas fa-gift me-1"></i>Quà tặng:</p>`;
                                html += `<p style="margin: 5px 0;">${giftModeText}</p>`;
                                html += `<ul>`;
                                level.gifts.forEach(g => {
                                    html +=
                                        `<li>${g.name} - SL: ${g.quantity}${g.price ? ' - Giá: ' + formatMoney(g.price) : ''}</li>`;
                                });
                                html += `</ul></div>`;
                            }

                            html += `</div>`;
                        });

                        html += `</div>`; // close product-group
                    });
                }

                // XỬ LÝ KHUYẾN MÃI THEO HÓA ĐƠN
                else if (data.promotion_type === 'total') {
                    if (data.products && data.products.length > 0) {
                        html += '<div class="section-title"><i class="fas fa-box-open"></i>Sản Phẩm Áp Dụng</div>';
                        html += '<div class="info-card"><ul style="margin: 0; padding-left: 20px;">';
                        data.products.forEach(p => {
                            html +=
                                `<li style="margin-bottom: 8px;">${p.product_name} <span style="color: #6c757d; font-size: 13px;">(ID: ${p.product_id})</span></li>`;
                        });
                        html += '</ul></div>';
                    }

                    if (data.levels && data.levels.length > 0) {
                        html +=
                            '<div class="section-title"><i class="fas fa-calculator"></i>Điều Kiện Áp Dụng Theo Tổng Hóa Đơn</div>';

                        data.levels.forEach((level, index) => {
                            html +=
                                `<div class="card mb-3" style="border: 1px solid #dee2e6; border-radius: 8px;"><div class="card-body">`;
                            html +=
                                `<h6 style="color: #495057; font-weight: 700; margin-bottom: 15px;"><i class="fas fa-layer-group me-2"></i>Bậc ${index + 1}</h6>`;
                            html +=
                                `<p style="margin-bottom: 10px;"><strong><i class="fas fa-money-bill-wave me-2" style="color: #28a745;"></i>Tổng tiền:</strong> ${formatMoney(level.min_total)} - ${level.max_total ? formatMoney(level.max_total) : 'Không giới hạn'}</p>`;
                            html +=
                                `<p style="margin-bottom: 10px;"><strong><i class="fas fa-percent me-2" style="color: #dc3545;"></i>Giảm giá:</strong> ${level.discount}%</p>`;

                            if (level.gifts && level.gifts.length > 0) {
                                const giftMode = level.gift_mode || 'multiple';
                                const giftModeText = giftMode === 'choose_one' ?
                                    '<span style="color: #d97706; font-weight: 600;">📌 Chọn 1 trong các quà sau:</span>' :
                                    '<span style="color: #28a745; font-weight: 600;">✅ Tặng tất cả các quà sau:</span>';

                                html +=
                                    `<div style="background: #fff3cd; padding: 12px; border-radius: 8px; margin-top: 12px; border-left: 3px solid #ffc107;">`;
                                html +=
                                    `<p style="margin: 0 0 8px 0; font-weight: 600; color: #856404;"><i class="fas fa-gift me-2"></i>Quà tặng</p>`;
                                html += `<p style="margin: 0 0 8px 0;">${giftModeText}</p>`;
                                html += '<ul style="margin: 0; padding-left: 20px;">';
                                level.gifts.forEach(g => {
                                    html +=
                                        `<li style="color: #856404; margin-bottom: 4px;">${g.name} - SL: ${g.quantity}</li>`;
                                });
                                html += '</ul></div>';
                            }

                            html += `</div></div>`;
                        });
                    }
                }

                $('#detailContent').html(html);
            }

            // ==================== HELPER FUNCTIONS ====================
            function formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('vi-VN') + ' ' + date.toLocaleTimeString('vi-VN');
            }

            function formatMoney(amount) {
                return new Intl.NumberFormat('vi-VN', {
                    style: 'currency',
                    currency: 'VND'
                }).format(amount);
            }
        });
    </script>
@endsection
