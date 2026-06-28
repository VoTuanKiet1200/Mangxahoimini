@extends('layouts.app')

@section('full')

<style>
    .thankyou-wrapper {
        max-width: 70%;
        height: 650px;
        margin: 50px auto;
        background: #fff;
        padding: 40px 30px;
        border-radius: 18px;
        box-shadow: 0 8px 35px rgba(0, 0, 0, 0.08);
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;

    }

    .bg-circle {
        position: absolute;
        border-radius: 50%;
        z-index: 0;
        filter: blur(1px);


        animation: floatFast 4s ease-in-out infinite;
    }

    .bg-circle.c1 {
        width: 220px;
        height: 220px;
        top: -80px;
        left: -60px;
        background: rgba(163, 102, 204, 0.35);
    }

    .bg-circle.c2 {
        width: 180px;
        height: 180px;
        bottom: -50px;
        right: -15px;
        background: rgba(184, 233, 121, 0.43);
    }

    .bg-circle.c3 {
        width: 140px;
        height: 140px;
        top: 20%;
        right: -40px;
        background: rgba(124, 184, 126, 0.4);
    }

    .bg-circle.c4 {
        width: 250px;
        height: 250px;
        bottom: -15px;
        left: -60px;
        background: rgba(204, 134, 53, 0.33);
    }

    .bg-circle.c5 {
        width: 180px;
        height: 180px;
        top: -50px;
        left: 70%;
        background: rgba(62, 214, 130, 0.39);
    }

    .bg-circle.c6 {
        width: 220px;
        height: 200px;
        top: 150px;
        left: 20%;
        background: rgba(65, 62, 214, 0.31);
    }

    @keyframes floatFast {
        0% {
            transform: translateY(0px) scale(1);

        }

        50% {
            transform: translateY(-25px) scale(1.08);

        }

        100% {
            transform: translateY(0px) scale(1);

        }
    }

    .thankyou-content {
        position: relative;
        z-index: 1;
    }

    .thankyou-title {
        font-size: 50px;
        font-weight: 700;
        margin-bottom: 18px;
        color: #333;
    }

    .thankyou-text {
        font-size: 16px;
        line-height: 1.6;
        color: #555;
        margin-bottom: 20px;
    }

    .thankyou-highlight {
        font-weight: 700;
        color: #2e7d32;
    }

    .transaction-code {
        background: #f9f9f9;
        padding: 12px;
        border-radius: 12px;
        display: inline-block;
        margin-bottom: 22px;
        font-weight: 600;
        color: #444;
    }

    .thankyou-btn {
        display: inline-block;
        background: #222;
        color: #fff;
        padding: 14px 34px;
        border-radius: 28px;
        text-decoration: none;
        font-size: 16px;
        font-weight: 600;
        transition: 0.25s;
    }

    .thankyou-btn:hover {
        background: #000;
        transform: translateY(-2px);
    }

    @media (max-width: 576px) {
        .thankyou-wrapper {
            padding: 30px 20px;
        }

        .thankyou-title {
            font-size: 24px;
        }
    }
</style>


<div class="thankyou-wrapper">
    <span class="bg-circle c1"></span>
    <span class="bg-circle c2"></span>
    <span class="bg-circle c3"></span>
    <span class="bg-circle c4"></span>
    <span class="bg-circle c5"></span>
    <span class="bg-circle c6"></span>
    <div class="thankyou-content">


        <h1 class="thankyou-title">Cảm ơn bạn đã đặt hàng!</h1>

        <p class="thankyou-text">
            Đơn hàng
            <span class="thankyou-highlight">#{{ $donHang->id }}</span>
            đã được chấp nhận và đang được xử lý.
        </p>

        @if($donHang->thanhToan && $donHang->thanhToan->ma_giao_dich)
        <div class="transaction-code">
            Mã giao dịch: {{ $donHang->thanhToan->ma_giao_dich }}
        </div>
        @endif

        <div style="margin-top: 20px;">
            <a class="thankyou-btn" href="{{ route('donhang.daMua') }}">
                Tiếp tục mua sắm
            </a>
        </div>
    </div>
</div>


@endsection