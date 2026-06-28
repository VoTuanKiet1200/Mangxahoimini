@extends('doanhnghiep.quanly')

@section('title', 'Đăng sản phẩm')
<link rel="stylesheet" href="{{ asset('public/css/dndangsp.css') }}">

@section('quanly')
<div class="dndangsp-wrapper">

    <div class="dndangsp-card dndangsp-header-card">
        <div class="dndangsp-header-left">
            <h2 class="dndangsp-title">
                <i class="bi bi-bag-plus"></i>
                Đăng sản phẩm mới
            </h2>
            <p class="dndangsp-subtitle">
                Thêm sản phẩm vào gian hàng, cập nhật đầy đủ thông tin để khách hàng dễ dàng lựa chọn.
            </p>
        </div>
        <div class="dndangsp-header-right">
            <a href="{{ route('doanhnghiep.sanpham.index') }}" class="dndangsp-btn-back">
                ← Quay lại danh sách
            </a>
        </div>
    </div>

    @if($errors->any())
    <div class="dndangsp-alert dndangsp-alert-error">
        <strong>Đã có lỗi:</strong>
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('error'))
    <div class="dndangsp-alert dndangsp-alert-error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
    <div class="dndangsp-alert dndangsp-alert-success">{{ session('success') }}</div>
    @endif

    <div class="dndangsp-card">
        <form
            action="{{ route('sanpham.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="dndangsp-form">
            @csrf

            <div class="dndangsp-grid">

                <div class="dndangsp-col">
                    <h3 class="dndangsp-section-title">Thông tin sản phẩm</h3>

                    <div class="dndangsp-form-group">
                        <label for="loai_id">Loại sản phẩm</label>
                        <select
                            name="loai_id"
                            id="loai_id"
                            class="dndangsp-select"
                            required>
                            <option value="">-- Chọn loại sản phẩm --</option>
                            @foreach($loaiSanPham as $loai)
                            <option
                                value="{{ $loai->id }}"
                                {{ old('loai_id') == $loai->id ? 'selected' : '' }}>
                                {{ $loai->ten_loai }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="dndangsp-form-group">
                        <label for="ten_san_pham">Tên sản phẩm</label>
                        <input
                            type="text"
                            id="ten_san_pham"
                            name="ten_san_pham"
                            class="dndangsp-input"
                            placeholder="Nhập tên sản phẩm..."
                            value="{{ old('ten_san_pham') }}"
                            required>
                    </div>

                    <div class="dndangsp-form-group">
                        <label for="mo_ta">Mô tả sản phẩm</label>
                        <textarea
                            id="mo_ta"
                            name="mo_ta"
                            rows="5"
                            class="dndangsp-textarea"
                            placeholder="Nhập mô tả chi tiết về sản phẩm, chất liệu, công dụng...">{{ old('mo_ta') }}</textarea>
                    </div>
                </div>

                <div class="dndangsp-col">
                    <h3 class="dndangsp-section-title">Hình ảnh và tồn kho</h3>

                    <div class="dndangsp-form-group">
                        <label for="hinh_anh">Hình ảnh sản phẩm</label>
                        <input
                            type="file"
                            id="hinh_anh"
                            name="hinh_anh[]"
                            class="dndangsp-input-file"
                            multiple>
                        <small class="dndangsp-help-text">
                            Có thể chọn nhiều ảnh (JPG, JPEG, PNG, tối đa 2MB/ảnh).
                        </small>
                    </div>

                    <div class="dndangsp-row">
                        <div class="dndangsp-form-group half">
                            <label for="gia">Giá (VNĐ)</label>
                            <input
                                type="number"
                                id="gia"
                                name="gia"
                                min="0"
                                class="dndangsp-input"
                                placeholder="Nhập giá..."
                                value="{{ old('gia') }}"
                                required>
                        </div>

                        <div class="dndangsp-form-group half">
                            <label for="so_luong">Số lượng</label>
                            <input
                                type="number"
                                id="so_luong"
                                name="so_luong"
                                min="0"
                                class="dndangsp-input"
                                placeholder="Nhập số lượng..."
                                value="{{ old('so_luong') }}"
                                required>
                        </div>
                    </div>

                    <div class="dndangsp-note">
                        Gợi ý: hãy chọn hình rõ nét, mô tả chi tiết và giá cạnh tranh để tăng tỉ lệ mua hàng.
                    </div>
                </div>

            </div>

            <div class="dndangsp-actions">
                <button type="submit" class="dndangsp-btn dndangsp-btn-primary">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Đăng sản phẩm</span>
                </button>

                <a href="{{ route('doanhnghiep.sanpham.index') }}" class="dndangsp-btn dndangsp-btn-secondary">
                    Hủy bỏ
                </a>
            </div>
        </form>
    </div>
</div>
@endsection