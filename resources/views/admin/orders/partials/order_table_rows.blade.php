@forelse($orders as $order)
    <tr>
        <td class="checkbox-cell text-center">
            <input type="checkbox" class="order-checkbox" value="{{ $order->id }}">
        </td>
        <td class="location-cell text-center">{{ $order->warehouse_name ?? 'N/A' }}</td>
        <td class="date-cell text-center">
            {{ \Carbon\Carbon::parse($order->date)->format('d/m/Y') }}<br>
            {{ \Carbon\Carbon::parse($order->date)->format('H:i:s') }}
        </td>
        <td>
            <span class="order-code" onclick="viewOrder({{ $order->id }}, '{{ $order->source }}')">
                {{ $order->reference_no }}
            </span>
        </td>
        <td>
            @if ($order->sales_name)
                <span>{{ $order->sales_name }}</span>
            @else
                <span class="text-muted">Chưa phân</span>
            @endif
        </td>

        <td>
            @if ($order->dieu_phoi_name)
                <span class="badge-coordinator">{{ $order->dieu_phoi_name }}</span>
            @else
                <span class="text-muted">Chưa phân</span>
            @endif
        </td>
        <td class="customer-cell">{{ $order->customer_name ?? 'N/A' }}</td>
        <td class="text-center">
            <span class="badge-status {{ $order->sale_status }}">
                @if ($order->source === 'customer')
                    @switch($order->sale_status)
                        @case('pending')
                            Đơn tạm
                        @break

                        @case('processing')
                            Đơn mới
                        @break

                        @default
                            {{ $order->sale_status }}
                    @endswitch
                @else
                    @switch($order->sale_status)
                        @case('pending')
                            Đang xử lý
                        @break

                        @case('delivering')
                            Đang vận chuyển
                        @break

                        @case('completed')
                            Giao hàng thành công
                        @break

                        @case('delivery_failed')
                            Giao hàng thất bại
                        @break

                        @default
                            {{ $order->sale_status }}
                    @endswitch
                @endif
            </span>
        </td>
        <td class="amount-cell text-center">
            @if ($order->grand_total)
                <strong>
                    {{ number_format($order->grand_total, 0, ',', '.') }}
                </strong>
            @else
                <span class="text-muted">-</span>
            @endif
        </td>
        <td class="text-center">
            @if ($order->source === 'erp')
                <button
                    class="btn-payment {{ $order->payment_status == 'paid' ? 'paid' : ($order->payment_status == 'partial' ? 'partial' : 'unpaid') }}">
                    @switch($order->payment_status)
                        @case('paid')
                            Đã thanh toán
                        @break

                        @case('partial')
                            Thanh toán 1 phần
                        @break

                        @default
                            Chưa thanh toán
                    @endswitch
                </button>
            @else
                <button class="btn-payment unpaid">
                    Chưa thanh toán
                </button>
            @endif
        </td>
    </tr>
    @empty
        <tr>
            <td colspan="11" class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">Không có đơn hàng nào</p>
            </td>
        </tr>
    @endforelse
