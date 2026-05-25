<!-- resources\views\invoices\index.blade.php -->

@extends('layouts.main')

@section('title', 'Hóa đơn & Thanh toán')

@section('content')
    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1 text-capitalize">Thống kê công nợ</h2>
                <p class="text-muted mb-0">
                    <i class="fas fa-file-invoice-dollar me-1"></i>
                    Quản lý công nợ và lịch sử thanh toán
                </p>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div style="display: flex;align-items: center" class="card-body">
                        <div style="gap: 10px" class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1 text-capitalize">Tổng tiền mua</p>
                                <h5 class="mb-0 fw-bold text-primary" id="totalAmount">
                                    {{ number_format($totalAmount ?? 0, 0, ',', '.') }}đ
                                </h5>
                            </div>
                            <div class="icon-box bg-primary-subtle">
                                <i class="fas fa-wallet text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div style="display: flex;align-items: center" class="card-body">
                        <div style="gap: 10px" class="d-flex justify-content-between ">
                            <div>
                                <p class="text-muted mb-1 text-capitalize">Đã thanh toán</p>
                                <h5 class="mb-0 fw-bold text-success" id="totalPaid">
                                    {{ number_format($totalPaid ?? 0, 0, ',', '.') }}đ
                                </h5>
                            </div>
                            <div class="icon-box bg-success-subtle">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div style="display: flex;align-items: center" class="card-body">
                        <div style="gap: 10px" class="d-flex justify-content-between ">
                            <div>
                                <p class="text-muted mb-1 text-capitalize">Tổng công nợ</p>
                                <h5 class="mb-0 fw-bold text-danger" id="totalDebt">
                                    {{ number_format($totalDebt ?? 0, 0, ',', '.') }}đ</h5>
                            </div>
                            <div class="icon-box bg-danger-subtle">
                                <i class="fas fa-exclamation-triangle text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div style="display: flex;align-items: center" class="card-body">
                        <div style="gap: 10px" class="d-flex justify-content-between ">
                            <div>
                                <p class="text-muted mb-1 text-capitalize">Tổng đơn hàng</p>
                                <h5 class="mb-0 fw-bold text-warning" id="totalOrders">{{ $totalOrders ?? 0 }}</h5>
                            </div>
                            <div class="icon-box bg-warning-subtle">
                                <i class="fas fa-shopping-cart text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4" id="invoiceTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link text-capitalize {{ ($tab ?? 'theo-ngay') == 'theo-ngay' ? 'active' : '' }}"
                    href="#" data-tab="theo-ngay">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Theo ngày
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link text-capitalize {{ ($tab ?? '') == 'hoa-don' ? 'active' : '' }}" href="#"
                    data-tab="hoa-don">
                    <i class="fas fa-file-invoice me-2"></i>
                    Hóa đơn công nợ
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link text-capitalize {{ ($tab ?? '') == 'don-hang' ? 'active' : '' }}" href="#"
                    data-tab="don-hang">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Đơn hàng
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link text-capitalize {{ ($tab ?? '') == 'thanh-toan' ? 'active' : '' }}" href="#"
                    data-tab="thanh-toan">
                    <i class="fas fa-credit-card me-2"></i>
                    Các khoản thanh toán
                </a>
            </li>
        </ul>

        <div class="tab-content" id="invoiceTabsContent">
            <!-- Thống kê theo ngày -->
            <div class="tab-pane fade {{ ($tab ?? 'theo-ngay') == 'theo-ngay' ? 'show active' : '' }}" id="tab-theo-ngay"
                role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <h5 class="mb-0 fw-bold text-capitalize">Thống kê theo ngày</h5>
                            </div>
                            <div class="col-md-8">
                                <form id="dailyOrdersFilterForm"
                                    class="d-flex justify-content-end gap-2 align-items-center flex-wrap">
                                    <div class="d-flex align-items-center gap-2">
                                        <label for="dailyStartDate" class="form-label mb-0 text-nowrap small">Từ
                                            ngày:</label>
                                        <input type="date" class="form-control form-control-sm" id="dailyStartDate"
                                            style="width: 140px;">
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <label for="dailyEndDate" class="form-label mb-0 text-nowrap small">Đến
                                            ngày:</label>
                                        <input type="date" class="form-control form-control-sm" id="dailyEndDate"
                                            style="width: 140px;">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-filter me-1"></i>Lọc
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 text-center">Ngày</th>
                                        <th class="border-0 text-center">Sản Phẩm</th>
                                        <th class="border-0 text-center">Mua Hàng</th>
                                        <th class="border-0 text-center">Thanh Toán</th>
                                        <th class="border-0 text-center">Còn Nợ</th>
                                    </tr>
                                </thead>
                                <tbody id="dailyOrdersTableBody">
                                    @include('customer.invoices.partials.daily-orders', [
                                        'dailyOrders' => $dailyOrders ?? collect(),
                                    ])
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small" id="dailyOrdersCount">
                                Hiển thị {{ count($dailyOrders ?? []) }} ngày
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hóa đơn công nợ Tab -->
            <div class="tab-pane fade {{ ($tab ?? '') == 'hoa-don' ? 'show active' : '' }}" id="tab-hoa-don"
                role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <h5 class="mb-0 fw-bold text-capitalize">Hóa đơn công nợ</h5>
                            </div>
                            <div class="col-md-8">
                                <form id="invoiceItemsFilterForm"
                                    class="d-flex justify-content-end gap-2 align-items-center flex-wrap">
                                    <div class="d-flex align-items-center gap-2">
                                        <label for="invoiceStartDate" class="form-label mb-0 text-nowrap small">Từ
                                            ngày:</label>
                                        <input type="date" class="form-control form-control-sm" id="invoiceStartDate"
                                            style="width: 140px;">
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <label for="invoiceEndDate" class="form-label mb-0 text-nowrap small">Đến
                                            ngày:</label>
                                        <input type="date" class="form-control form-control-sm" id="invoiceEndDate"
                                            style="width: 140px;">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-filter me-1"></i>Lọc
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 text-center">Ngày</th>
                                        <th class="border-0 text-center">Tên Sản Phẩm</th>
                                        <th class="border-0 text-center">Đơn Vị Tính</th>
                                        <th class="border-0 text-center">Số Lượng</th>
                                        <th class="border-0 text-center">Giá Bán</th>
                                        <th class="border-0 text-center">Thành Tiền</th>
                                    </tr>
                                </thead>
                                <tbody id="invoiceItemsTableBody">
                                    @include('customer.invoices.partials.invoice-items', [
                                        'invoiceItems' => $invoiceItems ?? collect(),
                                    ])
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Đơn hàng -->
            <div class="tab-pane fade {{ ($tab ?? '') == 'don-hang' ? 'show active' : '' }}" id="tab-don-hang"
                role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <h5 class="mb-0 fw-bold text-capitalize">Đơn hàng</h5>
                            </div>
                            <div class="col-md-8">
                                <form id="ordersFilterForm"
                                    class="d-flex justify-content-end gap-2 align-items-center flex-wrap">
                                    <div class="d-flex align-items-center gap-2">
                                        <label for="ordersStartDate" class="form-label mb-0 text-nowrap small">Từ
                                            ngày:</label>
                                        <input type="date" class="form-control form-control-sm" id="ordersStartDate"
                                            style="width: 140px;">
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <label for="ordersEndDate" class="form-label mb-0 text-nowrap small">Đến
                                            ngày:</label>
                                        <input type="date" class="form-control form-control-sm" id="ordersEndDate"
                                            style="width: 140px;">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-filter me-1"></i>Lọc
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 text-center">Ngày</th>
                                        <th class="border-0 text-center">Mã Đơn Hàng</th>
                                        <th class="border-0 text-center">Trạng Thái<br>Đơn Hàng</th>
                                        <th class="border-0 text-center">Người Bán Hàng</th>
                                        <th class="border-0 text-center">Sản Phẩm (SL)</th>
                                        <th class="border-0 text-center">Tổng Cộng</th>
                                        <th class="border-0 text-center">Đã Thanh Toán</th>
                                        <th class="border-0 text-center">Dư Nợ</th>
                                        <th class="border-0 text-center">Trạng Thái<br>Thanh Toán</th>
                                    </tr>
                                </thead>
                                <tbody id="ordersTableBody">
                                    @include('customer.invoices.partials.orders', [
                                        'orders' => $orders ?? collect(),
                                    ])
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small" id="ordersCount">
                                Hiển thị {{ count($orders ?? []) }} đơn hàng
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Các khoản thanh toán -->
            <div class="tab-pane fade {{ ($tab ?? '') == 'thanh-toan' ? 'show active' : '' }}" id="tab-thanh-toan"
                role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5 class="mb-0 fw-bold text-capitalize">Các khoản thanh toán</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">Mã thanh toán</th>
                                        <th class="border-0">Mã đơn hàng</th>
                                        <th class="border-0">Ngày thanh toán</th>
                                        <th class="border-0">Số tiền</th>
                                        <th class="border-0">Phương thức</th>
                                        <th class="border-0">Người xác nhận</th>
                                    </tr>
                                </thead>
                                <tbody id="paymentsTableBody">
                                    @include('customer.invoices.partials.payments', [
                                        'payments' => $payments ?? collect(),
                                    ])
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small" id="paymentsTotalAmount">
                                Tổng đã thanh toán: <span
                                    class="fw-bold text-success">{{ number_format(($payments ?? collect())->sum('amount'), 0, ',', '.') }}đ</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="paymentModalLabel">
                        <i class="fas fa-credit-card me-2"></i>Thanh toán hóa đơn
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Vui lòng kiểm tra kỹ thông tin trước khi thanh toán
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3">Thông tin hóa đơn</h6>
                                    <div class="mb-2">
                                        <small class="text-muted">Số hóa đơn:</small>
                                        <div class="fw-semibold">HD-20251101-0045</div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Mã đơn hàng:</small>
                                        <div class="fw-semibold">#KDCT-20251101-0045</div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Hạn thanh toán:</small>
                                        <div class="fw-semibold text-danger">05/11/2025</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-warning bg-opacity-10">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3">Số tiền thanh toán</h6>
                                    <h2 class="text-warning fw-bold mb-0">8,500,000đ</h2>
                                    <small class="text-muted">Tám triệu năm trăm nghìn đồng</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phương thức thanh toán</label>
                            <select class="form-select">
                                <option value="">-- Chọn phương thức --</option>
                                <option value="bank">Chuyển khoản ngân hàng</option>
                                <option value="cash">Tiền mặt</option>
                                <option value="card">Thẻ tín dụng</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ngày thanh toán</label>
                            <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ghi chú</label>
                            <textarea class="form-control" rows="3" placeholder="Nhập ghi chú (nếu có)..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tải lên chứng từ</label>
                            <input type="file" class="form-control" accept="image/*,.pdf">
                            <small class="text-muted">Định dạng: JPG, PNG, PDF. Tối đa 5MB</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Hủy
                    </button>
                    <button type="button" class="btn btn-warning">
                        <i class="fas fa-check me-1"></i>Xác nhận thanh toán
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice Detail Modal -->
    <div class="modal fade" id="invoiceDetailModal" tabindex="-1" aria-labelledby="invoiceDetailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="invoiceDetailModalLabel">
                        <i class="fas fa-file-invoice me-2"></i>Chi tiết hóa đơn
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">Thông tin hóa đơn</h6>
                            <table class="table table-sm table-borderless">
                                <tbody>
                                    <tr>
                                        <td class="text-muted" width="150">Số hóa đơn:</td>
                                        <td class="fw-semibold">HD-20251101-0045</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Mã đơn hàng:</td>
                                        <td class="fw-semibold">#KDCT-20251101-0045</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Ngày phát hành:</td>
                                        <td>01/11/2025</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Hạn thanh toán:</td>
                                        <td class="text-danger fw-semibold">05/11/2025</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Trạng thái:</td>
                                        <td>
                                            <span class="badge bg-danger">Quá hạn</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">Thông tin khách hàng</h6>
                            <table class="table table-sm table-borderless">
                                <tbody>
                                    <tr>
                                        <td class="text-muted" width="150">Tên khách hàng:</td>
                                        <td class="fw-semibold">Công ty TNHH ABC</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Mã số thuế:</td>
                                        <td>0123456789</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Địa chỉ:</td>
                                        <td>123 Đường ABC, Quận 1, TP.HCM</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Số điện thoại:</td>
                                        <td>0901234567</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Email:</td>
                                        <td>contact@abc.com</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3">Chi tiết sản phẩm</h6>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>STT</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Mã SP</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Xi măng Hoàng Long PCB40</td>
                                    <td>XM-001</td>
                                    <td class="text-center">50 bao</td>
                                    <td class="text-end">85,000đ</td>
                                    <td class="text-end fw-semibold">4,250,000đ</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Gạch ống 6 lỗ</td>
                                    <td>GO-002</td>
                                    <td class="text-center">200 viên</td>
                                    <td class="text-end">3,500đ</td>
                                    <td class="text-end fw-semibold">700,000đ</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Cát xây dựng</td>
                                    <td>CAT-003</td>
                                    <td class="text-center">5 m³</td>
                                    <td class="text-end">450,000đ</td>
                                    <td class="text-end fw-semibold">2,250,000đ</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Sắt thép D10</td>
                                    <td>ST-004</td>
                                    <td class="text-center">100 kg</td>
                                    <td class="text-end">13,000đ</td>
                                    <td class="text-end fw-semibold">1,300,000đ</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="5" class="text-end fw-semibold">Tổng cộng:</td>
                                    <td class="text-end fw-bold text-primary">8,500,000đ</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Đóng
                    </button>
                    <button type="button" class="btn btn-outline-primary">
                        <i class="fas fa-download me-1"></i>Tải hóa đơn
                    </button>
                    <button type="button" class="btn btn-warning">
                        <i class="fas fa-credit-card me-1"></i>Thanh toán
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Detail Modal -->
    <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="orderDetailModalLabel">
                        <i class="fas fa-file-invoice me-2"></i>Chi tiết đơn hàng <span id="modalOrderReference"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <!-- Loading state -->
                    <div id="orderModalLoading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                        <p class="mt-2 text-muted">Đang tải chi tiết đơn hàng...</p>
                    </div>

                    <!-- Content -->
                    <div id="orderModalContent" style="display: none;">
                        <!-- Order & Customer Info Row -->
                        <div class="row g-0 border-bottom">
                            <!-- Order Info -->
                            <div class="col-lg-6 border-end">
                                <div class="p-3">
                                    <h6 class="fw-bold mb-3">
                                        <i class="fas fa-info-circle me-2 text-primary"></i>
                                        Thông tin đơn hàng
                                    </h6>
                                    <div class="order-info-items">
                                        <div class="info-row d-flex justify-content-between py-2 border-bottom">
                                            <span class="text-muted">Mã đơn hàng</span>
                                            <span class="fw-bold text-primary" id="modalOrderNo"></span>
                                        </div>
                                        <div class="info-row d-flex justify-content-between py-2 border-bottom">
                                            <span class="text-muted">Trạng thái</span>
                                            <span id="modalOrderStatus"></span>
                                        </div>
                                        <div class="info-row d-flex justify-content-between py-2 border-bottom">
                                            <span class="text-muted">Ngày đặt</span>
                                            <span id="modalOrderDate"></span>
                                        </div>
                                        <div class="info-row d-flex justify-content-between py-2 border-bottom"
                                            id="modalSalesRow">
                                            <span class="text-muted">Nhân viên bán hàng</span>
                                            <span id="modalSalesName"></span>
                                        </div>
                                        <div class="info-row d-flex justify-content-between py-2">
                                            <span class="text-muted">Thanh toán</span>
                                            <span id="modalPaymentStatus"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Customer Info -->
                            <div class="col-lg-6">
                                <div class="p-3">
                                    <h6 class="fw-bold mb-3">
                                        <i class="fas fa-user me-2 text-primary"></i>
                                        Thông tin khách hàng
                                    </h6>
                                    <div class="customer-info-items">
                                        <div class="info-row d-flex justify-content-between py-2 border-bottom">
                                            <span class="text-muted">Tên khách hàng</span>
                                            <span class="fw-semibold" id="modalCustomerName"></span>
                                        </div>
                                        <div class="info-row d-flex justify-content-between py-2 border-bottom">
                                            <span class="text-muted">Công ty</span>
                                            <span id="modalCustomerCompany"></span>
                                        </div>
                                        <div class="info-row d-flex justify-content-between py-2 border-bottom">
                                            <span class="text-muted">Số điện thoại</span>
                                            <span id="modalCustomerPhone"></span>
                                        </div>
                                        <div class="info-row d-flex justify-content-between py-2 border-bottom">
                                            <span class="text-muted">Email</span>
                                            <span id="modalCustomerEmail"></span>
                                        </div>
                                        <div class="info-row d-flex justify-content-between py-2">
                                            <span class="text-muted">Địa chỉ</span>
                                            <span id="modalCustomerAddress" class="text-end"
                                                style="max-width: 60%;"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Products Table -->
                        <div class="p-3">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-box me-2 text-primary"></i>
                                Danh sách sản phẩm
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">STT</th>
                                            <th width="35%">Tên sản phẩm</th>
                                            <th class="text-center" width="10%">Số lượng</th>
                                            <th class="text-center" width="12%">Đơn giá</th>
                                            <th class="text-center" width="8%">Thuế</th>
                                            <th class="text-center" width="10%">Chiết khấu</th>
                                            <th class="text-end" width="15%">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modalOrderItems">
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Order Promotions Section -->
                        <div id="modalOrderPromotions" class="px-3 mb-3" style="display: none;">
                            <div class="order-promotion-section">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-percentage me-2"></i>
                                    Khuyến mãi theo hóa đơn
                                </h6>
                                <div id="modalOrderPromotionsList"></div>
                            </div>
                        </div>

                        <!-- Gift Items Section -->
                        <div id="modalGiftItems" class="px-3 mb-3" style="display: none;">
                            <div class="gift-section">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-gift me-2"></i>
                                    Quà tặng nhận được
                                </h6>
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th width="5%">STT</th>
                                            <th width="15%">Mã SP</th>
                                            <th width="60%">Tên sản phẩm</th>
                                            <th width="20%" class="text-center">Số lượng</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modalGiftItemsList"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Order Summary Footer -->
                        <div class="bg-light border-top p-3">
                            <div class="row">
                                <div class="col-md-8">
                                    <div id="modalOrderNote" style="display: none;">
                                        <strong>Ghi chú:</strong>
                                        <p class="text-muted mb-0" id="modalOrderNoteText"></p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex justify-content-between pt-2">
                                        <span class="fw-bold">Tổng cộng:</span>
                                        <h5 class="mb-0 fw-bold text-primary" id="modalGrandTotal"></h5>
                                    </div>
                                    <div id="modalPaidSection" style="display: none;">
                                        <div class="d-flex justify-content-between mt-2">
                                            <span class="text-muted">Đã thanh toán:</span>
                                            <span class="text-success fw-semibold" id="modalPaidAmount"></span>
                                        </div>
                                        <div class="d-flex justify-content-between mt-1">
                                            <span class="text-muted">Còn lại:</span>
                                            <span class="text-danger fw-semibold" id="modalRemainingAmount"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .icon-box-sm {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .transaction-timeline {
            position: relative;
        }

        .transaction-item {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            position: relative;
        }

        .transaction-item:not(:last-child)::before {
            content: '';
            position: absolute;
            left: 32px;
            top: 70px;
            width: 2px;
            height: calc(100% - 20px);
            background: #e9ecef;
        }

        .transaction-date {
            flex-shrink: 0;
        }

        .date-box {
            width: 65px;
            height: 65px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .date-box .day {
            font-size: 1.5rem;
            font-weight: bold;
            line-height: 1;
        }

        .date-box .month {
            font-size: 0.75rem;
            margin-top: 2px;
        }

        .transaction-content {
            flex-grow: 1;
        }


        .nav-tabs .nav-link {
            color: #6c757d;
            border: none;
            padding: 12px 20px;
            font-weight: 500;
        }

        .nav-tabs .nav-link:hover {
            color: #495057;
            border: none;
        }

        .nav-tabs .nav-link.active {
            color: #0d6efd;
            border: none;
            border-bottom: 3px solid #0d6efd;
            background: transparent;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        /* Order Detail Modal Styles */
        .order-promotion-section {
            background-color: #F0F8FF;
            padding: 15px;
            border-radius: 8px;
            border: 2px dashed #4A90E2;
        }

        .gift-section {
            background-color: #E8F5E9;
            padding: 15px;
            border-radius: 8px;
            border: 2px dashed #4CAF50;
        }

        .promotion-badge {
            background-color: #FFF3CD;
            color: #856404;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            margin-top: 4px;
        }

        .gift-badge {
            background-color: #D1ECF1;
            color: #0C5460;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            margin-left: 8px;
        }

        .product-promotion {
            background-color: #FFF9E6;
            padding: 8px 12px;
            border-radius: 6px;
            margin-top: 8px;
            border-left: 3px solid #FFB800;
        }

        .product-promotion.batch-date {
            background-color: #FFF0E6;
            border-left-color: #FF8C00;
        }

        .order-row:hover {
            background-color: rgba(13, 110, 253, 0.05) !important;
        }

        #orderDetailModal .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabApiUrl = "{{ route('customer.invoices.api.tab-data') }}";
            let currentTab = "{{ $tab ?? 'theo-ngay' }}";
            let loadedTabs = {
                [currentTab]: true
            };
            let isLoading = false;

            // Tab click handler
            document.querySelectorAll('#invoiceTabs .nav-link').forEach(tabLink => {
                tabLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    const tab = this.getAttribute('data-tab');

                    if (tab === currentTab) return;

                    // Update active state
                    document.querySelectorAll('#invoiceTabs .nav-link').forEach(link => {
                        link.classList.remove('active');
                    });
                    this.classList.add('active');

                    // Hide all tab panes and show selected
                    document.querySelectorAll('.tab-pane').forEach(pane => {
                        pane.classList.remove('show', 'active');
                    });
                    document.getElementById('tab-' + tab).classList.add('show', 'active');

                    currentTab = tab;

                    // Update URL without reload
                    const newUrl = new URL(window.location);
                    newUrl.searchParams.set('tab', tab);
                    window.history.pushState({
                        tab: tab
                    }, '', newUrl);

                    // Load data if not already loaded
                    if (!loadedTabs[tab]) {
                        loadTabData(tab);
                    }
                });
            });

            // Daily orders filter form handler
            document.getElementById('dailyOrdersFilterForm').addEventListener('submit', function(e) {
                e.preventDefault();
                loadTabData('theo-ngay', {
                    start_date: document.getElementById('dailyStartDate').value,
                    end_date: document.getElementById('dailyEndDate').value
                });
            });

            // Invoice items filter form handler
            document.getElementById('invoiceItemsFilterForm').addEventListener('submit', function(e) {
                e.preventDefault();
                loadTabData('hoa-don', {
                    start_date: document.getElementById('invoiceStartDate').value,
                    end_date: document.getElementById('invoiceEndDate').value
                });
            });

            // Orders filter form handler
            document.getElementById('ordersFilterForm').addEventListener('submit', function(e) {
                e.preventDefault();
                loadTabData('don-hang', {
                    start_date: document.getElementById('ordersStartDate').value,
                    end_date: document.getElementById('ordersEndDate').value
                });
            });

            // Load tab data via AJAX
            function loadTabData(tab, extraParams = {}) {
                if (isLoading) return;
                isLoading = true;

                const tableBodyId = getTableBodyId(tab);
                const tableBody = document.getElementById(tableBodyId);

                // Show loading
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="10" class="text-center py-4">
                            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                            Đang tải dữ liệu...
                        </td>
                    </tr>
                `;

                const params = new URLSearchParams({
                    tab,
                    ...extraParams
                });

                fetch(`${tabApiUrl}?${params.toString()}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            renderTabContent(tab, result.data);
                            loadedTabs[tab] = true;
                        } else {
                            tableBody.innerHTML = `
                            <tr>
                                <td colspan="10" class="text-center text-danger py-4">
                                    ${result.message || 'Không thể tải dữ liệu'}
                                </td>
                            </tr>
                        `;
                        }
                    })
                    .catch(error => {
                        console.error('Error loading tab data:', error);
                        tableBody.innerHTML = `
                        <tr>
                            <td colspan="10" class="text-center text-danger py-4">
                                Lỗi khi tải dữ liệu. Vui lòng thử lại.
                            </td>
                        </tr>
                    `;
                    })
                    .finally(() => {
                        isLoading = false;
                    });
            }

            function getTableBodyId(tab) {
                const mapping = {
                    'theo-ngay': 'dailyOrdersTableBody',
                    'hoa-don': 'invoiceItemsTableBody',
                    'don-hang': 'ordersTableBody',
                    'thanh-toan': 'paymentsTableBody'
                };
                return mapping[tab];
            }

            function formatNumber(num) {
                return new Intl.NumberFormat('vi-VN').format(num || 0);
            }

            function formatDate(dateStr) {
                if (!dateStr) return '';
                const date = new Date(dateStr);
                return date.toLocaleDateString('vi-VN');
            }

            function formatDateTime(dateStr) {
                if (!dateStr) return '';
                const date = new Date(dateStr);
                return {
                    date: date.toLocaleDateString('vi-VN'),
                    time: date.toLocaleTimeString('vi-VN')
                };
            }

            function renderTabContent(tab, data) {
                switch (tab) {
                    case 'theo-ngay':
                        renderDailyOrders(data.dailyOrders || []);
                        break;
                    case 'hoa-don':
                        renderInvoiceItems(data.invoiceItems || []);
                        break;
                    case 'don-hang':
                        renderOrders(data.orders || []);
                        break;
                    case 'thanh-toan':
                        renderPayments(data.payments || []);
                        break;
                }
            }

            function renderDailyOrders(dailyOrders) {
                const tableBody = document.getElementById('dailyOrdersTableBody');

                if (dailyOrders.length === 0) {
                    tableBody.innerHTML =
                        `<tr><td colspan="5" class="text-center text-muted py-4">Không có dữ liệu</td></tr>`;
                    document.getElementById('dailyOrdersCount').textContent = 'Hiển thị 0 ngày';
                    return;
                }

                let html = '';
                let totalAmount = 0,
                    totalPaid = 0,
                    totalDebt = 0;

                dailyOrders.forEach(daily => {
                    const products = daily.products || [];
                    let productsHtml = '';

                    products.slice(0, 3).forEach((product, index) => {
                        productsHtml += `
                            <div ${index > 0 ? 'class="mt-1"' : ''}>
                                ${product.product_name} (${product.product_unit_code})
                            </div>
                            <div class="text-muted small">
                                ${formatNumber(product.quantity)}*${formatNumber(product.unit_price)}=${formatNumber(product.subtotal)}
                            </div>
                        `;
                    });

                    if (products.length > 3) {
                        productsHtml +=
                            `<div class="text-muted small mt-1"><i>...và ${products.length - 3} sản phẩm khác</i></div>`;
                    }

                    html += `
                        <tr>
                            <td class="text-center"><span class="fw-semibold">${formatDate(daily.date)}</span></td>
                            <td class="text-center">${productsHtml}</td>
                            <td class="text-center fw-semibold">${formatNumber(daily.total_amount)}</td>
                            <td class="text-center text-success">${formatNumber(daily.paid_amount)}</td>
                            <td class="text-center text-danger">${formatNumber(daily.debt_amount)}</td>
                        </tr>
                    `;

                    totalAmount += parseFloat(daily.total_amount) || 0;
                    totalPaid += parseFloat(daily.paid_amount) || 0;
                    totalDebt += parseFloat(daily.debt_amount) || 0;
                });

                // Add total row
                html += `
                    <tr class="table-secondary fw-bold">
                        <td colspan="2" class="text-center">Tổng cộng</td>
                        <td class="text-center">${formatNumber(totalAmount)}</td>
                        <td class="text-center text-success">${formatNumber(totalPaid)}</td>
                        <td class="text-center text-danger">${formatNumber(totalDebt)}</td>
                    </tr>
                `;

                tableBody.innerHTML = html;
                document.getElementById('dailyOrdersCount').textContent = `Hiển thị ${dailyOrders.length} ngày`;
            }

            function renderInvoiceItems(invoiceItems) {
                const tableBody = document.getElementById('invoiceItemsTableBody');

                if (invoiceItems.length === 0) {
                    tableBody.innerHTML =
                        `<tr><td colspan="6" class="text-center text-muted py-4">Không có dữ liệu</td></tr>`;
                    return;
                }

                let html = '';
                let totalQuantity = 0,
                    totalSubtotal = 0;

                invoiceItems.forEach(item => {
                    html += `
                        <tr>
                            <td class="text-center">${formatDate(item.date)}</td>
                            <td class="text-center">${item.product_name}</td>
                            <td class="text-center">${item.product_unit_code}</td>
                            <td class="text-center"><span class="fw-semibold">${formatNumber(item.quantity)}</span></td>
                            <td class="text-center">${formatNumber(item.unit_price)}</td>
                            <td class="text-center fw-semibold">${formatNumber(item.subtotal)}</td>
                        </tr>
                    `;

                    totalQuantity += parseFloat(item.quantity) || 0;
                    totalSubtotal += parseFloat(item.subtotal) || 0;
                });

                // Add total row
                html += `
                    <tr class="table-secondary fw-bold">
                        <td colspan="3" class="text-center">Tổng cộng</td>
                        <td class="text-center text-danger">${formatNumber(totalQuantity)}</td>
                        <td class="text-center"></td>
                        <td class="text-center">${formatNumber(totalSubtotal)}</td>
                    </tr>
                `;

                tableBody.innerHTML = html;
            }

            function renderOrders(orders) {
                const tableBody = document.getElementById('ordersTableBody');

                if (orders.length === 0) {
                    tableBody.innerHTML =
                        `<tr><td colspan="9" class="text-center text-muted py-4">Không có dữ liệu</td></tr>`;
                    document.getElementById('ordersCount').textContent = 'Hiển thị 0 đơn hàng';
                    return;
                }

                let html = '';
                let totalGrand = 0,
                    totalPaid = 0,
                    totalDebt = 0;

                orders.forEach(order => {
                    const dt = formatDateTime(order.date);
                    const items = order.items || [];

                    let itemsHtml = '';
                    items.slice(0, 2).forEach(item => {
                        itemsHtml +=
                            `<div>${item.product_name}-${item.product_unit_code} (${formatNumber(item.quantity)} * ${formatNumber(item.unit_price)})</div>`;
                    });
                    if (items.length > 2) {
                        itemsHtml += `<small class="text-muted">...và ${items.length - 2} SP khác</small>`;
                    }

                    let saleStatusBadge = '';
                    if (order.sale_status === 'completed') {
                        saleStatusBadge =
                            '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Hoàn thành</span>';
                    } else if (order.sale_status === 'pending') {
                        saleStatusBadge =
                            '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Đang xử lý</span>';
                    } else if (order.sale_status === 'delivering') {
                        saleStatusBadge =
                            '<span class="badge bg-info"><i class="fas fa-truck me-1"></i>Đang vận chuyển</span>';
                    } else if (order.sale_status === 'delivery_failed') {
                        saleStatusBadge =
                            '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Thất bại</span>';
                    } else {
                        saleStatusBadge = `<span class="badge bg-secondary">${order.sale_status}</span>`;
                    }

                    let paymentStatusBadge = '';
                    if (['paid', 'dathanhtoan'].includes(order.payment_status)) {
                        paymentStatusBadge = '<span class="badge bg-success">Đã thanh toán</span>';
                    } else if (order.payment_status === 'partial') {
                        paymentStatusBadge =
                            '<span class="badge bg-warning text-dark">Thanh toán một phần</span>';
                    } else {
                        paymentStatusBadge = '<span class="badge bg-secondary">Chưa thanh toán</span>';
                    }

                    html += `
                        <tr class="order-row" style="cursor: pointer;" data-order-id="${order.order_id}">
                            <td class="text-center">
                                <div class="fw-semibold">${dt.date}</div>
                                <div class="text-muted small">${dt.time}</div>
                            </td>
                            <td class="text-center">
                                <span class="text-primary fw-semibold">${order.reference_no}</span>
                            </td>
                            <td class="text-center">${saleStatusBadge}</td>
                            <td class="text-center">${order.sales_name || ''}</td>
                            <td>${itemsHtml}</td>
                            <td class="text-center fw-semibold">${formatNumber(order.grand_total)}</td>
                            <td class="text-center text-success">${formatNumber(order.paid)}</td>
                            <td class="text-center text-danger">${formatNumber(order.debt)}</td>
                            <td class="text-center">${paymentStatusBadge}</td>
                        </tr>
                    `;

                    totalGrand += parseFloat(order.grand_total) || 0;
                    totalPaid += parseFloat(order.paid) || 0;
                    totalDebt += parseFloat(order.debt) || 0;
                });

                // Add total row
                html += `
                    <tr class="table-secondary fw-bold">
                        <td colspan="5" class="text-center">Tổng cộng</td>
                        <td class="text-center">${formatNumber(totalGrand)}</td>
                        <td class="text-center text-success">${formatNumber(totalPaid)}</td>
                        <td class="text-center text-danger">${formatNumber(totalDebt)}</td>
                        <td></td>
                    </tr>
                `;

                tableBody.innerHTML = html;
                document.getElementById('ordersCount').textContent = `Hiển thị ${orders.length} đơn hàng`;

                // Attach click event to order rows
                attachOrderRowClickEvents();
            }

            function renderPayments(payments) {
                const tableBody = document.getElementById('paymentsTableBody');

                if (payments.length === 0) {
                    tableBody.innerHTML =
                        `<tr><td colspan="6" class="text-center text-muted py-4">Không có dữ liệu</td></tr>`;
                    document.getElementById('paymentsTotalAmount').innerHTML =
                        'Tổng đã thanh toán: <span class="fw-bold text-success">0đ</span>';
                    return;
                }

                let html = '';
                let totalAmount = 0;

                payments.forEach(payment => {
                    let paidByBadge = '';
                    if (payment.paid_by === 'cash') {
                        paidByBadge =
                            '<span class="badge bg-success"><i class="fas fa-money-bill-wave me-1"></i>Tiền mặt</span>';
                    } else if (['bank', 'transfer'].includes(payment.paid_by)) {
                        paidByBadge =
                            '<span class="badge bg-primary"><i class="fas fa-university me-1"></i>Chuyển khoản</span>';
                    } else {
                        paidByBadge = `<span class="badge bg-secondary">${payment.paid_by}</span>`;
                    }

                    html += `
                        <tr>
                            <td><span class="fw-semibold">${payment.reference_no}</span></td>
                            <td><a href="#" class="text-decoration-none">${payment.sale_reference}</a></td>
                            <td>${formatDate(payment.date)}</td>
                            <td class="fw-bold text-success">${formatNumber(payment.amount)}đ</td>
                            <td>${paidByBadge}</td>
                            <td>${payment.created_by || ''}</td>
                        </tr>
                    `;

                    totalAmount += parseFloat(payment.amount) || 0;
                });

                tableBody.innerHTML = html;
                document.getElementById('paymentsTotalAmount').innerHTML =
                    `Tổng đã thanh toán: <span class="fw-bold text-success">${formatNumber(totalAmount)}đ</span>`;
            }

            // ==========================================
            // ORDER DETAIL MODAL FUNCTIONS
            // ==========================================

            const orderDetailApiUrl = "{{ url('/customer/orders/api') }}";
            let orderDetailModal = null;

            // Initialize modal
            orderDetailModal = new bootstrap.Modal(document.getElementById('orderDetailModal'));

            // Attach click events to order rows (for initial page load)
            attachOrderRowClickEvents();

            function attachOrderRowClickEvents() {
                document.querySelectorAll('.order-row').forEach(row => {
                    row.addEventListener('click', function(e) {
                        e.preventDefault();
                        const orderId = this.getAttribute('data-order-id');
                        if (orderId) {
                            showOrderDetailModal(orderId);
                        }
                    });
                });
            }

            function showOrderDetailModal(orderId) {
                // Show loading, hide content
                document.getElementById('orderModalLoading').style.display = 'block';
                document.getElementById('orderModalContent').style.display = 'none';

                // Show modal
                orderDetailModal.show();

                // Fetch order detail
                fetch(`${orderDetailApiUrl}/${orderId}/detail`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            populateOrderModal(result.data);
                            document.getElementById('orderModalLoading').style.display = 'none';
                            document.getElementById('orderModalContent').style.display = 'block';
                        } else {
                            alert(result.message || 'Không thể tải chi tiết đơn hàng');
                            orderDetailModal.hide();
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching order detail:', error);
                        alert('Lỗi khi tải chi tiết đơn hàng. Vui lòng thử lại.');
                        orderDetailModal.hide();
                    });
            }

            function populateOrderModal(data) {
                const {
                    order,
                    source,
                    customerInfo,
                    orderItems,
                    orderPromotions,
                    groupedGiftItems
                } = data;

                // Order info
                document.getElementById('modalOrderReference').textContent = `#${order.reference_no}`;
                document.getElementById('modalOrderNo').textContent = `#${order.reference_no}`;
                document.getElementById('modalOrderDate').textContent = formatOrderDate(order.date);

                // Status badge
                let statusHtml = '';
                if (source === 'customer') {
                    if (order.sync_status === 'pending') {
                        statusHtml =
                            '<span class="badge bg-warning"><i class="fas fa-clock me-1"></i>Đơn tạm</span>';
                    } else if (order.sync_status === 'completed') {
                        statusHtml =
                            '<span class="badge bg-info"><i class="fas fa-file-alt me-1"></i>Đơn mới</span>';
                    } else {
                        statusHtml = `<span class="badge bg-secondary">${order.sync_status}</span>`;
                    }
                } else {
                    if (order.sale_status === 'pending') {
                        statusHtml =
                            '<span class="badge bg-warning"><i class="fas fa-hourglass-half me-1"></i>Đang xử lý</span>';
                    } else if (order.sale_status === 'delivering') {
                        statusHtml =
                            '<span class="badge bg-primary"><i class="fas fa-shipping-fast me-1"></i>Đang giao</span>';
                    } else if (order.sale_status === 'completed') {
                        statusHtml =
                            '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Hoàn thành</span>';
                    } else if (order.sale_status === 'delivery_failed') {
                        statusHtml =
                            '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Thất bại</span>';
                    } else {
                        statusHtml = `<span class="badge bg-secondary">${order.sale_status}</span>`;
                    }
                }
                document.getElementById('modalOrderStatus').innerHTML = statusHtml;

                // Sales name (only for ERP orders)
                const salesRow = document.getElementById('modalSalesRow');
                if (source === 'erp' && order.sales_name) {
                    salesRow.style.display = 'flex';
                    document.getElementById('modalSalesName').textContent = order.sales_name;
                } else {
                    salesRow.style.display = 'none';
                }

                // Payment status
                let paymentHtml = '';
                if (source === 'erp') {
                    if (order.payment_status === 'paid') {
                        paymentHtml =
                            '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Đã thanh toán</span>';
                    } else {
                        paymentHtml =
                            '<span class="badge bg-warning text-dark"><i class="fas fa-credit-card me-1"></i>Công nợ</span>';
                    }
                } else {
                    paymentHtml =
                        '<span class="badge bg-warning text-dark"><i class="fas fa-credit-card me-1"></i>Chưa thanh toán</span>';
                }
                document.getElementById('modalPaymentStatus').innerHTML = paymentHtml;

                // Customer info
                document.getElementById('modalCustomerName').textContent = customerInfo?.name || '';
                document.getElementById('modalCustomerCompany').textContent = customerInfo?.company || '';
                document.getElementById('modalCustomerPhone').textContent = customerInfo?.phone || '';
                document.getElementById('modalCustomerEmail').textContent = customerInfo?.email || '';
                document.getElementById('modalCustomerAddress').textContent = customerInfo?.full_address || '';

                // Order items
                let itemsHtml = '';
                if (orderItems && orderItems.length > 0) {
                    orderItems.forEach((item, index) => {
                        itemsHtml += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <div class="fw-semibold text-dark">${item.product_name || 'N/A'}</div>
                                        <small class="text-muted">
                                            Mã: ${item.product_code || 'N/A'}
                                            ${item.product_unit_code ? `| ${item.product_unit_code}` : ''}
                                        </small>
                                        ${renderItemPromotions(item.item_promotions, 'product')}
                                        ${renderItemPromotions(item.batch_date_promotions, 'batch_date')}
                                    </div>
                                </td>
                                <td class="text-center fw-semibold">${formatNumber(item.quantity)}</td>
                                <td class="text-center">${formatNumber(item.unit_price)}đ</td>
                                <td class="text-center">${item.item_tax > 0 ? formatNumber(item.item_tax) + 'đ' : '0'}</td>
                                <td class="text-center">
                                    ${item.item_discount > 0 ? '<span class="text-danger">-' + formatNumber(item.item_discount) + 'đ</span>' : '0'}
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    ${formatNumber(item.subtotal || item.quantity * item.unit_price)}đ
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    itemsHtml = `
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0">Không có sản phẩm nào</p>
                            </td>
                        </tr>
                    `;
                }
                document.getElementById('modalOrderItems').innerHTML = itemsHtml;

                // Order promotions (only for ERP)
                const orderPromotionsSection = document.getElementById('modalOrderPromotions');
                if (source === 'erp' && orderPromotions && orderPromotions.length > 0) {
                    let promoHtml = '';
                    orderPromotions.forEach(promo => {
                        promoHtml += `
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <div class="fw-semibold text-primary">${promo.promotion_code}</div>
                                        <div class="text-dark">${promo.promotion_name}</div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <span class="badge bg-warning text-dark">
                                            Giảm ${parseFloat(promo.discount_percent || 0).toFixed(2)}%
                                        </span>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <div class="fw-bold text-success">
                                            -${formatNumber(promo.discount_total)}đ
                                        </div>
                                    </div>
                                </div>
                                ${renderPromotionGifts(promo.gifts)}
                            </div>
                        `;
                    });
                    document.getElementById('modalOrderPromotionsList').innerHTML = promoHtml;
                    orderPromotionsSection.style.display = 'block';
                } else {
                    orderPromotionsSection.style.display = 'none';
                }

                // Gift items (only for ERP)
                const giftItemsSection = document.getElementById('modalGiftItems');
                if (source === 'erp' && groupedGiftItems && groupedGiftItems.length > 0) {
                    let giftHtml = '';
                    groupedGiftItems.forEach((gift, index) => {
                        giftHtml += `
                            <tr>
                                <td>${index + 1}</td>
                                <td><span class="badge bg-success">${gift.product_code}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-gift text-success me-2"></i>
                                        <span class="fw-semibold">${gift.product_name}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info">${formatNumber(gift.quantity)}</span>
                                </td>
                            </tr>
                        `;
                    });
                    document.getElementById('modalGiftItemsList').innerHTML = giftHtml;
                    giftItemsSection.style.display = 'block';
                } else {
                    giftItemsSection.style.display = 'none';
                }

                // Order note
                const noteSection = document.getElementById('modalOrderNote');
                if (source === 'erp' && order.note) {
                    document.getElementById('modalOrderNoteText').textContent = order.note;
                    noteSection.style.display = 'block';
                } else {
                    noteSection.style.display = 'none';
                }

                // Grand total
                document.getElementById('modalGrandTotal').textContent = formatNumber(order.grand_total) + 'đ';

                // Paid section (only for ERP with paid amount)
                const paidSection = document.getElementById('modalPaidSection');
                if (source === 'erp' && order.paid && order.paid > 0) {
                    document.getElementById('modalPaidAmount').textContent = formatNumber(order.paid) + 'đ';
                    document.getElementById('modalRemainingAmount').textContent = formatNumber(order.grand_total -
                        order.paid) + 'đ';
                    paidSection.style.display = 'block';
                } else {
                    paidSection.style.display = 'none';
                }
            }

            function renderItemPromotions(promotions, type) {
                if (!promotions || promotions.length === 0) return '';

                let html = '';
                const bgClass = type === 'batch_date' ? 'batch-date' : '';
                const icon = type === 'batch_date' ? 'fa-calendar-alt' : 'fa-gift';

                promotions.forEach(promo => {
                    html += `
                        <div class="product-promotion mt-2 ${bgClass}">
                            <div class="d-flex align-items-start">
                                <i class="fas ${icon} text-warning me-2 mt-1"></i>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold text-warning" style="font-size: 0.85rem;">
                                        ${promo.promotion_name} (${promo.promotion_code})
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        ${promo.summary_text || ''}
                                    </div>
                                    ${renderPromotionGifts(promo.gifts)}
                                </div>
                            </div>
                        </div>
                    `;
                });
                return html;
            }

            function renderPromotionGifts(gifts) {
                if (!gifts || gifts.length === 0) return '';

                let html = '<div class="mt-1">';
                gifts.forEach(gift => {
                    html += `
                        <span class="gift-badge">
                            🎁 ${gift.product_name || 'Quà tặng'} (${formatNumber(gift.quantity || 0)})
                        </span>
                    `;
                });
                html += '</div>';
                return html;
            }

            function formatOrderDate(dateStr) {
                if (!dateStr) return 'N/A';
                const date = new Date(dateStr);
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');
                return `${day}/${month}/${year} lúc ${hours}:${minutes}`;
            }

            // ==========================================
            // END ORDER DETAIL MODAL FUNCTIONS
            // ==========================================

            // Handle browser back/forward
            window.addEventListener('popstate', function(e) {
                if (e.state && e.state.tab) {
                    const tabLink = document.querySelector(`[data-tab="${e.state.tab}"]`);
                    if (tabLink) {
                        tabLink.click();
                    }
                }
            });

            // Payment button handlers
            document.querySelectorAll('.btn-warning').forEach(btn => {
                if (btn.querySelector('.fa-credit-card')) {
                    btn.addEventListener('click', function() {
                        const paymentModal = new bootstrap.Modal(document.getElementById(
                            'paymentModal'));
                        paymentModal.show();
                    });
                }
            });

            // View detail button handlers
            document.querySelectorAll('.btn-outline-primary').forEach(btn => {
                if (btn.querySelector('.fa-eye')) {
                    btn.addEventListener('click', function() {
                        const detailModal = new bootstrap.Modal(document.getElementById(
                            'invoiceDetailModal'));
                        detailModal.show();
                    });
                }
            });

            // Download button handlers
            document.querySelectorAll('.btn-outline-secondary').forEach(btn => {
                if (btn.querySelector('.fa-download')) {
                    btn.addEventListener('click', function() {
                        alert('Đang tải xuống hóa đơn...');
                    });
                }
            });

            // Master checkbox
            document.querySelectorAll('th input[type="checkbox"]').forEach(masterCheckbox => {
                masterCheckbox.addEventListener('change', function() {
                    const table = this.closest('table');
                    const checkboxes = table.querySelectorAll('tbody input[type="checkbox"]');
                    checkboxes.forEach(cb => {
                        cb.checked = this.checked;
                    });
                });
            });
        });
    </script>

    <style>
        /* Custom table padding */
        .table td,
        .table th {
            padding: 10px !important;
        }
    </style>

@endsection
