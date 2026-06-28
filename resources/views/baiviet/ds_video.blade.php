@extends('layouts.app')
@section('title', 'Tất cả video bài viết')
@push('styles')
<link rel="stylesheet" href="{{ asset('public/css/ds_video.css') }}">
<link rel="stylesheet" href="{{ asset('public/css/binhluan.css') }}">
@endpush
@section('full')
<div class="page-videos">
    <div class="container-dsvd" style="max-width: 65%; margin: 0 auto;">

        <div id="video-container">
            @foreach($videos as $post)
            @include('baiviet.partials.video_card', ['post' => $post])
            @endforeach
        </div>
        <div id="video-loading" style="text-align:center; padding:20px; display:none;">
            <img src="{{ asset('public/loading/loading.gif') }}" width="40">
        </div>
        @if($videos->isEmpty())
        <p class="text-muted">Hiện chưa có bài viết nào có video.</p>
        @endif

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
            <form id="commentForm" class="binh_luan" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="post_id" id="commentPostId">

                <div id="previewImagebl" class="preview-box" style="display:none;">
                    <img src="" alt="Ảnh bình luận" class="preview-img">
                    <button type="button" id="removePreviewbl" title="Xóa ảnh">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                </div>

                <div class="comment-input-area">
                    <label for="commentImage" class="add-image-btn" title="Thêm ảnh">
                        <i class="bi bi-image"></i>
                    </label>
                    <input type="file" id="commentImage" name="hinh_anh" accept="image/*" style="display:none;">
                    <textarea class="viet_bl" name="noi_dung" rows="1" placeholder="Viết bình luận..."></textarea>
                    <button type="submit" class="gui_bl"><i class="bi bi-send"></i></button>
                </div>
            </form>
            @endauth

        </div>
    </div>
    <div id="noidung-overlay" class="noidung-overlay">
        <div class="noidung-overlay-inner">
            <button type="button" class="noidung-overlay-close">&times;</button>
            <div class="noidung-overlay-text"></div>
        </div>
    </div>
</div>
<script>
    let offset = 10;
    let isLoading = false;
    let stopLoading = false;

    const PAGE_SIZE = 10;
    const MAX_VIDEOS_IN_DOM = 40;

    async function loadMoreVideos() {
        if (isLoading || stopLoading) return;

        isLoading = true;

        const loadingEl = document.getElementById('video-loading');
        const container = document.getElementById('video-container');

        loadingEl.style.display = 'block';
        loadingEl.innerHTML = "<p style='color:#777'>Đang tải thêm video...</p>";

        try {
            const res = await fetch("{{ route('baiviet.video.loadmore') }}?offset=" + offset);
            if (!res.ok) {
                throw new Error('Network error: ' + res.status);
            }

            const data = await res.json();


            if (!data || data.count === 0) {
                stopLoading = true;
                loadingEl.style.display = 'block';
                loadingEl.innerHTML = "<p style='color:#777'>Đã xem hết video 🎉</p>";
                return;
            }


            container.insertAdjacentHTML('beforeend', data.html);


            if (window.initAutoPlay) {
                window.initAutoPlay(container);
            }


            offset += (data.count ?? PAGE_SIZE);


            while (container.children.length > MAX_VIDEOS_IN_DOM) {
                container.removeChild(container.firstElementChild);
            }

        } catch (err) {
            console.error(err);
            loadingEl.style.display = 'block';
            loadingEl.innerHTML = "<p style='color:red'>Có lỗi khi tải thêm video.</p>";
        } finally {

            if (!stopLoading) {
                loadingEl.style.display = 'none';
            }
            isLoading = false;
        }
    }

    const scrollContainer = document.querySelector('.container-dsvd');

    if (scrollContainer) {
        scrollContainer.addEventListener('scroll', () => {
            if (stopLoading || isLoading) return;

            const bottomOffset =
                scrollContainer.scrollTop + scrollContainer.clientHeight;

            if (bottomOffset >= scrollContainer.scrollHeight - 300) {
                loadMoreVideos();
            }
        });
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.querySelector('.container-dsvd');
        const cards = () => Array.from(document.querySelectorAll('.post-box'));
        let currentIndex = 0;
        let isScrolling = false;

        if (!container) return;

        function scrollToIndex(index) {
            const list = cards();
            if (index < 0 || index >= list.length) return;

            isScrolling = true;
            currentIndex = index;

            const navOffset = 75;
            const y = list[index].offsetTop - navOffset;

            container.scrollTo({
                top: y,
                behavior: 'smooth'
            });

            setTimeout(() => {
                isScrolling = false;
            }, 500);
        }
        container.addEventListener('wheel', function(e) {

            e.preventDefault();
            if (isScrolling) return;

            if (e.deltaY > 0) {

                scrollToIndex(currentIndex + 1);
            } else if (e.deltaY < 0) {

                scrollToIndex(currentIndex - 1);
            }
        }, {
            passive: false
        });
    });
</script>
<script>
    document.addEventListener('click', function(e) {

        if (e.target.classList.contains('open-noidung-overlay')) {
            const wrap = e.target.closest('.noi-dung-wrap');
            if (!wrap) return;

            const fullText = wrap.dataset.fullText || '';

            const overlay = document.getElementById('noidung-overlay');
            if (!overlay) return;

            const textEl = overlay.querySelector('.noidung-overlay-text');
            textEl.textContent = fullText;

            overlay.classList.add('active');
        }


        if (e.target.classList.contains('noidung-overlay-close')) {
            const overlay = document.getElementById('noidung-overlay');
            overlay.classList.remove('active');
        }


        if (e.target.id === 'noidung-overlay') {
            e.target.classList.remove('active');
        }
    });


    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const overlay = document.getElementById('noidung-overlay');
            if (overlay) {
                overlay.classList.remove('active');
            }
        }
    });
</script>
<script src="{{ asset('public/js/dsvideo-auto.js') }}"></script>
<script src="{{ asset('public/js/like.js') }}"></script>

<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="route-comment-store" content="{{ route('binhluan.store') }}">
<meta name="route-comment-list" content="{{ url('binhluan') }}">
<script src="{{ asset('public/js/dsbinhluan.js') }}"></script>
@endsection