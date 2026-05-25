@extends('layouts.main')

@section('title', $promotion->title)

@push('css')
    <style>
        .promo-detail-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .promo-detail-header {
            padding: 24px;
            border-bottom: 1px solid #f0f0f0;
        }

        .promo-detail-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 12px;
        }

        .promo-detail-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 14px;
            color: #6c757d;
        }

        .promo-detail-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .promo-detail-meta i {
            color: var(--primary-color);
        }

        .promo-detail-thumbnail {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
        }

        .promo-detail-body {
            padding: 24px;
        }

        .promo-detail-body img {
            max-width: 100%;
            height: auto;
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

        .btn-back {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-back:hover {
            text-decoration: underline;
            color: var(--primary-color);
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid p-4">
        <!-- Back Link -->
        <div class="mb-3">
            <a href="{{ route('customer.promotion-text.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách
            </a>
        </div>

        <div class="promo-detail-card">
            <div class="promo-detail-header">
                <h1 class="promo-detail-title">{{ $promotion->title }}</h1>
                <div class="promo-detail-meta">
                    @if ($promotion->start_date || $promotion->end_date)
                        <span>
                            <i class="fas fa-calendar-alt"></i>
                            @if ($promotion->start_date)
                                {{ \Carbon\Carbon::parse($promotion->start_date)->format('d/m/Y') }}
                            @endif
                            @if ($promotion->start_date && $promotion->end_date)
                                —
                            @endif
                            @if ($promotion->end_date)
                                {{ \Carbon\Carbon::parse($promotion->end_date)->format('d/m/Y') }}
                            @endif
                        </span>
                    @endif
                    <span>
                        <i class="fas fa-circle"
                            style="font-size: 8px; color: {{ $promotion->status ? '#71dd37' : '#8592a3' }};"></i>
                        {{ $promotion->status ? 'Hoạt động' : 'Không hoạt động' }}
                    </span>
                    @if ($promotion->created_at)
                        <span>
                            <i class="fas fa-clock"></i>
                            {{ \Carbon\Carbon::parse($promotion->created_at)->format('d/m/Y H:i') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="promo-detail-body">
                {!! $promotion->content_html !!}
            </div>
        </div>
    </div>
@endsection
