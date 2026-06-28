<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đổi mật khẩu</title>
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
            background-color: #f5f7fa;
            min-height: 100vh;
        }

        .reset-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .reset-wrapper {
            display: flex;
            width: 100%;
            max-width: 1400px;
            height: 800px;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .reset-left {
            width: 50%;
            background-color: #f5fff0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            position: relative;
        }

        .reset-left h2 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .reset-left p {
            font-size: 16px;
            color: #555;
            text-align: center;
            line-height: 1.6;
        }

        .reset-left img {
            width: 400px;
            height: auto;
            margin-top: 25px;
            border-radius: 10px;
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

        /* PHẦN PHẢI (FORM) */
        .reset-box {
            width: 50%;
            padding: 40px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .reset-box .title {
            text-align: start;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #333;
        }

        .reset-box .label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            color: #444;
        }

        .reset-box .input {
            width: 100%;
            padding: 12px 20px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
            margin-bottom: 18px;
            transition: 0.2s;
        }

        .reset-box .input:focus {
            border-color: #10b981;

            border-radius: 25px;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
        }

        .btn-submit {
            width: 100%;
            background: #6fc576;
            color: #fff !important;
            padding: 12px 0;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background: #636363;
        }

        .back-login {
            text-align: center;
            margin-top: 18px;
        }

        .back-login a {
            color: #2e725b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .back-login a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .reset-wrapper {
                flex-direction: column;
            }

            .reset-left,
            .reset-box {
                width: 100%;
            }

            .reset-left {
                padding: 20px;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <div class="reset-container">
        <div class="reset-wrapper">
            <!-- Phần trái -->
            <div class="reset-left">
                <h2>Đặt lại mật khẩu</h2>
                <p>Nhập mật khẩu mới của bạn để hoàn tất quá trình đặt lại.</p>
                <img src="{{ asset('public/uploads/icons/datlai.png') }}" alt="Logo">
            </div>

            <!-- Phần phải (Form nhập mật khẩu mới) -->
            <div class="reset-box">
                <h2 class="title">Đặt lại mật khẩu</h2>

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <label class="label">Email</label>
                    <input type="email" name="email" class="input" required placeholder="Nhập email của bạn">

                    <label class="label">Mật khẩu mới</label>
                    <input type="password" name="password" class="input" required placeholder="Nhập mật khẩu mới">

                    <label class="label">Nhập lại mật khẩu</label>
                    <input type="password" name="password_confirmation" class="input" required placeholder="Nhập lại mật khẩu">

                    <button class="btn-submit">Cập nhật mật khẩu</button>
                </form>

                <div class="back-login">
                    <a href="{{ route('login') }}">← Trở về đăng nhập</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>