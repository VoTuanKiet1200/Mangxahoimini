@extends('user.dashboard')
@section('main')

<style>
    .pw-container {
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        box-sizing: border-box;
        background-color: #ffffffff;
        padding: 10px;
    }


    .pw-wrapper {
        width: 100%;
        height: 95%;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.15);
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
        overflow: hidden;
        min-height: 520px;
        margin-top: -50px;
    }

    /* Cột trái: mô tả + hình */
    .pw-left {
        position: relative;
        padding: 36px 34px;
        background: radial-gradient(circle at top left, #12244d1a, transparent 60%),
            radial-gradient(circle at bottom right, #0707071a, transparent 60%),
            #0f172a;
        color: #e5e7eb;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 18px;
        border-top-right-radius: 50px;
    }

    .pw-left-top {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        color: #9ca3af;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pw-left-title {
        font-size: 26px;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 4px;
    }

    .pw-left-text {
        font-size: 14px;
        color: #d1d5db;
        max-width: 360px;
    }

    .pw-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 4px;
    }

    .pw-badge {
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 999px;
        border: 1px solid rgba(148, 163, 184, 0.4);
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(8px);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .pw-badge span.icon {
        width: 18px;
        height: 18px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(37, 99, 235, 0.16);
        font-size: 11px;
    }

    .pw-left-tips-title {
        margin-top: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #e5e7eb;
        opacity: 0.9;
    }

    .pw-left-tips {
        font-size: 12px;
        color: #9ca3af;
        margin-top: 2px;
    }

    .pw-left-illu {
        margin-top: 20px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 14px;
    }

    .pw-left-illu img {
        width: 78px;
        height: 78px;
        border-radius: 20px;
        object-fit: cover;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.65);
    }

    .pw-left-illu-text {
        font-size: 12px;
        color: #9ca3af;
        max-width: 220px;
    }

    .pw-left-illu-text span {
        color: #e5e7eb;
        font-weight: 600;
    }

    .pw-logo-ani {
        animation: floatLogo 3s ease-in-out infinite;
    }

    @keyframes floatLogo {
        0% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }

        100% {
            transform: translateY(0);
        }
    }

    /* Cột phải: form */
    .pw-right {
        padding: 32px 34px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #ffffff;
    }

    .pw-title {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #111827;
    }

    .pw-subtitle {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 18px;
    }

    .pw-alert {
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 13px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pw-alert-danger {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
    }

    .pw-alert-success {
        background: #ecfdf3;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .pw-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
        margin-top: 12px;
        color: #374151;
    }

    .pw-label span.required {
        color: #dc2626;
        margin-left: 2px;
    }

    .pw-input {
        width: 100%;
        padding: 10px 12px;
        border-radius: 9px;
        border: 1px solid #d1d5db;
        font-size: 14px;
        outline: none;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        background: #f9fafb;
    }

    .pw-input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 1px rgba(79, 70, 229, 0.15);
        background: #ffffff;
    }

    .pw-input-error {
        border-color: #dc2626;
        background: #fef2f2;
    }

    .pw-error-text {
        margin-top: 4px;
        font-size: 12px;
        color: #dc2626;
    }

    .pw-footer-row {
        margin-top: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .pw-submit-btn {
        flex: 1 1 auto;
        padding: 11px 0;
        border-radius: 999px;
        border: none;
        background: linear-gradient(135deg, #4f46e5, #2563eb);
        color: #ffffff;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;

        transition: transform 0.12s ease, box-shadow 0.12s ease, filter 0.12s ease;
    }

    .pw-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 30px rgba(37, 99, 235, 0.45);
        filter: brightness(1.03);
    }

    .pw-submit-btn:active {
        transform: translateY(0);
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.3);
    }

    .pw-submit-btn i {
        font-size: 16px;
    }

    .pw-note {
        font-size: 12px;
        color: #6b7280;
    }

    .pw-note span {
        font-weight: 600;
        color: #4b5563;
    }

    /* Responsive */
    @media (max-width: 960px) {
        .pw-wrapper {
            grid-template-columns: minmax(0, 1fr);
        }

        .pw-left {
            order: -1;
            padding: 26px 22px;
            min-height: 240px;
        }

        .pw-right {
            padding: 26px 22px 30px;
        }

        .pw-left-illu {
            justify-content: center;
        }
    }

    @media (max-width: 640px) {
        .pw-container {
            padding: 16px 10px;
        }

        .pw-wrapper {
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
        }

        .pw-left-title {
            font-size: 20px;
        }

        .pw-title {
            font-size: 19px;
        }
    }

    /* ===========================
   DARK MODE CHO TRANG ĐỔI MẬT KHẨU
   =========================== */

    .dark-mode .pw-container {
        background-color: #111118;
        /* giống .dashboard-wrapper */
    }

    .dark-mode .pw-wrapper {
        background: #111118;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.7);
    }

    /* Cột trái giữ tông navy + xám đậm như dashboard */
    .dark-mode .pw-left {
        background:
            radial-gradient(circle at top left, rgba(37, 99, 235, 0.18), transparent 60%),
            radial-gradient(circle at bottom right, rgba(15, 118, 110, 0.16), transparent 60%),
            #0b0b10;
        color: #e5e7eb;
    }

    .dark-mode .pw-left-top {
        color: #9ca3af;
    }

    .dark-mode .pw-left-text,
    .dark-mode .pw-left-illu-text {
        color: #9ca3af;
    }

    .dark-mode .pw-left-illu-text span {
        color: #f9fafb;
    }

    /* Badge tip */
    .dark-mode .pw-badge {
        border-color: #4b5563;
        background: rgba(24, 24, 32, 0.9);
    }

    .dark-mode .pw-badge span.icon {
        background: #22232f;
        color: #e5e7eb;
    }

    /* Cột phải (form) */
    .dark-mode .pw-right {
        background: #181820;
    }

    .dark-mode .pw-title {
        color: #f9fafb;
    }

    .dark-mode .pw-subtitle {
        color: #9ca3af;
    }

    .dark-mode .pw-label {
        color: #e5e7eb;
    }

    .dark-mode .pw-note {
        color: #9ca3af;
    }

    .dark-mode .pw-note span {
        color: #e5e7eb;
    }

    /* Input */
    .dark-mode .pw-input {
        background: #111118;
        border-color: #2b2d3a;
        color: #e5e7eb;
    }

    .dark-mode .pw-input::placeholder {
        color: #6b7280;
    }

    .dark-mode .pw-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 1px rgba(99, 102, 241, 0.35);
        background: #0b0b10;
    }

    /* Input lỗi */
    .dark-mode .pw-input-error {
        border-color: #dc2626;
        background: #3f1f25;
    }

    /* Alert giữ tông nhưng nhìn rõ trên nền tối */
    .dark-mode .pw-alert-danger {
        background: #3b0f16;
        border-color: #7f1d1d;
        color: #fecaca;
    }

    .dark-mode .pw-alert-success {
        background: #022c22;
        border-color: #16a34a;
        color: #bbf7d0;
    }

    .dark-mode .pw-error-text {
        color: #fecaca;
    }

    /* Nút submit giữ gradient nhưng hợp nền tối */
    .dark-mode .pw-submit-btn {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.7);
    }

    .dark-mode .pw-submit-btn:hover {
        box-shadow: 0 14px 30px rgba(0, 0, 0, 0.8);
    }
