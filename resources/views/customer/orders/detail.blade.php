<!-- resources\views\orders\detail.blade.php -->

@extends('layouts.main')

@section('title', 'Chi tiết đơn hàng')

@push('css')
    <style>
        .promotion-badge {
            background-color: #FFF3CD;
            color: #856404;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            margin-top: 4px;
        }

        .gift-badge {
            background-color: #D1ECF1;
            color: #0C5460;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            margin-left: 8px;
        }

        .product-promotion {
            background-color: #FFF9E6;
            padding: 8px 12px;
            border-radius: 6px;
            margin-top: 8px;
            border-left: 3px solid #FFB800;
        }

        .order-promotion-section {
            background-color: #F0F8FF;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border: 2px dashed #4A90E2;
        }

        .gift-section {
            background-color: #E8F5E9;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border: 2px dashed #4CAF50;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid p-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/customer/orders') }}">Danh sách đơn hàng</a></li>
                <li class="breadcrumb-item active">Chi tiết đơn hàng</li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Chi Tiết Đơn Hàng: {{ $order->reference_no }}</h2>
                <p class="text-muted mb-0">
                    <i class="fas fa-calendar-alt me-1"></i>
                    Đặt ngày: {{ date('d/m/Y', strtotime($order->date)) }} lúc {{ date('H:i', strtotime($order->date)) }}
                </p>
            </div>
            <div>
                <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i> Quay Lại
                </a>
                <button class="btn btn-outline-secondary me-2" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> In Đơn Hàng
                </button>
            </div>
        </div>

        <!-- Top Row: Order Info & Customer Info -->
        <div class="row g-4 mb-4">
            <!-- Order Info -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div style="padding-bottom: 0 !important" class="card-header bg-white border-0 py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-info-circle me-2"></i>
                            Thông Tin Đơn Hàng
                        </h6>
                    </div>
                    <div style="padding:0 20px !important">
                        <div class="info-item">
                            <div class="info-label">Mã đơn hàng</div>
                            <div class="info-value fw-bold text-primary"> {{ $order->reference_no }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Trạng thái</div>
                            <div class="info-value">
                                @if ($source === 'customer')
                                    @if ($order->sync_status === 'pending')
                                        <span class="badge bg-warning">
                                            <i class="fas fa-clock me-1"></i>Đơn tạm
                                        </span>
                                    @elseif ($order->sync_status === 'completed')
                                        <span class="badge bg-info">
                                            <i class="fas fa-file-alt me-1"></i>Đơn mới
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-info-circle me-1"></i>{{ $order->sync_status }}
                                        </span>
                                    @endif
                                @else
                                    @if ($order->sale_status === 'pending')
                                        <span class="badge bg-warning">
                                            <i class="fas fa-hourglass-half me-1"></i>Đang xử lý
                                        </span>
                                    @elseif ($order->sale_status === 'delivering')
                                        <span class="badge bg-primary">
                                            <i class="fas fa-shipping-fast me-1"></i>Đang giao
                                        </span>
                                    @elseif ($order->sale_status === 'completed')
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Hoàn thành
                                        </span>
                                    @elseif ($order->sale_status === 'delivery_failed')
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>Thất bại
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-info-circle me-1"></i>{{ $order->sale_status }}
                                        </span>
                                    @endif
                                @endif
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Ngày đặt</div>
                            <div class="info-value">{{ date('d/m/Y', strtotime($order->date)) }} lúc
                                {{ date('H:i', strtotime($order->date)) }}</div>
                        </div>
                        @if ($source === 'erp')
                            <div class="info-item">
                                <div class="info-label">Nhân viên bán hàng</div>
                                <div class="info-value">{{ $order->sales_name ?? 'N/A' }}</div>
                            </div>
                        @endif
                        <div class="info-item border-0 mb-0">
                            <div class="info-label">Phương thức thanh toán</div>
                            <div class="info-value">
                                @if ($source === 'erp')
                                    @if ($order->payment_status === 'paid')
                                        <span class="badge bg-success text-white">
                                            <i class="fas fa-check-circle me-1"></i>Đã thanh toán
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-credit-card me-1"></i>Công nợ
                                        </span>
                                    @endif
                                @else
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-credit-card me-1"></i>Chưa thanh toán
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div style="padding-bottom: 0 !important" class="card-header bg-white border-0 py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-user me-2"></i>
                            Thông Tin Khách Hàng
                        </h6>
                    </div>
                    <div style="padding:0 20px !important">
                        <div class="info-item">
                            <div class="info-label">Tên khách hàng</div>
                            <div class="info-value fw-semibold">{{ $customerInfo->name ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Công ty</div>
                            <div class="info-value">{{ $customerInfo->company ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Số điện thoại</div>
                            <div class="info-value">{{ $customerInfo->phone ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $customerInfo->email ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item border-0 mb-0">
                            <div class="info-label">Địa chỉ</div>
                            <div class="info-value">{{ $customerInfo->full_address ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Row: Product List -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-box me-2 text-primary"></i>
                    Danh Sách Sản Phẩm
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0" width="5%">STT</th>
                                <th class="border-0" width="35%">Tên Sản Phẩm</th>
                                <th class="border-0 text-center" width="10%">Số Lượng</th>
                                <th class="border-0 text-center" width="12%">Đơn Giá</th>
                                <th class="border-0 text-center" width="8%">Thuế</th>
                                <th class="border-0 text-center" width="10%">Chiết Khấu</th>
                                <th class="border-0 text-end" width="15%">Thành Tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orderItems as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <div class="fw-semibold text-dark">
                                                {{ $item->product_name ?? 'N/A' }}
                                            </div>
                                            <small class="text-muted">
                                                Mã: {{ $item->product_code ?? 'N/A' }}
                                                @if (isset($item->product_unit_code))
                                                    | {{ $item->product_unit_code }}
                                                @endif
                                            </small>

                                            {{-- Hiển thị khuyến mãi theo sản phẩm --}}
                                            @if ($source === 'erp' && isset($item->item_promotions) && $item->item_promotions->isNotEmpty())
                                                @foreach ($item->item_promotions as $promotion)
                                                    <div class="product-promotion mt-2">
                                                        <div class="d-flex align-items-start">
                                                            <i class="fas fa-gift text-warning me-2 mt-1"></i>
                                                            <div class="flex-grow-1">
                                                                <div class="fw-semibold text-warning"
                                                                    style="font-size: 0.85rem;">
                                                                    {{ $promotion->promotion_name }}
                                                                    ({{ $promotion->promotion_code }})
                                                                </div>
                                                                <div class="text-muted" style="font-size: 0.75rem;">
                                                                    {{ $promotion->summary_text }}
                                                                </div>

                                                                {{-- Hiển thị quà tặng của khuyến mãi này --}}
                                                                @if (isset($promotion->gifts) && $promotion->gifts->isNotEmpty())
                                                                    <div class="mt-1">
                                                                        @foreach ($promotion->gifts as $gift)
                                                                            <span class="gift-badge">
                                                                                🎁 {{ $gift->product_name ?? 'Quà tặng' }}
                                                                                ({{ number_format($gift->quantity ?? 0, 0, ',', '.') }})
                                                                            </span>
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

                                            {{-- Hiển thị khuyến mãi theo lô date --}}
                                            @if ($source === 'erp' && isset($item->batch_date_promotions) && $item->batch_date_promotions->isNotEmpty())
                                                @foreach ($item->batch_date_promotions as $promotion)
                                                    <div class="product-promotion mt-2"
                                                        style="background-color: #FFF0E6; border-left-color: #FF8C00;">
                                                        <div class="d-flex align-items-start">
                                                            <i class="fas fa-calendar-alt text-warning me-2 mt-1"></i>
                                                            <div class="flex-grow-1">
                                                                <div class="fw-semibold text-warning"
                                                                    style="font-size: 0.85rem;">
                                                                    {{ $promotion->promotion_name }}
                                                                    ({{ $promotion->promotion_code }})
                                                                </div>
                                                                <div class="text-muted" style="font-size: 0.75rem;">
                                                                    {{ $promotion->summary_text }}
                                                                </div>

                                                                {{-- Hiển thị quà tặng của khuyến mãi lô date --}}
                                                                @if (isset($promotion->gifts) && $promotion->gifts->isNotEmpty())
                                                                    <div class="mt-1">
                                                                        @foreach ($promotion->gifts as $gift)
                                                                            <span class="gift-badge">
                                                                                🎁 {{ $gift->product_name ?? 'Quà tặng' }}
                                                                                ({{ number_format($gift->quantity ?? 0, 0, ',', '.') }})
                                                                            </span>
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center fw-semibold">{{ number_format($item->quantity, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">{{ number_format($item->unit_price, 0, ',', '.') }}đ</td>
                                    <td class="text-center">
                                        @if (isset($item->item_tax) && $item->item_tax > 0)
                                            {{ number_format($item->item_tax, 0, ',', '.') }}đ
                                        @else
                                            0
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if (isset($item->item_discount) && $item->item_discount > 0)
                                            <span
                                                class="text-danger">-{{ number_format($item->item_discount, 0, ',', '.') }}đ</span>
                                        @else
                                            0
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold text-primary">
                                        {{ number_format($item->subtotal ?? $item->quantity * $item->unit_price, 0, ',', '.') }}đ
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">Không có sản phẩm nào</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Khuyến mãi theo hóa đơn --}}
                @if ($source === 'erp' && isset($orderPromotions) && $orderPromotions->isNotEmpty())
                    <div class="px-4 mb-3">
                        <div class="order-promotion-section">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-percentage me-2"></i>
                                Khuyến mãi theo hóa đơn
                            </h6>
                            @foreach ($orderPromotions as $promotion)
                                <div class="mb-3 pb-3 border-bottom">
                                    <div class="row align-items-center">
                                        <div class="col-md-4">
                                            <div class="fw-semibold text-primary">{{ $promotion->promotion_code }}</div>
                                            <div class="text-dark">{{ $promotion->promotion_name }}</div>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <span class="badge bg-warning text-dark">
                                                Giảm {{ number_format($promotion->discount_percent, 2) }}%
                                            </span>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <div class="fw-bold text-success">
                                                -{{ number_format($promotion->discount_total, 0, ',', '.') }}đ
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Quà tặng của khuyến mãi hóa đơn --}}
                                    @if (isset($promotion->gifts) && $promotion->gifts->isNotEmpty())
                                        <div class="mt-2">
                                            <small class="text-muted">Quà tặng:</small>
                                            @foreach ($promotion->gifts as $gift)
                                                <span class="gift-badge">
                                                    🎁 {{ $gift->product_name ?? 'Quà tặng' }}
                                                    ({{ number_format($gift->quantity ?? 0, 0, ',', '.') }})
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Quà tặng nhận được --}}
                @if ($source === 'erp' && isset($groupedGiftItems) && $groupedGiftItems->isNotEmpty())
                    <div class="px-4 mb-3">
                        <div class="gift-section">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-gift me-2"></i>
                                Quà tặng nhận được
                            </h6>
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th width="5%">STT</th>
                                        <th width="15%">Mã SP</th>
                                        <th width="60%">Tên sản phẩm</th>
                                        <th width="20%" class="text-center">Số lượng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($groupedGiftItems as $index => $gift)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <span class="badge bg-success">{{ $gift->product_code }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-gift text-success me-2"></i>
                                                    <span class="fw-semibold">{{ $gift->product_name }}</span>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-info">{{ number_format($gift->quantity, 0, ',', '.') }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
            <div class="card-footer bg-light border-0">
                <div class="row">
                    <div class="col-md-8">
                        @if ($source === 'erp' && isset($order->note))
                            <div class="mb-2">
                                <strong>Ghi chú:</strong>
                                <p class="text-muted mb-0">
                                    {{ strip_tags(html_entity_decode($order->note, ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-4">


                        <div class="d-flex justify-content-between  pt-2 mt-2">
                            <span class="fw-bold">Tổng cộng:</span>
                            <h5 class="mb-0 fw-bold text-primary">{{ number_format($order->grand_total, 0, ',', '.') }}đ
                            </h5>
                        </div>
                        @if ($source === 'erp' && isset($order->paid) && $order->paid > 0)
                            <div class="d-flex justify-content-between mt-2">
                                <span class="text-muted">Đã thanh toán:</span>
                                <span
                                    class="text-success fw-semibold">{{ number_format($order->paid, 0, ',', '.') }}đ</span>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="text-muted">Còn lại:</span>
                                <span
                                    class="text-danger fw-semibold">{{ number_format($order->grand_total - $order->paid, 0, ',', '.') }}đ</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Info Item Styles */
        .info-item {
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-size: 0.875rem;
            color: #6c757d;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 0.9375rem;
            color: #212529;
        }

        /* Print styles */
        @media print {

            .btn,
            .breadcrumb {
                display: none !important;
            }
        }
    </style>
@endsection
