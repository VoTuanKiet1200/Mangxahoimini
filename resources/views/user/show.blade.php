@extends('layouts.app')

@section('title', 'Trang cá nhân - ' . ($user->name ?? $user->username))

@section('full')
<link rel="stylesheet" href="{{ asset('public/css/profile.css') }}">

<link rel="stylesheet" href="{{ asset('public/css/binhluan.css') }}">
<link rel="stylesheet" href="{{ asset('public/css/like.css') }}">

<div class="profile-top-section">
    <div class="cover-photo">
        <img src="{{ $user->anh_bia 
        ? asset('storage/app/public/' . $user->anh_bia) 
        : asset('public/uploads/default.png') }}"
            alt="Ảnh bìa">

        @if(Auth::check() && Auth::id() === $user->id)
        <form method="POST" action="{{ route('user.update.cover') }}" enctype="multipart/form-data" class="update-cover-form">
            @csrf
            <label for="anh_bia_input" class="btn-change-cover">
                <i class="bi bi-camera"></i> Đổi ảnh bìa
            </label>
            <input type="file" id="anh_bia_input" name="anh_bia" accept="image/*" onchange="this.form.submit()" hidden>
        </form>
        @endif
    </div>

    <div class="profile-header">
        <div class="avatar-wrapper">
            <img src="{{ $user->anh_dai_dien 
            ? asset('storage/app/public/' . $user->anh_dai_dien) 
            : asset('public/uploads/default.png') }}"
                alt="Ảnh đại diện" class="avatar">

            @if(Auth::check() && Auth::id() === $user->id)
            <form method="POST" action="{{ route('user.update.avatar') }}" enctype="multipart/form-data" class="update-avatar-form">
                @csrf
                <label for="anh_dai_dien_input" class="btn-change-avatar">
                    <i class="bi bi-camera"></i>
                </label>
                <input type="file" id="anh_dai_dien_input" name="anh_dai_dien" accept="image/*" onchange="this.form.submit()" hidden>
            </form>
            @endif
        </div>

        <div class="profile-info">
            <h2>{{ $user->name ?? $user->username }}</h2>


            @if(Auth::check() && Auth::id() !== $user->id)
            <div class="friend-action">
                @if(is_null($friendStatus))
                <form method="POST" action="{{ route('ketban.send', $user->id) }}">
                    @csrf
                    <button type="submit" class="btn-add-friendpr">Kết bạn</button>
                </form>
                @elseif($friendStatus === 'cho')
                <form method="POST" action="{{ route('ketban.accept', $user->id) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-acceptpr">Xác nhận</button>
                </form>
                <form method="POST" action="{{ route('ketban.decline', $user->id) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-declinepr">Từ chối</button>
                </form>
                @elseif($friendStatus === 'chap_nhan')
                <form method="POST" action="{{ route('ketban.cancel', $user->id) }}">
                    @csrf
                    <button type="submit" class="btn-unfriendpr">Hủy kết bạn</button>
                </form>
                @endif
            </div>
            @endif


        </div>
    </div>

</div>



