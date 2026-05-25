@extends('admin.layouts.app')
@section('title', 'Chi tiết đơn hàng')

@section('styles')
    <style>
        .order-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 20px;
            margin-bottom: 20px;
        }

        .detail-title {}

        .info-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .info-box h5 {
            color: #495057;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding-bottom: 8px;
            border-bottom: 1px solid #dee2e6;
        }

        .info-box p {
            margin-bottom: 6px;
            color: #2c3e50;
            font-size: 13px;
            line-height: 1.6;
        }

        .info-box strong {
            color: #495057;
            display: inline-block;
            min-width: 110px;
            font-weight: 600;
        }

        .order-info {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .order-info-item {
            margin-bottom: 8px;
            font-size: 14px;
            color: #212529;
        }

        .order-info-item strong {
            display: inline-block;
            min-width: 140px;
            font-weight: 600;
            color: #495057;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .status-processing {
            background: #cfe2ff;
            color: #084298;
            border: 1px solid #b6d4fe;
        }

        .status-delivering {
            background: #cff4fc;
            color: #055160;
            border: 1px solid #9eeaf9;
        }

        .status-completed {
            background: #d1e7dd;
            color: #0a3622;
            border: 1px solid #a3cfbb;
        }

        .status-failed {
            background: #f8d7da;
            color: #58151c;
            border: 1px solid #f1aeb5;
        }

        .status-paid {
            background: #d1e7dd;
            color: #0a3622;
            border: 1px solid #a3cfbb;
        }

        .status-unpaid {
            background: #f8d7da;
            color: #58151c;
            border: 1px solid #f1aeb5;
        }

        .status-partial {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .table-container {
            margin: 15px 0;
            overflow-x: auto;
        }

        .table-container h5 {
            font-size: 15px;
            font-weight: 700;
            color: #333;
            margin-bottom: 12px;
            padding-bottom: 8px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: 13px;
        }

        .items-table thead {
            background: #e9ecef;
        }

        .items-table th {
            padding: 12px 8px;
            text-align: center;
            font-weight: 700;
            font-size: 13px;
            color: #000;
            white-space: nowrap;
            border: 1px solid #dee2e6;
        }

        .items-table td {
            padding: 10px 8px;
            border: 1px solid #dee2e6;
            vertical-align: middle;
        }

        .items-table tbody tr:hover {
            background: #f0f4ff;
        }

        .text-right {
            text-align: right !important;
        }

        /* Màu sắc cho giá tiền */
        .price-positive {
            color: #27ae60;
            font-weight: 600;
        }

        .price-negative {
            color: #e74c3c;
            font-weight: 600;
        }

        .price-neutral {
            color: #2c3e50;
            font-weight: 600;
        }

        .discount-badge {
            background: #d4edda;
            color: #155724;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }

        .gift-badge {
            background: #d1ecf1;
            color: #0c5460;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }

        .promotion-item {
            background: #fff3cd;
            border-left: 3px solid #ffc107;
            padding: 8px;
            margin-top: 8px;
            border-radius: 4px;
            font-size: 11px;
        }

        .promotion-item strong {
            color: #856404;
        }

        .promotion-item small {
            color: #666;
        }

        .batch-date-promotion-item {
            background: #FFF0E6;
            border-left: 3px solid #FF8C00;
            padding: 8px;
            margin-top: 8px;
            border-radius: 4px;
            font-size: 11px;
        }

        .batch-date-promotion-item strong {
            color: #CC5500;
        }

        .batch-date-promotion-item small {
            color: #666;
        }

        .summary-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 15px;
            margin-top: 15px;
            border-radius: 4px;
        }

        .summary-box h5 {
            font-size: 15px;
            font-weight: 700;
            color: #333;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #dee2e6;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
            border-bottom: 1px solid #f0f0f0;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-row.highlight {
            background: #f8f9fc;
            padding: 10px;
            margin: 0 -15px;
            padding-left: 15px;
            padding-right: 15px;
        }

        .summary-row.total {
            padding-top: 12px;
            margin-top: 8px;
            font-size: 16px;
            font-weight: 600;
        }

        .debt-highlight {
            background: #fff3cd;
            padding: 12px;
            margin: 12px -15px -15px -15px;
            border-radius: 0 0 8px 8px;
            border-top: 2px dashed #ffc107;
        }

        .print-btn {
            position: absolute;
            top: 30px;
            right: 30px;
        }

        @media print {
            .print-btn {
                display: none;
            }

            body {
                background: white;
            }

            .order-container {
                box-shadow: none;
            }
        }

        @media (max-width: 768px) {
            .order-container {
                padding: 15px;
                margin: 15px;
            }

            .print-btn {
                position: static;
                margin-bottom: 20px;
            }
        }
    </style>
@endsection

@section('content')

    <div class="container-fluid">

        <div class="order-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="detail-title"><i class="fas fa-file-invoice me-2"></i>Chi Tiết Đơn Hàng</h3>
                </div>
                <div>
                    <a href="{{ route('admin.order.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Quay lại
                    </a>
                </div>
            </div>

            <!-- Thông tin đơn hàng -->
            <div class="order-info">
                <div class="row">
                    <div class="col-md-6">
                        <div class="order-info-item">
                            <strong><i class="fas fa-hashtag"></i> Mã Đơn Hàng:</strong> <span
                                style="font-size: 15px; font-weight: 600;">{{ $order->reference_no }}</span>
                        </div>

                        <div class="order-info-item">
                            <strong><i class="fas fa-calendar-alt"></i> Ngày Tạo:</strong>
                            <span>{{ \Carbon\Carbon::parse($order->date)->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="order-info-item">
                            <strong><i class="fas fa-info-circle"></i> Trạng Thái Đơn:</strong>
                            <span class="status-badge status-{{ $order->sale_status }}">
                                @if ($source === 'customer')
                                    @switch($order->sale_status)
                                        @case('pending')
                                            Đơn Tạm
                                        @break

                                        @case('processing')
                                            Đơn Mới
                                        @break

                                        @default
                                            {{ $order->sale_status }}
                                    @endswitch
                                @else
                                    @switch($order->sale_status)
                                        @case('new_order')
                                            Mới Đặt Hàng
                                        @break

                                        @case('pending')
                                            Đang Xử Lý
                                        @break

                                        @case('delivering')
                                            Đang Vận Chuyển
                                        @break

                                        @case('completed')
                                            Hoàn Thành
                                        @break

                                        @case('delivery_failed')
                                            Giao Hàng Thất Bại
                                        @break

                                        @default
                                            {{ $order->sale_status }}
                                    @endswitch
                                @endif
                            </span>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="order-info-item">
                            <strong><i class="fas fa-credit-card"></i> Tình Trạng Thanh Toán:</strong>
                            <span class="status-badge status-{{ $order->payment_status }}">
                                @switch($order->payment_status)
                                    @case('paid')
                                        Đã Thanh Toán
                                    @break

                                    @case('partial')
                                        Thanh Toán 1 Phần
                                    @break

                                    @default
                                        Chưa Thanh Toán
                                @endswitch
                            </span>
                        </div>
                        <div class="order-info-item">
                            <strong><i class="fas fa-money-bill-wave"></i> Tổng Tiền:</strong>
                            <span
                                style="font-size: 20px; font-weight: 700; color: #212529;">{{ number_format($order->grand_total, 0, ',', '.') }}
                                ₫</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thông tin các bên -->
            <div class="row" style="margin-top: 15px;">
                <!-- Thông tin công ty -->
                <div class="col-md-6">
                    <div class="info-box">
                        <h5><i class="fas fa-building"></i> Thông Tin Công Ty</h5>
                        @if ($companyInfo)
                            <p><strong>Tên Công Ty:</strong> {{ $companyInfo->company ?? $companyInfo->name }}</p>
                            <p><strong>Địa Chỉ:</strong> {{ $companyInfo->full_address ?? 'N/A' }}</p>
                            <p><strong>Số VAT:</strong> {{ $companyInfo->vat_no ?? 'N/A' }}</p>
                            <p><strong>Điện Thoại:</strong> {{ $companyInfo->phone ?? 'N/A' }}</p>
                            <p><strong>Email:</strong> {{ $companyInfo->email ?? 'N/A' }}</p>
                        @else
                            <p class="text-muted">Không có thông tin công ty</p>
                        @endif
                    </div>

                    <div class="info-box">
                        <h5><i class="fas fa-warehouse"></i> Thông Tin Chi Nhánh</h5>
                        @if ($warehouseInfo)
                            <p><strong>Chi Nhánh:</strong> {{ $warehouseInfo->name }}</p>
                            <p><strong>Điện Thoại:</strong> {{ $warehouseInfo->phone ?? 'N/A' }}</p>
                            <p><strong>Địa Chỉ:</strong> {{ $warehouseInfo->address ?? 'N/A' }}</p>
                        @else
                            <p class="text-muted">Không có thông tin chi nhánh</p>
                        @endif
                    </div>
                </div>

                <!-- Thông tin khách hàng -->
                <div class="col-md-6">
                    <div class="info-box">
                        <h5><i class="fas fa-user-tie"></i> Thông Tin Khách Hàng</h5>
                        @if ($customerInfo)
                            <p><strong>Công Ty:</strong> {{ $customerInfo->company ?? 'N/A' }}</p>
                            <p><strong>Địa Chỉ:</strong> {{ $customerInfo->full_address ?? 'N/A' }}</p>
                            <p><strong>Số VAT:</strong> {{ $customerInfo->vat_no ?? 'N/A' }}</p>
                            <p><strong>Điện Thoại:</strong> {{ $customerInfo->phone ?? 'N/A' }}</p>
                            <p><strong>Email:</strong> {{ $customerInfo->email ?? 'N/A' }}</p>
                        @else
                            <p class="text-muted">Không có thông tin khách hàng</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bảng items -->
            <div class="table-container">
                <h5>DANH SÁCH SẢN PHẨM</h5>
                <table class="items-table table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">STT</th>
                            <th class="text-center" style="width: 100px;">Mã SP</th>
                            <th class="text-center">Tên Sản Phẩm</th>
                            <th class="text-center">Số Lượng</th>
                            <th class="text-center">Đơn Giá</th>
                            <th class="text-center">Thuế</th>
                            <th class="text-center">Chiết Khấu</th>
                            <th class="text-center">Thành Tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orderItems as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $item->product_code ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <div style="font-weight: 600; color: #2c3e50;">{{ $item->product_name }}</div>
                                    @if ($source === 'erp' && isset($item->item_promotions) && $item->item_promotions->isNotEmpty())
                                        @foreach ($item->item_promotions as $promo)
                                            <div class="promotion-item">
                                                <strong>🎁
                                                    {{ $promo->promotion_name }} ({{ $promo->promotion_code }})</strong>
                                                @if ($promo->discount_text ?? false)
                                                    <br><small>{{ $promo->summary_text }}</small>
                                                @endif
                                                @if ($promo->gifts && $promo->gifts->isNotEmpty())
                                                    <br>
                                                    <small style="color: #27ae60;">
                                                        <i class="fas fa-gift"></i> Tặng:
                                                        @foreach ($promo->gifts as $gift)
                                                            {{ $gift->product_name }}
                                                            ({{ number_format($gift->quantity, 0) }})
                                                            {{ !$loop->last ? ', ' : '' }}
                                                        @endforeach
                                                    </small>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                    @if ($source === 'erp' && isset($item->batch_date_promotions) && $item->batch_date_promotions->isNotEmpty())
                                        @foreach ($item->batch_date_promotions as $promo)
                                            <div class="batch-date-promotion-item">
                                                <strong>📅 {{ $promo->promotion_name }}</strong>
                                                @if ($promo->discount_text ?? false)
                                                    <br><small>{{ $promo->summary_text }}</small>
                                                @endif
                                                @if ($promo->gifts && $promo->gifts->isNotEmpty())
                                                    <br>
                                                    <small style="color: #27ae60;">
                                                        <i class="fas fa-gift"></i> Tặng:
                                                        @foreach ($promo->gifts as $gift)
                                                            {{ $gift->product_name }}
                                                            ({{ number_format($gift->quantity, 0) }})
                                                            {{ !$loop->last ? ', ' : '' }}
                                                        @endforeach
                                                    </small>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{ number_format($item->quantity, 0) }}
                                    @if (!empty($item->product_unit_code))
                                        ({{ $item->product_unit_code }})
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="price-neutral">{{ number_format($item->unit_price, 0, ',', '.') }}
                                        ₫</span>
                                </td>
                                <td class="text-center">
                                    @if (($item->item_tax ?? 0) > 0)
                                        {{ $item->tax ?? '0' }}<br>
                                        <small class="text-muted">({{ number_format($item->item_tax, 0, ',', '.') }}
                                            ₫)</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php
                                        $itemTotalDiscount = $item->item_discount ?? 0;
                                    @endphp
                                    @if ($itemTotalDiscount > 0)
                                        <span class="price-positive">-{{ number_format($itemTotalDiscount, 0, ',', '.') }}
                                            ₫</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="price-neutral"
                                        style="font-size: 14px;">{{ number_format($item->subtotal ?? $item->quantity * $item->unit_price, 0, ',', '.') }}
                                        ₫</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">Không có sản phẩm nào</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Khuyến mãi theo hóa đơn -->
            @if ($source === 'erp' && $orderPromotions->isNotEmpty())
                <div class="table-container">
                    <h5>🎉 KHUYẾN MÃI THEO HÓA ĐƠN</h5>
                    <table class="items-table table">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">STT</th>
                                <th class="text-center">Mã KM</th>
                                <th class="text-center">Tên khuyến mãi</th>
                                <th class="text-center">Giá trị giảm</th>
                                <th class="text-center">Quà tặng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orderPromotions as $index => $promotion)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center"><span
                                            class="discount-badge">{{ $promotion->promotion_code }}</span></td>
                                    <td class="text-center" style="text-align: left;">
                                        <div style="font-weight: 600; color: #2c3e50;">{{ $promotion->promotion_name }}
                                        </div>
                                        @if ($promotion->summary_text ?? false)
                                            <small class="text-muted">{{ $promotion->summary_text }}</small>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <span class="price-positive"
                                            style="font-size: 14px;">-{{ number_format($promotion->discount_total ?? 0, 0, ',', '.') }}
                                            ₫</span>
                                    </td>
                                    <td class="text-center">
                                        @if (isset($promotion->gifts) && $promotion->gifts->isNotEmpty())
                                            @foreach ($promotion->gifts as $gift)
                                                <div class="gift-badge" style="margin-bottom: 4px;">
                                                    <i class="fas fa-gift"></i> {{ $gift->product_name }}
                                                    <small>({{ number_format($gift->quantity, 0) }})</small>
                                                </div>
                                            @endforeach
                                        @else
                                            <span class="text-muted">Không có</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- Quà tặng từ items -->
            @if ($source === 'erp' && isset($groupedGiftItems) && $groupedGiftItems->isNotEmpty())
                <div class="table-container">
                    <h5>🎁 QUÀ TẶNG NHẬN ĐƯỢC</h5>
                    <table class="items-table table">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">STT</th>
                                <th class="text-center">Mã SP</th>
                                <th class="text-center">Tên sản phẩm</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-center">Đơn vị</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($groupedGiftItems as $index => $gift)
                                <tr style="background: linear-gradient(to right, #d4edda 0%, #f8f9fa 100%);">
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center"><span
                                            class="gift-badge">{{ $gift->product_code ?? 'N/A' }}</span></td>
                                    <td class="text-center">
                                        <i class="fas fa-gift text-success"></i>
                                        <strong style="color: #155724;">{{ $gift->product_name }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <strong
                                            style="color: #155724;">{{ number_format($gift->quantity, 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-center">{{ $gift->product_unit_code ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <!-- Tổng kết -->
            <div class="summary-box">
                <h5>TỔNG KẾT</h5>
                @if ($source === 'erp')
                    <div class="summary-row total">
                        <span>Tổng cộng:</span>
                        <span style="color: #212529; font-size: 18px;">
                            {{ number_format($order->grand_total, 0, ',', '.') }}
                            ₫</span>
                    </div>
                    <div class="summary-row highlight">
                        <span> Đã thanh toán:</span>
                        <span class="price-positive"
                            style="color: #27ae60;">{{ number_format($order->paid ?? 0, 0, ',', '.') }} ₫</span>
                    </div>

                    <div class="summary-row">
                        <span></i> Còn nợ đơn này:</span>
                        <span
                            class="price-negative">{{ number_format(($order->grand_total ?? 0) - ($order->paid ?? 0), 0, ',', '.') }}
                            ₫</span>
                    </div>

                    <div class="debt-highlight">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 600; color: #856404;">
                                TỔNG CÔNG NỢ:</span>
                            <span class="price-negative"
                                style="font-size: 18px;">{{ number_format($totalDebt ?? 0, 0, ',', '.') }} ₫</span>
                        </div>
                    </div>
                @else
                    <div class="summary-row total">
                        <span>Tổng cộng:</span>
                        <span style="color: #212529; font-size: 18px;">
                            {{ number_format($order->grand_total, 0, ',', '.') }}
                            ₫</span>
                    </div>
                @endif


            </div>
        </div>
    </div>

@endsection

@section('scripts')

@endsection
