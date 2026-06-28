<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng nhập</title>
    <link rel="icon" type="image/png" href="{{ asset('public/uploads/icons/metamini.png?v=3') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('public/css/dangnhap.css') }}" />
</head>

<body>
    <div class="auth-page">
        <div class="auth-card">

            <!-- CỘT TRÁI -->
            <div class="auth-left">
                <div class="auth-left-inner">
                    <h1 class="auth-title">Đăng nhập</h1>
                    <p class="auth-subtitle">Đăng nhập để kết nối nhiều bạn bè.</p>

                    <!-- Hiển thị lỗi nếu có -->


                    <form action="{{ route('login') }}" method="POST" class="auth-form" novalidate>
                        @csrf
                        <div class="auth-field">
                            <label class="auth-label" for="TenDangNhap">Tài khoản</label>
                            <input id="TenDangNhap" class="auth-input" name="username" required placeholder="Tên đăng nhập" value="{{ old('username') }}" autocomplete="username" />
                        </div>

                        <div class="auth-field">
                            <div class="auth-label-row">
                                <label class="auth-label" for="MatKhau">Mật khẩu</label>
                                <a class="auth-forgot" href="{{ route('password.request') }}">Quên mật khẩu?</a>
                            </div>

                            <div class="auth-password-wrap">
                                <input id="MatKhau" class="auth-input" name="password" type="password" required placeholder="••••••••" autocomplete="current-password" />
                                <button type="button" class="auth-eye-btn" id="togglePw" aria-label="Hiện/ẩn mật khẩu">
                                    <i class="bi bi-eye auth-eye-icon" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="auth-remember">
                            <input id="remember" name="remember" type="checkbox" class="auth-remember-checkbox" />
                            <label for="remember" class="auth-remember-label">Ghi nhớ đăng nhập</label>
                        </div>

                        <button type="submit" class="auth-primary-btn">Đăng nhập</button>

                        <div class="auth-links-row">
                            <a class="auth-link" href="{{ route('register') }}">Đăng ký tài khoản</a>
                            <span class="auth-links-separator">hoặc</span>
                            <a class="auth-link" href="{{ route('password.request') }}">Quên mật khẩu</a>
                        </div>

                        <div class="social-container1">
                            <a href="{{ route('google.login') }}" class="social">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_%22G%22_logo.svg/2048px-Google_%22G%22_logo.svg.png"
                                    alt="Google">
                                Đăng nhập Google
                            </a>
                            <a href="{{ route('facebook.redirect') }}" class="social">
                                <img src="https://i.pinimg.com/736x/ab/96/4b/ab964bcf79cbc2d86b15a9e2efe05ffa.jpg"
                                    alt="Facebook">
                                Đăng nhập Facebook
                            </a>
                        </div>
                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </form>
                </div>
            </div>

            <!-- CỘT PHẢI -->
            <div class="auth-right">
                <div class="auth-right-overlay"></div>
                <div class="auth-right-inner">
                    <h2 class="auth-right-title"><span class="hl">CHÀO MỪNG</span></h2>
                    <p class="auth-right-text">Nếu bạn chưa có tài khoản, hãy đăng ký để bắt đầu hành trình.</p>

                    <div class="auth-logo-circle">
                        <img src="{{ asset('public/uploads/icons/login.png') }}" alt="Logo" class="auth-right-logo" />
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const pw = document.getElementById("MatKhau");
        const btn = document.getElementById("togglePw");
        const icon = document.getElementById("eyeIcon");

        btn.addEventListener("click", () => {
            const show = pw.type === "password";
            pw.type = show ? "text" : "password";
            icon.className = show ? "bi bi-eye-slash auth-eye-icon" : "bi bi-eye auth-eye-icon";
        });
    </script>
</body>

</html>