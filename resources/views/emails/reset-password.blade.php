{{-- resources/views/emails/reset-password.blade.php --}}
<!DOCTYPE html>
<html>


<link rel="stylesheet" href="">

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .button {
            display: inline-block;
            padding: 12px 30px;
            background: #2563EB;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Xin chào {{ $username }},</h2>
        <p>Bạn nhận được email này vì chúng tôi đã nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn.</p>
        <p>
            <a style="color:white" href="{{ $resetUrl }}" class="button">Đặt lại mật khẩu</a>
        </p>
        <p>Link này sẽ hết hạn sau 10 phút.</p>
        <p>Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.</p>
        <hr>
        <p style="font-size: 12px; color: #666;">
            Nếu bạn gặp vấn đề khi nhấp vào nút "Đặt lại mật khẩu", hãy sao chép và dán URL sau vào trình duyệt web của
            bạn:<br>
            {{ $resetUrl }}
        </p>
    </div>
</body>

</html>
