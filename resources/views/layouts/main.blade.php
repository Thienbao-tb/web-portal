<!-- resources/views/layouts/main.blade.php -->
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kim Đô - Cổng Khách Hàng')</title>
    <link rel="icon" type="image/x-icon" href="{{ URL::asset('images/logo.png') }}">

    @include('layouts.head-css')

    @stack('css')
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #2563EB;
            /* --primary-color: rgb(45, 1, 63); */
            --color-purple: #8B5CF6;
            --color-light-purple: #F5F3FF;
            --color-green: #71dd37;
            --color-light-green: #e8fadf;
        }



        html,
        body {
            overflow-x: hidden !important;
            overflow-y: auto !important;
            height: auto !important;
            max-height: none !important;
        }

        body {
            background-color: #f8f9fa;
            position: relative;
        }

        /* Layout chính */
        .main-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar cố định bên trái */
        .sidebar-wrapper {
            width: 280px;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            background-color: #ffffff;
            transition: width 0.3s ease;
        }

        .sidebar-wrapper.collapsed {
            width: 86px;
            overflow: visible;
        }

        /* Content area bên phải */
        .content-wrapper {
            margin-left: 280px;
            width: calc(100% - 280px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease, width 0.3s ease;
        }

        .sidebar-wrapper.collapsed~.content-wrapper {
            margin-left: 86px;
            width: calc(100% - 86px);
        }

        /* Navbar - Fixed at top of content area */
        .navbar-wrapper {
            position: fixed;
            top: 0;
            left: 280px;
            /* Start after sidebar */
            right: 0;
            z-index: 999;
            background: white;
            border-bottom: 1px solid #e9ecef;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: left 0.3s ease;
        }

        .sidebar-wrapper.collapsed~.content-wrapper .navbar-wrapper {
            left: 86px;
        }

        /* Main content - Add padding-top for fixed navbar */
        .main-content {
            flex: 1;
            background-color: #f8f9fa;
            padding-top: 76px;
            /* Height của navbar */
            min-height: calc(100vh - 76px);
        }

        /* Footer */
        .footer-wrapper {
            margin-top: auto;
        }

        /* Scrollbar cho sidebar */
        .sidebar-wrapper::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .sidebar-wrapper::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .sidebar-wrapper::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .sidebar-wrapper {
                width: 100%;
                position: relative;
                height: auto;
                z-index: 1001;
            }

            .content-wrapper {
                margin-left: 0;
                width: 100%;
            }

            .navbar-wrapper {
                position: fixed;
                left: 0;
                right: 0;
                top: 0;
            }

            .main-content {
                padding-top: 76px;
            }
        }
    </style>
</head>

<body>
    <div class="main-wrapper">
        <!-- Sidebar cố định bên trái -->
        <aside class="sidebar-wrapper" id="sidebarWrapper">
            @include('layouts.sidebar')
        </aside>

        <!-- Content area bên phải -->
        <div class="content-wrapper">
            <!-- Navbar - Fixed -->
            <div class="navbar-wrapper">
                @include('layouts.navbar')
            </div>



            <!-- Main content -->
            <main class="main-content">
                @yield('content')
            </main>

            <!-- Footer -->
            <div class="footer-wrapper">
                @include('layouts.footer')
            </div>
        </div>
    </div>

    <!-- Modal Đổi Mật Khẩu -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="changePasswordModalLabel">
                        <i class="fas fa-key text-primary me-2"></i>Đổi Mật Khẩu
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <div id="changePasswordAlert" class="alert d-none" role="alert"></div>

                    <form id="changePasswordForm">
                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">Mật khẩu hiện tại <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" class="form-control border-start-0" id="current_password"
                                    name="current_password" placeholder="Nhập mật khẩu hiện tại" required>
                                <button class="btn btn-outline-secondary border-start-0" type="button"
                                    onclick="togglePassword('current_password')">
                                    <i class="fas fa-eye" id="current_password_icon"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback" id="current_password_error"></div>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label fw-semibold">Mật khẩu mới <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" class="form-control border-start-0" id="new_password"
                                    name="new_password" placeholder="Nhập mật khẩu mới (tối thiểu 6 ký tự)" required
                                    minlength="6">
                                <button class="btn btn-outline-secondary border-start-0" type="button"
                                    onclick="togglePassword('new_password')">
                                    <i class="fas fa-eye" id="new_password_icon"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback" id="new_password_error"></div>
                            <small class="text-muted">Mật khẩu phải có ít nhất 6 ký tự</small>
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label fw-semibold">Xác nhận mật khẩu mới
                                <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" class="form-control border-start-0"
                                    id="new_password_confirmation" name="new_password_confirmation"
                                    placeholder="Nhập lại mật khẩu mới" required>
                                <button class="btn btn-outline-secondary border-start-0" type="button"
                                    onclick="togglePassword('new_password_confirmation')">
                                    <i class="fas fa-eye" id="new_password_confirmation_icon"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback" id="new_password_confirmation_error"></div>
                        </div>

                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Lưu ý:</strong> Sau khi đổi mật khẩu thành công, bạn sẽ cần đăng nhập lại với mật
                            khẩu mới.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Hủy
                    </button>
                    <button type="button" class="btn btn-primary" id="changePasswordBtn">
                        <i class="fas fa-check me-1"></i>Đổi mật khẩu
                    </button>
                </div>
            </div>
        </div>
    </div>

    @vite(['resources/js/app.js'])
    @stack('js')
</body>

</html>
