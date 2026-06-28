<div class="post-box" data-post-id="{{ $post->id }}">

    <div class="video-wrapper">
        <video class="auto-play-video" controls muted loop playsinline>
            <source src="{{ asset('storage/app/public/' . $post->video) }}" type="video/mp4">
        </video>
    </div>

    <div class="reaction-dsvideo">
        @include('luotthich.reaction', ['post' => $post])
    </div>

    <div class="post-info in-video">
        <div class="post-header-dsvideo">
            <a href="{{ route('user.show', $post->user->id) }}" class="user-link">
                <img src="{{ $post->user->anh_dai_dien 
                    ? asset('storage/app/public/' . $post->user->anh_dai_dien)
                    : asset('public/uploads/default.png') }}"
                    class="avatar-dsvideo">

                <strong>{{ $post->user->name ?? $post->user->username }}</strong>
            </a>

            <span class="ngay-tao">
                {{ \Carbon\Carbon::parse($post->ngay_dang)->format('d/m/Y') }}
            </span>
        </div>
        @if($post->sanPham)
        <p>
            <a class="linksp"
                href="{{ route('sanpham.chitiet', ['id' => $post->sanPham->id, 'slug' => Str::slug($post->sanPham->ten_san_pham)]) }}"
                target="_blank">
                <i class="bi bi-link"></i> Đi tới sản phẩm
            </a>
        </p>
        @endif
        @if($post->noi_dung)
        @php
        $maxChars = 80;
        $noiDung = trim($post->noi_dung);
        $isLong = mb_strlen($noiDung) > $maxChars;
        @endphp

        <div class="noi-dung-wrap"
            data-full-text="{{ e($noiDung) }}">
            <p class="noi-dung-dsvideo">
                {{ $isLong ? \Illuminate\Support\Str::limit($noiDung, $maxChars, '...') : $noiDung }}
            </p>

            @if($isLong)
            <button type="button"
                class="toggle-noidung-btn open-noidung-overlay">
                Xem thêm
            </button>
            @endif
        </div>
        @endif

    </div>

</div>