<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Khôi phục mật khẩu</title>
</head>

<body style="background: #f0f4f8; padding: 30px; font-family: Arial, sans-serif;">

    <div style="max-width: 600px; margin: auto;">

        <h2 style="text-align: center; color: #333; margin-bottom: 20px;">
            MetaMini
        </h2>

        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

            <h3>Xin chào!</h3>

            <p>Bạn vừa yêu cầu MetaMini khôi phục mật khẩu của mình.</p>

            <p>Liên kết đặt lại mật khẩu này sẽ hết hạn sau <strong>60 phút</strong>.</p>

            <p>Nhấn nút bên dưới để đặt lại mật khẩu:</p>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $resetUrl }}"
                    style="background: #1f2937; color: white; padding: 12px 28px;
                          text-decoration: none; border-radius: 6px; font-weight: bold;">
                    Khôi phục mật khẩu
                </a>
            </div>

            <p>Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.</p>

            <hr>

            <p style="font-size: 13px;">
                Nếu nút không nhấn được, truy cập bằng liên kết:<br>
                <a href="{{ $resetUrl }}">{{ $resetUrl }}</a>
            </p>
        </div>

        <p style="text-align: center; margin-top: 20px; font-size: 12px; color: #666;">
            © 2025 MetaMini. All rights reserved.
        </p>

    </div>

</body>

</html>