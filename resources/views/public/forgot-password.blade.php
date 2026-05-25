<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quên Mật Khẩu - {{ config('app.name') }}</title>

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
        }

        .forgot-password-container {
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

        .form-group input.error {
            border-color: #e74c3c;
            background: #fff5f5;
        }

        .error-message {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 6px;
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
            background: #2563EB;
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

        .icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 25px;
            background: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1e90ff;
            font-size: 32px;
        }

        .contact-info {
            background: #fff9e6;
            border: 1px solid #ffd966;
            border-radius: 6px;
            padding: 15px;
            margin-top: 25px;
            text-align: center;
        }

        .contact-info p {
            color: #856404;
            font-size: 13px;
            margin: 0 0 8px 0;
            line-height: 1.5;
        }

        .contact-info a {
            color: #1e90ff;
            font-weight: 600;
            text-decoration: none;
            font-size: 15px;
        }

        .contact-info a:hover {
            text-decoration: underline;
        }

        .loading {
            position: relative;
        }

        .loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
            border: 3px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 1s ease infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0turn);
            }

            to {
                transform: rotate(1turn);
            }
        }
    </style>
</head>

<body>
    <div class="forgot-password-container">

        <div class="logo-container">
            <a href="{{ url('/') }}">
                <img src="{{ asset('images/kimdo.png') }}" alt="Kim Đô">
            </a>
        </div>

        <div class="form-header">
            <h2>Quên Mật Khẩu?</h2>
            <p>Nhập địa chỉ email của bạn và chúng tôi sẽ gửi cho bạn link để đặt lại mật khẩu.</p>
        </div>

        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div id="response-message" style="display: none;"></div>

        <form method="POST" action="{{ route('password.email') }}" id="forgot-password-form">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    class="@error('email') error @enderror" placeholder="Nhập địa chỉ email của bạn" required autofocus>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-submit">
                Xác Nhận
            </button>
        </form>

        <div class="back-to-login">
            <a href="{{ route('login') }}">← Quay lại đăng nhập</a>
        </div>

        <div class="contact-info">
            <p>Hoặc nếu bạn quên email, vui lòng liên hệ điều phối viên của chúng tôi tại:</p>
            <a href="tel:0123456789">📞 0123 456 789</a>
        </div>
    </div>

    <script>
        document.getElementById('forgot-password-form').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = form.querySelector('.btn-submit');
            const emailInput = form.querySelector('#email');
            const responseMessage = document.getElementById('response-message');

            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.textContent = 'Đang xử lý...';

            // Clear previous messages
            responseMessage.style.display = 'none';
            emailInput.classList.remove('error');

            // Remove old error messages
            const oldErrors = form.querySelectorAll('.error-message');
            oldErrors.forEach(error => error.remove());

            try {
                const formData = new FormData(form);

                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    // Show success message
                    responseMessage.className = 'success-message';
                    responseMessage.textContent = data.message || 'Đã gửi email đặt lại mật khẩu thành công!';
                    responseMessage.style.display = 'block';

                    // Clear form
                    form.reset();
                } else {
                    // Show error message
                    responseMessage.className = 'alert-danger';
                    responseMessage.textContent = data.message || 'Có lỗi xảy ra, vui lòng thử lại!';
                    responseMessage.style.display = 'block';

                    // Add error class to input
                    emailInput.classList.add('error');

                    // Add error message below input
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'error-message';
                    errorDiv.textContent = data.message;
                    emailInput.parentNode.appendChild(errorDiv);
                }

            } catch (error) {
                console.error('Error:', error);
                responseMessage.className = 'alert-danger';
                responseMessage.textContent = 'Có lỗi xảy ra khi gửi yêu cầu. Vui lòng thử lại!';
                responseMessage.style.display = 'block';
            } finally {
                // Re-enable button
                submitBtn.disabled = false;
                submitBtn.textContent = 'Xác Nhận';
            }
        });
    </script>
</body>

</html>
