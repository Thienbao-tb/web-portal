@forelse($promotions as $index => $promotion)
    <tr>
        <td class="text-center">
            {{ ($pagination['page'] - 1) * $pagination['per_page'] + $index + 1 }}
        </td>
        <td>
            <strong class="text-primary">{{ $promotion['name'] ?? 'N/A' }}</strong>
            @if (isset($promotion['note']) && !empty($promotion['note']))
                <div class="small text-muted">{{ Str::limit($promotion['note'], 50) }}</div>
            @endif
        </td>
        <td>
            <span class="badge bg-light text-dark">{{ $promotion['code'] ?? 'N/A' }}</span>
        </td>
        <td class="text-center">
            @if (isset($promotion['type']['value']))
                @if ($promotion['type']['value'] == 'product')
                    <span class="badge badge-type-product">Theo sản phẩm</span>
                @else
                    <span class="badge badge-type-total">Theo hóa đơn</span>
                @endif
            @else
                <span class="badge bg-secondary">N/A</span>
            @endif
        </td>
        <td class="text-center">

            @if (isset($promotion['date_range']['start']))
                {{ date('d/m/Y', strtotime($promotion['date_range']['start'])) }}
            @else
                N/A
            @endif
        </td>
        <td class="text-center">

            @if (isset($promotion['date_range']['end']))
                {{ date('d/m/Y', strtotime($promotion['date_range']['end'])) }}
            @else
                N/A
            @endif
        </td>
        <td class="text-center">
            @if (isset($promotion['status_display']))
                <span class="badge {{ $promotion['status_display']['class'] }}">
                    {{ $promotion['status_display']['label'] }}
                </span>
            @else
                <span class="badge badge-promotion-inactive">N/A</span>
            @endif
        </td>
        <td class="text-center">
            <button class="btn btn-sm btn-outline-primary" title="Xem chi tiết"
                onclick="viewPromotionDetail({{ $promotion['id'] }})">
                <i class="fas fa-eye"></i>
            </button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center py-5">
            <i class="fas fa-gift fa-3x text-muted mb-3 d-block"></i>
            <p class="text-muted mb-2"><strong>Chưa có chương trình khuyến mãi nào</strong></p>
            <p class="text-muted small mb-0">Các chương trình khuyến mãi sẽ được hiển thị tại đây</p>
        </td>
    </tr>
@endforelse
