<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Hóa đơn công nợ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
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
            padding: 8px 6px;
            border: 1px solid #dee2e6;
            font-size: 10px;
        }

        table td {
            padding: 8px 6px;
            border: 1px solid #dee2e6;
            font-size: 10px;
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
        <h2>HÓA ĐƠN CÔNG NỢ</h2>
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
        <p><strong>Tổng tiền mua:</strong> {{ number_format($totals['totalAmount'], 0, ',', '.') }} VNĐ</p>
        <p><strong>Tổng thanh toán:</strong> {{ number_format($totals['totalPaid'], 0, ',', '.') }} VNĐ</p>
        <p><strong>Tổng nợ:</strong> {{ number_format($totals['totalDebt'], 0, ',', '.') }} VNĐ</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 80px;">Ngày</th>
                <th style="width: 150px;">Kho</th>
                <th>Tên sản phẩm</th>
                <th style="width: 70px;" class="text-center">ĐVT</th>
                <th style="width: 70px;" class="text-center">Số lượng</th>
                <th style="width: 100px;" class="text-right">Giá bán</th>
                <th style="width: 100px;" class="text-right">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalQty = 0;
                $grandTotal = 0;
            @endphp

            @forelse($invoices as $invoice)
                @foreach ($invoice['items'] as $item)
                    @php
                        $lineTotal = (int) $item['quantity'] * (float) $item['unit_price'];
                        $totalQty += $item['quantity'];
                        $grandTotal += $lineTotal;
                    @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($invoice['order_date'])->format('d/m/Y') }}</td>
                        <td>{{ $invoice['warehouse_name'] ?? 'N/A' }}</td>
                        <td>{{ $item['product_name'] }}</td>
                        <td class="text-center">{{ $item['product_unit_code'] ?? '-' }}</td>
                        <td class="text-center">{{ (int) $item['quantity'] }}</td>
                        <td class="text-right">{{ number_format($item['unit_price'], 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($lineTotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="7" class="text-center">Không có dữ liệu</td>
                </tr>
            @endforelse

            @if (count($invoices) > 0)
                <tr class="total-row">
                    <td colspan="4" class="text-right"><strong>TỔNG CỘNG</strong></td>
                    <td class="text-center"><strong>{{ $totalQty }}</strong></td>
                    <td></td>
                    <td class="text-right"><strong>{{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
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
