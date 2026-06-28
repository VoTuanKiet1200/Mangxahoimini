@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('public/css/sanphamds.css') }}">
@section('title', 'Danh sách sản phẩm')

@section('full')
<div class="page-wrapper">
    <div class="product-list-container">


        <form action="{{ route('sanpham.index') }}" method="GET" class="search-barsp">
            <input type="text" name="keyword" value="{{ request('keyword') }}"
                placeholder="Tìm sản phẩm..." class="search-inputsp">

            @if(request('loai'))
            <input type="hidden" name="loai" value="{{ request('loai') }}">
            @endif

            <button type="submit" class="search-btnsp"><i class="bi bi-search"></i></button>
        </form>


        @if($loaiSanPhams->isNotEmpty())
        <div class="category-bar">
            <a href="{{ route('sanpham.index') }}"
                class="category-item all {{ request('loai') ? '' : 'active' }}">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                <span>Tất cả</span>
            </a>
            @php
            $iconMap = [
            'Đồ chơi' => 'bi-controller',
            'Công nghệ' => 'bi-cpu',
            'Thực phẩm' => 'bi-basket',
            'Thời trang' => 'bi-bag',
            'Làm đẹp' => 'bi-heart',
            'Gia dụng' => 'bi-house',
            'Sách' => 'bi-book',
            'Phụ kiện' => 'bi-smartwatch',
            'Đồ gia dụng' => 'bi-house-gear',
            'Thể thao' => 'bi-bicycle',
            ];
            @endphp

            @foreach($loaiSanPhams as $loai)
            @php
            $icon = $iconMap[$loai->ten_loai] ?? 'bi-tag';
            @endphp

            <a href="{{ route('sanpham.index', ['loai' => $loai->id]) }}"
                class="category-item {{ request('loai') == $loai->id ? 'active' : '' }}">
                <i class="bi {{ $icon }}"></i>
                <span>{{ $loai->ten_loai }}</span>
            </a>
            @endforeach
        </div>
        @endif






        @if($sanPhams->isEmpty())
        <p class="empty-text">Không tìm thấy sản phẩm nào phù hợp.</p>
        @else

        <div id="product-container" class="product-grid">
            @foreach($sanPhams as $sp)
            @include('sanpham.partials.card', ['sp' => $sp])
            @endforeach
        </div>

        <div id="loading" style="text-align:center; padding:20px; display:none;">
            <img src="{{ asset('public/loading/loading.gif') }}" width="40">
        </div>

        @endif

    </div>
</div>

<script>
    let offsetSP = 20;
    let isLoadingSP = false;
    let stopLoadingSP = false;

    const keywordSP = @json(request('keyword'));
    const loaiSP = @json(request('loai'));

    async function loadMoreProducts() {
        if (isLoadingSP || stopLoadingSP) return;

        isLoadingSP = true;
        document.getElementById('loading').style.display = 'block';

        const params = new URLSearchParams({
            offset: offsetSP,
            keyword: keywordSP || '',
            loai: loaiSP || ''
        });

        const res = await fetch("{{ route('sanpham.loadmore') }}?" + params.toString());
        const data = await res.json();

        if (data.success && data.count > 0) {
            document.getElementById('product-container')
                .insertAdjacentHTML('beforeend', data.html);

            offsetSP += data.count;
        } else {
            stopLoadingSP = true;
        }

        document.getElementById('loading').style.display = 'none';
        isLoadingSP = false;
    }

    window.addEventListener('scroll', () => {
        if (stopLoadingSP) return;

        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 300) {
            loadMoreProducts();
        }
    });
</script>
<script>
    console.log("LOAD-MORE URL:", "{{ route('sanpham.loadmore') }}");
</script>


@endsection