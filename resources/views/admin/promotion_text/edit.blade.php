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
        .form-select {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 10px 15px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
        }

        .ck-editor__editable {
            min-height: 300px;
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
                <a href="{{ route('admin.promotion-text.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.promotion-text.update', $promotion->id) }}"
            enctype="multipart/form-data">
            @csrf

            <!-- Thông tin cơ bản -->
            <div class="form-card">
                <h5 class="section-title"><i class="fas fa-info-circle me-2"></i>Thông tin cơ bản</h5>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title"
                            value="{{ old('title', $promotion->title) }}" placeholder="Nhập tiêu đề khuyến mãi" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ngày bắt đầu</label>
                        <input type="datetime-local" class="form-control" name="start_date"
                            value="{{ old('start_date', $promotion->start_date ? \Carbon\Carbon::parse($promotion->start_date)->format('Y-m-d\TH:i') : '') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ngày kết thúc</label>
                        <input type="datetime-local" class="form-control" name="end_date"
                            value="{{ old('end_date', $promotion->end_date ? \Carbon\Carbon::parse($promotion->end_date)->format('Y-m-d\TH:i') : '') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select class="form-select" name="status">
                            <option value="1" {{ old('status', $promotion->status) == 1 ? 'selected' : '' }}>Hoạt động
                            </option>
                            <option value="0" {{ old('status', $promotion->status) == 0 ? 'selected' : '' }}>Không hoạt
                                động</option>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Ảnh thumbnail</label>
                        <input type="file" class="form-control" name="thumbnail" id="thumbnailInput" accept="image/*">
                        @if ($promotion->thumbnail)
                            <div class="mt-2">
                                <p class="text-muted mb-1" style="font-size:13px;">Ảnh hiện tại:</p>
                                <img id="currentThumbnail" src="{{ asset($promotion->thumbnail) }}" alt="Thumbnail"
                                    style="max-width:200px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                            </div>
                        @endif
                        <img id="thumbnailPreview" src="" alt="Preview"
                            style="display:none; margin-top:10px; max-width:200px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                        <div id="showHomeWrapper" class="form-check mt-2"
                            style="{{ $promotion->thumbnail ? '' : 'display:none;' }}">
                            <input type="hidden" name="is_show_home" value="0">
                            <input class="form-check-input" type="checkbox" name="is_show_home" value="1"
                                id="isShowHome"
                                {{ old('is_show_home', $promotion->is_show_home ?? 0) == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="isShowHome">Hiển thị ở trang chủ</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nội dung -->
            <div class="form-card">
                <h5 class="section-title"><i class="fas fa-file-alt me-2"></i>Nội dung khuyến mãi</h5>
                <div class="mb-3">
                    <label class="form-label">Nội dung <span class="text-danger">*</span></label>
                    <textarea id="editor" name="content_html">{{ old('content_html', $promotion->content_html) }}</textarea>
                </div>
            </div>

            <!-- Footer -->
            <div class="form-card">
                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ route('admin.promotion-text.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Hủy bỏ
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Cập nhật
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'), {
                heading: {
                    options: [{
                            model: 'paragraph',
                            title: 'Paragraph',
                            class: 'ck-heading_paragraph'
                        },
                        {
                            model: 'heading1',
                            view: 'h1',
                            title: 'Heading 1',
                            class: 'ck-heading_heading1'
                        },
                        {
                            model: 'heading2',
                            view: 'h2',
                            title: 'Heading 2',
                            class: 'ck-heading_heading2'
                        },
                        {
                            model: 'heading3',
                            view: 'h3',
                            title: 'Heading 3',
                            class: 'ck-heading_heading3'
                        },
                    ]
                },
                toolbar: [
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough', '|',
                    'bulletedList', 'numberedList', '|',
                    'alignment', '|',
                    'link', 'blockQuote', 'insertTable', '|',
                    'undo', 'redo'
                ],
                language: 'vi'
            })
            .catch(error => {
                console.error(error);
            });

        document.getElementById('thumbnailInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('thumbnailPreview');
            const current = document.getElementById('currentThumbnail');
            const showHomeWrapper = document.getElementById('showHomeWrapper');
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (current) current.style.display = 'none';
                };
                reader.readAsDataURL(file);
                showHomeWrapper.style.display = 'block';
            } else {
                preview.style.display = 'none';
                if (current) current.style.display = 'block';
                if (!current) {
                    showHomeWrapper.style.display = 'none';
                    document.getElementById('isShowHome').checked = false;
                }
            }
        });
    </script>
@endsection
