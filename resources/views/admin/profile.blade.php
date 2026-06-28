@extends('admin.dashboard')
@section('title', 'Thông tin cá nhân')

@section('quanly')

<link rel="stylesheet" href="{{ asset('public/css/ttcn.css') }}">

<div class="up-wrapper">
    <div class="up-page" data-aos="fade-up" data-aos-duration="800">

        <aside class="up-sidebar">
            <div class="up-sidebar-box">
                <div class="up-avatar-box">
                    <div class="up-avatar">
                        @php
                        $avatar = $user->anh_dai_dien
                        ? asset('storage/app/public/' . $user->anh_dai_dien)
                        : asset('public/uploads/default.png');
                        @endphp
                        <img src="{{ $avatar }}" alt="{{ $user->name }}">
                    </div>
                    <h3 class="up-avatar-name">{{ $user->name ?? 'Chưa cập nhật tên' }}</h3>
                    <p class="up-avatar-username">{{ '@' . ($user->username ?? 'user') }}</p>
                </div>

                <div class="up-sidebar-info">
                    <div class="up-sidebar-item">
                        <span class="up-sidebar-label">
                            <i class="bi bi-person-circle"></i> Thông tin cá nhân
                        </span>

                    </div>
                    <div class="up-sidebar-item">
                        <span class="up-sidebar-label">
                            <i class="bi bi-envelope-fill"></i> Email
                        </span>
                        <span class="up-sidebar-value" title="{{ $user->email }}">{{ $user->email }}</span>
                    </div>
                    <div class="up-sidebar-item">
                        <span class="up-sidebar-label">
                            <i class="bi bi-telephone-outbound-fill"></i> Số điện thoại
                        </span>
                        <span class="up-sidebar-value" title="{{ $user->so_dien_thoai }}">{{ $user->so_dien_thoai }}</span>
                    </div>
                    <div class="up-sidebar-item">
                        <span class="up-sidebar-label">
                            <i class="bi bi-calendar-event-fill"></i> Tham gia
                        </span>
                        <span class="up-sidebar-value">{{ $user->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="up-sidebar-item">
                        <span class="up-sidebar-label">
                            <i class="bi bi-shield-check"></i> Trạng thái
                        </span>
                        <span class="up-badge up-badge-success">Đang hoạt động</span>
                    </div>
                </div>
            </div>
        </aside>

        <section class="up-card">
            <div class="up-header">
                <h2 class="up-title">
                    <i class="bi bi-person-lines-fill" style="color: var(--primary-color);"></i>
                    Hồ sơ của tôi
                </h2>
                <p class="up-subtitle">Quản lý thông tin hồ sơ để bảo mật tài khoản tốt hơn.</p>
            </div>

            @if(session('success'))
            <div class="up-alert up-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="up-alert up-alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>Vui lòng kiểm tra lại thông tin nhập vào.</span>
            </div>
            @endif

            <form action="{{ route('user.profile.update') }}" method="POST" class="up-form">
                @csrf
                <div class="up-form-grid">

                    <div class="up-form-group">
                        <label for="name" class="up-label">Họ và tên <span class="required">*</span></label>
                        <input type="text"
                            class="up-input @error('name') up-input-error @enderror"
                            id="name" name="name"
                            value="{{ old('name', $user->name) }}"
                            placeholder="Nhập họ và tên của bạn">
                        @error('name')
                        <p class="up-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="up-form-group">
                        <label for="so_dien_thoai" class="up-label">Số điện thoại</label>
                        <input type="text"
                            class="up-input @error('so_dien_thoai') up-input-error @enderror"
                            id="so_dien_thoai" name="so_dien_thoai"
                            value="{{ old('so_dien_thoai', $user->so_dien_thoai) }}"
                            placeholder="VD: 0987654321">
                        @error('so_dien_thoai')
                        <p class="up-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="up-form-group">
                        <label for="ngay_sinh" class="up-label">Ngày sinh</label>
                        <input type="date"
                            class="up-input @error('ngay_sinh') up-input-error @enderror"
                            id="ngay_sinh" name="ngay_sinh"
                            value="{{ old('ngay_sinh', $user->ngay_sinh ? \Carbon\Carbon::parse($user->ngay_sinh)->format('Y-m-d') : '') }}">
                        @error('ngay_sinh')
                        <p class="up-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="up-form-group">
                        <label class="up-label">Email đăng nhập</label>
                        <input type="text" class="up-input" value="{{ $user->email }}" disabled style="background-color: #f8fafc; color: #94a3b8; cursor: not-allowed;">
                    </div>

                    <div class="up-form-group up-form-row-full">
                        <label for="dia_chi" class="up-label">Địa chỉ</label>
                        <input type="text"
                            class="up-input @error('dia_chi') up-input-error @enderror"
                            id="dia_chi" name="dia_chi"
                            value="{{ old('dia_chi', $user->dia_chi) }}"
                            placeholder="Số nhà, đường, phường/xã, quận/huyện...">
                        @error('dia_chi')
                        <p class="up-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="up-actions">
                    <button type="submit" class="up-btn-save">
                        <i class="bi bi-floppy2-fill"></i> Lưu thay đổi
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection