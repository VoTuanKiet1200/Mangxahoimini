<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quên mật khẩu</title>
    <link rel="icon" type="image/png" href="{{ asset('public/uploads/icons/metamini.png?v=3') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #ffffff;
            min-height: 100vh;
        }

        .forgot-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #fff;
        }

        .forgot-wrapper {
            display: flex;
            flex-direction: row;
            width: 90%;
            max-width: 1200px;
            height: 800px;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .forgot-left {
            width: 50%;
            padding: 40px;
            background-color: #f0f8ff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            /* Để các phần tử giả có thể được căn chỉnh đúng */
        }


        .forgot-left img {
            width: 500px;
            height: auto;
            margin-top: 25px;
            border-radius: 10px;
            animation: floatLogo 3s ease-in-out infinite;
        }


        .forgot-left h2 {
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #333;

        }

        .description {
            font-size: 15px;
            color: #555;
            text-align: start;
            line-height: 1.6;
            margin-bottom: 60px;
        }

        .forgot-left p {
            font-size: 15px;
            color: #555;
            text-align: center;
            line-height: 1.6;
        }

        /* Phần phải */
        .forgot-box {
            width: 50%;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .forgot-box .title {
            text-align: start;
            font-size: 34px;
            font-weight: 700;
            color: #333;
        }

        .forgot-box .label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            color: #444;
        }

        .forgot-box .input {
            width: 100%;
            padding: 12px 14px;
            border: none;
            border-bottom: 2px solid #d1d5db;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
            margin-bottom: 18px;
        }

        .forgot-box .input:focus {
            border-color: #4f46e5;
            border-radius: 10px;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.15);
        }

        .btn-submit {
            width: 100%;
            background: #4f46e5;
            color: #fff;
            padding: 12px 0;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background: #3e40b2;
        }

        .back-login {
            text-align: center;
            margin-top: 18px;
        }

        .back-login a {
            color: #4f46e5;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .back-login a:hover {
            text-decoration: underline;
        }

        .logo-ani {
            animation: floatLogo 3s ease-in-out infinite;
        }

        @keyframes floatLogo {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }

            100% {
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 900px) {
            .forgot-wrapper {
                flex-direction: column;
            }

            .forgot-left,
            .forgot-box {
                width: 100%;
            }

            .forgot-left {
                text-align: center;
                align-items: center;
            }
        }
    </style>
</head>

<body>

    <div class="forgot-container">

        <div class="forgot-wrapper">
            <div class="forgot-box">
                <h2 class="title">Quên mật khẩu</h2>
                <p class="description">Nhập email của bạn để nhận liên kết tạo mật khẩu mới. Chúng tôi sẽ gửi email xác nhận ngay lập tức!</p>
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <input type="email" name="email" class="input" required placeholder="Nhập email đăng ký">

                    <button class="btn-submit">Gửi liên kết đặt lại mật khẩu</button>
                </form>

                <div class="back-login">
                    <a href="{{ route('login') }}">← Trở về đăng nhập</a>
                </div>
            </div>
            <div class="forgot-left">
                <h2>Đặt lại mật khẩu</h2>
                <p>Nhập email của bạn để nhận liên kết tạo mật khẩu mới.
                    Chúng tôi sẽ gửi email xác nhận ngay lập tức!</p>
                <img src="{{ asset('public/uploads/icons/quen.png') }}" class="logo-ani" alt="Logo">
            </div>

        </div>

    </div>

</body>

</html>