<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng ký</title>
    <link rel="icon" type="image/png" href="{{ asset('public/uploads/icons/metamini.png?v=3') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('public/css/dangky.css') }}" />
</head>

<body>
    <div class="auth-page">
        <div class="auth-card">
            <!-- CỘT PHẢI: WELCOME -->
            <div class="auth-right">
                <div class="auth-right-overlay"></div>
                <div class="auth-right-inner">
                    <h2 class="auth-right-title"><span class="hl">XIN CHÀO</span></h2>
                    <p class="auth-right-text">
                        Đăng ký để nhận ưu đãi, theo dõi đơn hàng và tích điểm thành viên.
                    </p>

                    <div class="auth-logo-circle">
                        <img src="{{ asset('public/uploads/icons/dangky.png') }}" alt="Logo" class="auth-right-logo" />
                    </div>
                </div>
            </div>

            <!-- CỘT TRÁI: FORM ĐĂNG KÝ -->
            <div class="auth-left">
                <div class="auth-left-inner">
                    <h1 class="auth-title">Đăng ký</h1>
                    <p class="auth-subtitle">Tạo tài khoản để mua sắm nhanh hơn và nhận ưu đãi.</p>

                    <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="auth-form needs-validation" novalidate>
                        @csrf

                        <div class="auth-field">
                            <label class="auth-label" for="HoVaTen">Họ và tên</label>
                            <input id="HoVaTen" class="auth-input" name="name" value="{{ old('name') }}" required placeholder="VD: Nguyễn Văn A" />
                            @error('name')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="Email">Email (không bắt buộc)</label>
                            <input id="Email" class="auth-input" name="email" type="email" value="{{ old('email') }}" placeholder="vd: you@gmail.com" />
                            @error('email')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="TenDangNhap">Tên đăng nhập</label>
                            <input id="TenDangNhap" class="auth-input" name="username" value="{{ old('username') }}" required placeholder="VD: abc123" />
                            @error('username')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="so_dien_thoai">Số điện thoại</label>
                            <input id="so_dien_thoai" class="auth-input" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}" required placeholder="VD: 0123456789" />
                            @error('so_dien_thoai')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="ngay_sinh">Ngày sinh</label>
                            <input id="ngay_sinh" class="auth-input" name="ngay_sinh" type="date" value="{{ old('ngay_sinh') }}" required />
                            @error('ngay_sinh')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="MatKhau">Mật khẩu</label>
                            <div class="auth-password-wrap">
                                <input id="MatKhau" class="auth-input" name="password" type="password" required placeholder="Tối thiểu 6 ký tự" />
                                <button type="button" class="auth-eye-btn" id="togglePassword" aria-label="Hiện/ẩn mật khẩu">
                                    <i class="bi bi-eye auth-eye-icon" id="iconToggle"></i>
                                </button>
                            </div>
                            @error('password')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="XacNhanMatKhau">Xác nhận mật khẩu</label>
                            <div class="auth-password-wrap">
                                <input id="XacNhanMatKhau" class="auth-input" name="password_confirmation" type="password" required placeholder="Nhập lại mật khẩu" />
                                <button type="button" class="auth-eye-btn" id="togglePasswordConfirm" aria-label="Hiện/ẩn mật khẩu">
                                    <i class="bi bi-eye auth-eye-icon" id="iconToggleConfirm"></i>
                                </button>
                            </div>
                            @error('password_confirmation')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="auth-primary-btn">Tạo tài khoản</button>

                        <div class="auth-links-row">
                            <a class="auth-link" href="{{ route('login') }}">Đã có tài khoản? Đăng nhập</a>
                            <span class="auth-links-separator">•</span>
                            <a class="auth-link" href="/">Về trang chủ</a>
                        </div>
                    </form>
                </div>
            </div>


        </div>
    </div>

    <script>
        // toggle password
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('MatKhau');
        const iconToggle = document.getElementById('iconToggle');

        togglePassword.addEventListener('click', () => {
            const type = password.type === 'password' ? 'text' : 'password';
            password.type = type;
            iconToggle.classList.toggle('bi-eye');
            iconToggle.classList.toggle('bi-eye-slash');
        });

        // toggle confirm password
        const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
        const passwordConfirm = document.getElementById('XacNhanMatKhau');
        const iconToggleConfirm = document.getElementById('iconToggleConfirm');

        togglePasswordConfirm.addEventListener('click', () => {
            const type = passwordConfirm.type === 'password' ? 'text' : 'password';
            passwordConfirm.type = type;
            iconToggleConfirm.classList.toggle('bi-eye');
            iconToggleConfirm.classList.toggle('bi-eye-slash');
        });
    </script>
</body>

</html>