<!-- resources/views/admin/customer/account.blade.php -->
@extends('admin.layouts.app')
@section('title', 'Quản lý tài khoản khách hàng')

@section('styles')
    <style>
        .page-header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .page-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: #333;
        }

        .stats-row {
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-left: 4px solid;
        }

        .stat-card.primary {
            border-left-color: #667eea;
        }

        .stat-card.success {
            border-left-color: #10b981;
        }

        .stat-card.warning {
            border-left-color: #f59e0b;
        }

        .stat-card.danger {
            border-left-color: #ef4444;
        }

        .stat-card .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .stat-card.primary .stat-icon {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .stat-card.success .stat-icon {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
        }

        .stat-card.warning .stat-icon {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .stat-card.danger .stat-icon {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .stat-card .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin: 10px 0 5px 0;
        }

        .stat-card .stat-label {
            color: #6c757d;
            font-size: 14px;
        }

        .table-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .filter-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .table thead th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            white-space: nowrap;
            vertical-align: middle;
        }

        .table tbody td {
            vertical-align: middle;
            padding: 12px;
        }

        .badge {
            padding: 6px 12px;
            font-weight: 500;
            border-radius: 6px;
            font-size: 12px;
        }

        .badge.status-active {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge.status-inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge.status-locked {
            background-color: #fef3c7;
            color: #92400e;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            margin: 0 2px;
            border: 1px solid;
            transition: all 0.3s;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .action-btn.btn-info {
            background-color: #e0f2fe;
            border-color: #0ea5e9;
            color: #0ea5e9;
        }

        .action-btn.btn-warning {
            background-color: #fef3c7;
            border-color: #f59e0b;
            color: #f59e0b;
        }

        .action-btn.btn-success {
            background-color: #d1fae5;
            border-color: #10b981;
            color: #10b981;
        }

        .action-btn.btn-danger {
            background-color: #fee2e2;
            border-color: #ef4444;
            color: #ef4444;
        }

        .customer-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .customer-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }

        .customer-details strong {
            display: block;
            color: #333;
            font-size: 14px;
            margin-bottom: 2px;
        }

        .customer-details small {
            color: #6c757d;
            font-size: 12px;
        }

        .account-details {
            font-size: 13px;
            line-height: 1.6;
        }

        .account-details i {
            width: 16px;
            color: #6c757d;
        }

        .login-activity {
            font-size: 12px;
            color: #6c757d;
        }

        .login-activity.recent {
            color: #10b981;
            font-weight: 500;
        }

        .login-activity.old {
            color: #ef4444;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 6px 12px;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 6px 12px;
        }

        .page-item.active .page-link {
            background-color: #667eea;
            border-color: #667eea;
        }

        .modal-header.bg-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }

        .modal-header.bg-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
        }

        .modal-header.bg-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
        }

        .password-display {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            border: 1px dashed #dee2e6;
            font-family: 'Courier New', monospace;
            font-size: 16px;
            font-weight: bold;
            color: #333;
            text-align: center;
            user-select: all;
        }

        .copy-btn {
            cursor: pointer;
            transition: all 0.3s;
        }

        .copy-btn:hover {
            transform: scale(1.1);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="fas fa-user-lock me-2"></i>Quản lý tài khoản khách hàng</h2>
                    <p class="text-muted mb-0 mt-1">Quản lý tài khoản đăng nhập của khách hàng</p>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row stats-row">
            <div class="col-md-3">
                <div class="stat-card primary">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value" id="totalAccounts">0</div>
                    <div class="stat-label">Tổng tài khoản</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card success">
                    <div class="stat-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-value" id="activeAccounts">0</div>
                    <div class="stat-label">Đang hoạt động</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card warning">
                    <div class="stat-icon">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="stat-value" id="inactiveAccounts">0</div>
                    <div class="stat-label">Chưa kích hoạt</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card danger">
                    <div class="stat-icon">
                        <i class="fas fa-user-lock"></i>
                    </div>
                    <div class="stat-value" id="lockedAccounts">0</div>
                    <div class="stat-label">Bị khóa</div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="table-card">
            <div class="filter-section">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Trạng thái</label>
                        <select class="form-select" id="filterStatus">
                            <option value="">Tất cả trạng thái</option>
                            <option value="active">Đang hoạt động</option>
                            <option value="inactive">Chưa kích hoạt</option>
                            <option value="locked">Bị khóa</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Chi nhánh</label>
                        <select class="form-select" id="filterWarehouse">
                            <option value="">Tất cả chi nhánh</option>
                            <option value="1">Kho Tổng</option>
                            <option value="79">Kho Hà Nội</option>
                            <option value="81">Kho Cần Thơ</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Hoạt động gần đây</label>
                        <select class="form-select" id="filterActivity">
                            <option value="">Tất cả</option>
                            <option value="today">Hôm nay</option>
                            <option value="week">Tuần này</option>
                            <option value="month">Tháng này</option>
                            <option value="never">Chưa đăng nhập</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100" onclick="accountManager.applyFilter()">
                            <i class="fas fa-filter me-2"></i>Lọc
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <table id="accountTable" class="table table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th width="5%">STT</th>
                        <th width="20%">Khách hàng</th>
                        <th width="18%">Thông tin tài khoản</th>
                        <th width="15%">Chi nhánh</th>
                        <th width="12%">Lần đăng nhập cuối</th>
                        <th width="10%">Trạng thái</th>
                        <th width="15%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal: View Account Detail -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-user-circle me-2"></i>Chi tiết tài khoản</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Customer Info -->
                        <div class="col-md-6">
                            <h6 class="border-bottom pb-2 mb-3"><i class="fas fa-user me-2 text-primary"></i>Thông tin khách
                                hàng</h6>
                            <div class="mb-3">
                                <label class="text-muted small">Mã khách hàng</label>
                                <div class="fw-bold" id="view_customer_code">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Tên khách hàng</label>
                                <div class="fw-bold" id="view_business_name">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Người liên hệ</label>
                                <div id="view_contact_name">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Số điện thoại</label>
                                <div id="view_customer_phone">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Email</label>
                                <div id="view_customer_email">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Chi nhánh quản lý</label>
                                <div id="view_warehouse">-</div>
                            </div>
                        </div>

                        <!-- Account Info -->
                        <div class="col-md-6">
                            <h6 class="border-bottom pb-2 mb-3"><i class="fas fa-key me-2 text-success"></i>Thông tin tài
                                khoản</h6>
                            <div class="mb-3">
                                <label class="text-muted small">Tên đăng nhập</label>
                                <div class="fw-bold" id="view_username">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Email tài khoản</label>
                                <div id="view_account_email">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Số điện thoại tài khoản</label>
                                <div id="view_account_phone">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Trạng thái xác thực</label>
                                <div id="view_verified">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Trạng thái tài khoản</label>
                                <div id="view_status">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Ngày tạo tài khoản</label>
                                <div id="view_created_at">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Lần đăng nhập cuối</label>
                                <div id="view_last_login">-</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Số lần đăng nhập thất bại</label>
                                <div id="view_failed_attempts">-</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Reset Password -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="fas fa-key me-2"></i>Đặt lại mật khẩu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="resetPasswordForm">
                    <div class="modal-body">
                        <input type="hidden" id="reset_account_id">

                        <div class="alert alert-info">
                            <strong>Tài khoản:</strong> <span id="reset_username"></span><br>
                            <strong>Khách hàng:</strong> <span id="reset_customer_name"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mật khẩu mới <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="reset_new_password" required
                                    minlength="6">
                                <button type="button" class="btn btn-outline-secondary" id="generateNewPassword"
                                    title="Tạo mật khẩu ngẫu nhiên">
                                    <i class="fas fa-random"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary"
                                    onclick="accountManager.togglePassword('reset_new_password')"
                                    title="Hiện/Ẩn mật khẩu">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Tối thiểu 6 ký tự</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="reset_confirm_password" required>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="reset_notify_customer">
                            <label class="form-check-label" for="reset_notify_customer">
                                Gửi thông báo cho khách hàng qua email/SMS
                            </label>
                        </div>

                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Lưu ý:</strong> Khách hàng sẽ phải sử dụng mật khẩu mới để đăng nhập vào lần tiếp theo.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="fas fa-key me-2"></i>Đặt lại mật khẩu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Toggle Status -->
    <div class="modal fade" id="toggleStatusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-toggle-on me-2"></i>Thay đổi trạng thái</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="toggle_account_id">
                    <input type="hidden" id="toggle_current_status">

                    <div class="alert alert-info">
                        <strong>Tài khoản:</strong> <span id="toggle_username"></span><br>
                        <strong>Khách hàng:</strong> <span id="toggle_customer_name"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái hiện tại</label>
                        <div id="toggle_current_status_display"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái mới <span class="text-danger">*</span></label>
                        <select class="form-select" id="toggle_new_status" required>
                            <option value="">-- Chọn trạng thái --</option>
                            <option value="active">Kích hoạt</option>
                            <option value="inactive">Vô hiệu hóa</option>
                            <option value="locked">Khóa tài khoản</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lý do</label>
                        <textarea class="form-control" id="toggle_reason" rows="3"
                            placeholder="Nhập lý do thay đổi trạng thái (không bắt buộc)"></textarea>
                    </div>

                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Lưu ý:</strong> Nếu vô hiệu hóa hoặc khóa tài khoản, khách hàng sẽ không thể đăng nhập vào
                        hệ thống.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-primary" onclick="accountManager.confirmToggleStatus()">
                        <i class="fas fa-check me-2"></i>Xác nhận
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Password Changed Success -->
    <div class="modal fade" id="passwordSuccessModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Đặt lại mật khẩu thành công</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        Mật khẩu mới đã được tạo thành công!
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Tài khoản</label>
                        <div class="fw-bold" id="success_username">-</div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Mật khẩu mới</label>
                        <div class="password-display" id="success_password">
                            ********
                            <button type="button" class="btn btn-sm btn-link copy-btn float-end"
                                onclick="accountManager.copyPassword()" title="Sao chép">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>

                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Quan trọng:</strong> Vui lòng lưu lại mật khẩu này và gửi cho khách hàng. Bạn sẽ không thể
                        xem lại mật khẩu này sau khi đóng cửa sổ.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đã lưu, đóng cửa sổ</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const accountManager = {
            table: null,

            init() {
                this.initDataTable();
                this.loadStats();
                this.bindEvents();
            },

            initDataTable() {
                this.table = $('#accountTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('admin.account.api.list') }}',
                        type: 'GET',
                        data: function(d) {
                            d.status = $('#filterStatus').val();
                            d.warehouse = $('#filterWarehouse').val();
                            d.activity = $('#filterActivity').val();
                        }
                    },
                    columns: [{
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        {
                            data: 'customer',
                            render: function(data, type, row) {
                                const initials = accountManager.getInitials(row.business_name || row
                                    .contact_name);
                                return `
                            <div class="customer-info">
                                <div class="customer-avatar">${initials}</div>
                                <div class="customer-details">
                                    <strong>${row.business_name || row.contact_name}</strong>
                                    <small class="d-block"><i class="fas fa-tag me-1"></i>${row.customer_code}</small>
                                </div>
                            </div>
                        `;
                            }
                        },
                        {
                            data: 'username',
                            render: function(data, type, row) {
                                return `
                            <div class="account-details">
                                <div><i class="fas fa-user"></i> ${row.username}</div>
                                ${row.email ? `<div><i class="fas fa-envelope"></i> ${row.email}</div>` : ''}
                                ${row.phone ? `<div><i class="fas fa-phone"></i> ${row.phone}</div>` : ''}
                            </div>
                        `;
                            }
                        },
                        {
                            data: 'warehouse_name',
                            render: function(data) {
                                return data || '-';
                            }
                        },
                        {
                            data: 'last_login_at',
                            render: function(data) {
                                if (!data) {
                                    return '<span class="text-muted">Chưa đăng nhập</span>';
                                }
                                const date = new Date(data);
                                const now = new Date();
                                const diff = now - date;
                                const days = Math.floor(diff / (1000 * 60 * 60 * 24));

                                let className = 'login-activity';
                                if (days === 0) className += ' recent';
                                else if (days > 30) className += ' old';

                                return `<div class="${className}">${accountManager.formatDateTime(data)}</div>`;
                            }
                        },
                        {
                            data: 'is_verified',
                            render: function(data, type, row) {
                                let statusClass = 'status-inactive';
                                let statusText = 'Chưa kích hoạt';
                                let icon = 'fa-clock';

                                if (row.locked_until && new Date(row.locked_until) > new Date()) {
                                    statusClass = 'status-locked';
                                    statusText = 'Bị khóa';
                                    icon = 'fa-lock';
                                } else if (data) {
                                    statusClass = 'status-active';
                                    statusText = 'Hoạt động';
                                    icon = 'fa-check-circle';
                                }

                                return `<span class="badge ${statusClass}"><i class="fas ${icon} me-1"></i>${statusText}</span>`;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, row) {
                                return `
                            <button class="action-btn btn-info" onclick="accountManager.viewDetail(${row.id})" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn btn-warning" onclick="accountManager.showResetPassword(${row.id})" title="Đặt lại mật khẩu">
                                <i class="fas fa-key"></i></button>
                            <button class="action-btn btn-${row.is_verified ? 'danger' : 'success'}"
                                    onclick="accountManager.showToggleStatus(${row.id})"
                                    title="${row.is_verified ? 'Vô hiệu hóa' : 'Kích hoạt'}">
                                <i class="fas fa-${row.is_verified ? 'ban' : 'check'}"></i>
                            </button>
                        `;
                            }
                        }
                    ],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json'
                    },
                    order: [
                        [4, 'desc']
                    ],
                    pageLength: 25,
                    responsive: true
                });
            },

            bindEvents() {
                // Generate password button
                $('#generatePassword, #generateNewPassword').on('click', function() {
                    const password = accountManager.generateRandomPassword();
                    const targetId = $(this).attr('id') === 'generatePassword' ? 'account_password' :
                        'reset_new_password';
                    $(`#${targetId}`).val(password).attr('type', 'text');
                });

                // Reset password form
                $('#resetPasswordForm').on('submit', function(e) {
                    e.preventDefault();
                    accountManager.submitResetPassword();
                });

                // Clear modals on close
                $('.modal').on('hidden.bs.modal', function() {
                    $(this).find('form')[0]?.reset();
                    $(this).find('.alert-danger').remove();
                });
            },

            applyFilter() {
                this.table.ajax.reload();
            },

            async loadStats() {
                try {
                    const response = await fetch('{{ route('admin.account.api.list') }}?get_stats=1');
                    const data = await response.json();

                    if (data.stats) {
                        $('#totalAccounts').text(data.stats.total || 0);
                        $('#activeAccounts').text(data.stats.active || 0);
                        $('#inactiveAccounts').text(data.stats.inactive || 0);
                        $('#lockedAccounts').text(data.stats.locked || 0);
                    }
                } catch (error) {
                    console.error('Error loading stats:', error);
                }
            },

            async viewDetail(id) {
                try {
                    const response = await fetch(`{{ route('admin.customer.show', ':id') }}`.replace(':id', id));
                    const data = await response.json();

                    if (data.success) {
                        const customer = data.customer;
                        const account = data.account;

                        // Customer info
                        $('#view_customer_code').text(customer.customer_code || '-');
                        $('#view_business_name').text(customer.business_name || '-');
                        $('#view_contact_name').text(customer.contact_name || '-');
                        $('#view_customer_phone').text(customer.phone || '-');
                        $('#view_customer_email').text(customer.email || '-');
                        $('#view_warehouse').text(customer.warehouse_name || '-');

                        // Account info
                        if (account) {
                            $('#view_username').text(account.username || '-');
                            $('#view_account_email').text(account.email || '-');
                            $('#view_account_phone').text(account.phone || '-');

                            const verifiedBadge = account.is_verified ?
                                '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Đã xác thực</span>' :
                                '<span class="badge bg-warning"><i class="fas fa-clock me-1"></i>Chưa xác thực</span>';
                            $('#view_verified').html(verifiedBadge);

                            let statusBadge =
                                '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Hoạt động</span>';
                            if (account.locked_until && new Date(account.locked_until) > new Date()) {
                                statusBadge =
                                    '<span class="badge bg-danger"><i class="fas fa-lock me-1"></i>Bị khóa</span>';
                            } else if (!account.is_verified) {
                                statusBadge =
                                    '<span class="badge bg-warning"><i class="fas fa-clock me-1"></i>Chưa kích hoạt</span>';
                            }
                            $('#view_status').html(statusBadge);

                            $('#view_created_at').text(this.formatDateTime(account.created_at));
                            $('#view_last_login').text(account.last_login_at ? this.formatDateTime(account
                                .last_login_at) : 'Chưa đăng nhập');
                            $('#view_failed_attempts').html(
                                account.failed_login_attempts > 0 ?
                                `<span class="badge bg-danger">${account.failed_login_attempts}</span>` :
                                '<span class="text-success">0</span>'
                            );
                        } else {
                            $('#view_username').text('Chưa tạo tài khoản');
                        }

                        $('#viewModal').modal('show');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.showAlert('danger', 'Không thể tải thông tin tài khoản');
                }
            },

            showResetPassword(id) {
                const row = this.table.row(function(idx, data) {
                    return data.id === id;
                }).data();

                if (row) {
                    $('#reset_account_id').val(row.id);
                    $('#reset_username').text(row.username);
                    $('#reset_customer_name').text(row.business_name || row.contact_name);
                    $('#resetPasswordModal').modal('show');
                }
            },

            async submitResetPassword() {
                const id = $('#reset_account_id').val();
                const newPassword = $('#reset_new_password').val();
                const confirmPassword = $('#reset_confirm_password').val();
                const notifyCustomer = $('#reset_notify_customer').is(':checked');

                // Validation
                if (newPassword.length < 6) {
                    this.showModalAlert('resetPasswordModal', 'danger', 'Mật khẩu phải có ít nhất 6 ký tự');
                    return;
                }

                if (newPassword !== confirmPassword) {
                    this.showModalAlert('resetPasswordModal', 'danger', 'Mật khẩu xác nhận không khớp');
                    return;
                }

                try {
                    const response = await fetch(`{{ route('admin.account.reset-password', ':id') }}`.replace(':id',
                        id), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            password: newPassword,
                            password_confirmation: confirmPassword,
                            notify_customer: notifyCustomer
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        $('#resetPasswordModal').modal('hide');

                        // Show success modal with new password
                        $('#success_username').text(data.username);
                        $('#success_password').text(newPassword);
                        $('#success_password').data('password', newPassword);
                        $('#passwordSuccessModal').modal('show');

                        this.table.ajax.reload();
                    } else {
                        this.showModalAlert('resetPasswordModal', 'danger', data.message || 'Có lỗi xảy ra');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.showModalAlert('resetPasswordModal', 'danger', 'Có lỗi xảy ra khi đặt lại mật khẩu');
                }
            },

            showToggleStatus(id) {
                const row = this.table.row(function(idx, data) {
                    return data.id === id;
                }).data();

                if (row) {
                    $('#toggle_account_id').val(row.id);
                    $('#toggle_username').text(row.username);
                    $('#toggle_customer_name').text(row.business_name || row.contact_name);

                    let currentStatus = 'inactive';
                    let currentStatusText = 'Chưa kích hoạt';

                    if (row.locked_until && new Date(row.locked_until) > new Date()) {
                        currentStatus = 'locked';
                        currentStatusText = 'Bị khóa';
                    } else if (row.is_verified) {
                        currentStatus = 'active';
                        currentStatusText = 'Đang hoạt động';
                    }

                    $('#toggle_current_status').val(currentStatus);
                    $('#toggle_current_status_display').html(
                        `<span class="badge status-${currentStatus}">${currentStatusText}</span>`);

                    // Set default new status
                    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
                    $('#toggle_new_status').val(newStatus);

                    $('#toggleStatusModal').modal('show');
                }
            },

            async confirmToggleStatus() {
                const id = $('#toggle_account_id').val();
                const newStatus = $('#toggle_new_status').val();
                const reason = $('#toggle_reason').val();

                if (!newStatus) {
                    this.showModalAlert('toggleStatusModal', 'danger', 'Vui lòng chọn trạng thái mới');
                    return;
                }

                try {
                    const response = await fetch(`{{ route('admin.account.toggle-status', ':id') }}`.replace(':id',
                        id), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            status: newStatus,
                            reason: reason
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        $('#toggleStatusModal').modal('hide');
                        this.showAlert('success', data.message || 'Đã cập nhật trạng thái tài khoản');
                        this.table.ajax.reload();
                        this.loadStats();
                    } else {
                        this.showModalAlert('toggleStatusModal', 'danger', data.message || 'Có lỗi xảy ra');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.showModalAlert('toggleStatusModal', 'danger', 'Có lỗi xảy ra khi cập nhật trạng thái');
                }
            },

            togglePassword(fieldId) {
                const field = document.getElementById(fieldId);
                const icon = event.currentTarget.querySelector('i');

                if (field.type === 'password') {
                    field.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    field.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            },

            generateRandomPassword(length = 12) {
                const charset = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
                let password = '';
                for (let i = 0; i < length; i++) {
                    password += charset.charAt(Math.floor(Math.random() * charset.length));
                }
                return password;
            },

            copyPassword() {
                const password = $('#success_password').data('password');
                if (password) {
                    navigator.clipboard.writeText(password).then(() => {
                        const btn = event.currentTarget;
                        const icon = btn.querySelector('i');
                        icon.classList.remove('fa-copy');
                        icon.classList.add('fa-check');
                        btn.classList.add('text-success');

                        setTimeout(() => {
                            icon.classList.remove('fa-check');
                            icon.classList.add('fa-copy');
                            btn.classList.remove('text-success');
                        }, 2000);
                    });
                }
            },

            getInitials(name) {
                if (!name) return '?';
                const words = name.trim().split(' ');
                if (words.length >= 2) {
                    return (words[0][0] + words[words.length - 1][0]).toUpperCase();
                }
                return name.substring(0, 2).toUpperCase();
            },

            formatDateTime(dateString) {
                if (!dateString) return '-';
                const date = new Date(dateString);
                const now = new Date();
                const diff = now - date;
                const minutes = Math.floor(diff / 60000);
                const hours = Math.floor(diff / 3600000);
                const days = Math.floor(diff / 86400000);

                if (minutes < 1) return 'Vừa xong';
                if (minutes < 60) return `${minutes} phút trước`;
                if (hours < 24) return `${hours} giờ trước`;
                if (days < 7) return `${days} ngày trước`;

                return date.toLocaleDateString('vi-VN', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            },

            showAlert(type, message) {
                const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

                $('.container-fluid').prepend(alertHtml);

                setTimeout(() => {
                    $('.alert').fadeOut(() => $(this).remove());
                }, 5000);
            },

            showModalAlert(modalId, type, message) {
                const modal = $(`#${modalId}`);
                modal.find('.alert-danger, .alert-success, .alert-warning').remove();

                const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

                modal.find('.modal-body').prepend(alertHtml);
            }
        };

        // Initialize on page load
        $(document).ready(function() {
            accountManager.init();
        });
    </script>
@endsection
