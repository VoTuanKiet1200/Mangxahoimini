@extends('doanhnghiep.quanly')
<link rel="stylesheet" href="{{ asset('public/css/dnthongtin.css') }}">

@section('quanly')
<div class="dninfo-wrapper">

    <div class="dninfo-header-card" data-aos="fade-down">
        <div class="dninfo-header-left">
            <h2 class="dninfo-title">
                <i class="bi bi-building"></i>
                Thông tin doanh nghiệp
            </h2>
            <p class="dninfo-subtitle">
                Quản lý thông tin cửa hàng, logo nhận diện và tài khoản thanh toán.
            </p>
        </div>

        <div class="dninfo-header-right">
            <div class="dninfo-pill dntong">
                <span class="label">Tổng đơn hàng</span>
                <span class="value">{{ $totalOrders }}</span>
            </div>
            <div class="dninfo-pill sptong muted">
                <span class="label">Tổng sản phẩm</span>
                <span class="value">{{ $totalProducts }}</span>
            </div>
        </div>
    </div>

    <div class="dninfo-grid">

        <div class="dninfo-card" data-aos="fade-right">
            <div class="dninfo-card-header">
                <div>
                    <h3 class="dninfo-card-title">
                        <i class="bi bi-shop"></i>
                        Thông tin cửa hàng
                    </h3>
                    <p class="dninfo-card-subtitle">
                        Các thông tin cơ bản giúp khách hàng nhận diện và liên hệ với bạn.
                    </p>
                </div>
                <span class="dninfo-status-badge {{ $doanhNghiep->trang_thai }}">
                    @php
                    $labelTrangThai = [
                    'hoat_dong' => 'Đang hoạt động',
                    'tam_khoa' => 'Tạm khóa',
                    'cho_duyet' => 'Chờ duyệt',
                    ][$doanhNghiep->trang_thai] ?? ucfirst(str_replace('_', ' ', $doanhNghiep->trang_thai));
                    @endphp
                    {{ $labelTrangThai }}
                </span>
            </div>

            <div class="dninfo-body">
                <div class="dninfo-row">
                    <span class="dninfo-label">Tên cửa hàng</span>
                    <span class="dninfo-value">{{ $doanhNghiep->ten_cua_hang }}</span>
                </div>

                <div class="dninfo-row">
                    <span class="dninfo-label">Mô tả</span>
                    <span class="dninfo-value">
                        {{ $doanhNghiep->mo_ta ?? 'Chưa có mô tả' }}
                    </span>
                </div>

                <div class="dninfo-row">
                    <span class="dninfo-label">Địa chỉ</span>
                    <span class="dninfo-value">
                        {{ $doanhNghiep->dia_chi ?? 'Chưa cập nhật' }}
                    </span>
                </div>

                <div class="dninfo-row">
                    <span class="dninfo-label">Số điện thoại</span>
                    <span class="dninfo-value">
                        {{ $doanhNghiep->so_dien_thoai ?? 'Chưa cập nhật' }}
                    </span>
                </div>
            </div>

            <div class="dninfo-footer">
                <a href="{{ route('doanhnghiep.edit', $doanhNghiep->id) }}" class="dninfo-edit-btn">
                    <i class="bi bi-pencil-square"></i>
                    Chỉnh sửa thông tin
                </a>
            </div>
        </div>

        <div class="dninfo-card dninfo-logo-card" data-aos="fade-left">
            <div class="dninfo-card-header">
                <div>
                    <h3 class="dninfo-card-title">
                        <i class="bi bi-image"></i>
                        Logo cửa hàng
                    </h3>
                    <p class="dninfo-card-subtitle">
                        Hình ảnh nhận diện sẽ xuất hiện trên trang cửa hàng và sản phẩm.
                    </p>
                </div>
            </div>

            <div class="dninfo-logo-wrap">
                @if($doanhNghiep->logo)
                <img src="{{ asset('public/storage/' . $doanhNghiep->logo) }}"
                    alt="Logo cửa hàng"
                    class="dninfo-logo-img">
                @else
                <div class="dninfo-logo-placeholder">
                    <i class="bi bi-image-alt"></i>
                    <span>Chưa cập nhật logo</span>
                </div>
                @endif
            </div>
        </div>

        <div class="dninfo-card dninfo-full-card" data-aos="fade-up">
            <div class="dninfo-card-header">
                <div>
                    <h3 class="dninfo-card-title">
                        <i class="bi bi-bank"></i>
                        Thông tin ngân hàng
                    </h3>
                    <p class="dninfo-card-subtitle">
                        Dùng cho các giao dịch thanh toán không dùng tiền mặt.
                    </p>
                </div>
            </div>

            <div class="dninfo-bank-row-cols">
                <div class="dninfo-bank-body">
                    <div class="dninfo-bank-number">
                        {{ $doanhNghiep->so_tai_khoan ?? 'Chưa cập nhật' }}
                    </div>
                    <div class="dninfo-bank-footer">
                        <div class="dninfo-bank-row">
                            <span class="label">Chủ tài khoản</span>
                            <span class="value1">
                                {{ $doanhNghiep->chu_tai_khoan ?? 'Chưa cập nhật' }}
                            </span>
                        </div>
                        <div class="dninfo-bank-row">
                            <span class="label">Ngân hàng</span>
                            <span class="value1">
                                {{ $doanhNghiep->ngan_hang ?? 'Chưa cập nhật' }}
                            </span>
                        </div>
                    </div>
                </div>


                <div class="dninfo-bank-side">
                    <h4 class="dninfo-side-title">Hỗ trợ & liên hệ</h4>
                    <p class="dninfo-side-text">
                        Nếu bạn gặp vấn đề trong quá trình rút tiền hoặc đối soát giao dịch, vui lòng liên hệ:
                    </p>

                    <ul class="dninfo-side-list">
                        <li>Email hỗ trợ: <strong>support@gmail.com</strong></li>
                        <li>Hotline: <strong>0123 456 789</strong> (8:00 – 17:00)</li>
                        <li>Hoặc gửi yêu cầu qua mục <strong>Liên hệ Admin</strong> trên hệ thống.</li>
                    </ul>
                </div>


            </div>
        </div>


    </div>
</div>

<script src="{{ asset('public/js/hieuungso.js') }}"></script>
@endsection