<div class="profile-container-tong">
    <div class="profile-left">
        <div class="left-box">
            <div class="user-details">
                <div class="section-header">
                    <h3>Giới thiệu</h3>
                </div>

                <ul class="user-info-list">
                    <li><i class="bi bi-envelope"></i> <span>{{ $user->email }}</span></li>
                    <li><i class="bi bi-telephone"></i> <span>{{ $user->so_dien_thoai ?? 'Chưa cập nhật' }}</span></li>
                    <li><i class="bi bi-geo-alt"></i> <span>{{ $user->dia_chi ?? 'Chưa cập nhật' }}</span></li>
                    <li><i class="bi bi-calendar-date"></i>
                        <span>
                            {{ optional($user->ngay_sinh ? \Carbon\Carbon::parse($user->ngay_sinh) : null)?->format('d/m/Y') ?? 'Chưa cập nhật' }}
                        </span>
                    </li>
                    <li><i class="bi bi-clock-history"></i>
                        <span>Tham gia từ {{ $user->created_at?->format('d/m/Y') ?? 'Không rõ' }}</span>
                    </li>
                </ul>

                @if(Auth::check() && Auth::id() === $user->id)
                <a class="update-profile" href="{{ route('user.profile') }}">
                    Chỉnh sửa thông tin
                </a>
                @endif
            </div>

        </div>
        <div class="left-box">
            <div class="section-header">
                <h3>Ảnh</h3>
                <a href="#" class="view-all">Xem tất cả</a>
            </div>

            <div class="photo-grid">
                @php
                $photos = collect($baiviets)
                ->pluck('hinh_anh')
                ->filter()
                ->map(fn($img) => is_array($img) ? $img : json_decode($img, true))
                ->flatten()
                ->take(9);
                @endphp

                @forelse($photos as $photo)
                <div class="photo-item">
                    <img src="{{ asset('storage/app/public/' . $photo) }}" alt="Ảnh của {{ $user->name }}">
                </div>
                @empty
                <p class="empty-text">Chưa có ảnh nào.</p>
                @endforelse
            </div>
        </div>

        <div class="left-box">
            <div class="section-header">
                <h3>Bạn bè</h3>
                <a class="view-all" href="{{ route('user.friends', $user->id) }}">Xem tất cả</a>
            </div>

            <div class="friend-grid">
                @forelse($friends ?? [] as $friend)
                <a href="{{ route('user.show', $friend->id) }}" class="friend-item-tcn">
                    <img src="{{ $friend->anh_dai_dien 
                        ? asset('storage/app/public/' . $friend->anh_dai_dien)
                        : asset('public/uploads/default.png') }}" alt="{{ $friend->name }}">
                    <span>{{ $friend->name }}</span>
                </a>
                @empty
                <p class="empty-text">Chưa có bạn bè nào.</p>
                @endforelse
            </div>
        </div>
    </div>


    <div class="profile-container">





        <div class="user-posts">
            <h3>Bài viết của {{ $user->name ?? $user->username }}</h3>
            @forelse($baiviets as $post)
            <div class="post-box">

                <div class="post-header">
                    <a href="{{ route('user.show', $post->user->id) }}"
                        style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px;">
                        <img src="{{ $post->user->anh_dai_dien
                        ? asset('storage/app/public/' . $post->user->anh_dai_dien)
                        : asset('public/uploads/default.png') }}" class="avatar-bv"
                            alt="{{ $post->user->name ?? $post->user->username }}">

                        <strong>{{ $post->user->name ?? $post->user->username }}</strong>
                    </a>

                    <span class="ngay-tao">
                        {{ \Carbon\Carbon::parse($post->ngay_dang ?? $post->created_at)->format('d/m/Y') }}
                    </span>

                    @if(Auth::id() === $post->user->id)
                    <div class="xoa_bd">
                        <form method="POST" action="{{ route('baiviet.destroy', $post->id) }}"
                            onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này không?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn_xoabd" type="submit">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                    </div>
                    @endif
                </div>

                <p class="post-content" data-full="{{ $post->noi_dung }}">
                    {{ Str::limit($post->noi_dung, 150) }}
                </p>

                @if(strlen($post->noi_dung) > 150)
                <span class="xem-them-btn" onclick="toggleContent(this)">Xem thêm</span>
                @endif

                @if($post->sanPham)
                <p>
                    <a class="linksp"
                        href="{{ route('sanpham.chitiet', ['id' => $post->sanPham->id, 'slug' => Str::slug($post->sanPham->ten_san_pham)]) }}"
                        target="_blank">
                        <i class="bi bi-link"></i> Đi tới sản phẩm
                    </a>
                </p>
                @endif
                @if(!empty($post->hinh_anh))
                @php
                $images = is_array($post->hinh_anh) ? $post->hinh_anh : json_decode($post->hinh_anh, true);
                $images = $images ?? [];
                $count = count($images);
                $displayCount = min($count, 4);
                $wrapperClass = 'image-gallery count-' . $displayCount;
                @endphp

                @if($count > 0)
                <div class="{{ $wrapperClass }}">
                    @for($i = 0; $i < $displayCount; $i++)
                        <div class="image-item">
                        <img src="{{ asset('storage/app/public/' . $images[$i]) }}" alt="Ảnh bài viết">
                        @if($i === 3 && $count > 4)
                        <div class="more-overlay">+{{ $count - 4 }}</div>
                        @endif
                </div>
                @endfor
            </div>
            @endif
            @endif

            @if(!empty($post->video))
            <video class="auto-play-video" controls muted>
                <source src="{{ asset('storage/app/public/' . $post->video) }}" type="video/mp4">
                Trình duyệt của bạn không hỗ trợ video.
            </video>
            @endif

            @include('luotthich.reaction', ['post' => $post])
        </div>
        @empty
        <p>Người dùng này chưa có bài viết nào.</p>
        @endforelse
    </div>

</div>
</div>

<div id="imageOverlay">
    <button id="prevBtn" class="nav-btn" onclick="prevImage()">⟨</button>
    <img src="" alt="Xem ảnh">
    <button id="nextBtn" class="nav-btn" onclick="nextImage()">⟩</button>
</div>

<div id="commentOverlay" class="overlay" style="display:none;">
    <div class="overlay-content">
        <div id="comments-area">
            <div id="loading-spinner" class="loading-spinner">
                <div class="spinner"></div>
                <p>Đang tải bình luận...</p>
            </div>
        </div>

        @auth
        <form id="commentForm" class="binh_luan" method="POST" action="{{ route('binhluan.store') }}">
            @csrf
            <input type="hidden" name="post_id" id="commentPostId">
            <textarea class="viet_bl" name="noi_dung" rows="1" placeholder="Viết bình luận..."></textarea>
            <button type="submit" class="gui_bl">Gửi</button>
        </form>
        @endauth
    </div>
</div>

@endsection
<script>
    function toggleContent(btn) {
        const p = btn.previousElementSibling;
        const full = p.getAttribute('data-full');

        if (!btn.dataset.expanded) {
            p.textContent = full;
            btn.textContent = 'Thu gọn';
            btn.dataset.expanded = 'true';
        } else {
            p.textContent = full.substring(0, 150) + '...';
            btn.textContent = 'Xem thêm';
            btn.removeAttribute('data-expanded');
        }
    }
</script>
<script src="{{ asset('public/js/anh.js') }}"></script>
<script src="{{ asset('public/js/video-autoplay.js') }}"></script>
<script src="{{ asset('public/js/like.js') }}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="route-comment-store" content="{{ route('binhluan.store') }}">
<meta name="route-comment-list" content="{{ url('binhluan') }}">
<script src="{{ asset('public/js/binhluan.js') }}"></script>
<script src="{{ asset('public/js/overlay.js') }}"></script>