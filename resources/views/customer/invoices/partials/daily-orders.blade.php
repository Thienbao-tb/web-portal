@forelse($dailyOrders ?? [] as $daily)
    <tr>
        <td class="text-center">
            <span class="fw-semibold">{{ \Carbon\Carbon::parse($daily['date'])->format('d/m/Y') }}</span>
        </td>
        <td class="text-center">
            @foreach ($daily['products'] as $index => $product)
                @if ($index < 3)
                    <div @if ($index > 0) class="mt-1" @endif>
                        {{ $product['product_name'] }}
                        ({{ $product['product_unit_code'] }})
                    </div>
                    <div class="text-muted small">
                        {{ number_format($product['quantity'], 1) }}*{{ number_format($product['unit_price'], 0, ',', '.') }}={{ number_format($product['subtotal'], 0, ',', '.') }}
                    </div>
                @endif
            @endforeach
            @if (count($daily['products']) > 3)
                <div class="text-muted small mt-1"><i>...và
                        {{ count($daily['products']) - 3 }} sản phẩm khác</i></div>
            @endif
        </td>
        <td class="text-center fw-semibold">
            {{ number_format($daily['total_amount'], 0, ',', '.') }}</td>
        <td class="text-center text-success">
            {{ number_format($daily['paid_amount'], 0, ',', '.') }}</td>
        <td class="text-center text-danger">
            {{ number_format($daily['debt_amount'], 0, ',', '.') }}</td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="text-center text-muted py-4">Không có dữ liệu</td>
    </tr>
@endforelse
@if (isset($dailyOrders) && count($dailyOrders) > 0)
    <tr class="table-secondary fw-bold">
        <td colspan="2" class="text-center">Tổng cộng</td>
        <td class="text-center">
            {{ number_format($dailyOrders->sum('total_amount'), 0, ',', '.') }}</td>
        <td class="text-center text-success">
            {{ number_format($dailyOrders->sum('paid_amount'), 0, ',', '.') }}</td>
        <td class="text-center text-danger">
            {{ number_format($dailyOrders->sum('debt_amount'), 0, ',', '.') }}</td>
    </tr>
@endif
