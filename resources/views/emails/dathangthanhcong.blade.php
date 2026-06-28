<x-mail::message>
# Đặt hàng thành công!

Xin chào **{{ $donhang->ten_nguoi_nhan }}**,  
Cảm ơn bạn đã đặt hàng tại **{{ config('app.name', 'MetaMini') }}**.
- **Tên cửa hàng:** {{ $donhang->doanhNghiep->ten_cua_hang ?? 'Không xác định' }}
---

## **Thông tin giao hàng**
- **Số điện thoại:** {{ $donhang->so_dien_thoai }}
- **Địa chỉ:** {{ $donhang->dia_chi_giao }}
- **Email:** {{ $donhang->email_nguoi_nhan }}

---

## **Chi tiết đơn hàng**

@php
    $tong = 0;
@endphp


<x-mail::table>
| # | Sản phẩm | SL | Đơn giá | Thành tiền |
|:-:|:---------|:--:|--------:|-----------:|
@foreach($donhang->chiTietDonHang as $ct)
    @php
        $thanhtien = $ct->so_luong * $ct->don_gia;
        $tong += $thanhtien;
    @endphp
| {{ $loop->iteration }} |{{ $ct->sanPham->ten_san_pham ?? 'Sản phẩm đã bị xóa' }} |{{ $ct->so_luong }} |{{ number_format($ct->don_gia) }}đ |{{ number_format($thanhtien) }}đ |
@endforeach
@php
    $vat = $tong * 0.10;
    $tong_cuoi = $tong + $vat;
@endphp
|||| **Tổng tiền hàng:** | **{{ number_format($tong) }}đ** |
|||| **VAT (10%):** | **{{ number_format($vat) }}đ** |
|||| **Tổng thanh toán:** | **{{ number_format($tong_cuoi) }}đ** |
</x-mail::table>

---

<x-mail::button :url="route('donhang.daMua')">
Xem đơn hàng
</x-mail::button>

Cảm ơn bạn đã tin tưởng mua sắm tại **{{ config('app.name', 'MetaMini') }}**  

Trân trọng,  
**MetaMini Team**
</x-mail::message>
