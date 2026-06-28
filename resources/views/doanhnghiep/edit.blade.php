@extends('doanhnghiep.quanly')

@section('quanly')
<link rel="stylesheet" href="{{ asset('public/css/dnthongtinedit.css') }}">

<div class="dnedit-wrapper">

    <div class="dnedit-card dnedit-header-card">
        <div class="dnedit-header-left">
            <h2 class="dnedit-title">
                <i class="bi bi-building-gear"></i>
                Chỉnh sửa thông tin cửa hàng
            </h2>
            <p class="dnedit-subtitle">
                Cập nhật logo, thông tin liên hệ và tài khoản ngân hàng phục vụ thanh toán.
            </p>
        </div>
        <div class="dnedit-header-right">
            <a href="{{ route('doanhnghiep.thongtin') }}" class="dnedit-btn-back">
                ← Quay lại tổng quan
            </a>
        </div>
    </div>

    @if ($errors->any())
    <div class="dnedit-alert dnedit-alert-error">
        <strong>Đã có lỗi:</strong>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if (session('error'))
    <div class="dnedit-alert dnedit-alert-error">{{ session('error') }}</div>
    @endif
    @if (session('success'))
    <div class="dnedit-alert dnedit-alert-success">{{ session('success') }}</div>
    @endif

    <div class="dnedit-card">
        <form action="{{ route('doanhnghiep.update', $doanhNghiep->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="dnedit-form">
            @csrf
            @method('PUT')

            <div class="dnedit-grid">

                <div class="dnedit-col">
                    <h3 class="dnedit-section-title">Thông tin cửa hàng</h3>

                    <div class="dnedit-form-group">
                        <label for="ten_cua_hang">Tên cửa hàng</label>
                        <input
                            type="text"
                            id="ten_cua_hang"
                            name="ten_cua_hang"
                            value="{{ old('ten_cua_hang', $doanhNghiep->ten_cua_hang) }}"
                            readonly
                            class="dnedit-input readonly"
                            title="Không thể chỉnh sửa tên cửa hàng">
                    </div>

                    <div class="dnedit-form-group">
                        <label for="mo_ta">Mô tả</label>
                        <textarea
                            id="mo_ta"
                            name="mo_ta"
                            rows="4"
                            class="dnedit-textarea"
                            placeholder="Giới thiệu ngắn gọn về cửa hàng, sản phẩm, điểm mạnh...">{{ old('mo_ta', $doanhNghiep->mo_ta) }}</textarea>
                    </div>

                    <div class="dnedit-form-group">
                        <label for="dia_chi">Địa chỉ</label>
                        <input
                            type="text"
                            id="dia_chi"
                            name="dia_chi"
                            class="dnedit-input"
                            value="{{ old('dia_chi', $doanhNghiep->dia_chi) }}"
                            placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành">
                    </div>

                    <div class="dnedit-form-group">
                        <label for="so_dien_thoai">Số điện thoại</label>
                        <input
                            type="text"
                            id="so_dien_thoai"
                            name="so_dien_thoai"
                            class="dnedit-input"
                            value="{{ old('so_dien_thoai', $doanhNghiep->so_dien_thoai) }}">
                    </div>
                </div>

                <div class="dnedit-col">
                    <h3 class="dnedit-section-title">Logo & tài khoản ngân hàng</h3>

                    <div class="dnedit-logo-block">
                        <span class="dnedit-logo-label">Logo hiện tại</span>
                        <div class="dnedit-logo-preview">
                            @if($doanhNghiep->logo)
                            <img src="{{ asset('public/storage/' . $doanhNghiep->logo) }}" alt="Logo cửa hàng">
                            @else
                            <img src="https://via.placeholder.com/100x100.png?text=No+Logo" alt="No logo">
                            @endif
                        </div>

                        <label for="logo" class="dnedit-upload-label">Cập nhật logo mới</label>
                        <input
                            type="file"
                            id="logo"
                            name="logo"
                            class="dnedit-input-file"
                            accept="image/*">
                        <small class="dnedit-help-text">
                            Nên dùng ảnh vuông (1:1), kích thước &lt; 2MB, định dạng JPG/PNG.
                        </small>
                    </div>

                    <div class="dnedit-bank-block">
                        <div class="dnedit-form-group">
                            <label for="ngan_hang">Ngân hàng (viết tắt, in hoa)</label>
                            <input
                                type="text"
                                id="ngan_hang"
                                name="ngan_hang"
                                class="dnedit-input"
                                placeholder="Ví dụ: VCB, MB, ACB"
                                value="{{ old('ngan_hang', $doanhNghiep->ngan_hang) }}">
                        </div>

                        <div class="dnedit-form-group">
                            <label for="so_tai_khoan">Số tài khoản</label>
                            <input
                                type="text"
                                id="so_tai_khoan"
                                name="so_tai_khoan"
                                class="dnedit-input"
                                value="{{ old('so_tai_khoan', $doanhNghiep->so_tai_khoan) }}">
                        </div>

                        <div class="dnedit-form-group">
                            <label for="chu_tai_khoan">Chủ tài khoản</label>
                            <input
                                type="text"
                                id="chu_tai_khoan"
                                name="chu_tai_khoan"
                                class="dnedit-input"
                                value="{{ old('chu_tai_khoan', $doanhNghiep->chu_tai_khoan) }}">
                        </div>
                    </div>
                </div>

            </div>

            <div class="dnedit-form-actions">
                <button type="submit" class="dnedit-btn dnedit-btn-primary">
                    <i class="bi bi-save-fill"></i>
                    <span>Lưu thay đổi</span>
                </button>

                <a href="{{ route('doanhnghiep.thongtin') }}" class="dnedit-btn dnedit-btn-secondary">
                    Hủy bỏ
                </a>
            </div>
        </form>
    </div>
</div>
@endsection