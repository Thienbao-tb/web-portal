@forelse($invoiceItems ?? [] as $item)
    <tr>
        <td class="text-center">
            {{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }}</td>
        <td class="text-center">{{ $item->product_name }}</td>
        <td class="text-center">{{ $item->product_unit_code }}</td>
        <td class="text-center">
            <span class="fw-semibold">{{ number_format($item->quantity, 1) }}</span>
        </td>
        <td class="text-center">{{ number_format($item->unit_price, 0, ',', '.') }}
        </td>
        <td class="text-center fw-semibold">
            {{ number_format($item->subtotal, 0, ',', '.') }}</td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center text-muted py-4">Không có dữ liệu</td>
    </tr>
@endforelse
@if (isset($invoiceItems) && count($invoiceItems) > 0)
    <tr class="table-secondary fw-bold">
        <td colspan="3" class="text-center">Tổng cộng</td>
        <td class="text-center text-danger">
            {{ number_format($invoiceItems->sum('quantity'), 1) }}</td>
        <td class="text-center"></td>
        <td class="text-center">
            {{ number_format($invoiceItems->sum('subtotal'), 0, ',', '.') }}</td>
    </tr>
@endif
