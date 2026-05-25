@extends('admin.layouts.app')
@section('title', 'Chi tiết góp ý khách hàng')

@section('styles')
    <style>
        .page-header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .page-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .detail-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
            padding: 20px;
            margin-bottom: 20px;
        }

        .detail-card h4 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .info-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
            min-width: 140px;
            font-size: 13px;
        }

        .info-value {
            color: #6c757d;
            font-size: 13px;
            flex: 1;
        }

        .badge-status {
            padding: 3px 14px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .badge-status.new {
            background-color: #e7e7ff;
            color: #696cff;
        }

        .badge-status.in_progress {
            background-color: #fff2d6;
            color: #ffab00;
        }

        .badge-status.resolved {
            background-color: #e8fadf;
            color: #71dd37;
        }

        .badge-status.closed {
            background-color: #ebeef0;
            color: #8592a3;
        }

        .content-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            border-left: 3px solid #667eea;
            margin-top: 8px;
            line-height: 1.6;
            font-size: 13px;
            color: #495057;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .btn-custom {
            padding: 8px 18px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-success-custom {
            background: linear-gradient(135deg, #71dd37 0%, #5cb85c 100%);
            color: white;
        }

        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(113, 221, 55, 0.4);
        }

        .btn-warning-custom {
            background: linear-gradient(135deg, #ffab00 0%, #ff8800 100%);
            color: white;
        }

        .btn-warning-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 171, 0, 0.4);
        }

        .btn-secondary-custom {
            background: #6c757d;
            color: white;
        }

        .btn-secondary-custom:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .btn-back {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-back:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .timeline-section {
            margin-top: 20px;
        }

        .timeline-item {
            display: flex;
            padding: 12px 0;
            position: relative;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 16px;
            top: 35px;
            height: calc(100% - 18px);
            width: 2px;
            background: #dee2e6;
        }

        .timeline-item:last-child::before {
            display: none;
        }

        .timeline-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
            font-size: 14px;
        }

        .timeline-content {
            flex: 1;
            padding-top: 3px;
        }

        .timeline-date {
            font-size: 11px;
            color: #6c757d;
            margin-top: 4px;
        }

        .device-info-box {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 6px;
            margin-top: 8px;
        }

        .device-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 0;
            font-size: 13px;
        }

        .device-info-item i {
            color: #667eea;
            font-size: 16px;
            width: 20px;
        }

        .status-update-form {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin-top: 15px;
        }

        .status-select {
            padding: 8px 12px;
            border: 2px solid #dee2e6;
            border-radius: 5px;
            font-size: 13px;
            width: 100%;
            max-width: 280px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .status-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        @media (max-width: 768px) {
            .info-row {
                flex-direction: column;
                gap: 5px;
            }

            .info-label {
                min-width: auto;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-custom {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="fas fa-comment-dots me-2"></i>Chi tiết góp ý khách hàng #{{ $feedback->id }}</h2>
                    <p class="text-muted mb-0 mt-1">Thông tin chi tiết về góp ý từ khách hàng</p>
                </div>
                <a href="{{ route('admin.feedback.index') }}" class="btn-custom btn-back">
                    <i class="fas fa-arrow-left"></i> Quay lại danh sách
                </a>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Feedback Information -->
                <div class="detail-card">
                    <h4><i class="fas fa-info-circle me-2"></i>Thông tin góp ý</h4>

                    <div class="info-row">
                        <div class="info-label"><i class="fas fa-tag me-2"></i>Mã góp ý:</div>
                        <div class="info-value"><strong>#{{ $feedback->id }}</strong></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label"><i class="fas fa-bookmark me-2"></i>Chủ đề:</div>
                        <div class="info-value"><strong>{{ $feedback->subject }}</strong></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label"><i class="fas fa-flag me-2"></i>Trạng thái:</div>
                        <div class="info-value">
                            @php
                                $statusClass = $feedback->status;
                                $statusText = match ($feedback->status) {
                                    'new' => 'Mới',
                                    'in_progress' => 'Đang xử lý',
                                    'resolved' => 'Đã giải quyết',
                                    'closed' => 'Đã đóng',
                                    default => 'Không xác định',
                                };
                            @endphp
                            <span class="badge-status {{ $statusClass }}">{{ $statusText }}</span>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label"><i class="fas fa-calendar-plus me-2"></i>Ngày gửi:</div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($feedback->created_at)->format('d/m/Y H:i') }}
                            <small
                                class="text-muted">({{ \Carbon\Carbon::parse($feedback->created_at)->diffForHumans() }})</small>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label"><i class="fas fa-calendar-check me-2"></i>Cập nhật lần cuối:</div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($feedback->updated_at)->format('d/m/Y H:i') }}
                            <small
                                class="text-muted">({{ \Carbon\Carbon::parse($feedback->updated_at)->diffForHumans() }})</small>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label"><i class="fas fa-align-left me-2"></i>Nội dung:</div>
                        <div class="info-value">
                            <div class="content-box">{{ $feedback->content }}</div>
                        </div>
                    </div>
                </div>

                <!-- Update Status Section -->
                <div class="detail-card">
                    <h4><i class="fas fa-edit me-2"></i>Cập nhật trạng thái</h4>
                    <form id="statusUpdateForm" method="POST"
                        action="{{ route('admin.feedback.update-status', $feedback->id) }}">
                        @csrf
                        <div class="status-update-form">
                            <label for="status" class="form-label"><strong>Thay đổi trạng thái góp ý:</strong></label>
                            <select name="status" id="status" class="status-select">
                                <option value="new" {{ $feedback->status == 'new' ? 'selected' : '' }}>Mới</option>
                                <option value="in_progress" {{ $feedback->status == 'in_progress' ? 'selected' : '' }}>Đang
                                    xử lý</option>
                                <option value="resolved" {{ $feedback->status == 'resolved' ? 'selected' : '' }}>Đã giải
                                    quyết</option>
                                <option value="closed" {{ $feedback->status == 'closed' ? 'selected' : '' }}>Đã đóng
                                </option>
                            </select>
                            <div class="action-buttons">
                                <button type="submit" class="btn-custom btn-primary-custom">
                                    <i class="fas fa-save"></i> Lưu thay đổi
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Customer Information -->
                <div class="detail-card">
                    <h4><i class="fas fa-user me-2"></i>Thông tin khách hàng</h4>

                    <div class="info-row">
                        <div class="info-label"><i class="fas fa-user-circle me-2"></i>Tên:</div>
                        <div class="info-value"><strong>{{ $feedback->name }}</strong></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label"><i class="fas fa-id-card me-2"></i>Mã khách hàng:</div>
                        <div class="info-value"><strong>{{ $feedback->customer_code }}</strong></div>
                    </div>

                    @if ($feedback->company)
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-building me-2"></i>Công ty:</div>
                            <div class="info-value">{{ $feedback->company }}</div>
                        </div>
                    @endif

                    @if ($feedback->email)
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-envelope me-2"></i>Email:</div>
                            <div class="info-value">
                                <a href="mailto:{{ $feedback->email }}">{{ $feedback->email }}</a>
                            </div>
                        </div>
                    @endif

                    @if ($feedback->phone)
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-phone me-2"></i>Số điện thoại:</div>
                            <div class="info-value">
                                <a href="tel:{{ $feedback->phone }}">{{ $feedback->phone }}</a>
                            </div>
                        </div>
                    @endif
                    @if ($feedback->address)
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-map-marker-alt me-2"></i>Địa chỉ:</div>
                            <div class="info-value">{{ $feedback->address }}</div>
                        </div>
                    @endif
                </div>

                <!-- Device Information -->
                <div class="detail-card">
                    <h4><i class="fas fa-mobile-alt me-2"></i>Thông tin thiết bị</h4>

                    <div class="device-info-box">
                        <div class="device-info-item">
                            <i class="fas fa-mobile-alt"></i>
                            <div>
                                <strong>Thiết bị:</strong><br>
                                <span class="text-muted"
                                    title="{{ $feedback->device_info_full }}">{{ $feedback->device_info_display }}</span>
                            </div>
                        </div>
                        <div class="device-info-item">
                            <i class="fas fa-code-branch"></i>
                            <div>
                                <strong>Phiên bản app:</strong><br>
                                <span class="text-muted">v{{ $feedback->app_version }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Quick update status function
        function quickUpdateStatus(status) {
            if (confirm('Bạn có chắc chắn muốn thay đổi trạng thái?')) {
                const formData = new FormData();
                formData.append('status', status);
                formData.append('_token', '{{ csrf_token() }}');

                fetch('{{ route('admin.feedback.update-status', $feedback->id) }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Có lỗi xảy ra: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Không thể kết nối đến server');
                    });
            }
        }

        // Handle form submission with confirmation
        document.getElementById('statusUpdateForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const status = document.getElementById('status').value;
            const statusLabels = {
                'new': 'Mới',
                'in_progress': 'Đang xử lý',
                'resolved': 'Đã giải quyết',
                'closed': 'Đã đóng'
            };

            if (confirm(`Bạn có chắc chắn muốn thay đổi trạng thái thành "${statusLabels[status]}"?`)) {
                this.submit();
            }
        });
    </script>
@endsection
