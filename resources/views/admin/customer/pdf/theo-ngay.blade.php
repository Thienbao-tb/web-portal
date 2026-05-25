<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Báo cáo theo ngày</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            line-height: 1.5;
            padding: 20px 25px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #3498db;
        }

        .header h2 {
            font-size: 20px;
            color: #3498db;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 12px;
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
            font-size: 12px;
        }

        .info-box strong {
            color: #333;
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
            padding: 8px 6px;
            border: 1px solid #dee2e6;
            font-size: 12px;
            white-space: nowrap;
        }

        table td {
            padding: 8px 6px;
            border: 1px solid #dee2e6;
            font-size: 12px;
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

        .product-list {
            line-height: 1.6;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 11px;
            color: #666;
        }

        .footer .left {
            float: left;
        }

        .footer .right {
            float: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>BÁO CÁO MUA HÀNG - THANH TOÁN THEO NGÀY</h2>
        <p>Khách hàng: <strong>{{ $customer->name ?? 'N/A' }}</strong></p>
        <p>Ngày xuất: {{ $exportDate }} | Người xuất: {{ $exportBy }}</p>
    </div>

    <div class="info-box">
        <p><strong>Thời gian thống kê:</strong>
            @if (!empty($startDate) || !empty($endDate))
                @if (!empty($startDate) && !empty($endDate))
                    Từ ngày <strong>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</strong> đến ngày
                    <strong>{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong>
                @elseif(!empty($startDate))
                    Từ ngày <strong>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</strong>
                @else
                    Đến ngày <strong>{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong>
                @endif
            @else
                Tất cả
            @endif
        </p>
        <p><strong>Trạng thái thanh toán:</strong>
            @if (!empty($paymentStatus))
                @if ($paymentStatus === 'paid')
                    <span style="color: green;">Đã thanh toán</span>
                @else
                    <span style="color: red;">Còn nợ</span>
                @endif
            @else
                Tất cả
            @endif
        </p>
        <p><strong>Chi nhánh:</strong>
            @if (!empty($warehouseName))
                {{ $warehouseName }}
            @else
                Tất cả
            @endif
        </p>
        <p><strong>Tổng tiền mua:</strong> {{ number_format($totals['totalAmount'], 0, ',', '.') }} VNĐ</p>
        <p><strong>Tổng thanh toán:</strong> {{ number_format($totals['totalPaid'], 0, ',', '.') }} VNĐ</p>
        <p><strong>Tổng nợ:</strong> {{ number_format($totals['totalDebt'], 0, ',', '.') }} VNĐ</p>
        <p><strong>Tổng đơn hàng:</strong> {{ $totals['totalOrders'] }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 80px;">Ngày</th>
                <th style="width: 150px;">Kho</th>
                <th>Sản phẩm</th>
                <th style="width: 100px;" class="text-right">Mua hàng</th>
                <th style="width: 100px;" class="text-right">Thanh toán</th>
                <th style="width: 100px;" class="text-right">Còn nợ</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $group)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($group['ngay'])->format('d/m/Y') }}</td>
                    <td>{{ $group['warehouse_name'] }}</td>
                    <td>
                        <div class="product-list">
                            @foreach ($group['items'] as $item)
                                {{ $item['product_name'] }}
                                @if (!empty($item['product_unit_code']))
                                    ({{ $item['product_unit_code'] }})
                                @endif
                                {{ (int) $item['quantity'] }}*{{ number_format($item['unit_price'], 0, ',', '.') }}<br>
                            @endforeach
                        </div>
                    </td>
                    <td class="text-right">{{ number_format($group['tien_mua'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($group['da_thanh_toan'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($group['chua_thanh_toan'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Không có dữ liệu</td>
                </tr>
            @endforelse

            @if (count($orders) > 0)
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>TỔNG</strong></td>
                    <td class="text-right"><strong>{{ number_format($totals['totalAmount'], 0, ',', '.') }}</strong>
                    </td>
                    <td class="text-right"><strong>{{ number_format($totals['totalPaid'], 0, ',', '.') }}</strong></td>
                    <td class="text-right"><strong>{{ number_format($totals['totalDebt'], 0, ',', '.') }}</strong></td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <div class="left">Trang 1/1</div>
        <div class="right"></div>
    </div>
</body>

</html>
