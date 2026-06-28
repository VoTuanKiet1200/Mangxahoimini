@extends('admin.dashboard')

@section('title', 'Quản lý doanh nghiệp')

<link rel="stylesheet" href="{{ asset('public/css/admin-dsdoanhnghiep.css') }}">
@section('stat_users', $stat_users)
@section('stat_companies', $stat_companies)
@section('stat_posts', $stat_posts)
@section('stat_alerts', $stat_alerts)

@section('stat_alerts_note', 'Báo cáo vi phạm / tài khoản chờ xử lý')
@section('quanly')
<div class="company-management">

    <div class="admin-card company-header-card">
        <div class="company-header-left">
            <h2 class="company-page-title">
                <i class="bi bi-building"></i>
                Danh sách doanh nghiệp
            </h2>
            <p class="company-page-subtitle">
                Quản lý gian hàng doanh nghiệp, thông tin thanh toán và trạng thái hoạt động trên hệ thống.
            </p>
        </div>

        <div class="company-header-right">
            <div class="company-stat-pill">
                <span class="label">Tổng doanh nghiệp</span>
                <span class="value1">{{ $tongDoanhNghiep ?? $doanhNghiep->total() }}</span>
            </div>

            <div class="company-stat-pill muted">
                <span class="label">Tổng bài viết có sản phẩm</span>
                <span class="value1">{{ $tongBaiVietSP ?? '-' }}</span>
            </div>
        </div>
    </div>

    <div class="admin-card company-table-card">

        <div class="company-toolbar">
            <form action="{{ route('admin.doanhnghiep.list') }}" method="GET" class="search-form">
                <div class="search-input-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text"
                        name="keyword"
                        value="{{ request('keyword') }}"
                        class="search-input"
                        placeholder="Tìm theo tên cửa hàng hoặc chủ sở hữu...">
                </div>
                <button type="submit" class="search-button">
                    Tìm kiếm
                </button>
                @if(request('keyword'))
                <a href="{{ route('admin.doanhnghiep.list') }}" class="search-clear">Xóa lọc</a>
                @endif
            </form>

            <form action="{{ url()->current() }}" method="GET" class="pagination-formtop">
                @if(request('keyword'))
                <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                @endif
                <label class="trang" for="pageInput">Nhảy đến trang:</label>
                <input type="number"
                    id="pageInput"
                    name="page"
                    min="1"
                    max="{{ $doanhNghiep->lastPage() }}"
                    value="{{ $doanhNghiep->currentPage() }}"
                    class="page-input">
                <button type="submit" class="btn-page-go">Go</button>
            </form>
        </div>

        <div class="table-responsive company-table-wrap">
            <table class="admin-table company-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên cửa hàng</th>
                        <th>Chủ sở hữu</th>
                        <th>Ngân hàng</th>
                        <th>Số tài khoản</th>
                        <th>Tên tài khoản</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th class="text-center">Xóa</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($doanhNghiep as $dn)
                    <tr>
                        <td>{{ ($doanhNghiep->currentPage() - 1) * $doanhNghiep->perPage() + $loop->iteration }}</td>

                        <td>
                            <div class="company-name-cell">
                                <span class="store-name">{{ $dn->ten_cua_hang }}</span>
                                @if(!empty($dn->dia_chi))
                                <span class="store-address">{{ $dn->dia_chi }}</span>
                                @endif
                            </div>
                        </td>

                        <td>
                            <div class="owner-cell">
                                <div class="avatar-placeholder">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div class="owner-text">
                                    <div class="owner-name">
                                        {{ $dn->user->name ?? 'Không rõ' }}
                                    </div>
                                    @if(!empty($dn->user->email))
                                    <div class="owner-email">
                                        {{ $dn->user->email }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td>{{ $dn->ngan_hang ?? '—' }}</td>
                        <td>{{ $dn->so_tai_khoan ?? '—' }}</td>
                        <td>{{ $dn->chu_tai_khoan ?? '—' }}</td>

                        <td>
                            @php
                            $status = $dn->trang_thai;
                            @endphp
                            @if($status === 'hoat_dong')
                            <span class="status-badge status-active">
                                <i class="bi bi-check-circle-fill"></i>
                                Hoạt động
                            </span>
                            @elseif($status === 'tam_khoa')
                            <span class="status-badge status-warning">
                                <i class="bi bi-pause-circle-fill"></i>
                                Tạm khóa
                            </span>
                            @else
                            <span class="status-badge status-inactive">
                                <i class="bi bi-slash-circle-fill"></i>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                            @endif
                        </td>

                        <td>
                            <span class="time-text">
                                {{ $dn->created_at->format('d/m/Y H:i') }}
                            </span>
                        </td>

                        <td class="text-center">
                            <form action="{{ route('admin.doanhnghiep.xoa', $dn->id) }}"
                                method="POST"
                                class="delete-form"
                                onsubmit="return confirm('Bạn có chắc muốn xóa doanh nghiệp này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete-company">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Không có doanh nghiệp nào phù hợp với điều kiện lọc.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $doanhNghiep->withQueryString()->links() }}
        </div>
    </div>
</div>

<script src="{{ asset('public/js/hieuungso.js') }}"></script>
@endsection