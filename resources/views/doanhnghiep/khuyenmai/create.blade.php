@extends('doanhnghiep.quanly')

@section('quanly')
<link rel="stylesheet" href="{{ asset('public/css/dnthemkhuyenmai.css') }}">

<div class="km-wrapper">

    <div class="km-card km-header-card">
        <div class="km-header-left">
            <h2 class="km-title">
                <i class="bi bi-gift-fill"></i>
                Thêm khuyến mãi
            </h2>
            <p class="km-subtitle">
                Tạo chương trình giảm giá cho từng sản phẩm trong gian hàng của bạn.
            </p>
        </div>
        <div class="km-header-right">
            <span class="km-badge-info">
                <span class="label">Lưu ý</span>
                <span class="value">Mức giảm tối đa 100%</span>
            </span>
        </div>
    </div>

    @if ($errors->any())
    <div class="km-alert km-alert-error">
        <strong>Đã có lỗi:</strong>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if (session('error'))
    <div class="km-alert km-alert-error">{{ session('error') }}</div>
    @endif
    @if (session('success'))
    <div class="km-alert km-alert-success">{{ session('success') }}</div>
    @endif

    <div class="km-card">
        <form method="POST" action="{{ route('khuyenmai.store') }}" class="km-form">
            @csrf

            <div class="km-form-group">
                <label for="ten_khuyen_mai">Tên khuyến mãi</label>
                <input
                    type="text"
                    id="ten_khuyen_mai"
                    name="ten_khuyen_mai"
                    value="{{ old('ten_khuyen_mai') }}"
                    placeholder="Ví dụ: Giảm 20% tất cả áo thun"
                    required>
            </div>

            <div class="km-form-group">
                <label for="san_pham_id">Sản phẩm áp dụng</label>
                <select id="san_pham_id" name="san_pham_id" required>
                    <option value="">-- Chọn sản phẩm --</option>
                    @foreach($sanPham as $sp)
                    <option
                        value="{{ $sp->id }}"
                        {{ old('san_pham_id') == $sp->id ? 'selected' : '' }}>
                        {{ $sp->ten_san_pham }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="km-form-group km-form-group-inline">
                <div class="km-inline-item">
                    <label for="muc_giam">Mức giảm (%)</label>
                    <div class="km-inline-input">
                        <input
                            type="number"
                            id="muc_giam"
                            name="muc_giam"
                            step="0.01"
                            min="0"
                            max="100"
                            value="{{ old('muc_giam') }}"
                            placeholder="Nhập từ 0 - 100"
                            required>
                        <span class="km-suffix">%</span>
                    </div>
                    <small class="km-help-text">
                        Ví dụ: 10, 15.5, 50,...
                    </small>
                </div>
            </div>

            <div class="km-form-row">
                <div class="km-form-group half">
                    <label for="ngay_bat_dau">Ngày bắt đầu</label>
                    <input
                        type="datetime-local"
                        id="ngay_bat_dau"
                        name="ngay_bat_dau"
                        value="{{ old('ngay_bat_dau') }}"
                        required>
                </div>
                <div class="km-form-group half">
                    <label for="ngay_ket_thuc">Ngày kết thúc</label>
                    <input
                        type="datetime-local"
                        id="ngay_ket_thuc"
                        name="ngay_ket_thuc"
                        value="{{ old('ngay_ket_thuc') }}"
                        required>
                </div>
            </div>

            <div class="km-form-actions">
                <button type="submit" class="km-btn km-btn-primary">
                    <i class="bi bi-check2-circle"></i>
                    <span>Lưu khuyến mãi</span>
                </button>
                <a href="{{ route('khuyenmai.index') }}" class="km-btn km-btn-ghost">
                    ← Quay lại danh sách
                </a>
            </div>
        </form>
    </div>
</div>
@endsection