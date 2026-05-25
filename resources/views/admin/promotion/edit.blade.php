@extends('admin.layouts.app')
@section('title', 'Chỉnh sửa khuyến mãi')

@section('styles')
    <style>
        .page-header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }

        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select,
        textarea {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 10px 15px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .img-preview {
            margin-top: 10px;
            max-width: 200px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .current-image-label {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 5px;
        }

        .alert {
            border-radius: 8px;
            border: none;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        <!-- Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="fas fa-edit me-2"></i>Chỉnh sửa khuyến mãi</h2>
                    <p class="text-muted mb-0 mt-1">Cập nhật thông tin chương trình khuyến mãi</p>
                </div>
                <a href="{{ route('admin.promotion.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Có lỗi xảy ra:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.promotion.update', $promotion->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Thông tin cơ bản -->
            <div class="form-card">
                <h5 class="section-title"><i class="fas fa-info-circle me-2"></i>Thông tin cơ bản</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tên chương trình <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name"
                            value="{{ old('name', $promotion->name) }}" placeholder="VD: Mua 2 tặng 1" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mã khuyến mãi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="promotion_code"
                            value="{{ old('promotion_code', $promotion->promotion_code) }}" placeholder="PROMO2025"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ngày bắt đầu</label>
                        <input type="datetime-local" class="form-control" name="start_date"
                            value="{{ old('start_date', date('Y-m-d\TH:i', strtotime($promotion->start_date))) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ngày kết thúc</label>
                        <input type="datetime-local" class="form-control" name="end_date"
                            value="{{ old('end_date', date('Y-m-d\TH:i', strtotime($promotion->end_date))) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Loại khuyến mãi</label>
                        <select class="form-select" name="type">
                            <option value="">-- Chọn loại --</option>
                            <option value="product"
                                {{ old('type', $promotion->promotion_type) == 'product' ? 'selected' : '' }}>
                                Khuyến mãi sản phẩm
                            </option>
                            <option value="total"
                                {{ old('type', $promotion->promotion_type) == 'total' ? 'selected' : '' }}>
                                Khuyến mãi hóa đơn
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select class="form-select" name="status">
                            <option value="active" {{ old('status', $promotion->status) == 'active' ? 'selected' : '' }}>
                                Đang hoạt động
                            </option>
                            <option value="inactive"
                                {{ old('status', $promotion->status) == 'inactive' ? 'selected' : '' }}>
                                Không hoạt động
                            </option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" name="note" rows="3">{{ old('note', $promotion->note) }}</textarea>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Ảnh khuyến mãi</label>

                        @if ($promotion->image_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $promotion->image_path) }}" alt="Current Image"
                                    class="img-preview" id="currentImage" style="display: block;">
                                <small class="current-image-label d-block">Ảnh hiện tại</small>
                            </div>
                        @endif

                        <input type="file" class="form-control" name="image" id="promotionImage" accept="image/*">
                        <small class="text-muted">Chọn ảnh mới nếu muốn thay đổi (Tối đa 2MB)</small>

                        <img id="imgPreview" class="img-preview" alt="Preview ảnh" style="display: none;">
                    </div>
                </div>
            </div>

            <!-- Nội dung khuyến mãi chung -->
            <div class="form-card">
                <h5 class="section-title"><i class="fas fa-box me-2"></i>Nội dung khuyến mãi</h5>
                <div class="mb-3">
                    <label class="form-label">Nội dung & Điều kiện</label>
                    <textarea class="form-control" name="content" rows="6" placeholder="Nhập nội dung và điều kiện khuyến mãi...">{{ old('content', $promotion->content) }}</textarea>
                </div>
            </div>

            <!-- Footer -->
            <div class="form-card">
                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ route('admin.promotion.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Hủy bỏ
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Cập nhật khuyến mãi
                    </button>
                </div>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Hiển thị preview ảnh mới
            $('#promotionImage').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Kiểm tra kích thước file
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Kích thước file quá lớn! Vui lòng chọn file nhỏ hơn 2MB.');
                        $(this).val('');
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#imgPreview').attr('src', e.target.result).show();
                        $('#currentImage').hide(); // Ẩn ảnh hiện tại khi có ảnh mới
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Validate form trước khi submit
            $('form').on('submit', function(e) {
                const startDate = new Date($('input[name="start_date"]').val());
                const endDate = new Date($('input[name="end_date"]').val());

                if (endDate <= startDate) {
                    e.preventDefault();
                    alert('Ngày kết thúc phải sau ngày bắt đầu!');
                    return false;
                }

                // Disable submit button để tránh double click
                $(this).find('button[type="submit"]')
                    .prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin me-2"></i>Đang cập nhật...');
            });
        });
    </script>
@endsection
