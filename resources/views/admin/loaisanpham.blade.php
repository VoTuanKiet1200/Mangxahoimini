@extends('admin.dashboard')

@section('title', 'Quản lý loại sản phẩm')
<link rel="stylesheet" href="{{ asset('public/css/adminloaisanpham.css') }}">
@section('stat_users', $stat_users)
@section('stat_companies', $stat_companies)
@section('stat_posts', $stat_posts)
@section('stat_alerts', $stat_alerts)

@section('stat_alerts_note', 'Báo cáo vi phạm / tài khoản chờ xử lý')
@section('quanly')
<div class="category-management">

    <div class="admin-card category-header-card">
        <div class="category-header-left">
            <h2 class="category-page-title">
                <i class="bi bi-tags"></i>
                Quản lý loại sản phẩm
            </h2>
            <p class="category-page-subtitle">
                Thêm mới, chỉnh sửa hoặc xóa các loại sản phẩm được sử dụng cho gian hàng doanh nghiệp.
            </p>
        </div>

        <div class="category-header-right">
            <div class="category-stat-pill">
                <span class="label">Tổng loại</span>
                <span class="value1">
                    {{ method_exists($loaiSanPham, 'total') ? $loaiSanPham->total() : $loaiSanPham->count() }}
                </span>
            </div>
        </div>
    </div>

    <div class="admin-card category-form-card">
        @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.loaisp.them') }}" method="POST" class="category-form">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="ten_loai">Tên loại sản phẩm</label>
                    <input type="text"
                        id="ten_loai"
                        name="ten_loai"
                        placeholder="Nhập tên loại sản phẩm..."
                        required>
                </div>

                <div class="form-group">
                    <label for="mo_ta">Mô tả (tuỳ chọn)</label>
                    <input type="text"
                        id="mo_ta"
                        name="mo_ta"
                        placeholder="Mô tả ngắn...">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-add-category">
                        <i class="bi bi-plus-circle"></i>
                        <span>Thêm loại</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="admin-card category-filter-card">
        <form action="{{ route('admin.loaisp.danhsach') }}" method="GET" class="category-search-form">
            <div class="search-input-wrap">
                <i class="bi bi-search"></i>
                <input type="text"
                    name="keyword"
                    value="{{ request('keyword') }}"
                    placeholder="Tìm theo tên loại sản phẩm...">
            </div>
            <button type="submit" class="btn-search-category">
                Tìm kiếm
            </button>
            @if(request('keyword'))
            <a href="{{ route('admin.loaisp.danhsach') }}" class="btn-clear-search">
                Xóa lọc
            </a>
            @endif
        </form>
    </div>

    <div class="admin-card category-table-card">
        <div class="category-table-header">
            <h3 class="category-table-title">Danh sách loại sản phẩm</h3>
        </div>

        <div class="table-responsive category-table-wrap">
            <table class="admin-table category-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th>Tên và mô tả loại</th>
                        <th class="text-center" style="width: 180px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loaiSanPham as $loai)
                    <tr>
                        <td>
                            <span class="badge-id">#{{ $loai->id }}</span>
                        </td>

                        <form action="{{ route('admin.loaisp.sua', $loai->id) }}"
                            method="POST"
                            class="category-row-form">
                            @csrf
                            @method('PATCH')

                            <td>
                                <div class="inline-fields">
                                    <div class="inline-field">
                                        <label>Tên loại</label>
                                        <input type="text"
                                            name="ten_loai"
                                            value="{{ $loai->ten_loai }}"
                                            required>
                                    </div>
                                    <div class="inline-field">
                                        <label>Mô tả</label>
                                        <input type="text"
                                            name="mo_ta"
                                            value="{{ $loai->mo_ta }}"
                                            placeholder="Mô tả...">
                                    </div>
                                </div>
                            </td>

                            <td class="text-center">
                                <div class="category-actions">
                                    <button type="submit" class="btn-update">
                                        <i class="bi bi-save-fill"></i>
                                        <span>Lưu</span>
                                    </button>
                        </form>

                        <form action="{{ route('admin.loaisp.xoa', $loai->id) }}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Bạn có chắc muốn xóa loại này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">
                                <i class="bi bi-trash-fill"></i>
                                <span>Xóa</span>
                            </button>
                        </form>
        </div>
        </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="empty">
                Chưa có loại sản phẩm nào.
            </td>
        </tr>
        @endforelse
        </tbody>
        </table>
    </div>

    @if(method_exists($loaiSanPham, 'links'))
    <div class="pagination-wrapper">
        {{ $loaiSanPham->withQueryString()->links() }}
    </div>
    @endif
</div>

</div>
<script src="{{ asset('public/js/hieuungso.js') }}"></script>
@endsection