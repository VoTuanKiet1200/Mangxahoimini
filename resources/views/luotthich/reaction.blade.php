@php
$tatCaCamXuc = $post->luotThich ?? collect();
$camXucTheoLoai = $tatCaCamXuc->groupBy('cam_xuc');
$camXucCuaToi = $tatCaCamXuc->where('user_id', auth()->id())->first()->cam_xuc ?? null;


$dsCamXuc = [
'like' => [
'icon' => '<img src="'.asset('public/uploads/icons/like.png').'" alt="Thích" class="icon-cx">',
'ten' => 'Thích'
],
'love' => [
'icon' => '<img src="'.asset('public/uploads/icons/love.png').'" alt="Yêu thích" class="icon-cx">',
'ten' => 'Yêu thích'
],
'haha' => [
'icon' => '<img src="'.asset('public/uploads/icons/haha.png').'" alt="Haha" class="icon-cx">',
'ten' => 'Haha'
],
'wow' => [
'icon' => '<img src="'.asset('public/uploads/icons/wow.png').'" alt="Wow" class="icon-cx">',
'ten' => 'Wow'
],
'sad' => [
'icon' => '<img src="'.asset('public/uploads/icons/sad.png').'" alt="Buồn" class="icon-cx">',
'ten' => 'Buồn'
],
'angry' => [
'icon' => '<img src="'.asset('public/uploads/icons/angry.png').'" alt="Phẫn nộ" class="icon-cx">',
'ten' => 'Phẫn nộ'
],
];
$tongCamXuc = $tatCaCamXuc->count();
$demCamXuc = [];
foreach ($camXucTheoLoai as $loai => $ds) {
$demCamXuc[$loai] = $ds->count();
}
arsort($demCamXuc);
$top3CamXuc = array_slice($demCamXuc, 0, 3, true);
@endphp


@if ($tongCamXuc >= 0)
<div class="reaction-summary">
    @foreach ($top3CamXuc as $loai => $count)
    @if (isset($dsCamXuc[$loai]))
    <span class="reaction-icon"> {!! $dsCamXuc[$loai]['icon'] !!} </span>
    @endif
    @endforeach
    <span class="reaction-count"> {{ $tongCamXuc }}</span>
</div>
@endif

<div class="post-actions">

    <div class="reaction-box">

        <button type="button" class="like-btn">
            @if ($camXucCuaToi)
            {!! $dsCamXuc[$camXucCuaToi]['icon'] !!} {{ $dsCamXuc[$camXucCuaToi]['ten'] }}
            @else
            <i class="bi bi-hand-thumbs-up-fill"></i> Thích
            @endif
        </button>


        <div class="reaction-options">
            @foreach ($dsCamXuc as $loai => $data)
            <form method="POST" action="{{ route('like', $post->id) }}" class="reaction-form ajax-reaction">
                @csrf
                <input type="hidden" name="cam_xuc" value="{{ $loai }}">
                <button type="button" class="reaction-btn btn-react" data-camxuc="{{ $loai }}" title="{{ $data['ten'] }}">
                    {!! $data['icon'] !!}
                </button>
            </form>
            @endforeach

            <button type="button" class="reaction-btn remove-react" title="Bỏ cảm xúc">
                <img src="{{ asset('public/uploads/icons/remove.png') }}" alt="Bỏ cảm xúc" class="icon-cx">
            </button>
        </div>
    </div>

    <button type="button" class="comment-btn" data-post-id="{{ $post->id }}">
        <i class="bi bi-chat"></i> Bình luận
    </button>

    <button type="button" class="share-btn">
        <i class="bi bi-share"></i> Chia sẻ
    </button>
</div>

<script>
    document.addEventListener("click", async function(e) {




        if (e.target.closest(".btn-react")) {

            const btn = e.target.closest(".btn-react");
            const form = btn.closest("form");
            const formData = new FormData(form);
            const url = form.action;

            const postBox = btn.closest(".post-box");
            const likeBtn = postBox.querySelector(".like-btn");
            const reactionCount = postBox.querySelector(".reaction-count");
            const reactionSummary = postBox.querySelector(".reaction-summary");

            const response = await fetch(url, {
                method: "POST",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": form.querySelector('input[name="_token"]').value
                },
                body: formData
            });

            const result = await response.json();
            if (!result.success) return;

            const cx = result.cam_xuc;


            const icons = {
                like: "<img src='{{ asset('public/uploads/icons/like.png') }}' class='icon-cx'>",
                love: "<img src='{{ asset('public/uploads/icons/love.png') }}' class='icon-cx'>",
                haha: "<img src='{{ asset('public/uploads/icons/haha.png') }}' class='icon-cx'>",
                wow: "<img src='{{ asset('public/uploads/icons/wow.png') }}' class='icon-cx'>",
                sad: "<img src='{{ asset('public/uploads/icons/sad.png') }}' class='icon-cx'>",
                angry: "<img src='{{ asset('public/uploads/icons/angry.png') }}' class='icon-cx'>"
            };

            likeBtn.innerHTML = icons[cx] + " " + cx.charAt(0).toUpperCase() + cx.slice(1);
            likeBtn.classList.add("animate-react");
            setTimeout(() => likeBtn.classList.remove("animate-react"), 300);


            reactionCount.textContent = result.tong;


            let summaryHTML = "";
            Object.keys(result.top3).forEach(key => {
                summaryHTML += `<span class="reaction-icon">${icons[key]}</span>`;
            });
            summaryHTML += `<span class="reaction-count">${result.tong}</span>`;
            reactionSummary.innerHTML = summaryHTML;
        }





        if (e.target.closest(".remove-react")) {
            const btn = e.target.closest(".remove-react");
            const postBox = btn.closest(".post-box");
            const postId = postBox.dataset.postId;

            const likeBtn = postBox.querySelector(".like-btn");
            const reactionCount = postBox.querySelector(".reaction-count");
            const reactionSummary = postBox.querySelector(".reaction-summary");

            const response = await fetch(`{{ url('/') }}/baiviet/${postId}/unlike`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                    "X-Requested-With": "XMLHttpRequest"
                }
            });

            const result = await response.json();
            if (!result.success) return;

            likeBtn.innerHTML = '<i class="bi bi-hand-thumbs-up-fill"></i> Thích';
            reactionCount.textContent = result.tong;

            let html = "";
            Object.keys(result.top3).forEach(key => {
                html += `<span class="reaction-icon">
                        <img src="{{ asset('public/uploads/icons') }}/${key}.png" class="icon-cx">
                    </span>`;
            });
            html += `<span class="reaction-count">${result.tong}</span>`;
            reactionSummary.innerHTML = html;
        }

    });
</script>