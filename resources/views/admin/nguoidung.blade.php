@extends('admin.dashboard')

@section('title', 'Quản lý hệ thống')

<link rel="stylesheet" href="{{ asset('public/css/adminnguoidung.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@section('stat_users', $stat_users)
@section('stat_companies', $stat_companies)
@section('stat_posts', $stat_posts)
@section('stat_alerts', $stat_alerts)

@section('stat_alerts_note', 'Báo cáo vi phạm / tài khoản chờ xử lý')
@section('quanly')
<div class="user-management">

    <div class="admin-card user-header-card">
        <div class="user-header-left">
            <h2 class="user-page-title">
                <i class="bi bi-people-fill"></i>
                Quản lý người dùng
            </h2>
            <p class="user-page-subtitle">
                Giám sát tài khoản, phân quyền và trạng thái hoạt động trên hệ thống mạng xã hội mini.
            </p>
        </div>
        <div class="user-header-right">
            <div class="user-stat-pill">
                <span class="label">Tổng tài khoản</span>
                <span class="value1">{{ $tongUser }}</span>
            </div>
            <div class="user-stat-pill muted">
                <span class="label">Trang hiện tại</span>
                <span class="value1">
                    {{ $users->currentPage() }}/{{ $users->lastPage() }}
                </span>

            </div>
        </div>
    </div>

    <div class="admin-card user-table-card">
        <div class="user-toolbar">
            <form action="{{ route('admin.nguoidung') }}" method="GET" class="search-form">
                <div class="search-input-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text"
                        name="keyword"
                        value="{{ request('keyword') }}"
                        class="search-input"
                        placeholder="Tìm theo tên, username hoặc email...">
                </div>
                <button type="submit" class="search-button">
                    Tìm kiếm
                </button>
                @if(request('keyword'))
                <a href="{{ route('admin.nguoidung') }}" class="search-clear">
                    Xóa lọc
                </a>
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
                    max="{{ $users->lastPage() }}"
                    value="{{ $users->currentPage() }}"
                    class="page-input">
                <button type="submit" class="btn-page-go">Go</button>
            </form>
        </div>

        <div class="table-responsive user-table-wrap">
            <table class="admin-table user-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Người dùng</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>

                        <td>
                            <div class="user-info-cell">
                                <div class="avatar-placeholder">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div class="user-text">
                                    <div class="user-name">
                                        {{ $user->name ?? $user->username }}
                                    </div>
                                    @if($user->username && $user->name && $user->username !== $user->name)
                                    <div class="user-username">
                                        {{ '@'.$user->username }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td>{{ $user->email }}</td>

                        <td>
                            <form action="{{ route('admin.updateRole', $user->id) }}"
                                method="POST"
                                class="role-form">
                                @csrf
                                @method('PATCH')
                                <select name="role"
                                    class="form-select form-select-sm user-role-select"
                                    onchange="this.form.submit()">
                                    <option value="user" {{ $user->role == 'user'  ? 'selected' : '' }}>User</option>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </form>
                        </td>

                        <td>
                            @if($user->trang_thai === 'hoat_dong')
                            <span class="status-badge status-active">
                                <i class="bi bi-check-circle-fill"></i>
                                Hoạt động
                            </span>
                            @else
                            <span class="status-badge status-inactive">
                                <i class="bi bi-slash-circle-fill"></i>
                                Vô hiệu hóa
                            </span>
                            @endif
                        </td>

                        <td>
                            <span class="time-text">
                                {{ $user->created_at->diffForHumans() }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if(Auth::id() !== $user->id)
                            <form action="{{ route('admin.toggleUser', $user->id) }}" method="POST" class="toggle-form">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="btn-status {{ $user->trang_thai === 'hoat_dong' ? 'btn-disable' : 'btn-enable' }}"
                                    title="{{ $user->trang_thai === 'hoat_dong' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}">
                                    @if($user->trang_thai === 'hoat_dong')
                                    <i class="bi bi-lock-fill"></i>
                                    <span>Khóa</span>
                                    @else
                                    <i class="bi bi-unlock-fill"></i>
                                    <span>Mở</span>
                                    @endif
                                </button>
                            </form>
                            @else
                            <em class="muted-text">Không thể thao tác với tài khoản đang đăng nhập</em>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Không tìm thấy người dùng phù hợp với từ khóa.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>
</div>

<script src="{{ asset('public/js/hieuungso.js') }}"></script>
@endsection