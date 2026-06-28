@extends('admin.dashboard')

@section('title', 'Quản lý bài viết')

<link rel="stylesheet" href="{{ asset('public/css/adminbaiviet.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@section('stat_users', $stat_users)
@section('stat_companies', $stat_companies)
@section('stat_posts', $stat_posts)
@section('stat_alerts', $stat_alerts)

@section('stat_alerts_note', 'Báo cáo vi phạm / tài khoản chờ xử lý')
@section('quanly')
<div class="post-management">

    <div class="admin-card post-header-card">
        <div class="post-header-left">
            <h2 class="post-page-title">
                <i class="bi bi-journal-text"></i>
                Quản lý bài viết
            </h2>
            <p class="post-page-subtitle">
                Theo dõi nội dung, phương tiện đính kèm và thao tác xóa bài vi phạm.
            </p>
        </div>

        <div class="post-header-right">
            <div class="post-stat-pill">
                <span class="label">Tổng bài viết</span>
                <span class="value1">{{ $tongBaiViet }}</span>
            </div>
            <div class="post-stat-pill muted">
                <span class="label">Tổng video</span>
                <span class="value1">{{ $tongVideo }}</span>
            </div>
            <div class="post-stat-pill muted">
                <span class="label">Tổng hình ảnh</span>
                <span class="value1">{{ $tongHinhAnh }}</span>
            </div>
        </div>
    </div>

    <div class="admin-card post-table-card">

        <div class="post-toolbar">
            <form action="{{ route('admin.baiviet') }}" method="GET" class="search-form">
                <div class="search-input-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text"
                        name="keyword"
                        value="{{ request('keyword') }}"
                        class="search-input"
                        placeholder="Tìm theo tên người đăng...">
                </div>
                <button type="submit" class="search-button">
                    Tìm kiếm
                </button>
                @if(request('keyword'))
                <a href="{{ route('admin.baiviet') }}" class="search-clear">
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
                    max="{{ $baiViet->lastPage() }}"
                    value="{{ $baiViet->currentPage() }}"
                    class="page-input">
                <button type="submit" class="btn-page-go">Go</button>
            </form>
        </div>

        <div class="table-responsive post-table-wrap">
            <table class="admin-table post-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Người đăng</th>
                        <th>Nội dung</th>
                        <th>Ngày đăng</th>
                        <th class="text-center">Chi tiết</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($baiViet as $bv)
                    <tr>
                        <td>{{ ($baiViet->currentPage() - 1) * $baiViet->perPage() + $loop->iteration }}</td>

                        <td>
                            <div class="post-user-cell">
                                <div class="avatar-placeholder">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div class="post-user-text">
                                    <div class="post-user-name">
                                        {{ $bv->user->name ?? 'Ẩn danh' }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="post-content-cell">
                            @php
                            $fullText = $bv->noi_dung ?? '(Không có nội dung)';
                            $shortText = \Illuminate\Support\Str::limit($fullText, 60);
                            @endphp

                            <span class="text-short">{{ $shortText }}</span>
                            <span class="text-full d-none">{{ $fullText }}</span>

                            @if(strlen($fullText) > 60)
                            <a href="#" class="toggle-text">Xem thêm</a>
                            @endif
                        </td>

                        <td>
                            <span class="time-text">
                                {{ $bv->ngay_dang ? \Carbon\Carbon::parse($bv->ngay_dang)->format('d/m/Y H:i') : '—' }}
                            </span>
                        </td>

                        <td class="text-center">
                            <a href="{{ route('admin.baiviet.chitiet', $bv->id) }}"
                                class="btn-view-post"
                                target="_blank">
                                <i class="bi bi-eye-fill"></i>
                                <span>Xem</span>
                            </a>
                        </td>

                        <td class="text-center">
                            <form action="{{ route('admin.baiviet.destroy', $bv->id) }}"
                                method="POST"
                                class="delete-form"
                                onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete-post">
                                    <i class="bi bi-trash-fill"></i>
                                    <span>Xóa</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


        <div class="pagination-wrapper">
            {{ $baiViet->withQueryString()->links() }}
        </div>
    </div>
</div>

<script src="{{ asset('public/js/hieuungso.js') }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".toggle-text").forEach(btn => {
            btn.addEventListener("click", function(e) {
                e.preventDefault();
                const td = this.closest("td");
                const shortText = td.querySelector(".text-short");
                const fullText = td.querySelector(".text-full");

                if (fullText.classList.contains("d-none")) {
                    fullText.classList.remove("d-none");
                    shortText.classList.add("d-none");
                    this.textContent = "Thu gọn";
                } else {
                    fullText.classList.add("d-none");
                    shortText.classList.remove("d-none");
                    this.textContent = "Xem thêm";
                }
            });
        });
    });
</script>
@endsection