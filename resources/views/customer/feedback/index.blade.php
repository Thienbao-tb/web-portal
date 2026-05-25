@extends('layouts.main')

@section('title', 'Góp ý')

@section('content')
    <div class="container-fluid p-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h4 class="mb-0 fw-bold">
                            <i style="color: var(--primary-color) !important"
                                class="fas fa-comment-dots text-primary me-2"></i>Góp ý
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        {{-- Success Message --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Error Message --}}
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="alert alert-info d-flex align-items-start mb-4" role="alert">
                            <i class="fas fa-info-circle me-3 mt-1"></i>
                            <div>
                                <strong>Ý kiến của bạn rất quan trọng!</strong>
                                <div class="mt-1">Chúng tôi luôn lắng nghe và cải thiện để phục vụ bạn tốt hơn.</div>
                            </div>
                        </div>

                        <form action="{{ route('customer.feedback.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Chủ đề <span class="text-danger">*</span></label>
                                <select class="form-select @error('topic') is-invalid @enderror" name="topic" required>
                                    <option value="">Chọn chủ đề</option>
                                    <option value="Chất lượng sản phẩm"
                                        {{ old('topic') == 'Chất lượng sản phẩm' ? 'selected' : '' }}>Chất lượng sản phẩm
                                    </option>
                                    <option value="Dịch vụ khách hàng"
                                        {{ old('topic') == 'Dịch vụ khách hàng' ? 'selected' : '' }}>Dịch vụ khách hàng
                                    </option>
                                    <option value="Giao hàng" {{ old('topic') == 'Giao hàng' ? 'selected' : '' }}>Giao hàng
                                    </option>
                                    <option value="Giá cả" {{ old('topic') == 'Giá cả' ? 'selected' : '' }}>Giá cả</option>
                                    <option value="Website/Ứng dụng"
                                        {{ old('topic') == 'Website/Ứng dụng' ? 'selected' : '' }}>Website/Ứng dụng</option>
                                    <option value="Khác" {{ old('topic') == 'Khác' ? 'selected' : '' }}>Khác</option>
                                </select>
                                @error('topic')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Nội dung góp ý <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control @error('content') is-invalid @enderror" name="content" rows="6"
                                    placeholder="Nhập nội dung góp ý của bạn..." required>{{ old('content') }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted d-flex align-items-center mt-2">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Chúng tôi sẽ sử dụng thông tin tài khoản của bạn để liên hệ phản hồi
                                </small>
                            </div>

                            <div class="d-grid">
                                <button
                                    style="background-color: var(--primary-color) !important;border-color: var(--primary-color) !important;"
                                    type="submit" class="btn btn-primary py-2">
                                    <i class="fas fa-paper-plane me-2"></i>Gửi góp ý
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
