@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('public/css/dnquanly.css') }}">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@section('full')

<div class="business-shell">

    <aside class="business-sidebar" id="sidebar">
        <div class="business-sidebar-header">
            <button class="toggle-sidebardn" id="toggleSidebardn" type="button">
                <i class="bi bi-list"></i>
            </button>

            <div class="business-brand">
                <div class="brand-logo">
                    <i class="bi bi-shop-window"></i>
                </div>
                <div class="brand-text">
                    <span class="brand-title">Doanh nghiệp</span>
                    <span class="brand-subtitle">Kênh quản lý bán hàng</span>
                </div>
            </div>
        </div>

        <nav class="business-nav">
            <div class="nav-section">
                <div class="nav-section-title">Cửa hàng</div>

                <a href="{{ route('doanhnghiep.thongtin') }}"
                    class="nav-item {{ request()->routeIs('doanhnghiep.thongtin') ? 'active' : '' }}">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Thông tin cửa hàng</span>
                </a>

                <a href="{{ route('doanhnghiep.sanpham.index') }}"
                    class="nav-item {{ request()->routeIs('doanhnghiep.sanpham.index') ? 'active' : '' }}">
                    <i class="bi bi-shop"></i>
                    <span>Quản lý sản phẩm</span>
                </a>

                <a href="{{ route('doanhnghiep.donhang.index') }}"
                    class="nav-item {{ request()->routeIs('doanhnghiep.donhang.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Quản lý đơn hàng</span>
                </a>
                <a href="{{ route('doanhnghiep.thongbao.index') }}"
                    class="nav-item {{ request()->routeIs('doanhnghiep.thongbao.index') ? 'active' : '' }}">
                    <i class="bi bi-bell-fill"></i>
                    <span>Thông báo từ admin</span>
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Hiệu quả bán hàng</div>

                <a href="{{ route('doanhnghiep.thongke') }}"
                    class="nav-item {{ request()->routeIs('doanhnghiep.thongke') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i>
                    <span>Thống kê doanh thu</span>
                </a>

                <a href="{{ route('doanhnghiep.sanpham.top_ban_chay') }}"
                    class="nav-item {{ request()->routeIs('doanhnghiep.sanpham.top_ban_chay') ? 'active' : '' }}">
                    <i class="bi bi-fire"></i>
                    <span>Top sản phẩm bán chạy</span>
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Marketing</div>

                <a href="{{ route('khuyenmai.index') }}"
                    class="nav-item {{ request()->routeIs('khuyenmai.*') ? 'active' : '' }}">
                    <i class="bi bi-gift-fill"></i>
                    <span>Quản lý khuyến mãi</span>
                </a>

                <a href="{{ route('doanhnghiep.baiviet.create') }}"
                    class="nav-item {{ request()->routeIs('doanhnghiep.baiviet.create') ? 'active' : '' }}">
                    <i class="bi bi-pencil-square"></i>
                    <span>Đăng bài viết</span>
                </a>
            </div>
        </nav>

        <div class="business-sidebar-footer">
            <span class="footer-text">Trang quản lý doanh nghiệp</span>
        </div>
    </aside>

    <main class="business-main">
        <div class="business-main-inner">
            @hasSection('quanly')
            @yield('quanly')
            @else
            @include('doanhnghiep.thongtin')
            @endif
        </div>
    </main>

</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true
    });

    document.getElementById('toggleSidebardn').addEventListener('click', function() {
        const shell = document.querySelector('.business-shell');
        shell.classList.toggle('dn-collapsed');
    });
</script>
@endsection