@extends('admin.dashboard')

@section('title', 'Quản lý đăng ký doanh nghiệp')

<link rel="stylesheet" href="{{ asset('public/css/admindoanhnghiepdk.css') }}">
@section('stat_users', $stat_users)
@section('stat_companies', $stat_companies)
@section('stat_posts', $stat_posts)
@section('stat_alerts', $stat_alerts)

@section('stat_alerts_note', 'Báo cáo vi phạm / tài khoản chờ xử lý')
@section('quanly')
<div class="company-register">

    <div class="admin-card company-dk-header">
        <div class="header-left">
            <h2 class="page-title-dk">
                <i class="bi bi-building-check"></i>
                Quản lý đăng ký doanh nghiệp
            </h2>
            <p class="page-subtitle-dk">
                Xem xét, phê duyệt hoặc từ chối các yêu cầu đăng ký gian hàng doanh nghiệp trên hệ thống.
            </p>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dk">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dk">
        {{ session('error') }}
    </div>
    @endif

    <div class="admin-card company-dk-card">
        <div class="company-dk-card-header">
            <h3 class="company-dk-title">
                Doanh nghiệp chờ duyệt
            </h3>
            <p class="company-dk-subtitle">
                Danh sách cửa hàng đã gửi yêu cầu đăng ký tài khoản doanh nghiệp.
            </p>
        </div>

        <div class="table-responsive company-dk-table-wrap">
            <table class="admin-table company-dk-table">
                <thead>
                    <tr>
                        <th>Tên cửa hàng</th>
                        <th>Chủ sở hữu</th>
                        <th>Địa chỉ</th>
                        <th>Số điện thoại</th>
                        <th>Logo</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($choDuyet as $dn)
                    <tr>
                        <td>
                            <div class="store-cell">
                                <span class="store-name">{{ $dn->ten_cua_hang }}</span>
                                @if(!empty($dn->mo_ta))
                                <span class="store-desc">{{ $dn->mo_ta }}</span>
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
                                        {{ $dn->user->name ?? 'N/A' }}
                                    </div>
                                    @if(!empty($dn->user->email))
                                    <div class="owner-email">
                                        {{ $dn->user->email }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td>{{ $dn->dia_chi }}</td>
                        <td>{{ $dn->so_dien_thoai }}</td>

                        <td>
                            @if($dn->logo)
                            <div class="logo-wrap">
                                <img src="{{ asset('public/storage/' . $dn->logo) }}" class="store-logo" alt="Logo">
                            </div>
                            @else
                            <span class="text-muted small">Không có</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="dk-actions">
                                <form action="{{ route('admin.doanhnghiep.duyet', $dn->id) }}"
                                    method="POST"
                                    class="dk-form"
                                    onsubmit="return confirm('Duyệt đăng ký doanh nghiệp này?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn-approve-dk" type="submit">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>Duyệt</span>
                                    </button>
                                </form>

                                <form action="{{ route('admin.doanhnghiep.tuchoi', $dn->id) }}"
                                    method="POST"
                                    class="dk-form"
                                    onsubmit="return confirm('Từ chối đăng ký doanh nghiệp này?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn-reject-dk" type="submit">
                                        <i class="bi bi-x-circle-fill"></i>
                                        <span>Từ chối</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Không có doanh nghiệp chờ duyệt.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
<script src="{{ asset('public/js/hieuungso.js') }}"></script>
@endsection