@extends('admin.layouts.app')
@section('title', 'Thêm khuyến mãi')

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

        .btn-secondary {
            background: #6c757d;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
        }

        .img-preview {
            margin-top: 10px;
            max-width: 200px;
            border-radius: 8px;
            display: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        <!-- Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="fas fa-plus-circle me-2"></i>Thêm khuyến mãi mới</h2>
                    <p class="text-muted mb-0 mt-1">Tạo chương trình khuyến mãi mới</p>
                </div>
                <a href="{{ route('admin.promotion.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.promotion.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Thông tin cơ bản -->
            <div class="form-card">
                <h5 class="section-title"><i class="fas fa-info-circle me-2"></i>Thông tin cơ bản</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tên chương trình <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" placeholder="VD: Mua 2 tặng 1" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mã khuyến mãi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="promotion_code" placeholder="PROMO2025" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ngày bắt đầu</label>
                        <input type="datetime-local" class="form-control" name="start_date">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ngày kết thúc</label>
                        <input type="datetime-local" class="form-control" name="end_date">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Loại khuyến mãi</label>
                        <select class="form-select" name="type">
                            <option value="">-- Chọn loại --</option>
                            <option value="product">Khuyến mãi sản phẩm</option>
                            <option value="total">Khuyến mãi hóa đơn</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select class="form-select" name="status">
                            <option value="active">Đang hoạt động</option>
                            <option value="inactive">Không hoạt động</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" name="note" rows="3"></textarea>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Ảnh khuyến mãi</label>
                        <input type="file" class="form-control" name="image" id="promotionImage" accept="image/*">
                        <img id="imgPreview" class="img-preview" alt="Preview ảnh">
                    </div>
                </div>
            </div>

            <!-- Nội dung khuyến mãi chung -->
            <div class="form-card">
                <h5 class="section-title"><i class="fas fa-box me-2"></i>Nội dung khuyến mãi</h5>
                <div class="mb-3">
                    <label class="form-label">Nội dung & Điều kiện</label>
                    <textarea class="form-control" name="content" rows="6" placeholder="Nhập nội dung và điều kiện khuyến mãi..."
                        required></textarea>
                </div>
            </div>

            <!-- Footer -->
            <div class="form-card">
                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ route('admin.promotion.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Hủy bỏ
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Lưu khuyến mãi
                    </button>
                </div>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
    <script>
        // Hiển thị preview ảnh
        document.getElementById('promotionImage').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('imgPreview');
                    img.src = e.target.result;
                    img.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
