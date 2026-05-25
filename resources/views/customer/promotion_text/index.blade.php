@extends('layouts.main')

@section('title', 'Khuyến mãi')

@push('css')
    <style>
        .filter-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            padding: 20px;
            margin-bottom: 24px;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .table-card .table {
            margin-bottom: 0;
        }

        .table-card .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            font-size: 13px;
            color: #566a7f;
            text-transform: uppercase;
            padding: 12px 16px;
            white-space: nowrap;
        }

        .table-card .table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        .table-card .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .promo-thumb-sm {
            width: 60px;
            height: 40px;
            object-fit: cover;
            border-radius: 6px;
        }

        .promo-thumb-placeholder {
            width: 60px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }

        .promo-title-link {
            color: #333;
            text-decoration: none;
            font-weight: 600;
        }

        .promo-title-link:hover {
            color: var(--primary-color);
        }

        .badge-active {
            background-color: #e8fadf;
            color: #71dd37;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
        }

        .badge-inactive {
            background-color: #ebeef0;
            color: #8592a3;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
        }

        .btn-view-detail {
            font-size: 13px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .btn-view-detail:hover {
            text-decoration: underline;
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
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 48px;
            color: #dee2e6;
            margin-bottom: 16px;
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
                        <h2 class="fw-bold mb-1">Chương trình khuyến mãi</h2>
                        <p class="text-muted mb-0">Các chương trình khuyến mãi hiện có</p>
                    </div>
                </div>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filters -->
        <div class="filter-card">
            <form method="GET" action="{{ route('customer.promotion-text.index') }}" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Tìm kiếm</label>
                        <input type="text" name="search" class="form-control" placeholder="Tìm theo tiêu đề..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="">Tất cả</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Hoạt động</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Không hoạt động
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"
                                style="background-color: var(--primary-color); border-color: var(--primary-color);">
                                <i class="fas fa-search me-1"></i> Tìm kiếm
                            </button>
                            <a href="{{ route('customer.promotion-text.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-redo me-1"></i> Đặt lại
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Promotions Table -->
        @if (count($promotions) > 0)
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th style="width: 80px;">Ảnh</th>
                                <th>Tiêu đề</th>
                                <th style="width: 130px;">Ngày bắt đầu</th>
                                <th style="width: 130px;">Ngày kết thúc</th>
                                <th style="width: 130px;">Trạng thái</th>
                                <th style="width: 100px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($promotions as $index => $promo)
                                <tr>
                                    <td>{{ ($pagination['page'] - 1) * $pagination['per_page'] + $index + 1 }}</td>
                                    <td>
                                        @if ($promo->thumbnail)
                                            <img src="{{ asset($promo->thumbnail) }}" alt="{{ $promo->title }}"
                                                class="promo-thumb-sm">
                                        @else
                                            <div class="promo-thumb-placeholder">
                                                <i class="fas fa-tags"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('customer.promotion-text.show', $promo->id) }}"
                                            class="promo-title-link">
                                            {{ $promo->title }}
                                        </a>
                                    </td>
                                    <td>
                                        {{ $promo->start_date ? \Carbon\Carbon::parse($promo->start_date)->format('d/m/Y') : '—' }}
                                    </td>
                                    <td>
                                        {{ $promo->end_date ? \Carbon\Carbon::parse($promo->end_date)->format('d/m/Y') : '—' }}
                                    </td>
                                    <td>
                                        <span class="{{ $promo->status ? 'badge-active' : 'badge-inactive' }}">
                                            {{ $promo->status ? 'Hoạt động' : 'Không hoạt động' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('customer.promotion-text.show', $promo->id) }}"
                                            class="btn-view-detail">
                                            Xem <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if ($pagination['total_pages'] > 1)
                <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                    <div class="text-muted small">
                        Hiển thị {{ ($pagination['page'] - 1) * $pagination['per_page'] + 1 }} -
                        {{ min($pagination['page'] * $pagination['per_page'], $pagination['total']) }}
                        trong tổng số {{ $pagination['total'] }} khuyến mãi
                    </div>
                    <nav>
                        <ul class="pagination mb-0">
                            @if ($pagination['page'] > 1)
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?{{ http_build_query(array_merge(request()->query(), ['page' => $pagination['page'] - 1])) }}">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                                </li>
                            @endif

                            @php
                                $startPage = max(1, $pagination['page'] - 2);
                                $endPage = min($pagination['total_pages'], $pagination['page'] + 2);
                            @endphp

                            @if ($startPage > 1)
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?{{ http_build_query(array_merge(request()->query(), ['page' => 1])) }}">1</a>
                                </li>
                                @if ($startPage > 2)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                            @endif

                            @for ($i = $startPage; $i <= $endPage; $i++)
                                <li class="page-item {{ $i == $pagination['page'] ? 'active' : '' }}">
                                    @if ($i == $pagination['page'])
                                        <span class="page-link">{{ $i }}</span>
                                    @else
                                        <a class="page-link"
                                            href="?{{ http_build_query(array_merge(request()->query(), ['page' => $i])) }}">{{ $i }}</a>
                                    @endif
                                </li>
                            @endfor

                            @if ($endPage < $pagination['total_pages'])
                                @if ($endPage < $pagination['total_pages'] - 1)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?{{ http_build_query(array_merge(request()->query(), ['page' => $pagination['total_pages']])) }}">{{ $pagination['total_pages'] }}</a>
                                </li>
                            @endif

                            @if ($pagination['page'] < $pagination['total_pages'])
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?{{ http_build_query(array_merge(request()->query(), ['page' => $pagination['page'] + 1])) }}">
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
        @else
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="empty-state">
                        <i class="fas fa-tags d-block"></i>
                        <h5 class="fw-bold text-dark">Không tìm thấy khuyến mãi</h5>
                        <p class="text-muted">Hiện tại chưa có chương trình khuyến mãi nào.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
