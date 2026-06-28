@extends('doanhnghiep.quanly')

@section('title', 'Chỉnh sửa khuyến mãi')

@section('quanly')
<link rel="stylesheet" href="{{ asset('public/css/dnkhuyenmaiedit.css') }}">

<div class="dnpromo-edit-wrapper">
    <div class="dnpromo-edit-card" data-aos="zoom-in">

        <div class="dnpromo-edit-header">
            <div>
                <h3 class="dnpromo-edit-title">
                    <i class="bi bi-ticket-perforated-fill"></i>
                    Chỉnh sửa khuyến mãi
                </h3>
                <p class="dnpromo-edit-subtitle">
                    Cập nhật lại thông tin tên, sản phẩm áp dụng, mức giảm và thời gian hiệu lực.
                </p>
            </div>
        </div>

        @if (session('success'))
        <div class="dnpromo-alert dnpromo-alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
        <div class="dnpromo-alert dnpromo-alert-error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
        <div class="dnpromo-alert dnpromo-alert-error">
            <ul class="dnpromo-error-list">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('khuyenmai.update', $khuyenmai->id) }}" method="POST" class="dnpromo-edit-form">
            @csrf
            @method('PUT')

            <div class="dnpromo-form-group">
                <label for="ten_khuyen_mai" class="dnpromo-label">Tên khuyến mãi</label>
                <input
                    type="text"
                    name="ten_khuyen_mai"
                    id="ten_khuyen_mai"
                    class="dnpromo-input"
                    value="{{ old('ten_khuyen_mai', $khuyenmai->ten_khuyen_mai) }}"
                    required>
            </div>

            <div class="dnpromo-form-group">
                <label for="san_pham_id" class="dnpromo-label">Sản phẩm áp dụng</label>
                <select name="san_pham_id" id="san_pham_id" class="dnpromo-input" required>
                    <option value="">-- Chọn sản phẩm --</option>
                    @foreach($sanPham as $sp)
                    <option
                        value="{{ $sp->id }}"
                        {{ old('san_pham_id', $khuyenmai->san_pham_id) == $sp->id ? 'selected' : '' }}>
                        {{ $sp->ten_san_pham }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="dnpromo-form-group">
                <label for="muc_giam" class="dnpromo-label">Mức giảm (%)</label>
                <input
                    type="number"
                    name="muc_giam"
                    id="muc_giam"
                    min="0"
                    max="100"
                    step="0.01"
                    class="dnpromo-input"
                    value="{{ old('muc_giam', $khuyenmai->muc_giam) }}"
                    required>
            </div>

            <div class="dnpromo-form-row">
                <div class="dnpromo-form-group half">
                    <label for="ngay_bat_dau" class="dnpromo-label">Ngày bắt đầu</label>
                    <input
                        type="datetime-local"
                        name="ngay_bat_dau"
                        id="ngay_bat_dau"
                        class="dnpromo-input"
                        value="{{ old('ngay_bat_dau', \Carbon\Carbon::parse($khuyenmai->ngay_bat_dau)->format('Y-m-d\TH:i')) }}"
                        required>
                </div>

                <div class="dnpromo-form-group half">
                    <label for="ngay_ket_thuc" class="dnpromo-label">Ngày kết thúc</label>
                    <input
                        type="datetime-local"
                        name="ngay_ket_thuc"
                        id="ngay_ket_thuc"
                        class="dnpromo-input"
                        value="{{ old('ngay_ket_thuc', \Carbon\Carbon::parse($khuyenmai->ngay_ket_thuc)->format('Y-m-d\TH:i')) }}"
                        required>
                </div>
            </div>

            <div class="dnpromo-edit-actions">
                <a href="{{ route('khuyenmai.index') }}" class="dnpromo-btn dnpromo-btn-secondary">
                    ← Quay lại
                </a>
                <button type="submit" class="dnpromo-btn dnpromo-btn-primary">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection