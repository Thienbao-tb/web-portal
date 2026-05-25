@extends('layouts.main')

@section('title', 'Thông tin tài khoản')

@php
    // Helper function để lấy chữ cái đầu
    $getInitials = function ($name) {
        if (!$name) {
            return 'NA';
        }
        $words = explode(' ', trim($name));
        if (count($words) >= 2) {
            return strtoupper(mb_substr($words[0], 0, 1) . mb_substr(end($words), 0, 1));
        }
        return strtoupper(mb_substr($name, 0, 2));
    };

    // Lấy tên hiển thị
    $displayName = $customerProfile->company ?? ($customerProfile->name ?? 'N/A');
    $initials = $getInitials($displayName);
@endphp

@section('content')
    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1 text-capitalize">Thông tin tài khoản</h2>
                <p class="text-muted mb-0">
                    <i class="fas fa-user-circle me-1"></i>
                    Quản lý thông tin tài khoản của bạn
                </p>
            </div>
            {{-- <div>
                <button class="btn btn-outline-secondary me-2" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> In thông tin
                </button>
            </div> --}}
        </div>

        <div class="row g-4">
            <!-- Profile Content -->
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <!-- Profile Header -->
                        <div class="row align-items-center mb-4 pb-4 border-bottom">
                            <div class="col-auto">
                                <div class="position-relative d-inline-block">
                                    <div class="avatar-xl rounded-circle bg-primary bg-gradient d-flex align-items-center justify-content-center"
                                        style="width: 100px; height: 100px;">
                                        <span class="text-white" style="font-size: 2.5rem;">{{ $initials }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <h3 class="fw-bold mb-2">{{ $displayName }}</h3>
                                <p class="text-muted mb-2">{{ $customerProfile->company ?? 'N/A' }}</p>
                                <div class="d-flex gap-2 flex-wrap">
                                    <span class="badge bg-primary-subtle text-primary">
                                        <i
                                            class="fas fa-users me-1"></i>{{ $customerProfile->customer_group_name ?? 'N/A' }}
                                    </span>

                                </div>
                            </div>
                        </div>

                        <!-- Basic Information Group -->
                        <div class="mb-4">
                            <h5 class="fw-bold mb-3  text-capitalize">
                                <i class="fas fa-info-circle text-primary me-2 text-capitalize"></i>Thông tin cơ bản
                            </h5>
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <label class="text-muted  mb-2 d-block">
                                        <i class="fas fa-id-card me-1"></i>Mã khách hàng
                                    </label>
                                    <span class="fw-semibold">{{ $customerProfile->customer_code ?? 'N/A' }}</span>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted  mb-2 d-block">
                                        <i class="fas fa-building me-1"></i>Tên công ty
                                    </label>
                                    <span class="fw-semibold">{{ $customerProfile->company ?? 'N/A' }}</span>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted  mb-2 d-block">
                                        <i class="fas fa-file-invoice me-1"></i>Mã số thuế
                                    </label>
                                    <span class="fw-semibold">{{ $customerProfile->vat_no ?: 'Chưa cập nhật' }}</span>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted  mb-2 d-block">
                                        <i class="fas fa-users me-1"></i>Nhóm khách hàng
                                    </label>
                                    <span class="fw-semibold">{{ $customerProfile->customer_group_name ?? 'N/A' }}</span>
                                </div>

                                <div class="col-md-4">
                                    <label class="text-muted  mb-2 d-block">
                                        <i class="fas fa-calendar me-1"></i>Ngày tạo
                                    </label>
                                    <span class="fw-semibold">
                                        {{ $customerProfile->created ? \Carbon\Carbon::parse($customerProfile->created)->format('d/m/Y H:i') : 'N/A' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information Group -->
                        <div class="mb-4 pb-4 border-bottom">
                            <h5 class="fw-bold mb-3 text-capitalize">
                                <i class="fas fa-address-book text-primary me-2 text-capitalize"></i>Thông tin liên hệ
                            </h5>
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <label class="text-muted  mb-2 d-block">
                                        <i class="fas fa-phone me-1"></i>Số điện thoại
                                    </label>
                                    <span class="fw-semibold">{{ $customerProfile->phone ?: 'Chưa cập nhật' }}</span>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted  mb-2 d-block">
                                        <i class="fas fa-envelope me-1"></i>Email
                                    </label>
                                    <span class="fw-semibold">{{ $customerProfile->email ?: 'Chưa cập nhật' }}</span>
                                </div>

                            </div>
                        </div>

                        <!-- Address Information Group -->
                        <div class="mb-0">
                            <h5 class="fw-bold mb-3 text-capitalize">
                                <i class="fas fa-map-marker-alt text-primary me-2 text-capitalize"></i>Thông tin địa chỉ
                            </h5>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="text-muted  mb-2 d-block">
                                        <i class="fas fa-location-dot me-1"></i>Địa chỉ giao hàng
                                    </label>
                                    <span class="fw-semibold">{{ $customerProfile->address ?: 'Chưa cập nhật' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted  mb-2 d-block">
                                        <i class="fas fa-file-invoice me-1"></i>Địa chỉ xuất hóa đơn VAT
                                    </label>
                                    <span class="fw-semibold">{{ $customerProfile->vat_address ?: 'Chưa cập nhật' }}</span>
                                </div>
                                {{-- @if ($customerProfile->name_buy_vat)
                                    <div class="col-md-6">
                                        <label class="text-muted  mb-2 d-block">
                                            <i class="fas fa-receipt me-1"></i>Tên mua hàng VAT
                                        </label>
                                        <span class="fw-semibold">{{ $customerProfile->name_buy_vat }}</span>
                                    </div>
                                @endif --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .avatar-xl {
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        }

        @media print {
            .btn {
                display: none !important;
            }
        }
    </style>
@endsection
