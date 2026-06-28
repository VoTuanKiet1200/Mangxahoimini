@extends('doanhnghiep.quanly')
<link rel="stylesheet" href="{{ asset('public/css/dndangbaiviet.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@section('title', 'Đăng bài viết doanh nghiệp')

@section('quanly')

<div class="dnpost-wrapper">

    <div class="dnpost-header-card">
        <div class="dnpost-header-left" data-aos="zoom-in">
            <h2 class="dnpost-title">
                <i class="bi bi-megaphone-fill"></i>
                Đăng bài viết doanh nghiệp
            </h2>
            <p class="dnpost-subtitle">
                Chia sẻ thông tin, chương trình khuyến mãi hoặc giới thiệu sản phẩm đến khách hàng.
            </p>
        </div>
    </div>

    <div class="dnpost-card">

        @if ($errors->any())
        <div class="dnpost-alert dnpost-alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('success'))
        <div class="dnpost-alert dnpost-alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="dnpost-alert dnpost-alert-error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('doanhnghiep.baiviet.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="dnpost-form">
            @csrf

            <div class="dnpost-form-group">
                <label class="dnpost-label" for="noi_dung">
                    Nội dung bài viết
                    <span class="required">*</span>
                </label>
                <textarea
                    id="noi_dung"
                    name="noi_dung"
                    rows="4"
                    placeholder="Viết nội dung bài viết, mô tả sản phẩm, chương trình ưu đãi...">{{ old('noi_dung') }}</textarea>
            </div>

            <div class="dnpost-form-group">
                <label class="dnpost-label" for="san_pham_id">
                    Gắn sản phẩm vào bài viết
                </label>
                <select id="san_pham_id" name="san_pham_id">
                    <option value="">-- Không gắn sản phẩm --</option>
                    @foreach ($sanPhams as $sp)
                    <option
                        value="{{ $sp->id }}"
                        {{ old('san_pham_id') == $sp->id ? 'selected' : '' }}>
                        {{ $sp->ten_san_pham }}
                    </option>
                    @endforeach
                </select>
                <p class="dnpost-help-text">
                    Khi gắn sản phẩm, bài viết sẽ hiển thị kèm box thông tin sản phẩm ở dưới.
                </p>
            </div>

            <div class="dnpost-form-group">
                <label class="dnpost-label" for="hinh_anh">
                    Hình ảnh (tối đa 4 ảnh)
                </label>
                <div class="dnpost-file-field">
                    <input
                        type="file"
                        id="hinh_anh"
                        name="hinh_anh[]"
                        multiple
                        accept="image/*">
                </div>
                <p class="dnpost-help-text">
                    Định dạng: JPG, JPEG, PNG. Dung lượng tối đa 2MB/ảnh.
                </p>
            </div>

            <div class="dnpost-form-group">
                <label class="dnpost-label" for="video">
                    Video (tối đa 10MB)
                </label>
                <div class="dnpost-file-field">
                    <input
                        type="file"
                        id="video"
                        name="video"
                        accept="video/*">
                </div>
                <p class="dnpost-help-text">
                    Hỗ trợ các định dạng video phổ biến (MP4, MOV...). Dung lượng tối đa 10MB.
                </p>
            </div>

            <div class="dnpost-actions">
                <button type="submit" class="dnpost-btn dnpost-btn-primary">
                    <i class="bi bi-send-fill"></i>
                    <span>Đăng bài viết</span>
                </button>
                <a href="{{ route('doanhnghiep.thongtin') }}" class="dnpost-btn dnpost-btn-secondary">
                    Hủy và quay lại
                </a>
            </div>

        </form>
    </div>
</div>
@endsection