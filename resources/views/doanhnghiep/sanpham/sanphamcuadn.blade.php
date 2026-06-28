@extends('layouts.app')
@section('title', 'Sản phẩm của ' . $doanhNghiep->ten_cua_hang)
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@section('full')
<link rel="stylesheet" href="{{ asset('public/css/sanphamcuadn.css') }}">

<div class="dn-container" data-aos="fade-up">
    <div class="dn-header">
        @if(!empty($doanhNghiep->logo))
        <img src="{{ asset('storage/app/public/' . $doanhNghiep->logo) }}" alt="Logo doanh nghiệp" class="dn-logo">
        @endif
        <h2>Sản phẩm của {{ $doanhNghiep->ten_cua_hang }}</h2>
    </div>

    <div class="sp-grid">
        @forelse ($sanPhams as $sp)
        @php
        $images = json_decode($sp->hinh_anh, true);
        $image = isset($images[0]) ? asset('storage/app/public/'.$images[0]) : asset('public/uploads/noimage.png');
        @endphp

        <div class="sp-card">
            <img src="{{ $image }}" alt="{{ $sp->ten_san_pham }}" class="sp-img">
            <div class="sp-info">
                <h3 class="sp-title">{{ $sp->ten_san_pham }}</h3>

                @if($sp->khuyenMaiHienTai)
                <p class="sp-price">
                    <span class="sp-old">{{ number_format($sp->gia, 0, ',', '.') }}₫</span>
                    <span class="sp-new">{{ number_format($sp->gia_sau_khuyen_mai, 0, ',', '.') }}₫</span>
                </p>
                @else
                <p class="sp-price">{{ number_format($sp->gia, 0, ',', '.') }}₫</p>
                @endif

                <a href="{{ route('sanpham.chitiet', ['id' => $sp->id, 'slug' => $sp->ten_san_pham_slug]) }}" class="sp-btn">Xem chi tiết</a>
            </div>
        </div>
        @empty
        <p class="no-product">Doanh nghiệp này chưa có sản phẩm nào.</p>
        @endforelse
    </div>

    <div class="pagination-container">
        {{ $sanPhams->links() }}
    </div>
</div>

@endsection