</style>

<div class="pw-container">
    <div class="pw-wrapper">

        <div class="pw-left" data-aos="fade-right">
            <div class="pw-left-top">
                <span>SECURE ACCOUNT</span>
            </div>

            <h2 class="pw-left-title">Đổi mật khẩu an toàn, bảo vệ tài khoản của bạn</h2>

            <p class="pw-left-text">
                Hãy sử dụng mật khẩu đủ mạnh, tránh trùng với các nền tảng khác và không chia sẻ cho bất kỳ ai.
            </p>

            <div class="pw-badges">
                <div class="pw-badge">
                    <span class="icon">
                        <i class="bi bi-shield-lock"></i>
                    </span>
                    Mật khẩu tối thiểu 8 ký tự
                </div>
                <div class="pw-badge">
                    <span class="icon">
                        <i class="bi bi-key"></i>
                    </span>
                    Nên có chữ hoa, số và ký tự đặc biệt
                </div>
            </div>

            <div class="pw-left-tips-title">Gợi ý</div>
            <div class="pw-left-tips">
                Đừng dùng ngày sinh, số điện thoại hoặc các thông tin dễ đoán làm mật khẩu.
            </div>

            <div class="pw-left-illu">
                <img src="{{ asset('public/uploads/icons/metamini.png') }}" alt="MetaMini" class="pw-logo-ani">
                <div class="pw-left-illu-text">
                    <span>MetaMini</span> luôn khuyến khích người dùng cập nhật mật khẩu định kỳ
                    để hạn chế tối đa nguy cơ truy cập trái phép.
                </div>
            </div>
        </div>

        <div class="pw-right">
            <div>
                <h2 class="pw-title">Đổi mật khẩu</h2>
                <p class="pw-subtitle">
                    Nhập mật khẩu hiện tại và đặt mật khẩu mới cho tài khoản của bạn.
                </p>
            </div>

            @if(session('error'))
            <div class="pw-alert pw-alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @if(session('success'))
            <div class="pw-alert pw-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('password.change.submit') }}">
                @csrf

                <label class="pw-label">
                    Mật khẩu hiện tại <span class="required">*</span>
                </label>
                <input
                    type="password"
                    name="current_password"
                    class="pw-input @error('current_password') pw-input-error @enderror"
                    required>
                @error('current_password')
                <div class="pw-error-text">{{ $message }}</div>
                @enderror

                <label class="pw-label">
                    Mật khẩu mới <span class="required">*</span>
                </label>
                <input
                    type="password"
                    name="password"
                    class="pw-input @error('password') pw-input-error @enderror"
                    required>
                @error('password')
                <div class="pw-error-text">{{ $message }}</div>
                @enderror

                <label class="pw-label">
                    Nhập lại mật khẩu mới <span class="required">*</span>
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="pw-input"
                    required>

                <div class="pw-footer-row">
                    <button type="submit" class="pw-submit-btn">
                        <i class="bi bi-arrow-repeat"></i>
                        <span>Cập nhật mật khẩu</span>
                    </button>
                    <div class="pw-note">
                        <span>Lưu ý:</span> Sau khi đổi, hãy đăng xuất khỏi các thiết bị công cộng.
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection