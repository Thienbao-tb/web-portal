<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đặt Lại Mật Khẩu - {{ config('app.name') }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, system-ui, sans-serif;
            background: #f5f6fa;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            min-height: 100vh;
        }

        .reset-password-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 450px;
            padding: 40px;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo-container img {
            max-width: 130px;
            height: auto;
        }

        .logo-container h1 {
            color: #dc143c;
            font-size: 40px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
            margin-top: 25px;
        }

        .form-header h2 {
            color: #2c3e50;
            font-size: 22px;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .form-header p {
            color: #7f8c8d;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #2c3e50;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #dfe4ea;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s;
            background: #f8f9fa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2563EB;
            background: white;
            box-shadow: 0 0 0 3px rgba(30, 144, 255, 0.1);
        }

        .form-group input:disabled {
            background: #e9ecef;
            color: #6c757d;
            cursor: not-allowed;
        }

        .form-group input.error {
            border-color: #e74c3c;
            background: #fff5f5;
        }

        .error-message {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 6px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        .success-message {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            display: none;
        }

        .alert-danger.show {
            display: block;
        }

        .password-requirements {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .password-requirements h4 {
            color: #495057;
            font-size: 13px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .password-requirements ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .password-requirements li {
            color: #6c757d;
            padding: 4px 0;
            padding-left: 20px;
            position: relative;
        }

        .password-requirements li:before {
            content: "•";
            position: absolute;
            left: 5px;
            color: #2563EB;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: #2563EB;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 12px rgba(35, 134, 233, 0.3);
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .back-to-login {
            text-align: center;
            margin-top: 20px;
        }

        .back-to-login a {
            color: #1e90ff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s;
        }

        .back-to-login a:hover {
            color: #1c7ed6;
            text-decoration: underline;
        }

        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s linear infinite;
            margin-right: 8px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <div class="reset-password-container">

        <div class="logo-container">
            <a href="{{ url('/') }}">
                <img src="{{ asset('images/kimdo.png') }}" alt="Kim Đô">
            </a>
        </div>

        <div class="form-header">
            <h2>Đặt Lại Mật Khẩu</h2>
            <p>Vui lòng nhập mật khẩu mới cho tài khoản của bạn.</p>
        </div>

        <div class="alert-danger" id="errorAlert"></div>
        <div class="success-message" id="successAlert" style="display: none;"></div>

        <form id="resetPasswordForm">
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ $email }}"
                    placeholder="Email của bạn" disabled>
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu mới</label>
                <input type="password" id="password" name="password" placeholder="Nhập mật khẩu mới" required>
                <div class="error-message" id="passwordError"></div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Xác nhận mật khẩu</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    placeholder="Nhập lại mật khẩu mới" required>
                <div class="error-message" id="passwordConfirmationError"></div>
            </div>

            <div class="password-requirements">
                <h4>Yêu cầu mật khẩu:</h4>
                <ul>
                    <li>Ít nhất 6 ký tự</li>
                    <li>Xác nhận mật khẩu phải khớp</li>
                </ul>
            </div>

            <button type="submit" class="btn-submit" id="submitBtn">
                Đặt Lại Mật Khẩu
            </button>
        </form>

        <div class="back-to-login">
            <a href="{{ route('login') }}">← Quay lại đăng nhập</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('resetPasswordForm');
            const submitBtn = document.getElementById('submitBtn');
            const errorAlert = document.getElementById('errorAlert');
            const successAlert = document.getElementById('successAlert');
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            const passwordError = document.getElementById('passwordError');
            const passwordConfirmationError = document.getElementById('passwordConfirmationError');

            // Reset errors
            function resetErrors() {
                errorAlert.classList.remove('show');
                errorAlert.textContent = '';
                passwordError.classList.remove('show');
                passwordError.textContent = '';
                passwordConfirmationError.classList.remove('show');
                passwordConfirmationError.textContent = '';
                passwordInput.classList.remove('error');
                passwordConfirmationInput.classList.remove('error');
            }

            // Show error
            function showError(message) {
                errorAlert.textContent = message;
                errorAlert.classList.add('show');
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            // Validate password
            function validatePassword() {
                const password = passwordInput.value;
                const passwordConfirmation = passwordConfirmationInput.value;
                let isValid = true;

                resetErrors();

                // Check password length
                if (password.length < 6) {
                    passwordError.textContent = 'Mật khẩu phải có ít nhất 6 ký tự';
                    passwordError.classList.add('show');
                    passwordInput.classList.add('error');
                    isValid = false;
                }

                // Check password confirmation
                if (passwordConfirmation && password !== passwordConfirmation) {
                    passwordConfirmationError.textContent = 'Xác nhận mật khẩu không khớp';
                    passwordConfirmationError.classList.add('show');
                    passwordConfirmationInput.classList.add('error');
                    isValid = false;
                }

                return isValid;
            }

            // Real-time validation
            passwordInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    validatePassword();
                }
            });

            passwordConfirmationInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    validatePassword();
                }
            });

            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                if (!validatePassword()) {
                    return;
                }

                // Disable submit button
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span>Đang xử lý...';

                const formData = {
                    token: document.querySelector('input[name="token"]').value,
                    email: '{{ $email }}',
                    password: passwordInput.value,
                    password_confirmation: passwordConfirmationInput.value
                };

                try {
                    const response = await fetch('{{ route('password.update') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(formData)
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Show success message
                        successAlert.textContent = data.message;
                        successAlert.style.display = 'block';
                        errorAlert.classList.remove('show');

                        // Hide form
                        form.style.display = 'none';

                        // Redirect to login after 2 seconds
                        setTimeout(() => {
                            window.location.href = '{{ route('login') }}';
                        }, 2000);
                    } else {
                        // Show error message
                        if (data.errors) {
                            let errorMessages = [];
                            for (let field in data.errors) {
                                errorMessages = errorMessages.concat(data.errors[field]);
                            }
                            showError(errorMessages.join('<br>'));
                        } else {
                            showError(data.message || 'Có lỗi xảy ra. Vui lòng thử lại!');
                        }

                        // Re-enable submit button
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = 'Đặt Lại Mật Khẩu';
                    }

                } catch (error) {
                    console.error('Error:', error);
                    showError('Có lỗi xảy ra. Vui lòng thử lại!');

                    // Re-enable submit button
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Đặt Lại Mật Khẩu';
                }
            });
        });
    </script>
</body>

</html>
