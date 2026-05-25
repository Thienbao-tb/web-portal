@extends('admin.layouts.app')
@section('title', 'Thống kê khách hàng')

@section('styles')
    <style>
        /* Stat Cards */
        .stat-card {
            padding: 10px;
            color: white;
            text-align: center;
            margin-bottom: 15px;
            border-radius: 0;
            min-height: 90px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .stat-card>div {
            font-size: 18px;
            font-weight: bold;
        }

        .stat-group {
            display: flex;
            gap: 0;
            margin-bottom: 15px;
        }

        .stat-group .stat-card {
            flex: 1;
            margin-bottom: 0;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-group .stat-card:last-child {
            border-right: none;
        }

        .stat-group .stat-card:first-child {
            border-radius: 5px 0 0 5px;
        }

        .stat-group .stat-card:last-child {
            border-radius: 0 5px 5px 0;
        }

        .stat-group.single .stat-card {
            border-radius: 5px;
        }

        .stat-card.blue {
            background-color: #428BCA;
        }

        .stat-card.green {
            background-color: #78cd51;
        }

        .stat-card.red {
            background-color: #fa603d;
        }

        .stat-card.light-blue {
            background-color: #5bc0de;
        }

        .stat-card h3 {
            font-size: 28px;
            font-weight: bold;
            margin: 0 0 5px 0;
        }

        .stat-card p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        /* Navigation Tabs */
        .nav-tabs {
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .nav-tabs .nav-link {
            color: #666;
            border: 1px solid #ddd;
            margin-right: 2px;
        }

        .nav-tabs .nav-link.active {
            background-color: #3498db;
            color: white;
            border-color: #3498db;
        }

        /* Report Header */
        .report-header {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }

        .report-header h5 {
            margin: 0;
            color: #3498db;
        }

        /* Action Buttons */
        .action-buttons {
            margin-bottom: 15px;
        }

        .action-buttons button {
            margin-right: 5px;
        }

        .search-box {
            max-width: 300px;
            float: right;
        }

        /* Pagination */
        .pagination {
            margin-top: 15px;
        }

        /* Table Responsive Container */
        .table-responsive {
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Style chung cho tất cả tables trong các tab */
        #theo-ngay .table,
        #hoa-don .table,
        #don-hang .table {
            font-size: 13px;
            margin-bottom: 0;
        }

        #theo-ngay .table-bordered,
        #hoa-don .table-bordered,
        #don-hang .table-bordered {
            border: 1px solid #dee2e6;
        }

        #theo-ngay .table-bordered th,
        #theo-ngay .table-bordered td,
        #hoa-don .table-bordered th,
        #hoa-don .table-bordered td,
        #don-hang .table-bordered th,
        #don-hang .table-bordered td {
            border: 1px solid #dee2e6;
            padding: 10px 8px;
            vertical-align: middle;
        }

        #theo-ngay .table thead th,
        #hoa-don .table thead th,
        #don-hang .table thead th {
            background-color: #e9ecef;
            font-weight: 900;
            color: #495057;
            white-space: nowrap;
        }

        #theo-ngay .table tbody tr:hover,
        #hoa-don .table tbody tr:hover,
        #don-hang .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        #theo-ngay .table tbody tr:nth-child(even),
        #hoa-don .table tbody tr:nth-child(even),
        #don-hang .table tbody tr:nth-child(even) {
            background-color: #fafbfc;
        }

        #theo-ngay .total-row,
        #hoa-don .total-row,
        #don-hang .total-row {
            font-weight: bold;
            background-color: #e3f2fd !important;
            border-top: 2px solid #2196f3;
        }

        #theo-ngay .total-row:hover,
        #hoa-don .total-row:hover,
        #don-hang .total-row:hover {
            background-color: #e3f2fd !important;
        }

        #theo-ngay .text-right,
        #hoa-don .text-right,
        #don-hang .text-right {
            text-align: right !important;
        }

        #theo-ngay .text-center,
        #hoa-don .text-center,
        #don-hang .text-center {
            text-align: center !important;
        }

        /* Style riêng cho badge trong tab đơn hàng */
        #don-hang .badge {
            padding: 5px 10px;
            font-size: 11px;
        }

        #don-hang .badge-success {
            background-color: #28a745;
        }

        #don-hang .badge-warning {
            background-color: #6c757d;
        }

        /* Date Filter Styles */
        .date-filter {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #e9ecef;
        }

        .date-filter .form-inline {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 30px;
        }

        .date-filter .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 0;
        }

        .date-filter label {
            margin-bottom: 0;
            font-weight: 500;
            color: #495057;
        }

        .date-filter input[type="date"] {
            padding: 5px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        @media (max-width: 768px) {
            .date-filter .form-inline {
                flex-direction: column;
                align-items: flex-start;
            }

            .date-filter .form-group {
                width: 100%;
                margin-bottom: 10px;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {

            #theo-ngay .table,
            #hoa-don .table,
            #don-hang .table {
                font-size: 12px;
            }

            #theo-ngay .table-bordered th,
            #theo-ngay .table-bordered td,
            #hoa-don .table-bordered th,
            #hoa-don .table-bordered td,
            #don-hang .table-bordered th,
            #don-hang .table-bordered td {
                padding: 8px 6px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <h4 class="mb-4">Thống Kê Khách Hàng</h4>

        <!-- Statistics Cards Row 1 -->
        <div class="row">
            <div class="col-md-6">
                <div class="stat-group">
                    <div class="stat-card blue">
                        <div>{{ number_format($totalAmount, 0, ',', '.') }}</div>
                        <p>Tiền Mua</p>
                    </div>
                    <div class="stat-card green">
                        <div>{{ number_format($totalPaid, 0, ',', '.') }}</div>
                        <p>Tổng Thanh Toán</p>
                    </div>
                    <div class="stat-card red">
                        <div>{{ number_format($totalDebt, 0, ',', '.') }}</div>
                        <p>Tổng Nợ</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stat-group single">
                    <div class="stat-card blue">
                        <div>{{ $totalOrders }}</div>
                        <p>Tổng Bán Hàng</p>
                    </div>
                </div>
            </div>
            {{-- <div class="col-md-2">
                <div class="stat-group single">
                    <div class="stat-card light-blue">
                        <div>0</div>
                        <p>Tổng báo giá</p>
                    </div>
                </div>
            </div> --}}
            {{-- <div class="col-md-2">
                <div class="stat-group single">
                    <div class="stat-card red">
                        <div>0</div>
                        <p>Nợ ban đầu</p>
                    </div>
                </div>
            </div> --}}
        </div>

        <!-- Statistics Cards Row 2 -->
        {{-- <div class="row">
            <div class="col-md-6">
                <div class="stat-group">
                    <div class="stat-card blue">
                        <div>0</div>
                        <p>Tiền Trả Hàng</p>
                    </div>
                    <div class="stat-card green">
                        <div>0</div>
                        <p>Tổng thanh toán</p>
                    </div>
                    <div class="stat-card red">
                        <div>0</div>
                        <p>Tổng nợ</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stat-group single">
                    <div class="stat-card red">
                        <div>0</div>
                        <p>Tổng trả hàng</p>
                    </div>
                </div>
            </div>
        </div> --}}

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'theo-ngay' ? 'active' : '' }}" data-toggle="tab" href="#theo-ngay"
                    data-tab="theo-ngay">Theo Ngày</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'hoa-don' ? 'active' : '' }}" data-toggle="tab" href="#hoa-don"
                    data-tab="hoa-don">Hóa Đơn Công Nợ</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'don-hang' ? 'active' : '' }}" data-toggle="tab" href="#don-hang"
                    data-tab="don-hang">Đơn Hàng</a>
            </li>
            {{-- <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#thu-hoi">Thu hồi</a>
            </li> --}}
            {{-- <li class="nav-item">
                <a class="nav-link {{ $tab === 'thanh-toan' ? 'active' : '' }}" data-toggle="tab" href="#thanh-toan"
                    data-tab="thanh-toan">Các khoản thanh toán</a>
            </li> --}}
            {{-- <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#bao-gia">Báo giá</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#dat-coc">Đặt cọc</a>
            </li> --}}
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <div id="theo-ngay" class="tab-pane fade {{ $tab === 'theo-ngay' ? 'show active' : '' }}">
                <div class="report-header">
                    <h5><i class="fas fa-heart"></i> Báo Cáo Mua Hàng - Thanh Toán Theo Ngày</h5>
                </div>

                <!-- Date Filter -->
                <div class="date-filter mb-3">
                    <form id="filterFormTheoNgay" class="form-inline">

                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;"
                            style="margin-right: 30px ">
                            <label style="min-width: 80px" for="startDate" class="mr-2">Từ ngày:</label>
                            <input type="date" class="form-control form-control-sm" id="startDate" name="start_date"
                                value="{{ request('start_date') }}">
                        </div>
                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;"
                            style="margin-right: 30px ">
                            <label style="min-width: 80px" for="endDate" class="mr-2">Đến ngày:</label>
                            <input type="date" class="form-control form-control-sm" id="endDate" name="end_date"
                                value="{{ request('end_date') }}">
                        </div>
                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;"
                            style="margin-right: 30px ">
                            <label style="min-width: 80px" for="paymentStatus" class="mr-2">Trạng thái:</label>
                            <select class="form-control form-control-sm" id="paymentStatus" name="payment_status">
                                <option value="" {{ request('payment_status') == '' ? 'selected' : '' }}>Tất cả
                                </option>
                                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Đã thanh
                                    toán</option>
                                <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Còn nợ
                                </option>
                            </select>
                        </div>
                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;"
                            style="margin-right: 30px ">
                            <label style="min-width: 80px" for="warehouseId" class="mr-2">Chi nhánh:</label>
                            <select class="form-control form-control-sm" id="warehouseId" name="warehouse_id">
                                <option value="">Tất cả</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}"
                                        {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                        {{ $warehouse->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm" style="width: 100px;">
                            <i class="fa fa-filter" style="margin-right: 6px"></i> Lọc
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" style="width: 100px;" id="btnResetFilter">
                            <i class="fa fa-refresh" style="margin-right: 6px"></i> Đặt lại
                        </button>
                    </form>
                </div>

                <div style="display: flex;justify-content: flex-end">
                    <div class="action-buttons">
                        <button class="btn btn-xl btn-outline-primary btn-export" data-type="excel" data-bs-toggle="tooltip"
                            data-bs-placement="top" title="Xuất file Excel">
                            <i class="icon fa fa-file-excel-o"></i>
                        </button>

                        <button class="btn btn-xl btn-outline-primary btn-export" data-type="pdf"
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Xuất file PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 110px;">Ngày</th>
                                <th class="text-center" style="width: 220px;">Kho</th>
                                <th class="text-center">Sản phẩm</th>
                                <th class="text-center" style="width: 130px;">Mua hàng</th>
                                <th class="text-center" style="width: 130px;">Thanh toán</th>
                                <th class="text-center" style="width: 130px;">Còn nợ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ordersByDayWarehouse as $group)
                                <tr>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($group['ngay'])->format('d/m/Y') }}
                                    </td>
                                    <td class="text-center">{{ $group['warehouse_name'] }}</td>
                                    <td>
                                        @foreach ($group['items'] as $item)
                                            {{ $item['product_name'] }}
                                            @if (!empty($item['product_unit_code']))
                                                ({{ $item['product_unit_code'] }})
                                            @endif
                                            {{ (int) $item['quantity'] }}*{{ number_format($item['unit_price'], 0, ',', '.') }}
                                            = {{ number_format($item['subtotal'], 0, ',', '.') }}<br>
                                        @endforeach
                                    </td>
                                    <td class="text-center" style="font-weight: bold">
                                        {{ number_format($group['tien_mua'], 0, ',', '.') }}</td>
                                    <td class="text-center" style="color:green;font-weight: bold">
                                        {{ number_format($group['da_thanh_toan'], 0, ',', '.') }}</td>
                                    <td class="text-center" style="color:red;font-weight: bold">
                                        {{ number_format($group['chua_thanh_toan'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Không có dữ liệu</td>
                                </tr>
                            @endforelse

                            @if ($ordersByDayWarehouse->count() > 0)
                                <tr class="total-row">
                                    <td colspan="3" class="text-center"><strong>Tổng</strong></td>
                                    <td class="text-center">
                                        <strong>{{ number_format($totalAmount, 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-center"><strong>{{ number_format($totalPaid, 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-center"><strong>{{ number_format($totalDebt, 0, ',', '.') }}</strong>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span>Hiển thị
                            <select class="form-control form-control-sm d-inline-block" style="width: auto;">
                                <option>10</option>
                                <option>25</option>
                                <option>50</option>
                                <option>100</option>
                            </select>
                        </span>
                    </div>
                    <div>
                        <span>Hiển thị {{ $ordersByDayWarehouse->count() }} của
                            {{ $ordersByDayWarehouse->count() }}</span>
                    </div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">
                                    < Trước</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item disabled"><a class="page-link" href="#">Kế tiếp ></a></li>
                        </ul>
                    </nav>
                </div>
            </div>

            <!-- Tab Hóa Đơn -->
            <div id="hoa-don" class="tab-pane fade {{ $tab === 'hoa-don' ? 'show active' : '' }}">
                <div class="report-header">
                    <h5><i class="fas fa-file-invoice-dollar"></i> Báo Cáo Mua Hàng Theo Ngày</h5>
                </div>

                <!-- Date Filter -->
                <div class="date-filter mb-3">
                    <form id="filterFormHoaDon" class="form-inline">
                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;">
                            <label style="min-width: 80px" for="startDateHoaDon" class="mr-2">Từ ngày:</label>
                            <input type="date" class="form-control form-control-sm" id="startDateHoaDon"
                                name="start_date" value="{{ $tab === 'hoa-don' ? request('start_date') : '' }}">
                        </div>
                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;">
                            <label style="min-width: 80px" for="endDateHoaDon" class="mr-2">Đến ngày:</label>
                            <input type="date" class="form-control form-control-sm" id="endDateHoaDon"
                                name="end_date" value="{{ $tab === 'hoa-don' ? request('end_date') : '' }}">
                        </div>
                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;">
                            <label style="min-width: 80px" for="warehouseIdHoaDon" class="mr-2">Chi nhánh:</label>
                            <select class="form-control form-control-sm" id="warehouseIdHoaDon" name="warehouse_id">
                                <option value="">Tất cả</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}"
                                        {{ $tab === 'hoa-don' && request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                        {{ $warehouse->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm" style="width: 100px;">
                            <i class="fa fa-filter" style="margin-right: 6px"></i> Lọc
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" style="width: 100px;"
                            id="btnResetFilterHoaDon">
                            <i class="fa fa-refresh" style="margin-right: 6px"></i> Đặt lại
                        </button>
                    </form>
                </div>

                <div style="display: flex;justify-content: flex-end">
                    <div class="action-buttons">
                        <button class="btn btn-xl btn-outline-primary btn-export" data-type="excel"
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Xuất file Excel">
                            <i class="icon fa fa-file-excel-o"></i>
                        </button>

                        <button class="btn btn-xl btn-outline-primary btn-export" data-type="pdf"
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Xuất file PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 110px;">Ngày</th>
                                <th style="width: 220px;">Kho</th>
                                <th>Tên sản phẩm</th>
                                <th style="width: 90px;" class="text-center">ĐVT</th>
                                <th class="text-center" style="width: 90px;">Số lượng</th>
                                <th class="text-right" style="width: 130px;">Giá bán</th>
                                <th class="text-right" style="width: 130px;">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($debtInvoices as $invoice)
                                @foreach ($invoice['items'] as $item)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($invoice['order_date'])->format('d/m/Y') }}</td>
                                        <td>{{ $invoice['warehouse_name'] ?? 'N/A' }}</td>
                                        <td>{{ $item['product_name'] }}</td>
                                        <td class="text-center">{{ $item['product_unit_code'] ?? '-' }}</td>
                                        <td class="text-center">{{ (int) $item['quantity'] }}</td>
                                        <td class="text-right">{{ number_format($item['unit_price'], 0, ',', '.') }}</td>
                                        <td class="text-right">
                                            {{ number_format((int) $item['quantity'] * (float) $item['unit_price'], 0, ',', '.') }}
                                        </td>
                                        {{-- <td class="text-right">{{ number_format($item['subtotal'], 0, ',', '.') }}</td> --}}
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Không có dữ liệu</td>
                                </tr>
                            @endforelse

                            @if ($debtInvoices->count() > 0)
                                <tr class="total-row">
                                    <td colspan="4" class="text-right"><strong>Tổng cộng</strong></td>
                                    <td class="text-center">
                                        <strong>{{ $debtInvoices->sum(fn($inv) => $inv['total_quantity']) }}</strong>
                                    </td>
                                    <td></td>
                                    <td class="text-right">
                                        <strong>{{ number_format($debtInvoices->flatMap(fn($inv) => $inv['items'])->sum(fn($item) => $item['quantity'] * $item['unit_price']), 0, ',', '.') }}</strong>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span>Hiển thị
                            <select class="form-control form-control-sm d-inline-block" style="width: auto;">
                                <option>10</option>
                                <option>25</option>
                                <option>50</option>
                                <option>100</option>
                            </select>
                        </span>
                    </div>
                    <div>
                        <span>Hiển thị {{ $debtInvoices->count() }} của {{ $debtInvoices->count() }}</span>
                    </div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">
                                    < Trước</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item disabled"><a class="page-link" href="#">Kế tiếp ></a></li>
                        </ul>
                    </nav>
                </div>
            </div>

            <!-- Tab Đơn Hàng -->
            <div id="don-hang" class="tab-pane fade {{ $tab === 'don-hang' ? 'show active' : '' }}">
                <div class="report-header">
                    <h5><i class="fas fa-heart"></i> Báo Cáo Bán Hàng Của Khách Hàng</h5>
                </div>

                <!-- Date Filter -->
                <div class="date-filter mb-3">
                    <form id="filterFormDonHang" class="form-inline">
                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;">
                            <label style="min-width: 80px" for="startDateDonHang" class="mr-2">Từ ngày:</label>
                            <input type="date" class="form-control form-control-sm" id="startDateDonHang"
                                name="start_date" value="{{ $tab === 'don-hang' ? request('start_date') : '' }}">
                        </div>
                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;">
                            <label style="min-width: 80px" for="endDateDonHang" class="mr-2">Đến ngày:</label>
                            <input type="date" class="form-control form-control-sm" id="endDateDonHang"
                                name="end_date" value="{{ $tab === 'don-hang' ? request('end_date') : '' }}">
                        </div>
                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;">
                            <label style="min-width: 80px" for="paymentStatusDonHang" class="mr-2">Trạng thái:</label>
                            <select class="form-control form-control-sm" id="paymentStatusDonHang" name="payment_status">
                                <option value=""
                                    {{ $tab === 'don-hang' && request('payment_status') == '' ? 'selected' : '' }}>Tất cả
                                </option>
                                <option value="paid"
                                    {{ $tab === 'don-hang' && request('payment_status') == 'paid' ? 'selected' : '' }}>Đã
                                    thanh toán</option>
                                <option value="unpaid"
                                    {{ $tab === 'don-hang' && request('payment_status') == 'unpaid' ? 'selected' : '' }}>
                                    Còn nợ</option>
                            </select>
                        </div>
                        <div class="form-group mr-2"
                            style="display: flex;flex-direction: column;align-items: flex-start;gap: 4px;">
                            <label style="min-width: 80px" for="warehouseIdDonHang" class="mr-2">Chi nhánh:</label>
                            <select class="form-control form-control-sm" id="warehouseIdDonHang" name="warehouse_id">
                                <option value="">Tất cả</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}"
                                        {{ $tab === 'don-hang' && request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                        {{ $warehouse->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm" style="width: 100px;">
                            <i class="fa fa-filter" style="margin-right: 6px"></i> Lọc
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" style="width: 100px;"
                            id="btnResetFilterDonHang">
                            <i class="fa fa-refresh" style="margin-right: 6px"></i> Đặt lại
                        </button>
                    </form>
                </div>

                <div style="display: flex;justify-content: flex-end">
                    <div class="action-buttons">
                        <button class="btn btn-xl btn-outline-primary btn-export" data-type="excel"
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Xuất file Excel">
                            <i class="icon fa fa-file-excel-o"></i>
                        </button>

                        <button class="btn btn-xl btn-outline-primary btn-export" data-type="pdf"
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Xuất file PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th style="text-align: center; width: 130px;">Ngày</th>
                                <th style="text-align: center;width: 120px;">Mã đơn hàng</th>
                                <th style="text-align: center;width: 180px;">Kho</th>
                                <th style="text-align: center;width: 120px;">ĐVGH</th>
                                <th style="text-align: center;width: 150px;">Người bán hàng</th>
                                <th style ="text-align: center;">Sản phẩm (SL)</th>
                                <th style="text-align: center; width: 130px;">Tổng cộng</th>
                                <th style="text-align: center; width: 130px;">Đã thanh toán</th>
                                <th style="text-align: center; width: 130px;">Dư nợ</th>
                                <th style="text-align: center; width: 150px;">Trạng thái TT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $statusText = [
                                    'new_order' => 'Mới đặt hàng',
                                    'pending' => 'Đang xử lý',
                                    'delivering' => 'Đang vận chuyển',
                                    'completed' => 'Hoàn thành',
                                    'delivery_failed' => 'Giao hàng thất bại',
                                ];
                            @endphp
                            @forelse($orders as $order)
                                <tr>
                                    <td style="text-align: center">
                                        {{ \Carbon\Carbon::parse($order['order_date'])->format('d/m/Y H:i:s') }}</td>
                                    <td style="text-align: center">{{ $order['reference_no'] }}</td>
                                    <td style="text-align: center">{{ $order['warehouse_name'] }}</td>
                                    <td style="text-align: center">
                                        <strong>{{ $statusText[$order['sale_status'] ?? ''] ?? '-' }}</strong>
                                    </td>
                                    <td style="text-align: center">{{ $order['created_by'] }}</td>
                                    <td>
                                        @foreach ($order['items'] as $item)
                                            <div class="mb-1">
                                                {{ $item['product_name'] }}
                                                @if (!empty($item['product_unit_code']))
                                                    ({{ (int) $item['quantity'] }} *
                                                    {{ number_format($item['unit_price'], 0, ',', '.') }})
                                                @else
                                                    ({{ (int) $item['quantity'] }})
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                    <td class="text-center" style ="font-weight: bold;">
                                        {{ number_format($order['grand_total'], 0, ',', '.') }}</td>
                                    <td class="text-center" style="font-weight: bold;color:green">
                                        {{ number_format($order['paid'], 0, ',', '.') }}</td>
                                    <td class="text-center" style ="font-weight: bold; color:red;">
                                        {{ number_format($order['debt'], 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @if ($order['payment_status'] === 'paid')
                                            <span class="badge badge-success">Đã thanh toán</span>
                                        @elseif ($order['payment_status'] === 'chuathanhtoan')
                                            <span class="badge badge-warning">Chưa thanh toán</span>
                                        @else
                                            <span class="badge badge-secondary">Từng phần</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">Không có dữ liệu</td>
                                </tr>
                            @endforelse

                            @if (isset($orders) && $orders->count() > 0)
                                <tr class="total-row">
                                    <td colspan="6" class="text-center"><strong>Tổng</strong></td>
                                    <td class="text-center">
                                        <strong>{{ number_format($orders->sum('grand_total'), 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <strong>{{ number_format($orders->sum('paid'), 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <strong>{{ number_format($orders->sum('debt'), 0, ',', '.') }}</strong>
                                    </td>
                                    <td></td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span>Hiển thị
                            <select class="form-control form-control-sm d-inline-block" style="width: auto;">
                                <option>10</option>
                                <option>25</option>
                                <option>50</option>
                                <option>100</option>
                            </select>
                        </span>
                    </div>
                    <div>
                        <span>Hiển thị {{ $orders->count() ?? 0 }} của {{ $orders->count() ?? 0 }}</span>
                    </div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">
                                    < Trước</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item disabled"><a class="page-link" href="#">Kế tiếp ></a></li>
                        </ul>
                    </nav>
                </div>
            </div>







            <!-- Các tab khác -->
            <div id="thu-hoi" class="tab-pane fade">
                <p class="text-center mt-4">Nội dung Thu hồi</p>
            </div>
            <!-- Tab Thanh Toán -->
            <div id="thanh-toan" class="tab-pane fade" style="display:none">
                <div class="report-header">
                    <h5><i class="fas fa-money-bill-wave"></i> Các khoản thanh toán</h5>
                </div>

                <div class="action-buttons">
                    <button class="btn btn-xl btn-outline-primary btn-export" data-type="excel" data-bs-toggle="tooltip"
                        data-bs-placement="top" title="Xuất file Excel">
                        <i class="icon fa fa-file-excel-o"></i>
                    </button>

                    <button class="btn btn-xl btn-outline-primary btn-export" data-type="pdf" data-bs-toggle="tooltip"
                        data-bs-placement="top" title="Xuất file PDF">
                        <i class="icon fa fa-file-pdf-o"></i>
                    </button>

                    <div class="search-box">
                        <input type="text" class="form-control form-control-sm" placeholder="Tìm kiếm">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 130px;">Ngày</th>
                                <th style="width: 150px;">HĐ thanh toán</th>
                                <th style="width: 150px;">HĐ Bán</th>
                                <th style="width: 180px;">Nhân viên</th>
                                <th style="width: 180px;">Thanh toán bằng</th>
                                <th class="text-right" style="width: 150px;">Số tiền</th>
                                <th style="width: 150px;">Loại</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($payment->date)->format('d/m/Y H:i:s') }}</td>
                                    <td>{{ $payment->reference_no }}</td>
                                    <td>{{ $payment->sale_reference }}</td>
                                    <td>{{ $payment->created_by }}</td>
                                    <td>{{ $payment->paid_by }}</td>
                                    <td class="text-right">{{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td>{{ $payment->type ?? 'Thu Bán Hàng' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Không có dữ liệu</td>
                                </tr>
                            @endforelse

                            @if (isset($payments) && $payments->count() > 0)
                                <tr class="total-row">
                                    <td colspan="5" class="text-right"><strong>Tổng</strong></td>
                                    <td class="text-right">
                                        <strong>{{ number_format($payments->sum('amount'), 0, ',', '.') }}</strong>
                                    </td>
                                    <td></td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span>Hiển thị
                            <select class="form-control form-control-sm d-inline-block" style="width: auto;">
                                <option>10</option>
                                <option>25</option>
                                <option>50</option>
                                <option>100</option>
                            </select>
                        </span>
                    </div>
                    <div>
                        <span>Hiển thị {{ $payments->count() ?? 0 }} của {{ $payments->count() ?? 0 }}</span>
                    </div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">
                                    < Trước</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item disabled"><a class="page-link" href="#">Kế tiếp ></a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <div id="bao-gia" class="tab-pane fade">
                <p class="text-center mt-4">Nội dung Báo giá</p>
            </div>
            <div id="dat-coc" class="tab-pane fade">
                <p class="text-center mt-4">Nội dung Đặt cọc</p>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();

            // Lấy customer ID từ URL
            var currentUrl = window.location.href;
            var customerId = currentUrl.split('/').pop().split('?')[0];

            // Xử lý filter theo ngày
            $('#filterFormTheoNgay').on('submit', function(e) {
                e.preventDefault();
                var startDate = $('#startDate').val();
                var endDate = $('#endDate').val();
                var paymentStatus = $('#paymentStatus').val();
                var warehouseId = $('#warehouseId').val();

                var filterUrl = '/admin/customer/report/' + customerId + '?tab=theo-ngay';
                if (startDate) {
                    filterUrl += '&start_date=' + startDate;
                }
                if (endDate) {
                    filterUrl += '&end_date=' + endDate;
                }
                if (paymentStatus) {
                    filterUrl += '&payment_status=' + paymentStatus;
                }
                if (warehouseId) {
                    filterUrl += '&warehouse_id=' + warehouseId;
                }

                window.location.href = filterUrl;
            });

            // Reset filter
            $('#btnResetFilter').on('click', function() {
                $('#startDate').val('');
                $('#endDate').val('');
                $('#paymentStatus').val('');
                $('#warehouseId').val('');
                window.location.href = '/admin/customer/report/' + customerId + '?tab=theo-ngay';
            });

            // Xử lý filter hóa đơn
            $('#filterFormHoaDon').on('submit', function(e) {
                e.preventDefault();
                var startDate = $('#startDateHoaDon').val();
                var endDate = $('#endDateHoaDon').val();
                var warehouseId = $('#warehouseIdHoaDon').val();

                var filterUrl = '/admin/customer/report/' + customerId + '?tab=hoa-don';
                if (startDate) {
                    filterUrl += '&start_date=' + startDate;
                }
                if (endDate) {
                    filterUrl += '&end_date=' + endDate;
                }
                if (warehouseId) {
                    filterUrl += '&warehouse_id=' + warehouseId;
                }

                window.location.href = filterUrl;
            });

            // Reset filter hóa đơn
            $('#btnResetFilterHoaDon').on('click', function() {
                $('#startDateHoaDon').val('');
                $('#endDateHoaDon').val('');
                $('#warehouseIdHoaDon').val('');
                window.location.href = '/admin/customer/report/' + customerId + '?tab=hoa-don';
            });

            // Xử lý filter đơn hàng
            $('#filterFormDonHang').on('submit', function(e) {
                e.preventDefault();
                var startDate = $('#startDateDonHang').val();
                var endDate = $('#endDateDonHang').val();
                var paymentStatus = $('#paymentStatusDonHang').val();
                var warehouseId = $('#warehouseIdDonHang').val();

                var filterUrl = '/admin/customer/report/' + customerId + '?tab=don-hang';
                if (startDate) {
                    filterUrl += '&start_date=' + startDate;
                }
                if (endDate) {
                    filterUrl += '&end_date=' + endDate;
                }
                if (paymentStatus) {
                    filterUrl += '&payment_status=' + paymentStatus;
                }
                if (warehouseId) {
                    filterUrl += '&warehouse_id=' + warehouseId;
                }

                window.location.href = filterUrl;
            });

            // Reset filter đơn hàng
            $('#btnResetFilterDonHang').on('click', function() {
                $('#startDateDonHang').val('');
                $('#endDateDonHang').val('');
                $('#paymentStatusDonHang').val('');
                $('#warehouseIdDonHang').val('');
                window.location.href = '/admin/customer/report/' + customerId + '?tab=don-hang';
            });

            // Xử lý export Excel/PDF
            $('.btn-export').on('click', function(e) {
                e.preventDefault();

                var type = $(this).data('type'); // 'excel' hoặc 'pdf'
                var activeTab = $('.nav-tabs .nav-link.active').data('tab');

                // Nếu không có tab active, lấy từ URL
                if (!activeTab) {
                    var urlParams = new URLSearchParams(window.location.search);
                    activeTab = urlParams.get('tab') || 'theo-ngay';
                }

                // Xây dựng URL export với date filter
                var exportUrl = '/admin/customer/report/' + customerId + '/export-' + type + '?tab=' +
                    activeTab;

                // Thêm date filter nếu đang ở tab theo-ngay
                if (activeTab === 'theo-ngay') {
                    var startDate = $('#startDate').val();
                    var endDate = $('#endDate').val();
                    var paymentStatus = $('#paymentStatus').val();
                    var warehouseId = $('#warehouseId').val();
                    if (startDate) {
                        exportUrl += '&start_date=' + startDate;
                    }
                    if (endDate) {
                        exportUrl += '&end_date=' + endDate;
                    }
                    if (paymentStatus) {
                        exportUrl += '&payment_status=' + paymentStatus;
                    }
                    if (warehouseId) {
                        exportUrl += '&warehouse_id=' + warehouseId;
                    }
                }

                // Thêm date filter nếu đang ở tab hoa-don
                if (activeTab === 'hoa-don') {
                    var startDate = $('#startDateHoaDon').val();
                    var endDate = $('#endDateHoaDon').val();
                    var warehouseId = $('#warehouseIdHoaDon').val();
                    if (startDate) {
                        exportUrl += '&start_date=' + startDate;
                    }
                    if (endDate) {
                        exportUrl += '&end_date=' + endDate;
                    }
                    if (warehouseId) {
                        exportUrl += '&warehouse_id=' + warehouseId;
                    }
                }

                // Thêm date filter nếu đang ở tab don-hang
                if (activeTab === 'don-hang') {
                    var startDate = $('#startDateDonHang').val();
                    var endDate = $('#endDateDonHang').val();
                    var paymentStatus = $('#paymentStatusDonHang').val();
                    var warehouseId = $('#warehouseIdDonHang').val();
                    if (startDate) {
                        exportUrl += '&start_date=' + startDate;
                    }
                    if (endDate) {
                        exportUrl += '&end_date=' + endDate;
                    }
                    if (paymentStatus) {
                        exportUrl += '&payment_status=' + paymentStatus;
                    }
                    if (warehouseId) {
                        exportUrl += '&warehouse_id=' + warehouseId;
                    }
                }

                // Mở trong tab mới để download
                window.open(exportUrl, '_blank');

                // Hoặc redirect trực tiếp
                // window.location.href = exportUrl;
            });

            // Xử lý chuyển tab
            $('.nav-tabs a[data-toggle="tab"]').on('click', function(e) {
                e.preventDefault();

                var $this = $(this);
                var tabId = $this.attr('href');
                var tabName = $this.data('tab');

                if (!tabName) {
                    tabName = tabId.replace('#', '');
                }

                if (tabName === 'theo-ngay' || tabName === 'hoa-don' || tabName === 'don-hang' ||
                    tabName === 'thanh-toan') {
                    $.ajax({
                        url: '/admin/customer/report/' + customerId,
                        type: 'GET',
                        data: {
                            tab: tabName
                        },
                        beforeSend: function() {
                            $this.tab('show');
                            $(tabId + ' .table-responsive').html(
                                '<div class="text-center p-5"><i class="fas fa-spinner fa-spin"></i> Đang tải...</div>'
                            );
                        },
                        success: function(response) {
                            window.location.href = '/admin/customer/report/' + customerId +
                                '?tab=' + tabName;
                        },
                        error: function() {
                            alert('Có lỗi xảy ra khi tải dữ liệu');
                            $(tabId + ' .table-responsive').html(
                                '<div class="text-center p-5 text-danger">Có lỗi xảy ra khi tải dữ liệu</div>'
                            );
                        }
                    });
                } else {
                    $this.tab('show');
                }

                localStorage.setItem('activeTab', tabId);
            });

            // Restore active tab
            var activeTab = localStorage.getItem('activeTab');
            var urlParams = new URLSearchParams(window.location.search);
            var tabFromUrl = urlParams.get('tab');

            if (tabFromUrl) {
                $('.nav-tabs a[href="#' + tabFromUrl + '"]').tab('show');
            } else if (activeTab) {
                $('.nav-tabs a[href="' + activeTab + '"]').tab('show');
            }
        });
    </script>
@endsection
