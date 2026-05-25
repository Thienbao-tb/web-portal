<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Báo Cáo Các Khoản Thanh Toán</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            padding: 20px 25px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 16px;
        }

        .info {
            margin-bottom: 15px;
        }

        .info p {
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            background-color: #e3f2fd;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            font-size: 10px;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>BÁO CÁO CÁC KHOẢN THANH TOÁN</h2>
        <p>Khách hàng: {{ $customer->name ?? 'N/A' }}</p>
    </div>

    <div class="info">
        <p><strong>Mã khách hàng:</strong> {{ $customer->customer_code ?? 'N/A' }}</p>
        <p><strong>Điện thoại:</strong> {{ $customer->phone ?? 'N/A' }}</p>
        <p><strong>Địa chỉ:</strong> {{ $customer->address ?? 'N/A' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">STT</th>
                <th style="width: 15%;">Ngày</th>
                <th style="width: 12%;">HĐ Thanh Toán</th>
                <th style="width: 12%;">HĐ Bán</th>
                <th style="width: 15%;">Nhân Viên</th>
                <th style="width: 13%;">Thanh Toán Bằng</th>
                <th style="width: 13%;" class="text-right">Số Tiền</th>
                <th style="width: 15%;">Loại</th>
            </tr>
        </thead>
        <tbody>
            @php $totalAmount = 0; @endphp
            @forelse($payments as $index => $payment)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($payment->date)->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $payment->reference_no }}</td>
                    <td>{{ $payment->sale_reference }}</td>
                    <td>{{ $payment->created_by }}</td>
                    <td>{{ $payment->paid_by }}</td>
                    <td class="text-right">{{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td>{{ $payment->type ?? 'Thu Bán Hàng' }}</td>
                </tr>
                @php $totalAmount += $payment->amount; @endphp
            @empty
                <tr>
                    <td colspan="8" class="text-center">Không có dữ liệu</td>
                </tr>
            @endforelse

            @if (count($payments) > 0)
                <tr class="total-row">
                    <td colspan="6" class="text-right"><strong>Tổng Cộng</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalAmount, 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <p>Ngày xuất: {{ $exportDate }}</p>
        <p>Người xuất: {{ $exportBy }}</p>
    </div>
</body>

</html>
