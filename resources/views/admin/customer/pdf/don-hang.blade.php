<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Báo cáo đơn hàng</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            padding: 20px 25px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #3498db;
        }

        .header h2 {
            font-size: 16px;
            color: #3498db;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 10px;
            color: #666;
            margin: 3px 0;
        }

        .info-box {
            background: #f8f9fa;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .info-box p {
            margin: 3px 0;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table th {
            background-color: #e9ecef;
            color: #495057;
            font-weight: 600;
            padding: 7px 5px;
            border: 1px solid #dee2e6;
            font-size: 9px;
            white-space: nowrap;
        }

        table td {
            padding: 7px 5px;
            border: 1px solid #dee2e6;
            font-size: 9px;
            vertical-align: top;
        }

        table tbody tr:nth-child(even) {
            background-color: #fafbfc;
        }

        .total-row {
            font-weight: bold;
            background-color: #e3f2fd !important;
            border-top: 2px solid #2196f3 !important;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-warning {
            background-color: #6c757d;
            color: white;
        }

        .product-list {
            line-height: 1.6;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>BÁO CÁO BÁN HÀNG CỦA KHÁCH HÀNG</h2>
        <p>Khách hàng: <strong>{{ $customer->name ?? 'N/A' }}</strong></p>
        <p>Ngày xuất: {{ $exportDate }} | Người xuất: {{ $exportBy }}</p>
    </div>

    <div class="info-box">
        @if (!empty($startDate) || !empty($endDate))
            <p><strong>Thời gian thống kê:</strong>
                @if (!empty($startDate) && !empty($endDate))
                    {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} -
                    {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                @elseif (!empty($startDate))
                    Từ {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
                @elseif (!empty($endDate))
                    Đến {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                @endif
            </p>
        @else
            <p><strong>Thời gian thống kê:</strong> Toàn bộ</p>
        @endif
        @if (!empty($warehouseName))
            <p><strong>Chi nhánh:</strong> {{ $warehouseName }}</p>
        @endif
        @if (!empty($paymentStatus))
            <p><strong>Trạng thái thanh toán:</strong>
                @if ($paymentStatus === 'paid')
                    Đã thanh toán
                @elseif ($paymentStatus === 'unpaid')
                    Còn nợ
                @endif
            </p>
        @endif
        <p><strong>Tổng đơn hàng:</strong> {{ $totals['totalOrders'] }}</p>
        <p><strong>Tổng tiền:</strong> {{ number_format($totals['totalAmount'], 0, ',', '.') }} VNĐ</p>
        <p><strong>Đã thanh toán:</strong> {{ number_format($totals['totalPaid'], 0, ',', '.') }} VNĐ</p>
        <p><strong>Còn nợ:</strong> {{ number_format($totals['totalDebt'], 0, ',', '.') }} VNĐ</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 90px;">Ngày</th>
                <th style="width: 80px;">Mã đơn</th>
                <th style="width: 120px;">Kho</th>
                <th style="width: 60px;">ĐVGH</th>
                <th style="width: 100px;">Người bán</th>
                <th>Sản phẩm (SL)</th>
                <th style="width: 85px;" class="text-right">Tổng cộng</th>
                <th style="width: 85px;" class="text-right">Đã Thanh Toán</th>
                <th style="width: 85px;" class="text-right">Dư nợ</th>
                <th style="width: 90px;" class="text-center">Thanh Toán</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalGrand = 0;
                $totalPaid = 0;
                $totalDebt = 0;
            @endphp

            @forelse($orders as $order)
                @php
                    $totalGrand += $order['grand_total'];
                    $totalPaid += $order['paid'];
                    $totalDebt += $order['debt'];
                @endphp
                <tr>
                    @php
                        $statusText = [
                            'new_order' => 'Mới đặt hàng',
                            'pending' => 'Đang xử lý',
                            'delivering' => 'Đang vận chuyển',
                            'completed' => 'Hoàn thành',
                            'delivery_failed' => 'Giao hàng thất bại',
                        ];
                    @endphp
                    <td>{{ \Carbon\Carbon::parse($order['order_date'])->format('d/m/Y H:i') }}</td>
                    <td>{{ $order['reference_no'] }}</td>
                    <td>{{ $order['warehouse_name'] }}</td>
                    <td><strong>{{ $statusText[$order['sale_status'] ?? ''] ?? '-' }}</strong></td>
                    <td>{{ $order['created_by'] }}</td>
                    <td>
                        <div class="product-list">
                            @foreach ($order['items'] as $item)
                                {{ $item['product_name'] }}
                                @if (!empty($item['product_unit_code']))
                                    ({{ (int) $item['quantity'] }} *
                                    {{ number_format($item['unit_price'], 0, ',', '.') }})
                                @else
                                    ({{ (int) $item['quantity'] }})
                                @endif
                                <br>
                            @endforeach
                        </div>
                    </td>
                    <td class="text-right">{{ number_format($order['grand_total'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($order['paid'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($order['debt'], 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if ($order['payment_status'] === 'paid')
                            <span class="badge badge-success">Đã Thanh Toán</span>
                        @elseif ($order['payment_status'] === 'chuathanhtoan')
                            <span class="badge badge-warning">Chưa Thanh Toán</span>
                        @else
                            <span class="badge badge-secondary">Từng phần</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Không có dữ liệu</td>
                </tr>
            @endforelse

            @if (count($orders) > 0)
                <tr class="total-row">
                    <td colspan="6" class="text-right"><strong>TỔNG</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalGrand, 0, ',', '.') }}</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalPaid, 0, ',', '.') }}</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalDebt, 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <div style="float: left;">Trang 1/1</div>
        <div style="float: right;">© Hệ thống quản lý</div>
    </div>
</body>

</html>
