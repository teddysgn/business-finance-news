<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #2563eb;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }

        .content {
            background-color: #f8fafc;
            padding: 30px;
            border: 1px solid #e2e8f0;
        }

        .button {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
        }

        .footer {
            background-color: #64748b;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            border-radius: 0 0 8px 8px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Đặt lại mật khẩu</h1>
    </div>

    <div class="content">
        <p>Xin chào,</p>

        <p>Bạn nhận được email này vì chúng tôi đã nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn.</p>

        <p style="text-align: center;">
            <a href="{{ route('password.reset', $token) }}?email={{ urlencode($email) }}" class="button">
                Đặt lại mật khẩu
            </a>
        </p>

        <p>Link này sẽ hết hạn sau 60 phút.</p>

        <p>Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.</p>

        <p>Trân trọng,<br>
            Đội ngũ Báo Điện Tử</p>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} Báo Điện Tử. Tất cả quyền được bảo lưu.</p>
        <p>Nếu bạn gặp khó khăn khi nhấp vào nút "Đặt lại mật khẩu", hãy sao chép và dán URL sau vào trình duyệt web của bạn:</p>
        <p style="word-break: break-all;">{{ route('password.reset', $token) }}?email={{ urlencode($email) }}</p>
    </div>
</body>

</html>
