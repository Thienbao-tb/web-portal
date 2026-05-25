<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng ký - Hệ thống Phân phối Dược</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd 0%, #ffffff 50%, #e8f5e9 100%);
            min-height: 100vh;
        }
        .auth-card {
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .type-card {
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .type-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .type-card.type-blue {
            background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
        }
        .type-card.type-purple {
            background: linear-gradient(135deg, #9c27b0 0%, #7b1fa2 100%);
        }
        .type-card.type-green {
            background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        }
        .type-card.type-red {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
        }
        .auth-sidebar {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            color: white;
            padding: 2rem;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(25, 118, 210, 0.25);
            border-color: #1976d2;
        }
        .btn-primary {
            background-color: #1976d2;
            border-color: #1976d2;
        }
        .btn-primary:hover {
            background-color: #1565c0;
            border-color: #1565c0;
        }
        .input-group-text {
            background-color: transparent;
            border-right: 0;
        }
        .form-control {
            border-left: 0;
        }
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .modal-content-custom {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: #d4edda;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }
        .verify-icon {
            width: 64px;
            height: 64px;
            background: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        .form-section {
            max-height: 70vh;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay d-none">
        <div class="bg-white rounded p-4 text-center">
            <i class="fas fa-spinner fa-spin fa-3x text-primary"></i>
            <p class="mt-3 mb-0">Đang xử lý...</p>
        </div>
    </div>

    <!-- Main Container -->
    <div id="mainContainer" class="container py-5">
        
        <!-- Customer Type Selection -->
        <div id="typeSelection" class="text-center" style="max-width: 1000px; margin: 0 auto;">
            <div class="mb-5">
                <h2 class="h3 fw-bold mb-3">Chọn loại hình kinh doanh</h2>
                <p class="text-muted">Vui lòng chọn nhóm khách hàng phù hợp với cơ sở của bạn</p>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="type-card type-blue text-white p-4 rounded-3" onclick="selectType('retail_pharmacy')">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-white bg-opacity-25 p-3 rounded">
                                <i class="fas fa-store fa-2x"></i>
                            </div>
                            <div class="text-start flex-grow-1">
                                <h3 class="h5 fw-bold mb-2">Nhà thuốc lẻ</h3>
                                <p class="small mb-0 opacity-75">Nhà thuốc bán lẻ cho người tiêu dùng</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="type-card type-purple text-white p-4 rounded-3" onclick="selectType('wholesale_pharmacy')">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-white bg-opacity-25 p-3 rounded">
                                <i class="fas fa-building fa-2x"></i>
                            </div>
                            <div class="text-start flex-grow-1">
                                <h3 class="h5 fw-bold mb-2">Nhà thuốc sỉ</h3>
                                <p class="small mb-0 opacity-75">Nhà thuốc bán sỉ cho các cửa hàng</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="type-card type-green text-white p-4 rounded-3" onclick="selectType('large_pharmacy')">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-white bg-opacity-25 p-3 rounded">
                                <i class="fas fa-shopping-cart fa-2x"></i>
                            </div>
                            <div class="text-start flex-grow-1">
                                <h3 class="h5 fw-bold mb-2">Nhà thuốc lớn</h3>
                                <p class="small mb-0 opacity-75">Chuỗi nhà thuốc hoặc hệ thống lớn</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="type-card type-red text-white p-4 rounded-3" onclick="selectType('hospital')">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-white bg-opacity-25 p-3 rounded">
                                <i class="fas fa-hospital fa-2x"></i>
                            </div>
                            <div class="text-start flex-grow-1">
                                <h3 class="h5 fw-bold mb-2">Bệnh viện</h3>
                                <p class="small mb-0 opacity-75">Bệnh viện và cơ sở y tế</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <a href="/login" class="text-decoration-none text-muted small">
                    Đã có tài khoản? <span class="text-primary fw-semibold">Đăng nhập</span>
                </a>
            </div>
        </div>

        <!-- Register Form -->
        <div id="registerForm" class="auth-card bg-white d-none" style="max-width: 1000px; margin: 0 auto;">
            <div class="row g-0">
                <div class="col-md-4 auth-sidebar d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <i class="fas fa-building fa-3x mb-3"></i>
                        <h1 class="h4 fw-bold mb-3">Hệ thống Phân phối Dược</h1>
                        <p class="small opacity-75">Nền tảng đặt hàng thuốc trực tuyến cho các cơ sở y tế</p>
                    </div>
                    <div id="selectedTypeInfo" class="bg-white bg-opacity-10 rounded p-3 mb-4">
                        <p class="small fw-semibold mb-2">Đang đăng ký:</p>
                        <p id="selectedTypeName" class="mb-0 fw-bold"></p>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fas fa-check-circle mt-1"></i>
                            <small>Đặt hàng nhanh chóng, tiện lợi</small>
                        </div>
                        <div class="d-flex align-items-start gap-2">
                            <i class="fas fa-check-circle mt-1"></i>
                            <small>Giá cạnh tranh, chính hãng 100%</small>
                        </div>
                        <div class="d-flex align-items-start gap-2">
                            <i class="fas fa-check-circle mt-1"></i>
                            <small>Giao hàng nhanh toàn quốc</small>
                        </div>
                        <div class="d-flex align-items-start gap-2">
                            <i class="fas fa-check-circle mt-1"></i>
                            <small>Hỗ trợ 24/7</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 p-4">
                    <div class="mb-4">
                        <h2 class="h4 fw-bold mb-2">Đăng ký tài khoản</h2>
                        <p class="text-muted small">Điền thông tin để tạo tài khoản mới</p>
                    </div>

                    <button onclick="backToTypeSelection()" class="btn btn-link text-decoration-none p-0 mb-3 small">
                        <i class="fas fa-arrow-left"></i> Đổi loại hình kinh doanh
                    </button>

                    <!-- Alert Messages -->
                    <div id="alertMessage" class="alert d-none" role="alert"></div>

                    <div id="formFields" class="form-section"></div>

                    <button onclick="handleRegister()" class="btn btn-primary w-100 py-2 fw-semibold mt-4">
                        Đăng ký
                    </button>

                    <div class="text-center mt-3">
                        <span class="text-muted small">Đã có tài khoản?</span>
                        <a href="/login" class="ms-2 small fw-semibold text-decoration-none">Đăng nhập</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Verification Modal -->
    <div id="verificationModal" class="modal-overlay d-none">
        <div class="modal-content-custom text-center">
            <div class="verify-icon">
                <i class="fas fa-envelope fa-2x text-primary"></i>
            </div>
            <h2 class="h4 fw-bold mb-2">Xác thực Email</h2>
            <p class="text-muted small mb-4">
                Nhập mã 6 số đã được gửi đến<br>
                <span id="verifyEmail" class="fw-semibold text-primary"></span>
            </p>

            <div id="verifyAlert" class="alert d-none mb-3" role="alert"></div>

            <div class="mb-4">
                <input type="text" id="verificationCode" maxlength="6"
                    class="form-control form-control-lg text-center fs-3" 
                    style="letter-spacing: 0.5rem;"
                    placeholder="000000">
                <div class="invalid-feedback d-block d-none" id="code-error"></div>
            </div>

            <button onclick="verifyCode()" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                Xác nhận
            </button>

            <button onclick="resendCode()" class="btn btn-link w-100 text-decoration-none small">
                Gửi lại mã xác thực
            </button>

            <button onclick="backToForm()" class="btn btn-link w-100 text-decoration-none text-muted small mt-2">
                <i class="fas fa-arrow-left"></i> Quay lại
            </button>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="modal-overlay d-none">
        <div class="modal-content-custom text-center">
            <div class="success-icon">
                <i class="fas fa-check-circle fa-3x text-success"></i>
            </div>
            <h2 class="h4 fw-bold mb-3">Thành công!</h2>
            <p class="text-muted mb-4">Đăng ký thành công! Tài khoản của bạn đang được xét duyệt.</p>
            <div class="alert alert-info text-start small mb-4">
                <strong>Lưu ý:</strong> Tài khoản của bạn đang được bộ phận kinh doanh xét duyệt. 
                Chúng tôi sẽ liên hệ với bạn trong vòng 24-48 giờ.
            </div>
            <a href="/login" class="btn btn-primary w-100 py-2 fw-semibold">
                Về trang đăng nhập
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedCustomerType = null;
        let userEmail = '';

        const customerTypes = {
            retail_pharmacy: {
                name: 'Nhà thuốc lẻ',
                fields: [
                    {name: 'pharmacy_name', label: 'Tên nhà thuốc', icon: 'fa-store', placeholder: 'Nhà thuốc Sức Khỏe'},
                    {name: 'owner_name', label: 'Tên chủ sở hữu', icon: 'fa-user', placeholder: 'Nguyễn Văn A'},
                    {name: 'phone', label: 'Số điện thoại', icon: 'fa-phone', placeholder: '0987654321'},
                    {name: 'address', label: 'Địa chỉ', icon: 'fa-map-marker-alt', placeholder: '123 Đường ABC, Quận 1, TP.HCM'},
                    {name: 'business_license', label: 'Số giấy phép kinh doanh', icon: 'fa-file-alt', placeholder: '0123456789'},
                    {name: 'pharmacist_license', label: 'Số chứng chỉ hành nghề dược', icon: 'fa-certificate', placeholder: 'DP-12345'}
                ]
            },
            wholesale_pharmacy: {
                name: 'Nhà thuốc sỉ',
                fields: [
                    {name: 'pharmacy_name', label: 'Tên nhà thuốc', icon: 'fa-store', placeholder: 'Nhà thuốc Sức Khỏe'},
                    {name: 'owner_name', label: 'Tên chủ sở hữu', icon: 'fa-user', placeholder: 'Nguyễn Văn A'},
                    {name: 'phone', label: 'Số điện thoại', icon: 'fa-phone', placeholder: '0987654321'},
                    {name: 'address', label: 'Địa chỉ', icon: 'fa-map-marker-alt', placeholder: '123 Đường ABC, Quận 1, TP.HCM'},
                    {name: 'business_license', label: 'Số giấy phép kinh doanh', icon: 'fa-file-alt', placeholder: '0123456789'},
                    {name: 'tax_code', label: 'Mã số thuế', icon: 'fa-file-invoice', placeholder: '0123456789'},
                    {name: 'warehouse_address', label: 'Địa chỉ kho', icon: 'fa-warehouse', placeholder: '789 KCN, Quận 9, TP.HCM'},
                    {name: 'estimated_order_volume', label: 'Khối lượng đặt hàng dự kiến (triệu/tháng)', icon: 'fa-chart-line', placeholder: '50'}
                ]
            },
            large_pharmacy: {
                name: 'Nhà thuốc lớn',
                fields: [
                    {name: 'chain_name', label: 'Tên chuỗi nhà thuốc', icon: 'fa-building', placeholder: 'Pharmacity'},
                    {name: 'representative_name', label: 'Người đại diện', icon: 'fa-user-tie', placeholder: 'Trần Thị B'},
                    {name: 'phone', label: 'Số điện thoại', icon: 'fa-phone', placeholder: '0987654321'},
                    {name: 'head_office_address', label: 'Địa chỉ trụ sở chính', icon: 'fa-map-marker-alt', placeholder: '456 Đường XYZ, Quận 3, TP.HCM'},
                    {name: 'business_license', label: 'Số giấy phép kinh doanh', icon: 'fa-file-alt', placeholder: '0123456789'},
                    {name: 'tax_code', label: 'Mã số thuế', icon: 'fa-file-invoice', placeholder: '0123456789'},
                    {name: 'number_of_branches', label: 'Số lượng chi nhánh', icon: 'fa-store-alt', placeholder: '10'},
                    {name: 'estimated_order_volume', label: 'Khối lượng đặt hàng dự kiến (triệu/tháng)', icon: 'fa-chart-line', placeholder: '100'}
                ]
            },
            hospital: {
                name: 'Bệnh viện',
                fields: [
                    {name: 'hospital_name', label: 'Tên bệnh viện', icon: 'fa-hospital', placeholder: 'Bệnh viện Đa khoa'},
                    {name: 'representative_name', label: 'Người đại diện', icon: 'fa-user-tie', placeholder: 'BS. Lê Văn C'},
                    {name: 'phone', label: 'Số điện thoại', icon: 'fa-phone', placeholder: '0987654321'},
                    {name: 'address', label: 'Địa chỉ', icon: 'fa-map-marker-alt', placeholder: '789 Đường DEF, Quận 5, TP.HCM'},
                    {name: 'hospital_license', label: 'Số giấy phép hoạt động BV', icon: 'fa-file-medical', placeholder: 'BV-67890'},
                    {name: 'tax_code', label: 'Mã số thuế', icon: 'fa-file-invoice', placeholder: '0123456789'},
                    {name: 'bed_count', label: 'Số giường bệnh', icon: 'fa-bed', placeholder: '200'},
                    {name: 'department_contact', label: 'Bộ phận liên hệ', icon: 'fa-users', placeholder: 'Phòng Dược'}
                ]
            }
        };

        function show(id) {
            document.getElementById(id).classList.remove('d-none');
        }

        function hide(id) {
            document.getElementById(id).classList.add('d-none');
        }

        function showLoading() {
            show('loadingOverlay');
        }

        function hideLoading() {
            hide('loadingOverlay');
        }

        function selectType(type) {
            selectedCustomerType = type;
            hide('typeSelection');
            show('registerForm');
            document.getElementById('selectedTypeName').textContent = customerTypes[type].name;
            renderRegisterForm();
        }

        function backToTypeSelection() {
            selectedCustomerType = null;
            hide('registerForm');
            show('typeSelection');
            clearErrors();
        }

        function renderRegisterForm() {
            const typeConfig = customerTypes[selectedCustomerType];
            let html = `
                <div class="alert alert-light border mb-4">
                    <h6 class="fw-semibold mb-2">Thông tin doanh nghiệp</h6>
                    <p class="small text-muted mb-0">Vui lòng điền đầy đủ thông tin để được xét duyệt</p>
                </div>
            `;
            
            typeConfig.fields.forEach(field => {
                html += `
                    <div class="mb-3">
                        <label class="form-label fw-medium small">
                            ${field.label} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas ${field.icon} text-muted"></i>
                            </span>
                            <input type="text" id="${field.name}" name="${field.name}"
                                class="form-control" placeholder="${field.placeholder}">
                        </div>
                        <div class="invalid-feedback d-block d-none" id="${field.name}-error"></div>
                    </div>
                `;
            });
            
            html += `
                <div class="alert alert-light border my-4">
                    <h6 class="fw-semibold mb-0">Thông tin đăng nhập</h6>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium small">
                        Email <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-envelope text-muted"></i>
                        </span>
                        <input type="email" id="email" name="email"
                            class="form-control" placeholder="email@example.com">
                    </div>
                    <div class="invalid-feedback d-block d-none" id="email-error"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium small">
                        Mật khẩu <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-lock text-muted"></i>
                        </span>
                        <input type="password" id="password" name="password"
                            class="form-control" placeholder="••••••••">
                    </div>
                    <div class="invalid-feedback d-block d-none" id="password-error"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium small">
                        Xác nhận mật khẩu <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-lock text-muted"></i>
                        </span>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control" placeholder="••••••••">
                    </div>
                    <div class="invalid-feedback d-block d-none" id="password_confirmation-error"></div>
                </div>
            `;
            
            document.getElementById('formFields').innerHTML = html;
            clearErrors();
        }

        function clearErrors() {
            document.querySelectorAll('[id$="-error"]').forEach(el => {
                el.classList.add('d-none');
                el.textContent = '';
            });
            document.querySelectorAll('.form-control').forEach(input => {
                input.classList.remove('is-invalid');
            });
            hide('alertMessage');
        }

        function showError(field, message) {
            const errorEl = document.getElementById(field + '-error');
            const inputEl = document.getElementById(field);
            if (errorEl && inputEl) {
                errorEl.textContent = message;
                errorEl.classList.remove('d-none');
                inputEl.classList.add('is-invalid');
            }
        }

        function showAlert(message, type = 'error') {
            const alertEl = document.getElementById('alertMessage');
            alertEl.textContent = message;
            alertEl.className = `alert ${type === 'success' ? 'alert-success' : 'alert-danger'}`;
            show('alertMessage');
        }

        function getFormData() {
            const formData = new FormData();
            formData.append('customer_type', selectedCustomerType);
            
            const typeConfig = customerTypes[selectedCustomerType];
            typeConfig.fields.forEach(field => {
                const value = document.getElementById(field.name)?.value || '';
                formData.append(field.name, value);
            });
            
            formData.append('email', document.getElementById('email')?.value || '');
            formData.append('password', document.getElementById('password')?.value || '');
            formData.append('password_confirmation', document.getElementById('password_confirmation')?.value || '');
            
            return formData;
        }

        async function handleRegister() {
            clearErrors();
            
            const formData = getFormData();
            
            showLoading();
            
            try {
                const response = await fetch('/register', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                hideLoading();
                
                if (response.ok) {
                    userEmail = document.getElementById('email').value;
                    hide('registerForm');
                    show('verificationModal');
                    document.getElementById('verifyEmail').textContent = userEmail;
                } else {
                    if (data.errors) {
                        Object.keys(data.errors).forEach(field => {
                            showError(field, data.errors[field][0]);
                        });
                    } else {
                        showAlert(data.message || 'Có lỗi xảy ra, vui lòng thử lại!');
                    }
                }
            } catch (error) {
                hideLoading();
                showAlert('Không thể kết nối đến server. Vui lòng thử lại!');
                console.error('Error:', error);
            }
        }

        async function verifyCode() {
            clearErrors();
            
            const code = document.getElementById('verificationCode').value;
            
            if (!code || code.length !== 6) {
                const errorEl = document.getElementById('code-error');
                errorEl.textContent = 'Vui lòng nhập mã xác thực 6 số';
                errorEl.classList.remove('d-none');
                return;
            }
            
            showLoading();
            
            try {
                const response = await fetch('/api/auth/verify-email', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: userEmail,
                        code: code
                    })
                });
                
                const data = await response.json();
                
                hideLoading();
                
                if (response.ok) {
                    hide('verificationModal');
                    show('successModal');
                } else {
                    const verifyAlert = document.getElementById('verifyAlert');
                    verifyAlert.textContent = data.message || 'Mã xác thực không đúng!';
                    verifyAlert.className = 'alert alert-danger mb-3';
                    show('verifyAlert');
                }
            } catch (error) {
                hideLoading();
                const verifyAlert = document.getElementById('verifyAlert');
                verifyAlert.textContent = 'Không thể kết nối đến server!';
                verifyAlert.className = 'alert alert-danger mb-3';
                show('verifyAlert');
                console.error('Error:', error);
            }
        }

        async function resendCode() {
            showLoading();
            
            try {
                const response = await fetch('/api/auth/resend-verification', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: userEmail
                    })
                });
                
                const data = await response.json();
                
                hideLoading();
                
                const verifyAlert = document.getElementById('verifyAlert');
                verifyAlert.textContent = data.message || 'Mã xác thực mới đã được gửi!';
                verifyAlert.className = 'alert alert-success mb-3';
                show('verifyAlert');
                
                setTimeout(() => {
                    hide('verifyAlert');
                }, 3000);
            } catch (error) {
                hideLoading();
                console.error('Error:', error);
            }
        }

        function backToForm() {
            hide('verificationModal');
            show('registerForm');
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    if (!document.getElementById('verificationModal').classList.contains('d-none')) {
                        verifyCode();
                    } else if (!document.getElementById('registerForm').classList.contains('d-none')) {
                        handleRegister();
                    }
                }
            });
        });
    </script>
</body>
</html>