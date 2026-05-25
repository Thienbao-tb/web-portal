@extends('layouts.main')

@section('title', 'Đơn hàng của tôi')
@push('css')
    <style>
        .badge-order-temp {
            background-color: #F5F3FF;
            color: #8B5CF6;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-order-new {
            background-color: #EFF6FF;
            color: #3B82F6;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-order-pending {
            background-color: #fff2d6;
            color: #ffab00;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-order-delivering {
            background-color: #F3E8FF;
            color: #8B5CF6;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-order-completed {
            background-color: #e8fadf;
            color: #71dd37;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-order-failed {
            background-color: #ffe0db;
            color: #ff3e1d;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-order-secondary {
            background-color: #ebeef0;
            color: #8592a3;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-order-paid {
            background-color: #e8fadf;
            color: #71dd37;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        .badge-order-unpaid {
            background-color: #ffe0db;
            color: #ff3e1d;
            font-weight: bold;
            padding: 6px 8px;
            display: block;
        }

        /* Countdown timer styles */
        .edit-countdown {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
            display: inline-block;
            margin-top: 4px;
            background-color: #fff2d6;
            color: #ffab00;
        }

        .deadline-text {
            font-size: 0.7rem;
            color: #6c757d;
            margin-top: 2px;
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
    </style>
@endpush
@section('content')
    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-1 text-capitalize">Đơn hàng của tôi</h2>
                        <p class="text-muted mb-0">Quản lý và theo dõi tất cả đơn hàng</p>
                    </div>
                    <div>
                        <a style="background-color: var(--primary-color) !important; border-color: var(--primary-color) !important;"
                            href="{{ url('/customer/products') }}" class="btn btn-primary text-capitalize">
                            <i class="fas fa-plus me-2"></i>Tạo đơn hàng mới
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
                <form method="GET" action="{{ route('customer.orders.index') }}" id="filterForm">
                    <div class="row g-3">
                        <!-- Search -->
                        <div class="col-md-3">
                            <label class="form-label small text-capitalize">Tìm kiếm mã đơn</label>
                            <input type="text" name="search_code" class="form-control" placeholder="Nhập mã đơn hàng..."
                                value="{{ request('search_code') }}">
                        </div>

                        <!-- Status Filter -->
                        <div class="col-md-3">
                            <label class="form-label small text-capitalize">Trạng thái</label>
                            <select name="filter_status" class="form-select">
                                <option value="">Tất cả</option>
                                <option value="temp" {{ request('filter_status') == 'temp' ? 'selected' : '' }}>
                                    Đơn tạm</option>
                                <option value="new" {{ request('filter_status') == 'new' ? 'selected' : '' }}>
                                    Đơn mới</option>
                                <option value="processing" {{ request('filter_status') == 'processing' ? 'selected' : '' }}>
                                    Đang xử lý</option>
                                <option value="delivering" {{ request('filter_status') == 'delivering' ? 'selected' : '' }}>
                                    Đang giao</option>
                                <option value="completed" {{ request('filter_status') == 'completed' ? 'selected' : '' }}>
                                    Hoàn thành</option>
                                <option value="failed" {{ request('filter_status') == 'failed' ? 'selected' : '' }}>
                                    Thất bại
                                </option>
                            </select>
                        </div>

                        <!-- Warehouse Filter -->
                        {{-- <div class="col-md-2">
                            <label class="form-label small">Chi nhánh</label>
                            <select name="filter_warehouse" class="form-select">
                                <option value="">Tất cả</option>
                                @if (isset($warehouses))
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}"
                                            {{ request('filter_warehouse') == $warehouse->id ? 'selected' : '' }}>
                                            {{ $warehouse->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div> --}}

                        <!-- Date From -->
                        <div class="col-md-3">
                            <label class="form-label small text-capitalize">Từ ngày</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>

                        <!-- Date To -->
                        <div class="col-md-3">
                            <label class="form-label small text-capitalize">Đến ngày</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>

                        <!-- Actions -->
                        {{-- <div class="col-md-1 d-flex align-items-end gap-2">
                            <button style="background-color: var(--primary-color); border-color: var(--primary-color);"
                                type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                            <a href="{{ route('customer.orders.index') }}" class="btn btn-secondary" title="Xóa bộ lọc">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div> --}}
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="ordersTable">
                        <thead class="table-light">
                            <tr>
                                <th width="4%" class="text-center text-capitalize">#</th>
                                <th width="13%" class="text-center text-capitalize">Mã đơn hàng</th>
                                <th width="11%" class="text-center text-capitalize">Ngày đặt</th>
                                <th width="8%" class="text-center text-capitalize">Số mặt hàng</th>
                                <th width="13%" style="text-align: right;" class=" text-capitalize">Tổng tiền</th>
                                <th width="12%" class="text-center text-capitalize">Trạng thái</th>
                                <th width="12%" class="text-center text-capitalize">Thanh toán</th>
                                <th width="16%" class="text-center text-capitalize">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody">
                            @forelse($pagination as $index => $order)
                                <tr>
                                    <td class="text-center">{{ $pagination->firstItem() + $index }}</td>
                                    <td class="text-center">
                                        <strong class="text-primary text-center">{{ $order->reference_no }}</strong>

                                    </td>
                                    <td class="text-center">{{ date('d/m/Y H:i', strtotime($order->order_date)) }}</td>
                                    <td class="text-center">
                                        <span
                                            class="badge bg-secondary">{{ $order->total_items ?? $order->items->count() }}</span>
                                    </td>
                                    <td class="text-center">
                                        <strong
                                            class="text-success">{{ number_format($order->grand_total ?? 0, 0, ',', '.') }}đ</strong>
                                        @if ($order->order_type == 'erp' && isset($order->paid) && $order->paid > 0)
                                            <div class="small text-muted">
                                                Đã trả: {{ number_format($order->paid, 0, ',', '.') }}đ
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($order->order_type == 'customer')
                                            @if ($order->sync_status == 'pending')
                                                <span class="badge badge-order-temp">Đơn tạm</span>
                                            @elseif($order->sync_status == 'completed')
                                                <span class="badge badge-order-new">Đơn mới</span>
                                            @endif
                                        @else
                                            @if ($order->sale_status == 'pending')
                                                <span class="badge badge-order-pending">Đang xử lý</span>
                                            @elseif($order->sale_status == 'delivering')
                                                <span class="badge badge-order-delivering">Đang giao</span>
                                            @elseif($order->sale_status == 'completed')
                                                <span class="badge badge-order-completed">Hoàn thành</span>
                                            @elseif($order->sale_status == 'delivery_failed')
                                                <span class="badge badge-order-failed">Thất bại</span>
                                            @else
                                                <span class="badge badge-order-secondary">{{ $order->sale_status }}</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($order->order_type == 'erp')
                                            @if (isset($order->payment_status) && $order->payment_status == 'paid')
                                                <span class="badge badge-order-paid">Đã thanh toán</span>
                                            @else
                                                <span class="badge badge-order-unpaid">Chưa thanh toán</span>
                                            @endif
                                        @else
                                            <span class="badge badge-order-unpaid">Chưa thanh toán</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column gap-1 align-items-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('customer.orders.detail', ['id' => $order->id, 'source' => $order->order_type]) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                @if ($order->order_type == 'customer')
                                                    @if ($order->sync_status == 'pending')
                                                        @if (isset($order->can_edit) && $order->can_edit)
                                                            <a href="{{ route('customer.orders.edit', $order->id) }}"
                                                                class="btn btn-sm btn-outline-warning" title="Chỉnh sửa">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @else
                                                            <button class="btn btn-sm btn-outline-secondary" disabled
                                                                title="Hết thời gian chỉnh sửa">
                                                                <i class="fas fa-lock"></i>
                                                            </button>
                                                        @endif
                                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                            title="Xóa đơn hàng"
                                                            onclick="confirmDeleteOrder({{ $order->id }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @endif
                                                @endif
                                            </div>

                                            @if ($order->order_type == 'customer' && $order->sync_status == 'pending' && isset($order->scheduled_sync_at))
                                                <div class="text-center">
                                                    <div class="edit-countdown"
                                                        data-deadline="{{ date('Y-m-d H:i:s', strtotime($order->scheduled_sync_at)) }}"
                                                        data-order-id="{{ $order->id }}">
                                                        <i class="fas fa-clock me-1"></i>
                                                        <span class="countdown-text">Đang tính...</span>
                                                    </div>
                                                    {{-- <div class="deadline-text">
                                                        Hết hạn:
                                                        {{ date('d/m H:i', strtotime($order->scheduled_sync_at)) }}
                                                    </div> --}}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                        <p class="text-muted mb-2"><strong>Chưa có đơn hàng nào</strong></p>
                                        <p class="text-muted small mb-3">Hãy bắt đầu mua sắm và tạo đơn hàng đầu tiên!</p>
                                        <a href="{{ url('/customer/products') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus me-1"></i>Tạo đơn hàng mới
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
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
                    @if (isset($pagination) && $pagination->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                            <div class="text-muted small">
                                Hiển thị {{ $pagination->firstItem() }} - {{ $pagination->lastItem() }}
                                trong tổng số {{ $pagination->total() }} đơn hàng
                            </div>
                            <nav>
                                <ul class="pagination mb-0">
                                    {{-- Previous Page Link --}}
                                    @if ($pagination->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $pagination->previousPageUrl() }}"><i
                                                    class="fas fa-chevron-left"></i></a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @php
                                        $current = $pagination->currentPage();
                                        $last = $pagination->lastPage();
                                        $start = max(1, $current - 1);
                                        $end = min($last, $current + 1);
                                    @endphp

                                    @if ($start > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $pagination->url(1) }}">1</a>
                                        </li>
                                        @if ($start > 2)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                    @endif

                                    @for ($i = $start; $i <= $end; $i++)
                                        @if ($i == $current)
                                            <li class="page-item active"><span
                                                    class="page-link">{{ $i }}</span></li>
                                        @else
                                            <li class="page-item"><a class="page-link"
                                                    href="{{ $pagination->url($i) }}">{{ $i }}</a></li>
                                        @endif
                                    @endfor

                                    @if ($end < $last)
                                        @if ($end < $last - 1)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $pagination->url($last) }}">{{ $last }}</a>
                                        </li>
                                    @endif

                                    {{-- Next Page Link --}}
                                    @if ($pagination->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $pagination->nextPageUrl() }}"><i
                                                    class="fas fa-chevron-right"></i></a>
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

