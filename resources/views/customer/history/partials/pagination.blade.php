<div class="d-flex justify-content-between align-items-center">
    <div class="text-muted small">
        Hiển thị {{ $orders->firstItem() ?? 0 }}-{{ $orders->lastItem() ?? 0 }} trong tổng số {{ $orders->total() }} đơn
        hàng
    </div>
    <nav>
        <ul class="pagination pagination-sm mb-0">
            @if ($orders->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" data-page="{{ $orders->currentPage() - 1 }}">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            @endif

            @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                @if ($page == $orders->currentPage())
                    <li class="page-item active">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0)"
                            data-page="{{ $page }}">{{ $page }}</a>
                    </li>
                @endif
            @endforeach

            @if ($orders->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" data-page="{{ $orders->currentPage() + 1 }}">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                </li>
            @endif
        </ul>
    </nav>
</div>
