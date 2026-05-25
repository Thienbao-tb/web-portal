{{-- resources/views/contract/contract.blade.php --}}
@extends('layouts.main')

@section('title', 'Hợp đồng & Phụ lục')

@section('content')
<div class="container-fluid p-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Hợp đồng & Phụ lục</h2>
            <p class="text-muted mb-0">Quản lý hợp đồng và các phụ lục kèm theo</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadContractModal">
            <i class="fas fa-upload me-1"></i> Tải lên hợp đồng mới
        </button>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Loại hợp đồng</label>
                    <select class="form-select">
                        <option>Tất cả</option>
                        <option>Hợp đồng chính</option>
                        <option>Phụ lục</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Trạng thái</label>
                    <select class="form-select">
                        <option>Tất cả</option>
                        <option>Đang hiệu lực</option>
                        <option>Sắp hết hạn</option>
                        <option>Đã hết hạn</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Năm</label>
                    <select class="form-select">
                        <option>2025</option>
                        <option>2024</option>
                        <option>2023</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tìm kiếm</label>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Mã, tên hợp đồng...">
                        <button class="btn btn-outline-secondary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contracts List -->
    <div class="row g-3">
        <!-- Contract Card 1 -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-primary-subtle me-3">
                                <i class="fas fa-file-contract text-primary"></i>
                            </div>
                            <div>
                                <h5 class="mb-1 fw-bold">Hợp đồng Phân phối 2025</h5>
                                <p class="text-muted mb-0 small">Mã: HĐ-2025-001</p>
                            </div>
                        </div>
                        <span class="badge bg-success-subtle text-success">Đang hiệu lực</span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block">Ngày ký</small>
                            <span class="fw-semibold">01/01/2025</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Ngày hết hạn</small>
                            <span class="fw-semibold">31/12/2025</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Giá trị hợp đồng</small>
                            <span class="fw-semibold text-primary">500.000.000 đ</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Phụ lục</small>
                            <span class="fw-semibold">3 phụ lục</span>
                        </div>
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="fas fa-eye me-1"></i> Xem
                            </button>
                            <button class="btn btn-sm btn-outline-info flex-fill">
                                <i class="fas fa-download me-1"></i> Tải xuống
                            </button>
                            <button class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contract Card 2 -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-info-subtle me-3">
                                <i class="fas fa-file-alt text-info"></i>
                            </div>
                            <div>
                                <h5 class="mb-1 fw-bold">Phụ lục 01 - Bổ sung sản phẩm</h5>
                                <p class="text-muted mb-0 small">Mã: PL-2025-001</p>
                            </div>
                        </div>
                        <span class="badge bg-success-subtle text-success">Đang hiệu lực</span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block">Ngày ký</small>
                            <span class="fw-semibold">15/03/2025</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Ngày hết hạn</small>
                            <span class="fw-semibold">31/12/2025</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Hợp đồng gốc</small>
                            <span class="fw-semibold">HĐ-2025-001</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Loại</small>
                            <span class="badge bg-info-subtle text-info">Phụ lục</span>
                        </div>
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="fas fa-eye me-1"></i> Xem
                            </button>
                            <button class="btn btn-sm btn-outline-info flex-fill">
                                <i class="fas fa-download me-1"></i> Tải xuống
                            </button>
                            <button class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contract Card 3 -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-warning-subtle me-3">
                                <i class="fas fa-file-contract text-warning"></i>
                            </div>
                            <div>
                                <h5 class="mb-1 fw-bold">Hợp đồng Phân phối 2024</h5>
                                <p class="text-muted mb-0 small">Mã: HĐ-2024-001</p>
                            </div>
                        </div>
                        <span class="badge bg-danger-subtle text-danger">Đã hết hạn</span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block">Ngày ký</small>
                            <span class="fw-semibold">01/01/2024</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Ngày hết hạn</small>
                            <span class="fw-semibold text-danger">31/12/2024</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Giá trị hợp đồng</small>
                            <span class="fw-semibold">450.000.000 đ</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Phụ lục</small>
                            <span class="fw-semibold">5 phụ lục</span>
                        </div>
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="fas fa-eye me-1"></i> Xem
                            </button>
                            <button class="btn btn-sm btn-outline-info flex-fill">
                                <i class="fas fa-download me-1"></i> Tải xuống
                            </button>
                            <button class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contract Card 4 -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-info-subtle me-3">
                                <i class="fas fa-file-alt text-info"></i>
                            </div>
                            <div>
                                <h5 class="mb-1 fw-bold">Phụ lục 02 - Điều chỉnh giá</h5>
                                <p class="text-muted mb-0 small">Mã: PL-2025-002</p>
                            </div>
                        </div>
                        <span class="badge bg-warning-subtle text-warning">Sắp hết hạn</span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block">Ngày ký</small>
                            <span class="fw-semibold">01/06/2025</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Ngày hết hạn</small>
                            <span class="fw-semibold text-warning">30/11/2025</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Hợp đồng gốc</small>
                            <span class="fw-semibold">HĐ-2025-001</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Loại</small>
                            <span class="badge bg-info-subtle text-info">Phụ lục</span>
                        </div>
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="fas fa-eye me-1"></i> Xem
                            </button>
                            <button class="btn btn-sm btn-outline-info flex-fill">
                                <i class="fas fa-download me-1"></i> Tải xuống
                            </button>
                            <button class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">Hiển thị 1-4 trong 4 hợp đồng</div>
        <nav>
            <ul class="pagination mb-0">
                <li class="page-item disabled"><a class="page-link" href="#">Trước</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item disabled"><a class="page-link" href="#">Sau</a></li>
            </ul>
        </nav>
    </div>
</div>

<!-- Upload Contract Modal -->
<div class="modal fade" id="uploadContractModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Tải lên hợp đồng mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Loại tài liệu</label>
                    <select class="form-select">
                        <option>Hợp đồng chính</option>
                        <option>Phụ lục</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tên hợp đồng</label>
                    <input type="text" class="form-control" placeholder="Nhập tên hợp đồng">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">File đính kèm</label>
                    <input type="file" class="form-control">
                    <small class="text-muted">Chấp nhận: PDF, Word, Excel. Tối đa 10MB</small>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary">Tải lên</button>
            </div>
        </div>
    </div>
</div>
@endsection