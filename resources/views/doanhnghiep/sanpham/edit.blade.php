@extends('doanhnghiep.quanly')
<link rel="stylesheet" href="{{ asset('public/css/dnsanphamsua.css') }}">
@section('title', 'Chỉnh sửa sản phẩm')

@section('quanly')
<div class="dnprod-edit-wrapper">
    <div class="dnprod-edit-card" data-aos="fade-down">

        <div class="dnprod-edit-header">
            <h2 class="dnprod-edit-title">
                <i class="bi bi-box-seam"></i>
                Chỉnh sửa sản phẩm
            </h2>
            <p class="dnprod-edit-subtitle">
                Cập nhật lại thông tin tên, loại, giá, số lượng và hình ảnh sản phẩm.
            </p>
        </div>

        @if(session('success'))
        <div class="dnprod-alert dnprod-alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
        <div class="dnprod-alert dnprod-alert-error">
            <ul class="dnprod-error-list">
                @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('doanhnghiep.sanpham.update', $sanPham->id) }}" method="POST"
            enctype="multipart/form-data" class="dnprod-edit-form">
            @csrf
            @method('PUT')

            <div class="dnprod-form-group">
                <label for="ten_san_pham" class="dnprod-label">Tên sản phẩm</label>
                <input
                    type="text"
                    name="ten_san_pham"
                    id="ten_san_pham"
                    class="dnprod-input"
                    value="{{ old('ten_san_pham', $sanPham->ten_san_pham) }}"
                    required>
            </div>

            <div class="dnprod-form-group">
                <label for="loai_id" class="dnprod-label">Loại sản phẩm</label>
                <select name="loai_id" id="loai_id" class="dnprod-input" required>
                    @foreach($loaiSanPham as $loai)
                    <option value="{{ $loai->id }}"
                        {{ $sanPham->loai_id == $loai->id ? 'selected' : '' }}>
                        {{ $loai->ten_loai }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="dnprod-form-group">
                <label for="mo_ta" class="dnprod-label">Mô tả</label>
                <textarea
                    name="mo_ta"
                    id="mo_ta"
                    rows="4"
                    class="dnprod-input dnprod-textarea"
                    placeholder="Mô tả chi tiết về sản phẩm...">{{ old('mo_ta', $sanPham->mo_ta) }}</textarea>
            </div>

            <div class="dnprod-form-row">
                <div class="dnprod-form-group half">
                    <label for="gia" class="dnprod-label">Giá (VNĐ)</label>
                    <input
                        type="number"
                        name="gia"
                        id="gia"
                        class="dnprod-input"
                        value="{{ old('gia', $sanPham->gia) }}"
                        min="0"
                        step="1000"
                        required>
                </div>

                <div class="dnprod-form-group half">
                    <label for="so_luong" class="dnprod-label">Số lượng</label>
                    <input
                        type="number"
                        name="so_luong"
                        id="so_luong"
                        class="dnprod-input"
                        value="{{ old('so_luong', $sanPham->so_luong) }}"
                        min="0"
                        required>
                </div>
            </div>

            <div class="dnprod-form-group">
                <label for="trang_thai" class="dnprod-label">Trạng thái</label>
                <select name="trang_thai" id="trang_thai" class="dnprod-input" required>
                    <option value="con_hang" {{ $sanPham->trang_thai == 'con_hang' ? 'selected' : '' }}>Còn hàng</option>
                    <option value="het_hang" {{ $sanPham->trang_thai == 'het_hang' ? 'selected' : '' }}>Hết hàng</option>
                    <option value="an" {{ $sanPham->trang_thai == 'an' ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>

            <div class="dnprod-form-group">
                <label class="dnprod-label">Ảnh hiện tại</label>

                @php
                $images = json_decode($sanPham->hinh_anh, true);
                if (!is_array($images)) {
                $images = [];
                }
                @endphp

                @if(count($images) > 0)
                <div class="dnprod-image-preview">
                    @foreach($images as $img)
                    <div class="dnprod-image-item">
                        <img src="{{ asset('public/storage/' . ltrim($img, '/')) }}" alt="Ảnh sản phẩm">
                    </div>
                    @endforeach
                </div>
                @else
                <p class="dnprod-text-muted">Chưa có ảnh hoặc ảnh lỗi định dạng.</p>
                @endif
            </div>

            <div class="dnprod-form-group">
                <label class="dnprod-label">Cập nhật ảnh mới (tùy chọn)</label>
                <input type="file" name="hinh_anh[]" multiple accept="image/*" class="dnprod-input-file">
                <small class="dnprod-help-text">
                    Có thể chọn nhiều ảnh, hỗ trợ JPG, PNG, tối đa 2MB/ảnh.
                </small>
            </div>

            <div class="dnprod-edit-actions">
                <a href="{{ route('doanhnghiep.sanpham.index') }}" class="dnprod-btn dnprod-btn-secondary">
                    ← Quay lại
                </a>
                <button type="submit" class="dnprod-btn dnprod-btn-primary">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection