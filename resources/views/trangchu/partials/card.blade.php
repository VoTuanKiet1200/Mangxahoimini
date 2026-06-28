<div class="post-box" data-post-id="{{ $post->id }}">

    <div class="post-header">
        <a href="{{ route('user.show', $post->user->id) }}"
            style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px;">

            <img src="{{ $post->user->anh_dai_dien 
            ? asset('storage/app/public/' . $post->user->anh_dai_dien) 
            : asset('public/uploads/default.png') }}"
                class="avatar-bv"
                alt="{{ $post->user->name ?? $post->user->username }}">

            <strong>{{ $post->user->name ?? $post->user->username }}</strong>
        </a>

        <span class="ngay-tao">{{ \Carbon\Carbon::parse($post->ngay_dang)->format('d/m/Y') }}</span>

        @if(Auth::id() === $post->user->id)
        <div class="xoa_bd">
            <form method="POST" action="{{ route('baiviet.destroy', $post->id) }}"
                onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này không?')" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn_xoabd" type="submit"><i class="bi bi-trash-fill"></i></button>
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

    @if($post->hinh_anh)
    @php
    $images = $post->hinh_anh ?? [];
    $count = count($images);
    $displayCount = $count > 4 ? 4 : $count;
    $wrapperClass = 'image-gallery ';
    if ($count === 1) $wrapperClass .= 'count-1';
    elseif ($count === 2) $wrapperClass .= 'count-2';
    elseif ($count === 3) $wrapperClass .= 'count-3';
    elseif ($count === 4) $wrapperClass .= 'count-4';
    else $wrapperClass .= 'count-5plus';
    @endphp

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

@if($post->video)
<div class="video-wrapper">
    <video class="auto-play-video" controls muted>
        <source src="{{ asset('storage/app/public/' . $post->video) }}" type="video/mp4">
    </video>
</div>
@endif

<p class="luotxem">{{ $post->luot_xem }} lượt xem</p>

@include('luotthich.reaction', ['post' => $post])

</div>