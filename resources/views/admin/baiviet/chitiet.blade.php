@extends('admin.dashboard')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('public/css/adminchitietbv.css') }}">

@section('quanly')
<div class="page-wrapper admin-post-detail">

    <div class="post-detail-shell">

        <div class="post-detail-header">
            <div class="post-breadcrumb">
                <a href="{{ route('admin.baiviet') }}">
                    <i class="bi bi-arrow-left"></i>
                    Quay lại danh sách
                </a>
            </div>

            <div class="post-header-main">
                <div>
                    <h1 class="post-detail-title">Chi tiết bài viết</h1>
                    <p class="post-detail-subtitle">
                        Xem nội dung, phương tiện đính kèm và xử lý bài nếu vi phạm.
                    </p>
                </div>
                <div class="post-meta-pills">
                    <div class="meta-pill">
                        <span class="meta-label">Mã bài viết</span>
                        <span class="meta-value">#{{ $baiViet->id }}</span>
                    </div>
                    <div class="meta-pill">
                        <span class="meta-label">Ngày đăng</span>
                        <span class="meta-value">
                            {{ \Carbon\Carbon::parse($baiViet->ngay_dang)->format('d/m/Y ') }}
                        </span>
                    </div>
                    <div class="meta-pill">
                        <span class="meta-label">Lượt xem</span>
                        <span class="meta-value">{{ $baiViet->luot_xem }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="post-card">
            <div class="post-user-header">
                <div class="post-author-info">
                    <a href="{{ route('user.show', $baiViet->user->id) }}" class="post-author-link">
                        <img src="{{ $baiViet->user->anh_dai_dien
                                ? asset('storage/app/public/' . $baiViet->user->anh_dai_dien)
                                : asset('public/uploads/default.png') }}"
                            class="avatar-bv"
                            alt="Ảnh đại diện">
                        <div class="post-author-text">
                            <div class="post-author-name">
                                {{ $baiViet->user->name ?? $baiViet->user->username ?? 'Người dùng' }}
                            </div>
                            <div class="post-author-time">
                                Đăng lúc {{ \Carbon\Carbon::parse($baiViet->ngay_dang)->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="post-body">
                @if($baiViet->noi_dung)
                <div class="post-content">
                    {!! nl2br(e($baiViet->noi_dung)) !!}
                </div>
                @else
                <div class="post-content post-content-empty">
                    (Không có nội dung văn bản)
                </div>
                @endif

                @php
                $images = is_array($baiViet->hinh_anh) ? $baiViet->hinh_anh : [];
                @endphp
                @if(count($images) > 0)
                <div class="post-media-section">
                    <div class="post-media-title">
                        <i class="bi bi-image"></i>
                        Hình ảnh đính kèm ({{ count($images) }})
                    </div>
                    <div class="media-grid image-gallerybvct">
                        @foreach($images as $index => $img)
                        <div class="image-item" onclick="openOverlay({{ $index }})">
                            <img src="{{ asset('storage/app/public/' . $img) }}" alt="Ảnh bài viết">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($baiViet->video)
                <div class="post-media-section">
                    <div class="post-media-title">
                        <i class="bi bi-play-btn"></i>
                        Video đính kèm
                    </div>
                    <div class="video-wrapper">
                        <video class="auto-play-video" controls>
                            <source src="{{ asset('storage/app/public/' . $baiViet->video) }}" type="video/mp4">
                            Trình duyệt không hỗ trợ video.
                        </video>
                    </div>
                </div>
                @endif
            </div>

            <div class="post-admin-actions">


                <form action="{{ route('admin.baiviet.destroy', $baiViet->id) }}"
                    method="POST"
                    class="d-inline-block"
                    onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash-fill"></i>
                        Xóa bài viết
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<div id="imageOverlay" style="display:none;">
    <button id="prevBtn" class="nav-btn" onclick="prevImage()">
        <i class="bi bi-caret-left-fill"></i>
    </button>
    <img id="overlayImage" src="" alt="Xem ảnh">
    <button id="nextBtn" class="nav-btn" onclick="nextImage()">
        <i class="bi bi-caret-right-fill"></i>
    </button>
</div>

<div id="imageGallery" data-images='@json($baiViet->hinh_anh)'></div>

<script>
    window.baseStorageUrl = "{{ asset('public/storage') }}/";
</script>
<script src="{{ asset('public/js/anhctbv.js') }}"></script>
@endsection