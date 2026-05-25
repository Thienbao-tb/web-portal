@forelse($orders as $index => $order)
    <tr>
        <td class="text-center">{{ $orders->firstItem() + $index }}</td>
        <td class="text-center">
            <strong class="text-primary text-center">{{ $order->reference_no }}</strong>
        </td>
        <td class="text-center">{{ date('d/m/Y H:i', strtotime($order->order_date)) }}</td>
        <td class="text-center">
            <span class="badge bg-secondary">{{ $order->total_items ?? $order->items->count() }}</span>
        </td>
        <td class="text-center">
            <strong class="text-success">{{ number_format($order->grand_total ?? 0, 0, ',', '.') }}đ</strong>
            @if ($order->order_type == 'erp' && isset($order->paid) && $order->paid > 0)
                <div class="small text-muted">
                    Đã trả: {{ number_format($order->paid, 0, ',', '.') }}đ
                </div>
            @endif
        </td>
        <td class="text-center">
            @if ($order->order_type == 'customer')
                @if ($order->sync_status == 'pending')
                    <span class="badge badge-order-temp">Đơn tạm</span>
                @elseif($order->sync_status == 'completed')
                    <span class="badge badge-order-new">Đơn mới</span>
                @endif
            @else
                @if ($order->sale_status == 'pending')
                    <span class="badge badge-order-pending">Đang xử lý</span>
                @elseif($order->sale_status == 'delivering')
                    <span class="badge badge-order-delivering">Đang giao</span>
                @elseif($order->sale_status == 'completed')
                    <span class="badge badge-order-completed">Hoàn thành</span>
                @elseif($order->sale_status == 'delivery_failed')
                    <span class="badge badge-order-failed">Thất bại</span>
                @else
                    <span class="badge badge-order-secondary">{{ $order->sale_status }}</span>
                @endif
            @endif
        </td>
        <td>
            @if ($order->order_type == 'erp')
                @if (isset($order->payment_status) && $order->payment_status == 'paid')
                    <span class="badge badge-order-paid">Đã thanh toán</span>
                @else
                    <span class="badge badge-order-unpaid">Chưa thanh toán</span>
                @endif
            @else
                <span class="badge badge-order-unpaid">Chưa thanh toán</span>
            @endif
        </td>
        <td class="text-center">
            <div class="d-flex flex-column gap-1 align-items-center">
                <div class="btn-group" role="group">
                    <a href="{{ route('customer.orders.detail', ['id' => $order->id, 'source' => $order->order_type]) }}"
                        class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                        <i class="fas fa-eye"></i>
                    </a>

                    @if ($order->order_type == 'customer')
                        @if ($order->sync_status == 'pending')
                            @if (isset($order->can_edit) && $order->can_edit)
                                <a href="{{ route('customer.orders.edit', $order->id) }}"
                                    class="btn btn-sm btn-outline-warning" title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @else
                                <button class="btn btn-sm btn-outline-secondary" disabled
                                    title="Hết thời gian chỉnh sửa">
                                    <i class="fas fa-lock"></i>
                                </button>
                            @endif
                        @endif
                    @endif
                </div>

                @if ($order->order_type == 'customer' && $order->sync_status == 'pending' && isset($order->scheduled_sync_at))
                    <div class="text-center">
                        <div class="edit-countdown"
                            data-deadline="{{ date('Y-m-d H:i:s', strtotime($order->scheduled_sync_at)) }}"
                            data-order-id="{{ $order->id }}">
                            <i class="fas fa-clock me-1"></i>
                            <span class="countdown-text">Đang tính...</span>
                        </div>
                    </div>
                @endif
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
            <p class="text-muted mb-2"><strong>Chưa có đơn hàng nào</strong></p>
            <p class="text-muted small mb-3">Hãy bắt đầu mua sắm và tạo đơn hàng đầu tiên!</p>
            <a href="{{ url('/customer/products') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Tạo đơn hàng mới
            </a>
        </td>
    </tr>
@endforelse
