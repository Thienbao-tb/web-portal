<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Kim Đô</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-purple-50 min-h-screen">
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6">
            <i class="fas fa-spinner fa-spin text-4xl text-blue-600"></i>
            <p class="mt-4 text-gray-700">Đang xử lý...</p>
        </div>
    </div>

    <!-- Main Container -->
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Back to Home -->
            <div class="mb-4">
                <a href="/" class="inline-flex items-center text-gray-600 hover:text-blue-600 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Quay lại trang chủ
                </a>
            </div>

            <!-- Login Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-br from-blue-600 to-purple-600 p-6 text-white text-center">
                    <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-pills text-4xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold mb-2">Đăng nhập</h1>
                    <p class="text-blue-100">Chào mừng bạn quay trở lại!</p>
                </div>

                <!-- Form -->
                <div class="p-8">
                    <!-- Alert Messages -->
                    <div id="alertMessage" class="hidden mb-4 p-3 rounded-lg"></div>

                    <form id="loginForm" onsubmit="handleLogin(event)">
                        <!-- Email -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                                    placeholder="email@example.com"
                                    required>
                            </div>
                            <p class="hidden text-sm text-red-600 mt-1" id="email-error"></p>
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Mật khẩu <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password"
                                    class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                                    placeholder="••••••••"
                                    required>
                                <button 
                                    type="button" 
                                    onclick="togglePassword()"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                            <p class="hidden text-sm text-red-600 mt-1" id="password-error"></p>
                        </div>

                        <!-- Remember & Forgot -->
                        <div class="flex items-center justify-between mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Ghi nhớ đăng nhập</span>
                            </label>
                            <a href="/forgot-password" class="text-sm text-blue-600 hover:text-blue-700 font-semibold">
                                Quên mật khẩu?
                            </a>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transform hover:scale-[1.02] transition-all duration-200 shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Đăng nhập
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-gray-500">Hoặc</span>
                        </div>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center">
                        <span class="text-gray-600">Chưa có tài khoản?</span>
                        <a href="/register" class="ml-2 text-blue-600 font-semibold hover:text-blue-700">
                            Đăng ký ngay
                        </a>
                    </div>
                </div>
            </div>

            <!-- Support Info -->
            <div class="mt-6 text-center text-sm text-gray-600">
                <p>Cần hỗ trợ? Liên hệ:</p>
                <p class="mt-1">
                    <i class="fas fa-phone mr-1"></i>
                    <a href="tel:1900xxxx" class="text-blue-600 font-semibold">1900 xxxx</a>
                    <span class="mx-2">|</span>
                    <i class="fas fa-envelope mr-1"></i>
                    <a href="mailto:support@Kim Đô.vn" class="text-blue-600 font-semibold">support@Kim Đô.vn</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Clear errors
        function clearErrors() {
            document.querySelectorAll('[id$="-error"]').forEach(el => {
                el.classList.add('hidden');
                el.textContent = '';
            });
            document.querySelectorAll('input').forEach(input => {
                input.classList.remove('border-red-500');
            });
            document.getElementById('alertMessage').classList.add('hidden');
        }

        // Show error
        function showError(field, message) {
            const errorEl = document.getElementById(field + '-error');
            const inputEl = document.getElementById(field);
            if (errorEl && inputEl) {
                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
                inputEl.classList.add('border-red-500');
            }
        }

        // Show alert
        function showAlert(message, type = 'error') {
            const alertEl = document.getElementById('alertMessage');
            alertEl.textContent = message;
            alertEl.className = `mb-4 p-3 rounded-lg ${type === 'success' ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-700'}`;
            alertEl.classList.remove('hidden');
        }

        // Show loading
        function showLoading() {
            document.getElementById('loadingOverlay').classList.remove('hidden');
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').classList.add('hidden');
        }

        // Handle login
        async function handleLogin(event) {
            event.preventDefault();
            clearErrors();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // Basic validation
            if (!email) {
                showError('email', 'Vui lòng nhập email');
                return;
            }
            if (!password) {
                showError('password', 'Vui lòng nhập mật khẩu');
                return;
            }

            showLoading();

            try {
                // Simulate API call
                await new Promise(resolve => setTimeout(resolve, 1500));

                // Mock response - Replace with actual API
                const mockSuccess = true;

                if (mockSuccess) {
                    showAlert('Đăng nhập thành công! Đang chuyển hướng...', 'success');
                    
                    // Save token (mock)
                    localStorage.setItem('auth_token', 'mock_token_' + Date.now());
                    
                    // Redirect to dashboard
                    setTimeout(() => {
                        window.location.href = '/dashboard';
                    }, 1000);
                } else {
                    throw new Error('Email hoặc mật khẩu không chính xác');
                }
            } catch (error) {
                hideLoading();
                showAlert(error.message || 'Có lỗi xảy ra. Vui lòng thử lại!');
            }
        }

        // Handle Enter key
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const form = document.getElementById('loginForm');
                if (form) {
                    form.dispatchEvent(new Event('submit'));
                }
            }
        });

        // Check if already logged in
        document.addEventListener('DOMContentLoaded', function() {
            const token = localStorage.getItem('auth_token');
            if (token) {
                // Verify token with backend
                // If valid, redirect to dashboard
                // window.location.href = '/dashboard';
            }
        });
    </script>
</body>
</html>