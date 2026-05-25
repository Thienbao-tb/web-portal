@extends('admin.layouts.app')
@section('title', 'Danh sách khuyến mãi')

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

        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add:hover {
            color: white;
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .table-card table {
            margin-bottom: 0;
        }

        .table-card th {
            background-color: #f8f9fa;
            font-weight: 600;
            font-size: 14px;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            padding: 15px 12px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .table-card td {
            padding: 12px;
            vertical-align: middle;
            font-size: 13px;
            border-bottom: 1px solid #f0f0f0;
        }

        .table-card tbody tr:hover {
            background-color: #fffefe;
        }

        .badge-active {
            background-color: #e8fadf;
            color: #71dd37;
            padding: 4px 14px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-inactive {
            background-color: #ebeef0;
            color: #8592a3;
            padding: 4px 14px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 13px;
        }

        .action-btn:hover {
            transform: translateY(-1px);
        }

        .btn-edit {
            background-color: #fff2d6;
            color: #ffab00;
        }

        .btn-edit:hover {
            background-color: #ffab00;
            color: white;
        }

        .btn-delete {
            background-color: #ffe0e0;
            color: #ff4d4f;
        }

        .btn-delete:hover {
            background-color: #ff4d4f;
            color: white;
        }

        .search-input {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 13px;
            width: 280px;
        }

        .search-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .filter-status {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 13px;
            min-width: 160px;
            cursor: pointer;
        }

        .filter-status:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .title-cell {
            max-width: 350px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-weight: 500;
            color: #333;
        }

        .date-cell {
            min-width: 120px;
            font-size: 12px;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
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
            appearance: none;
        }

        .pagination {
            display: flex;
            gap: 5px;
            list-style: none;
            padding: 0;
            margin: 0;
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

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="fas fa-tags me-2"></i>Danh Sách Khuyến Mãi</h2>
                    <p class="text-muted mb-0 mt-1">Quản lý các chương trình khuyến mãi</p>
                </div>
                <a href="{{ route('admin.promotion-text.create') }}" class="btn-add">
                    <i class="fas fa-plus"></i> Thêm khuyến mãi
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter -->
        <div class="d-flex gap-3 mb-3">
            <input type="text" class="search-input" id="searchInput" placeholder="Tìm kiếm theo tiêu đề...">
            <select class="filter-status" id="filterStatus">
                <option value="">Tất cả trạng thái</option>
                <option value="1">Hoạt động</option>
                <option value="0">Không hoạt động</option>
            </select>
        </div>

        <!-- Table -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">#</th>
                            <th class="text-center" style="width: 80px;">Thumbnail</th>
                            <th>Tiêu đề</th>
                            <th class="text-center">Ngày bắt đầu</th>
                            <th class="text-center">Ngày kết thúc</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">Ngày tạo</th>
                            <th class="text-center" style="width: 120px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="promotionsTableBody">
                        @forelse($promotions as $index => $promo)
                            <tr>
                                <td class="text-center">{{ ($page - 1) * $perPage + $index + 1 }}</td>
                                <td class="text-center">
                                    @if ($promo->thumbnail)
                                        <img src="{{ asset($promo->thumbnail) }}" alt="Thumbnail"
                                            style="width:50px; height:50px; object-fit:cover; border-radius:6px;">
                                    @else
                                        <span class="text-muted"><i class="fas fa-image"></i></span>
                                    @endif
                                </td>
                                <td class="title-cell" title="{{ $promo->title }}">{{ $promo->title }}</td>
                                <td class="text-center date-cell">
                                    {{ $promo->start_date ? \Carbon\Carbon::parse($promo->start_date)->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td class="text-center date-cell">
                                    {{ $promo->end_date ? \Carbon\Carbon::parse($promo->end_date)->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td class="text-center">
                                    <span class="{{ $promo->status ? 'badge-active' : 'badge-inactive' }}">
                                        {{ $promo->status ? 'Hoạt động' : 'Không hoạt động' }}
                                    </span>
                                </td>
                                <td class="text-center date-cell">
                                    {{ \Carbon\Carbon::parse($promo->created_at)->format('d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.promotion-text.edit', $promo->id) }}"
                                        class="action-btn btn-edit" title="Sửa">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <button class="action-btn btn-delete" title="Xóa"
                                        onclick="confirmDelete({{ $promo->id }}, '{{ addslashes($promo->title) }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox d-block"></i>
                                        <p>Chưa có khuyến mãi nào</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    <div class="per-page-selector">
                        <label>Hiển thị:</label>
                        <select id="perPageSelect" onchange="changePerPage(this.value)">
                            <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                    <div id="paginationInfo"></div>
                </div>
                <ul class="pagination" id="pagination"></ul>
            </div>
        </div>
    </div>

    <!-- Delete Form (hidden) -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
    </form>
@endsection

@section('scripts')
    <script>
        let currentPage = {{ $page }};
        let totalPages = {{ $totalPages }};
        let totalRecords = {{ $total }};
        let perPage = {{ $perPage }};

        // ==================== INIT ====================
        document.addEventListener('DOMContentLoaded', function() {
            updatePaginationInfo();
            renderPagination();

            document.getElementById('searchInput').addEventListener('input', debounce(() => fetchPromotions(1),
                500));
            document.getElementById('filterStatus').addEventListener('change', () => fetchPromotions(1));
        });

        // ==================== DEBOUNCE ====================
        function debounce(func, delay) {
            let timeoutId;
            return function(...args) {
                clearTimeout(timeoutId);
                timeoutId = setTimeout(() => func.apply(this, args), delay);
            };
        }

        // ==================== FETCH ====================
        function fetchPromotions(page = 1) {
            currentPage = page;
            const search = document.getElementById('searchInput').value;
            const status = document.getElementById('filterStatus').value;

            const params = new URLSearchParams();
            params.append('page', page);
            params.append('per_page', perPage);
            if (search) params.append('search', search);
            if (status !== '') params.append('status', status);

            const tbody = document.getElementById('promotionsTableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                    </td>
                </tr>`;

            fetch(`{{ route('admin.promotion-text.index') }}?${params.toString()}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        totalRecords = data.total;
                        totalPages = data.totalPages;
                        currentPage = data.currentPage;
                        perPage = data.perPage;
                        renderTable(data.promotions);
                        updatePaginationInfo();
                        renderPagination();
                    }
                })
                .catch(err => {
                    console.error(err);
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="8" class="text-center py-5 text-danger">
                                <i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>
                                Không thể tải dữ liệu
                            </td>
                        </tr>`;
                });
        }

        // ==================== RENDER TABLE ====================
        function renderTable(promotions) {
            const tbody = document.getElementById('promotionsTableBody');

            if (promotions.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fas fa-inbox d-block"></i>
                                <p>Không tìm thấy khuyến mãi nào</p>
                            </div>
                        </td>
                    </tr>`;
                return;
            }

            tbody.innerHTML = promotions.map((promo, index) => {
                const startDate = promo.start_date ? formatDate(promo.start_date) : '—';
                const endDate = promo.end_date ? formatDate(promo.end_date) : '—';
                const createdAt = promo.created_at ? formatDateShort(promo.created_at) : '—';
                const statusBadge = promo.status ?
                    '<span class="badge-active">Hoạt động</span>' :
                    '<span class="badge-inactive">Không hoạt động</span>';
                const rowNum = (currentPage - 1) * perPage + index + 1;
                const escapedTitle = escapeHtml(promo.title);

                return `
                    <tr>
                        <td class="text-center">${rowNum}</td>
                        <td class="text-center">
                            ${promo.thumbnail
                                ? `<img src="/${promo.thumbnail}" alt="Thumbnail" style="width:50px; height:50px; object-fit:cover; border-radius:6px;">`
                                : '<span class="text-muted"><i class="fas fa-image"></i></span>'
                            }
                        </td>
                        <td class="title-cell" title="${escapedTitle}">${escapedTitle}</td>
                        <td class="text-center date-cell">${startDate}</td>
                        <td class="text-center date-cell">${endDate}</td>
                        <td class="text-center">${statusBadge}</td>
                        <td class="text-center date-cell">${createdAt}</td>
                        <td class="text-center">
                            <a href="/admin/promotion-text/${promo.id}/edit" class="action-btn btn-edit" title="Sửa">
                                <i class="fas fa-pen"></i>
                            </a>
                            <button class="action-btn btn-delete" title="Xóa"
                                onclick="confirmDelete(${promo.id}, '${escapedTitle}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
            }).join('');
        }

        // ==================== HELPERS ====================
        function formatDate(dateStr) {
            const d = new Date(dateStr);
            return d.toLocaleDateString('vi-VN') + ' ' + d.toLocaleTimeString('vi-VN', {
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function formatDateShort(dateStr) {
            return new Date(dateStr).toLocaleDateString('vi-VN');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // ==================== PER PAGE ====================
        function changePerPage(value) {
            perPage = parseInt(value);
            fetchPromotions(1);
        }

        // ==================== PAGINATION ====================
        function renderPagination() {
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';
            if (totalPages <= 1) return;

            addPaginationBtn(pagination, 'Trước', currentPage === 1, () => fetchPromotions(currentPage - 1));

            const startPage = Math.max(1, currentPage - 2);
            const endPage = Math.min(totalPages, currentPage + 2);

            if (startPage > 1) {
                addPageBtn(pagination, 1);
                if (startPage > 2) addEllipsis(pagination);
            }
            for (let i = startPage; i <= endPage; i++) addPageBtn(pagination, i);
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) addEllipsis(pagination);
                addPageBtn(pagination, totalPages);
            }

            addPaginationBtn(pagination, 'Sau', currentPage === totalPages, () => fetchPromotions(currentPage + 1));
        }

        function addPaginationBtn(container, text, disabled, onClick) {
            const li = document.createElement('li');
            const btn = document.createElement('button');
            btn.textContent = text;
            btn.disabled = disabled;
            if (onClick) btn.addEventListener('click', onClick);
            li.appendChild(btn);
            container.appendChild(li);
        }

        function addPageBtn(container, pageNum) {
            const li = document.createElement('li');
            const btn = document.createElement('button');
            btn.textContent = pageNum;
            if (pageNum === currentPage) btn.classList.add('active');
            btn.addEventListener('click', () => fetchPromotions(pageNum));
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
            const start = (currentPage - 1) * perPage + 1;
            const end = Math.min(start + perPage - 1, totalRecords);
            info.textContent = `Hiển thị ${start} đến ${end} của ${totalRecords} bản ghi`;
        }

        // ==================== DELETE ====================
        function confirmDelete(id, title) {
            if (confirm(`Bạn có chắc chắn muốn xóa khuyến mãi "${title}"?`)) {
                const form = document.getElementById('deleteForm');
                form.action = `/admin/promotion-text/${id}/delete`;
                form.submit();
            }
        }
    </script>
@endsection
