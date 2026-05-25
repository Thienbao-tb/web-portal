@forelse($payments ?? [] as $payment)
    <tr>
        <td>
            <span class="fw-semibold">{{ $payment->reference_no }}</span>
        </td>
        <td>
            <a href="#" class="text-decoration-none">
                {{ $payment->sale_reference }}
            </a>
        </td>
        <td>{{ \Carbon\Carbon::parse($payment->date)->format('d/m/Y') }}</td>
        <td class="fw-bold text-success">
            {{ number_format($payment->amount, 0, ',', '.') }}đ</td>
        <td>
            @if ($payment->paid_by == 'cash')
                <span class="badge bg-success">
                    <i class="fas fa-money-bill-wave me-1"></i>Tiền mặt
                </span>
            @elseif($payment->paid_by == 'bank' || $payment->paid_by == 'transfer')
                <span class="badge bg-primary">
                    <i class="fas fa-university me-1"></i>Chuyển khoản
                </span>
            @else
                <span class="badge bg-secondary">{{ $payment->paid_by }}</span>
            @endif
        </td>
        <td>{{ $payment->created_by }}</td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center text-muted py-4">Không có dữ liệu</td>
    </tr>
@endforelse
