@extends('doanhnghiep.quanly')

@section('title', 'Quản lý khuyến mãi')
<link rel="stylesheet" href="{{ asset('public/css/dnkhuyenmai.css') }}">

@section('quanly')
<div class="dnpromo-wrapper">

    <div class="dnpromo-header-card">
        <div class="dnpromo-header-left" data-aos="zoom-in">
            <h2 class="dnpromo-title">
                <i class="bi bi-gift-fill"></i>
                Quản lý khuyến mãi
            </h2>
            <p class="dnpromo-subtitle">
                Theo dõi các chương trình giảm giá đang chạy và sắp hết hạn trong gian hàng của bạn.
            </p>
        </div>

        @php
        $tongKm = $khuyenMais->count();
        $dangHoatDong = $khuyenMais->where('trang_thai', 'hoat_dong')->count();
        $khac = $tongKm - $dangHoatDong;
        @endphp

        <div class="dnpromo-header-right" data-aos="zoom-in">
            <div class="dnpromo-stat-pill">
                <span class="label">Tổng khuyến mãi</span>
                <span class="value1">{{ $tongKm }}</span>
            </div>
            <div class="dnpromo-stat-pill active">
                <span class="label">Đang hoạt động</span>
                <span class="value1">{{ $dangHoatDong }}</span>
            </div>
            <div class="dnpromo-stat-pill muted">
                <span class="label">Hết hạn</span>
                <span class="value1">{{ $khac }}</span>
            </div>
        </div>
    </div>

    <div class="dnpromo-card">

        <div class="dnpromo-toolbar">
            <div class="dnpromo-toolbar-left">
                <span class="dnpromo-count">
                    Đang hiển thị <strong>{{ $tongKm }}</strong> chương trình khuyến mãi
                </span>
            </div>
            <div class="dnpromo-toolbar-right">
                <a href="{{ route('khuyenmai.create') }}" class="dnpromo-btn-add">
                    <i class="bi bi-plus-circle"></i>
                    <span>Thêm khuyến mãi</span>
                </a>
            </div>
        </div>

        @if (session('success'))
        <div class="dnpromo-alert dnpromo-alert-success">
            {{ session('success') }}
        </div>
        @endif

        <div class="dnpromo-table-wrap">
            <table class="dnpromo-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">STT</th>
                        <th>Tên khuyến mãi</th>
                        <th style="width: 120px;">Mức giảm</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Trạng thái</th>
                        <th class="cell-center" style="width: 110px;">Hành động</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse ($khuyenMais as $index => $km)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td class="dnpromo-name-cell">
                            <span class="dnpromo-name">{{ $km->ten_khuyen_mai }}</span>
                        </td>

                        <td>
                            <span class="dnpromo-discount">
                                -{{ $km->muc_giam }}%
                            </span>
                        </td>

                        <td class="dnpromo-date">
                            {{ \Carbon\Carbon::parse($km->ngay_bat_dau)->format('d/m/Y') }}
                        </td>

                        <td class="dnpromo-date">
                            {{ \Carbon\Carbon::parse($km->ngay_ket_thuc)->format('d/m/Y') }}
                        </td>

                        <td>
                            @php
                            $isActive = $km->trang_thai === 'hoat_dong';
                            $label = $isActive ? 'Hoạt động' : 'Hết hạn / Tạm dừng';
                            @endphp
                            <span class="dnpromo-status-badge {{ $isActive ? 'active' : 'expired' }}">
                                {{ $label }}
                            </span>
                        </td>

                        <td class="cell-center">
                            <div class="dnpromo-actions">
                                <a href="{{ route('khuyenmai.edit', $km->id) }}"
                                    class="dnpromo-btn-icon sua">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('khuyenmai.destroy', $km->id) }}"
                                    method="POST"
                                    style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dnpromo-btn-icon xoa"
                                        onclick="return confirm('Xóa khuyến mãi này?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="dnpromo-empty">
                            Chưa có khuyến mãi nào.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection