@forelse($orders ?? [] as $order)
    <tr class="order-row" style="cursor: pointer;" data-order-id="{{ $order['order_id'] }}">
        <td class="text-center">
            <div class="fw-semibold">
                {{ \Carbon\Carbon::parse($order['date'])->format('d/m/Y') }}</div>
            <div class="text-muted small">
                {{ \Carbon\Carbon::parse($order['date'])->format('H:i:s') }}</div>
        </td>
        <td class="text-center">
            <span class="text-primary fw-semibold">{{ $order['reference_no'] }}</span>
        </td>
        <td class="text-center">
            @if ($order['sale_status'] == 'completed')
                <span class="badge bg-success">
                    <i class="fas fa-check-circle me-1"></i>Hoàn thành
                </span>
            @elseif($order['sale_status'] == 'pending')
                <span class="badge bg-warning">
                    <i class="fas fa-clock me-1"></i>Đang xử lý
                </span>
            @elseif($order['sale_status'] == 'delivering')
                <span class="badge bg-info">
                    <i class="fas fa-truck me-1"></i>Đang vận chuyển
                </span>
            @elseif($order['sale_status'] == 'delivery_failed')
                <span class="badge bg-danger">
                    <i class="fas fa-times-circle me-1"></i>Thất bại
                </span>
            @else
                <span class="badge bg-secondary">{{ $order['sale_status'] }}</span>
            @endif
        </td>
        <td class="text-center">{{ $order['sales_name'] }}</td>
        <td>
            @foreach ($order['items'] as $index => $item)
                @if ($index < 2)
                    <div>{{ $item['product_name'] }}-{{ $item['product_unit_code'] }}
                        ({{ number_format($item['quantity'], 0) }} *
                        {{ number_format($item['unit_price'], 0, ',', '.') }})
                    </div>
                @endif
            @endforeach
            @if (count($order['items']) > 2)
                <small class="text-muted">...và {{ count($order['items']) - 2 }} SP
                    khác</small>
            @endif
        </td>
        <td class="text-center fw-semibold">
            {{ number_format($order['grand_total'], 0, ',', '.') }}</td>
        <td class="text-center text-success">
            {{ number_format($order['paid'], 0, ',', '.') }}</td>
        <td class="text-center text-danger">
            {{ number_format($order['debt'], 0, ',', '.') }}</td>
        <td class="text-center">
            @switch($order['payment_status'])
                @case('paid')
                    <span class="badge bg-success">Đã thanh toán</span>
                @break

                @case('partial')
                    <span class="badge bg-warning text-dark">Thanh toán một phần</span>
                @break

                @case('chuathanhtoan')

                    @default
                        <span class="badge bg-secondary">Chưa thanh toán</span>
                @endswitch
            </td>
        </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center text-muted py-4">Không có dữ liệu</td>
            </tr>
        @endforelse
        @if (isset($orders) && count($orders) > 0)
            <tr class="table-secondary fw-bold">
                <td colspan="5" class="text-center">Tổng cộng</td>
                <td class="text-center">
                    {{ number_format($orders->sum('grand_total'), 0, ',', '.') }}</td>
                <td class="text-center text-success">
                    {{ number_format($orders->sum('paid'), 0, ',', '.') }}</td>
                <td class="text-center text-danger">
                    {{ number_format($orders->sum('debt'), 0, ',', '.') }}</td>
                <td></td>
            </tr>
        @endif
