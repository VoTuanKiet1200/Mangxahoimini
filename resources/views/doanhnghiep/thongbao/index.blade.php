@extends('doanhnghiep.quanly')

@section('title', 'Thông báo')

<link rel="stylesheet" href="{{ asset('public/css/dnthongbao.css') }}">

@section('quanly')
<div class="dnth-wrapper">

    <div class="dnth-card dnth-header-card">
        <div class="dnth-header-top">
            <div class="dnth-header-left" data-aos="zoom-in">
                <h2 class="dnth-page-title">
                    <span class="dnth-page-icon"><i class="bi bi-bell-fill"></i></span>
                    Trung tâm thông báo
                </h2>
                <p class="dnth-page-subtitle">
                    Theo dõi các thông báo liên quan đến đơn hàng, thanh toán và hoạt động của cửa hàng.
                </p>
            </div>

            <div class="dnth-header-right" data-aos="zoom-in">
                <div class="dnth-stat-pill">
                    <span class="label">Tổng thông báo</span>
                    <span class="value">{{ $thongBaos->total() }}</span>
                </div>
                <div class="dnth-stat-pill muted">
                    <span class="label">Chưa đọc</span>
                    <span class="value">
                        {{ $thongBaos->where('da_doc', 0)->count() }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="dnth-card dnth-list-card">
        @forelse($thongBaos as $tb)
        <div class="dnth-item {{ $tb->da_doc ? 'is-read' : 'is-unread' }}">
            <div class="dnth-item-left">
                <span class="dnth-dot"></span>
            </div>

            <div class="dnth-item-body">
                <div class="dnth-item-text {{ $tb->da_doc ? '' : 'dnth-item-text-bold' }}">
                    {{ $tb->noi_dung }}
                </div>

                <div class="dnth-item-meta">
                    <span class="dnth-time">
                        {{ $tb->created_at->format('d/m/Y H:i') }}
                    </span>

                    @if($tb->link)
                    <span class="dnth-separator">•</span>
                    <a href="{{ url($tb->link) }}" target="_blank" class="dnth-link">
                        Xem chi tiết
                    </a>
                    @endif

                    @if($tb->da_doc)
                    <span class="dnth-status-label dnth-status-read">Đã đọc</span>
                    @else
                    <span class="dnth-status-label dnth-status-unread">Chưa đọc</span>
                    @endif
                </div>
            </div>

            <div class="dnth-item-actions">
                @if(!$tb->da_doc)
                <form action="{{ route('doanhnghiep.thongbao.read', $tb->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="dnth-btn dnth-btn-outline">
                        Đánh dấu đã đọc
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="dnth-empty">
            <div class="dnth-empty-icon">📭</div>
            <div class="dnth-empty-title">Hiện tại bạn chưa có thông báo nào</div>
            <div class="dnth-empty-subtitle">
                Khi có đơn hàng mới hoặc cập nhật thanh toán, thông báo sẽ xuất hiện tại đây.
            </div>
        </div>
        @endforelse
    </div>

    <div class="dnth-pagination">
        {{ $thongBaos->links() }}
    </div>
</div>
@endsection