@endsection

@push('js')
    <script>
        let searchDebounceTimer = null;
        let currentPage = 1;

        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing...');

            // Load initial data
            renderInitialData();

            // Auto submit with AJAX when filter changes
            document.querySelectorAll('#filterForm select, #filterForm input[type="date"]').forEach(element => {
                element.addEventListener('change', function() {
                    currentPage = 1;
                    loadOrders();
                });
            });

            // Debounce search functionality
            const searchInput = document.querySelector('input[name="search_code"]');

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    if (searchDebounceTimer) {
                        clearTimeout(searchDebounceTimer);
                    }

                    searchDebounceTimer = setTimeout(function() {
                        currentPage = 1;
                        loadOrders();
                    }, 500);
                });

                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        if (searchDebounceTimer) {
                            clearTimeout(searchDebounceTimer);
                        }
                        currentPage = 1;
                        loadOrders();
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
                        loadOrders();
                    }
                }
            });

            // Countdown timer for edit deadline
            function updateCountdowns() {
                const countdowns = document.querySelectorAll('.edit-countdown');

                countdowns.forEach((countdown, index) => {
                    const deadlineStr = countdown.dataset.deadline;

                    if (!deadlineStr) {
                        return;
                    }

                    const deadline = new Date(deadlineStr.replace(' ', 'T'));
                    const now = new Date();
                    const diff = deadline - now;

                    if (isNaN(deadline.getTime())) {
                        countdown.querySelector('.countdown-text').textContent = 'Lỗi thời gian';
                        return;
                    }

                    if (diff <= 0) {
                        countdown.querySelector('.countdown-text').textContent = 'Hết hạn';
                        return;
                    }

                    const hours = Math.floor(diff / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                    const displayText =
                        `Còn ${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')} phút để chỉnh sửa đơn`;

                    countdown.querySelector('.countdown-text').textContent = displayText;
                });
            }

            // Update countdowns every second
            setInterval(updateCountdowns, 1000);
        });

        function renderInitialData() {
            // Render server-side data on first load
            const tbody = document.getElementById('ordersTableBody');
            tbody.innerHTML = `@forelse($pagination as $index => $order)
                                <tr>
                                    <td>{{ $pagination->firstItem() + $index }}</td>
                                    <td class="text-center">
                                        <strong class="text-primary text-center">{{ $order->reference_no }}</strong>
                                    </td>
                                    <td class="text-center">{{ date('d/m/Y H:i', strtotime($order->order_date)) }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $order->total_items ?? $order->items->count() }}</span>
                                    </td>
                                    <td style="text-align: right;">
                                        <strong class="text-success">{{ number_format($order->grand_total ?? 0, 0, ',', '.') }}đ</strong>
                                        @if ($order->order_type == 'erp' && isset($order->paid) && $order->paid > 0)
                                            <div class="small text-muted">
                                                Đã trả: {{ number_format($order->paid, 0, ',', '.') }}đ
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($order->order_type == 'customer')
                                            @if ($order->sync_status == 'pending')
                                                <span class="badge badge-order-temp">Đơn tạm</span>
                                            @elseif ($order->sync_status == 'completed')
                                                <span class="badge badge-order-new">Đơn mới</span>
                                            @endif
                                        @else
                                            @if ($order->sale_status == 'pending')
                                                <span class="badge badge-order-pending">Đang xử lý</span>
                                            @elseif ($order->sale_status == 'delivering')
                                                <span class="badge badge-order-delivering">Đang giao</span>
                                            @elseif ($order->sale_status == 'completed')
                                                <span class="badge badge-order-completed">Hoàn thành</span>
                                            @elseif ($order->sale_status == 'delivery_failed')
                                                <span class="badge badge-order-failed">Thất bại</span>
                                            @else
                                                <span class="badge badge-order-secondary">{{ $order->sale_status }}</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if ($order->order_type == 'erp')
                                            @if (isset($order->payment_status) && $order->payment_status == 'paid')
                                                <span class="badge badge-order-paid">Đã thanh toán</span>
                                            @else
                                                <span class="badge badge-order-unpaid">Chưa thanh toán</span>
                                            @endif
                                        @else
                                            <span class="badge badge-order-unpaid">Chưa thanh toán</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column gap-1 align-items-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('customer.orders.detail', ['id' => $order->id, 'source' => $order->order_type]) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                @if ($order->order_type == 'customer')
                                                    @if ($order->sync_status == 'pending')
                                                        @if (isset($order->can_edit) && $order->can_edit)
                                                            <a href="{{ route('customer.orders.edit', $order->id) }}"
                                                                class="btn btn-sm btn-outline-warning" title="Chỉnh sửa">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @else
                                                            <button class="btn btn-sm btn-outline-secondary" disabled
                                                                title="Hết thời gian chỉnh sửa">
                                                                <i class="fas fa-lock"></i>
                                                            </button>
                                                        @endif
                                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                            title="Xóa đơn hàng" onclick="confirmDeleteOrder({{ $order->id }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @endif
                                                @endif
                                            </div>

                                            @if ($order->order_type == 'customer' && $order->sync_status == 'pending' && isset($order->scheduled_sync_at))
                                                <div class="text-center">
                                                    <div class="edit-countdown"
                                                        data-deadline="{{ date('Y-m-d H:i:s', strtotime($order->scheduled_sync_at)) }}"
                                                        data-order-id="{{ $order->id }}">
                                                        <i class="fas fa-clock me-1"></i>
                                                        <span class="countdown-text">Đang tính...</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                        <p class="text-muted mb-2"><strong>Chưa có đơn hàng nào</strong></p>
                                        <p class="text-muted small mb-3">Hãy bắt đầu mua sắm và tạo đơn hàng đầu tiên!</p>
                                        <a href="{{ url('/customer/products') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus me-1"></i>Tạo đơn hàng mới
                                        </a>
                                    </td>
                                </tr>
                            @endforelse`;
        }

        function loadOrders() {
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

            fetch(`{{ route('customer.orders.index') }}?${params.toString()}`, {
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
                        document.getElementById('ordersTableBody').innerHTML = data.html;

                        // Update pagination
                        updatePagination(data.pagination_data);

                        // Reinitialize countdowns
                        setTimeout(updateCountdowns, 100);
                    } else {
                        showError(data.message || 'Có lỗi xảy ra khi tải dữ liệu');
                    }
                })
                .catch(error => {
                    loadingOverlay.style.display = 'none';
                    console.error('Error loading orders:', error);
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
            html += `Hiển thị ${firstItem} - ${lastItem} trong tổng số ${data.total} đơn hàng`;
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

        function updateCountdowns() {
            const countdowns = document.querySelectorAll('.edit-countdown');

            countdowns.forEach((countdown) => {
                const deadlineStr = countdown.dataset.deadline;
                if (!deadlineStr) return;

                const deadline = new Date(deadlineStr.replace(' ', 'T'));
                const now = new Date();
                const diff = deadline - now;

                if (isNaN(deadline.getTime())) {
                    countdown.querySelector('.countdown-text').textContent = 'Lỗi thời gian';
                    return;
                }

                if (diff <= 0) {
                    countdown.querySelector('.countdown-text').textContent = 'Hết hạn';
                    return;
                }

                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                const displayText =
                    `Còn ${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')} phút để chỉnh sửa đơn`;
                countdown.querySelector('.countdown-text').textContent = displayText;
            });
        }

        function showError(message) {
            alert(message);
        }

        function confirmDeleteOrder(orderId) {
            if (confirm('Bạn có chắc chắn muốn xóa đơn hàng này không?')) {
                deleteOrder(orderId);
            }
        }

        function deleteOrder(orderId) {
            const loadingOverlay = document.getElementById('tableLoadingOverlay');
            loadingOverlay.style.display = 'flex';

            fetch(`{{ url('/api/web/orders') }}/${orderId}/cancel`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    loadingOverlay.style.display = 'none';

                    if (data.success) {
                        alert(data.message || 'Xóa đơn hàng thành công!');
                        loadOrders();
                    } else {
                        showError(data.message || 'Có lỗi xảy ra khi xóa đơn hàng');
                    }
                })
                .catch(error => {
                    loadingOverlay.style.display = 'none';
                    console.error('Error deleting order:', error);
                    showError('Có lỗi xảy ra khi xóa đơn hàng');
                });
        }
    </script>
@endpush
