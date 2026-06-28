@extends('layouts.app')
@section('title', 'Đăng ký cửa hàng')

<link rel="stylesheet" href="{{ asset('public/css/doanhnghiepdk.css') }}">

@section('content')
<div class="dnstore-wrapper" data-aos="fade-down">
    <div class="dnstore-card">

        <div class="dnstore-header">
            <h2 class="dnstore-title">
                <i class="bi bi-shop-window"></i>
                Đăng ký cửa hàng
            </h2>
            <p class="dnstore-subtitle">
                Điền thông tin cửa hàng và tài khoản thanh toán để bắt đầu bán hàng trên hệ thống.
            </p>
        </div>

        @if ($errors->any())
        <div class="dnstore-alert dnstore-alert-error">
            <ul class="dnstore-error-list">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if (session('success'))
        <div class="dnstore-alert dnstore-alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('doanhnghiep.store') }}" method="POST" enctype="multipart/form-data" class="dnstore-form">
            @csrf

            <div class="dnstore-section">
                <h3 class="dnstore-section-title">Thông tin cửa hàng</h3>

                <div class="dnstore-form-group">
                    <label for="ten_cua_hang" class="dnstore-label">Tên cửa hàng <span>*</span></label>
                    <input
                        type="text"
                        name="ten_cua_hang"
                        id="ten_cua_hang"
                        class="dnstore-input"
                        value="{{ old('ten_cua_hang') }}"
                        required>
                </div>

                <div class="dnstore-form-group">
                    <label for="mo_ta" class="dnstore-label">Mô tả</label>
                    <textarea
                        name="mo_ta"
                        id="mo_ta"
                        rows="3"
                        class="dnstore-input dnstore-textarea"
                        placeholder="Giới thiệu ngắn về cửa hàng...">{{ old('mo_ta') }}</textarea>
                </div>

                <div class="dnstore-form-group dnstore-form-logo">
                    <div class="dnstore-logo-left">
                        <label for="logo" class="dnstore-label">Logo cửa hàng</label>
                        <input
                            type="file"
                            name="logo"
                            id="logo"
                            class="dnstore-input-file"
                            accept="image/*">
                        <small class="dnstore-help-text">
                            Hỗ trợ JPG, PNG. Nên chọn logo vuông 1:1, kích thước &lt; 2MB.
                        </small>
                    </div>
                    <div class="dnstore-logo-preview-box">
                        <span class="dnstore-logo-preview-label">Xem trước</span>
                        <div class="dnstore-logo-preview-frame">
                            <img src="{{ asset('public/uploads/default/store-placeholder.png') }}"
                                alt="Preview"
                                class="img-preview"
                                id="logoPreview">
                        </div>
                    </div>
                </div>

                <div class="dnstore-form-row">
                    <div class="dnstore-form-group half">
                        <label for="dia_chi" class="dnstore-label">Địa chỉ</label>
                        <input
                            type="text"
                            name="dia_chi"
                            id="dia_chi"
                            class="dnstore-input"
                            value="{{ old('dia_chi') }}"
                            placeholder="Số nhà, đường, phường/xã, quận/huyện...">
                    </div>

                    <div class="dnstore-form-group half">
                        <label for="so_dien_thoai" class="dnstore-label">Số điện thoại</label>
                        <input
                            type="text"
                            name="so_dien_thoai"
                            id="so_dien_thoai"
                            class="dnstore-input"
                            value="{{ old('so_dien_thoai') }}"
                            placeholder="VD: 09xxxxxxxx">
                    </div>
                </div>
            </div>

            <div class="dnstore-section">
                <h3 class="dnstore-section-title">
                    <i class="bi bi-bank"></i>
                    Thông tin thanh toán
                </h3>
                <p class="dnstore-section-note">
                    Dùng để hệ thống đối soát tiền thanh toán đơn hàng. Vui lòng nhập chính xác.
                </p>

                <div class="dnstore-form-row">
                    <div class="dnstore-form-group half">
                        <label for="ngan_hang" class="dnstore-label">Ngân hàng <span>*</span></label>
                        <input
                            type="text"
                            name="ngan_hang"
                            id="ngan_hang"
                            class="dnstore-input"
                            placeholder="Viết tắt IN HOA, ví dụ: VCB, MB, ACB..."
                            value="{{ old('ngan_hang') }}"
                            required>
                    </div>

                    <div class="dnstore-form-group half">
                        <label for="so_tai_khoan" class="dnstore-label">Số tài khoản <span>*</span></label>
                        <input
                            type="text"
                            name="so_tai_khoan"
                            id="so_tai_khoan"
                            class="dnstore-input"
                            value="{{ old('so_tai_khoan') }}"
                            required>
                    </div>
                </div>

                <div class="dnstore-form-group">
                    <label for="chu_tai_khoan" class="dnstore-label">Chủ tài khoản <span>*</span></label>
                    <input
                        type="text"
                        name="chu_tai_khoan"
                        id="chu_tai_khoan"
                        class="dnstore-input"
                        value="{{ old('chu_tai_khoan') }}"
                        required>
                </div>
            </div>

            <div class="dnstore-actions">
                <button type="submit" class="dnstore-btn-submit">
                    Gửi đăng ký
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const logoInput = document.getElementById('logo');
    const logoPreview = document.getElementById('logoPreview');

    if (logoInput && logoPreview) {
        logoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            logoPreview.src = URL.createObjectURL(file);
        });
    }
</script>
@endsection