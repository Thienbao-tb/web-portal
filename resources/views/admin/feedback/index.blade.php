@extends('admin.layouts.app')
@section('title', 'Quản lý góp ý khách hàng')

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

        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .feedback-table {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .feedback-table table {
            margin-bottom: 0;
        }

        .feedback-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            font-size: 14px;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            padding: 15px 10px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .feedback-table td {
            padding: 12px 10px;
            vertical-align: middle;
            font-size: 13px;
        }

        .feedback-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s;
        }

        .feedback-table tbody tr:hover {
            background-color: #fffefe;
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

        .badge-status {
            padding: 2px 16px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            border: none;
        }

        .badge-status.new {
            background-color: #e7e7ff;
            color: #696cff;
        }

        .badge-status.in_progress {
            background-color: #fff2d6;
            color: #ffab00;
        }

        .badge-status.resolved {
            background-color: #e8fadf;
            color: #71dd37;
        }

        .badge-status.closed {
            background-color: #ebeef0;
            color: #8592a3;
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
            transition: all 0.3s;
        }

        .btn-actions:hover {
            background-color: #e0a800;
            transform: translateY(-1px);
        }

        .feedback-subject {
            color: #007bff;
            font-weight: 500;
            cursor: pointer;
            display: block;
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .feedback-subject:hover {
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

        .date-cell {
            min-width: 130px;
            font-size: 12px;
        }

        .customer-cell {
            min-width: 150px;
        }

        .content-preview {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: #6c757d;
            font-size: 12px;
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

        .stats-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stats-card h3 {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            color: #333;
        }

        .stats-card p {
            margin: 5px 0 0 0;
            font-size: 13px;
            color: #6c757d;
        }

        .device-info {
            font-size: 11px;
            color: #6c757d;
            font-style: italic;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="fas fa-comments me-2"></i>Danh Sách Góp Ý Khách Hàng</h2 </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4" id="statsCards">
                <div class="col-md-3">
                    <div class="stats-card">
                        <h3 class="text-warning" id="stat-new">{{ $stats['new'] ?? 0 }}</h3>
                        <p>Góp ý mới</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <h3 class="text-primary" id="stat-in_progress">{{ $stats['in_progress'] ?? 0 }}</h3>
                        <p>Đang xử lý</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <h3 class="text-success" id="stat-resolved">{{ $stats['resolved'] ?? 0 }}</h3>
                        <p>Đã giải quyết</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <h3 class="text-secondary" id="stat-closed">{{ $stats['closed'] ?? 0 }}</h3>
                        <p>Đã đóng</p>
                    </div>
                </div>
            </div>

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

            <!-- Feedback Table -->
            <div class="feedback-table">
                <form method="GET" id="filterForm" onsubmit="return false;">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center">Ngày Gửi</th>
                                    <th class="text-center">Khách Hàng</th>
                                    <th class="text-center">Chủ Đề</th>
                                    <th class="text-center">Nội Dung</th>
                                    <th class="text-center">Trạng Thái</th>
                                    <th class="text-center">Thiết Bị</th>
                                    <th class="text-center">Hành Động</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th class="text-center">
                                        <input type="text" class="search-input" id="search_customer"
                                            name="search_customer" placeholder="Tìm KH...">
                                    </th>
                                    <th class="text-center">
                                        <select class="search-input" id="search_subject" name="search_subject">
                                            <option value="">Tất cả chủ đề</option>
                                            <option value="Chất lượng sản phẩm">Chất lượng sản phẩm</option>
                                            <option value="Dịch vụ khách hàng">Dịch vụ khách hàng</option>
                                            <option value="Giao hàng">Giao hàng</option>
                                            <option value="Giá cả">Giá cả</option>
                                            <option value="Website/Ứng dụng">Website/Ứng dụng</option>
                                            <option value="Khác">Khác</option>
                                        </select>
                                    </th>
                                    <th class="text-center">
                                        <input type="text" class="search-input" id="search_content" name="search_content"
                                            placeholder="Tìm nội dung...">
                                    </th>
                                    <th class="text-center">
                                        <select class="search-input" id="filter_status" name="filter_status">
                                            <option value="">Tất cả</option>
                                            <option value="new">Mới</option>
                                            <option value="in_progress">Đang xử lý</option>
                                            <option value="resolved">Đã giải quyết</option>
                                            <option value="closed">Đã đóng</option>
                                        </select>
                                    </th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="feedbacksTableBody">
                                @forelse($feedbacks as $feedback)
                                    @php
                                        $statusClass = $feedback->status;
                                        $statusText = match ($feedback->status) {
                                            'new' => 'Mới',
                                            'in_progress' => 'Đang xử lý',
                                            'resolved' => 'Đã giải quyết',
                                            'closed' => 'Đã đóng',
                                            default => 'Không xác định',
                                        };

                                        $createdAt = \Carbon\Carbon::parse($feedback->created_at);
                                    @endphp
                                    <tr>
                                        <td class="date-cell text-center">
                                            <div>{{ $createdAt->format('d/m/Y') }}</div>
                                            <small class="text-muted">{{ $createdAt->format('h:i A') }}</small>
                                        </td>
                                        <td class="customer-cell text-left">
                                            <div><strong>{{ $feedback->name }}</strong></div>
                                            <small class="text-muted">{{ $feedback->customer_code }}</small>
                                        </td>
                                        <td>
                                            <span class="feedback-subject" onclick="viewFeedback({{ $feedback->id }})">
                                                {{ $feedback->subject }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="content-preview" title="{{ $feedback->content }}">
                                                {{ Str::limit($feedback->content, 50) }}
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-status {{ $statusClass }}">
                                                {{ $statusText }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="device-info" title="{{ $feedback->device_info_full }}">
                                                {{ $feedback->device_info_display }}
                                            </div>
                                            <div class="device-info">v{{ $feedback->app_version }}</div>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn-actions" onclick="viewFeedback({{ $feedback->id }})">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <p>Không có góp ý nào</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>

                <!-- Pagination -->
                <div id="paginationWrapper" class="pagination-wrapper">
                    <div class="pagination-info">
                        <div class="per-page-selector">
                            <label>Hiển thị:</label>
                            <select onchange="changePerPage(this.value)">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="all">Tất cả</option>
                            </select>
                        </div>
                        <div id="paginationInfo">Hiển thị 1 đến 10 của 10 bản ghi</div>
                    </div>
                    <ul class="pagination" id="pagination">
                        <li><button disabled>Trước</button></li>
                        <li><button class="active">1</button></li>
                        <li><button disabled>Sau</button></li>
                    </ul>
                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script>
            // ==================== STATE ====================
            let currentPage = 1;
            let totalPages = 1;
            let totalRecords = 10;
            let perPage = 10;

            // ==================== CHANGE PER PAGE ====================
            function changePerPage(value) {
                if (value === 'all') {
                    perPage = 9999;
                } else {
                    perPage = parseInt(value);
                }
                fetchFeedbacks(1);
            }

            // ==================== DEBOUNCE ====================
            function debounce(func, delay) {
                let timeoutId;
                return function(...args) {
                    clearTimeout(timeoutId);
                    timeoutId = setTimeout(() => func.apply(this, args), delay);
                };
            }

            // ==================== FETCH FEEDBACKS ====================
            function fetchFeedbacks(page = 1) {
                currentPage = page;

                // Get filter values
                const searchCustomer = document.getElementById('search_customer').value;
                const searchSubject = document.getElementById('search_subject').value;
                const searchContent = document.getElementById('search_content').value;
                const filterStatus = document.getElementById('filter_status').value;

                // Build query parameters
                const params = new URLSearchParams();
                if (searchCustomer) params.append('search_customer', searchCustomer);
                if (searchSubject) params.append('search_subject', searchSubject);
                if (searchContent) params.append('search_content', searchContent);
                if (filterStatus) params.append('filter_status', filterStatus);
                params.append('page', page);

                // Show loading state
                const tbody = document.getElementById('feedbacksTableBody');
                tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                        <p class="mt-2 text-muted">Đang tải dữ liệu...</p>
                    </td>
                </tr>
            `;

                // Make AJAX request
                fetch(`{{ route('admin.feedback.index') }}?${params.toString()}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updateTable(data.feedbacks);
                            updateStats(data.stats);
                            totalRecords = data.total;
                            updatePaginationInfo();
                        } else {
                            showError('Có lỗi xảy ra khi tải dữ liệu');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showError('Không thể kết nối đến server');
                    });
            }

            // ==================== UPDATE TABLE ====================
            function updateTable(feedbacks) {
                const tbody = document.getElementById('feedbacksTableBody');

                if (feedbacks.length === 0) {
                    tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>Không tìm thấy góp ý nào</p>
                            </div>
                        </td>
                    </tr>
                `;
                    return;
                }

                tbody.innerHTML = feedbacks.map(feedback => {
                    const statusClass = feedback.status;
                    const statusText = {
                        'new': 'Mới',
                        'in_progress': 'Đang xử lý',
                        'resolved': 'Đã giải quyết',
                        'closed': 'Đã đóng'
                    } [feedback.status] || 'Không xác định';

                    const date = new Date(feedback.created_at);
                    const dateStr = date.toLocaleDateString('vi-VN');
                    const timeStr = date.toLocaleTimeString('vi-VN', {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: true
                    });

                    const contentPreview = feedback.content.length > 50 ? feedback.content.substring(0, 50) + '...' :
                        feedback.content;

                    // Format device_info summary and tooltip
                    let deviceSummary = 'N/A';
                    let deviceTooltip = '';
                    if (feedback.device_info_display) {
                        deviceSummary = feedback.device_info_display;
                        deviceTooltip = feedback.device_info_full || '';
                    }

                    return `
                    <tr>
                        <td class="date-cell text-center">
                            <div>${dateStr}</div>
                            <small class="text-muted">${timeStr}</small>
                        </td>
                        <td class="customer-cell text-left">
                            <div><strong>${feedback.name}</strong></div>
                            <small class="text-muted">${feedback.customer_code || 'N/A'}</small>
                        </td>
                        <td>
                            <span class="feedback-subject" onclick="viewFeedback(${feedback.id})">
                                ${feedback.subject}
                            </span>
                        </td>
                        <td>
                            <div class="content-preview" title="${feedback.content}">
                                ${contentPreview}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge-status ${statusClass}">
                                ${statusText}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="device-info" title="${deviceTooltip}">${deviceSummary}</div>
                            <div class="device-info">v${feedback.app_version}</div>
                        </td>
                        <td class="text-center">
                            <button class="btn-actions" onclick="viewFeedback(${feedback.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                `;
                }).join('');
            }

            // ==================== UPDATE STATS ====================
            function updateStats(stats) {
                document.getElementById('stat-new').textContent = stats.new;
                document.getElementById('stat-in_progress').textContent = stats.in_progress;
                document.getElementById('stat-resolved').textContent = stats.resolved;
                document.getElementById('stat-closed').textContent = stats.closed;
            }

            // ==================== SHOW ERROR ====================
            function showError(message) {
                const tbody = document.getElementById('feedbacksTableBody');
                tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="text-danger">
                            <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                            <p>${message}</p>
                        </div>
                    </td>
                </tr>
            `;
            }

            // ==================== PAGINATION ====================
            function renderPagination() {
                const pagination = document.getElementById('pagination');
                pagination.innerHTML = '';

                if (totalPages <= 1) return;

                // Previous button
                addPaginationButton(pagination, 'Trước', currentPage === 1, () => {
                    if (currentPage > 1) fetchFeedbacks(currentPage - 1);
                });

                // Page numbers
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
                    if (currentPage < totalPages) fetchFeedbacks(currentPage + 1);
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
                btn.addEventListener('click', () => fetchFeedbacks(pageNum));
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
            const debouncedFetchFeedbacks = debounce(() => fetchFeedbacks(1), 500);

            document.addEventListener('DOMContentLoaded', function() {
                // Search inputs with debounce (only for text inputs)
                const searchInputs = ['search_customer', 'search_content'];

                searchInputs.forEach(inputId => {
                    const input = document.getElementById(inputId);
                    if (input) {
                        input.addEventListener('input', debouncedFetchFeedbacks);
                    }
                });

                // Select filters (immediate change)
                const selectFilters = ['search_subject', 'filter_status'];
                selectFilters.forEach(selectId => {
                    const select = document.getElementById(selectId);
                    if (select) {
                        select.addEventListener('change', () => fetchFeedbacks(1));
                    }
                });

                // Load initial data
                fetchFeedbacks(1);
            });

            // ==================== TABLE ACTIONS ====================
            // Select all checkboxes
            document.getElementById('selectAll')?.addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('.feedback-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            // View feedback detail
            function viewFeedback(id) {
                window.location.href = `{{ route('admin.feedback.index') }}/${id}`;
            }

            // Update status
            function updateStatus(id, currentStatus) {
                const statuses = ['new', 'in_progress', 'resolved', 'closed'];
                const statusLabels = {
                    'new': 'Mới',
                    'in_progress': 'Đang xử lý',
                    'resolved': 'Đã giải quyết',
                    'closed': 'Đã đóng'
                };

                const currentIndex = statuses.indexOf(currentStatus);
                const nextStatus = statuses[(currentIndex + 1) % statuses.length];

                if (confirm(
                        `Bạn có chắc chắn muốn thay đổi trạng thái từ "${statusLabels[currentStatus]}" sang "${statusLabels[nextStatus]}"?`
                    )) {
                    const formData = new FormData();
                    formData.append('status', nextStatus);
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch(`{{ route('admin.feedback.index') }}/${id}/update-status`, {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Refresh the table
                                fetchFeedbacks(currentPage);
                            } else {
                                alert('Có lỗi xảy ra: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Không thể kết nối đến server');
                        });
                }
            }
        </script>
    @endsection
