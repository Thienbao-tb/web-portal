@forelse($orders as $order)
    <tr>
        <td class="ps-4 text-center">
            <span class="fw-semibold">{{ $order->reference_no }}</span>
        </td>
        <td class="text-center">{{ date('d/m/Y H:i', strtotime($order->date)) }}</td>
        <td class="product-cell">
            <div class="small text-center">
                @if ($order->items->isNotEmpty())
                    @foreach ($order->display_items as $item)
                        <div class="product-name">{{ $item->product_name }} x {{ number_format($item->quantity) }}</div>
                    @endforeach
                    @if ($order->remaining_items > 0)
                        <div class="text-muted">+ {{ $order->remaining_items }} sản phẩm khác</div>
                    @endif
                @else
                    <div class="text-muted">Không có sản phẩm</div>
                @endif
            </div>
        </td>
        <td class="fw-bold text-center text-success">
            {{ number_format($order->grand_total) }}đ</td>
        <td class="text-center">
            @if ($order->sale_status == 'completed')
                <span class="badge bg-success">
                    <i class="fas fa-check-circle me-1"></i>Hoàn thành
                </span>
            @elseif($order->sale_status == 'delivering')
                <span class="badge bg-info">
                    <i class="fas fa-truck me-1"></i>Đang vận chuyển
                </span>
            @elseif($order->sale_status == 'pending')
                <span class="badge bg-warning">
                    <i class="fas fa-clock me-1"></i>Đang xử lý
                </span>
            @elseif($order->sale_status == 'delivery_failed')
                <span class="badge bg-danger">
                    <i class="fas fa-times-circle me-1"></i>Thất bại
                </span>
            @else
                <span class="badge bg-secondary">
                    {{ ucfirst($order->sale_status) }}
                </span>
            @endif
        </td>
        <td class="text-center">
            <a href="{{ route('customer.orders.detail', ['id' => $order->id, 'source' => 'erp']) }}"
                class="btn btn-sm btn-view-detail" title="Xem chi tiết">
                <i class="fas fa-eye"></i>
            </a>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center py-4 text-muted">
            <i class="fas fa-inbox fa-2x mb-2"></i>
            <p class="mb-0">Chưa có đơn hàng nào</p>
        </td>
    </tr>
@endforelse
