@extends('user.dashboard')

<link rel="stylesheet" href="{{ asset('public/css/donhangdamua.css') }}">
@section('main')

<div class="order-container">
    <h3>Đơn hàng của bạn</h3>

    @if($donHangs->isEmpty())
    <div class="order-alert">Bạn chưa có đơn hàng nào.</div>
    @else
    @foreach($donHangs as $donHang)
    <div class="order-card">
        <div class="order-card-header">
            <span>Đơn hàng #{{ $donHang->id }}</span> —
            <span class="order-badge {{ $donHang->trang_thai }}">
                {{ ucfirst($donHang->trang_thai) }}
            </span>
            <span class="order-time">{{ $donHang->created_at->format('d/m/Y H:i') }}</span>
            <div style="clear: both; margin-bottom: 15px;"></div>
            <a href="{{ route('donhang.chitiet', $donHang->id) }}" class="btn-detail-order">
                Xem chi tiết
            </a>
        </div>

        <div class="order-card-body">
            @foreach($donHang->chiTietDonHang as $ct)
            <div class="order-item">
                @php
                $images = json_decode($ct->sanPham->hinh_anh, true);
                $firstImage = is_array($images) && count($images) > 0
                ? $images[0]
                : 'img/no-image.png';
                @endphp
                <img src="{{ asset('public/storage/' . $firstImage) }}" alt="{{ $ct->sanPham->ten_san_pham }}">
                <div>
                    <h6>{{ $ct->sanPham->ten_san_pham }}</h6>
                    <p class="order-text">Số lượng: {{ $ct->so_luong }}</p>
                    <p class="order-price"><strong>{{ number_format($ct->don_gia, 0, ',', '.') }}₫</strong></p>
                </div>
            </div>
            @endforeach

            <div>
                <p class="order-text"><strong>Tổng tiền:</strong> {{ number_format($donHang->tong_tien, 0, ',', '.') }}₫</p>
                <p class="order-text">
                    <strong>Phương thức thanh toán:</strong>
                    @php
                    $paymentMethod = ucfirst($donHang->thanhToan->phuong_thuc ?? 'N/A');
                    switch ($paymentMethod) {
                    case 'Tien_mat':
                    $paymentMethod = 'Tiền mặt';
                    break;
                    case 'Chuyen_khoan':
                    $paymentMethod = 'Chuyển khoản';
                    break;
                    case 'Vi_dien_tu':
                    $paymentMethod = 'Ví điện tử';
                    break;
                    default:
                    $paymentMethod = 'N/A'; // Nếu không có phương thức thanh toán, hiển thị N/A
                    break;
                    }
                    @endphp
                    {{ $paymentMethod }}
                </p>

            </div>
            <div class="order-transaction">
                <strong>Mã giao dịch:</strong> {{ $donHang->thanhToan->ma_giao_dich }}
            </div>

            @if(in_array($donHang->trang_thai, ['cho_xac_nhan', 'da_huy']))
            <form action="{{ route('donhang.xoa', $donHang->id) }}"
                method="POST"
                onsubmit="return confirm('Bạn có chắc muốn xóa đơn hàng này không?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete-order">🗑 Xóa đơn hàng</button>
            </form>
            @endif

        </div>
    </div>
    @endforeach
    @endif
</div>

@endsection