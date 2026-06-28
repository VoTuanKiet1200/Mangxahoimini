@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('public/css/muahang.css') }}">
<link rel="stylesheet" href="{{ asset('public/css/chuyenkhoan.css') }}">
@section('title', 'Thanh toán đơn hàng')

@section('full')

<div class="checkout-container">
    <div class="checkout-left">
        <h1><span class="so">1</span> Thông tin giao hàng</h1>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('donhang.store') }}" method="POST">
            @csrf
            <input type="hidden" name="san_pham_id" value="{{ $sanPham->id }}">

            <div class="form-group">
                <label for="ten_nguoi_nhan">Họ và tên *</label>
                <input type="text" name="ten_nguoi_nhan" id="ten_nguoi_nhan"
                    class="form-control" value="{{ old('ten_nguoi_nhan', Auth::user()->name ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="so_dien_thoai">Điện thoại giao hàng *</label>
                <input type="text" name="so_dien_thoai" id="so_dien_thoai"
                    class="form-control" value="{{ old('so_dien_thoai', Auth::user()->so_dien_thoai ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="email_nguoi_nhan">Email *</label>
                <input type="email" name="email_nguoi_nhan" id="email_nguoi_nhan"
                    class="form-control" value="{{ old('email_nguoi_nhan', Auth::user()->email ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="dia_chi_giao">Địa chỉ giao hàng *</label>
                <input type="text" name="dia_chi_giao" id="dia_chi_giao"
                    class="form-control" value="{{ old('dia_chi_giao', Auth::user()->dia_chi ?? '') }}" required>
            </div>

            <h1><span class="so2">2</span> Phương thức thanh toán</h1>

            <div class="form-group">
                <label>Chọn phương thức thanh toán:</label>
                <div class="payment-methods">
                    <label><input type="radio" name="phuong_thuc" value="tien_mat" checked> Thanh toán khi nhận hàng</label>
                    <label><input type="radio" name="phuong_thuc" value="chuyen_khoan"> Chuyển khoản ngân hàng</label>
                    <label><input type="radio" name="phuong_thuc" value="vi_dien_tu"> Ví điện tử ZaloPay</label>
                </div>
            </div>

            <div class="form-group agree">
                <label>
                    <input type="checkbox" required>
                    Tôi đồng ý với các <a href="#">Điều khoản và Điều kiện</a>
                </label>
            </div>

            <button type="submit" class="btn">Xác nhận thanh toán</button>
        </form>
    </div>

    <div class="order-summary">
        <h3>Tóm tắt đơn hàng</h3>
        <div class="summary-images">
            @php
            $images = json_decode($sanPham->hinh_anh, true); // Giải mã JSON thành mảng
            @endphp
            @if(count($images) > 0)
            <img src="{{ asset('public/storage/' . $images[0]) }}" alt="">
            @endif
        </div>


        @php
        $giaThucTe = $sanPham->gia_sau_khuyen_mai < $sanPham->gia
            ? $sanPham->gia_sau_khuyen_mai
            : $sanPham->gia;
            $tongTien = $giaThucTe * $soLuong;
            $vat = $tongTien * 0.10;
            $tongCong = $tongTien + $vat;
            @endphp

            <div class="order-detail">
                <div class="order-line">
                    <span>Tổng tiền ({{ $soLuong }} sản phẩm):</span>
                    <span>{{ number_format($tongTien, 0, ',', '.') }}₫</span>
                </div>

                @if ($sanPham->gia_sau_khuyen_mai < $sanPham->gia)
                    <div class="order-line discount">
                        <span>Giảm giá:</span>
                        <span>-{{ number_format($sanPham->gia - $sanPham->gia_sau_khuyen_mai, 0, ',', '.') }}₫</span>
                    </div>
                    @endif

                    <div class="order-line">
                        <span>Thuế VAT (10%):</span>
                        <span class="vat">{{ number_format($vat, 0, ',', '.') }}₫</span>
                    </div>

                    <div class="order-line">
                        <span>Phí vận chuyển:</span>
                        <span class="pvc">0₫</span>
                    </div>

                    <hr>

                    <div class="order-line total">
                        <strong>Tổng ước tính:</strong>
                        <strong class="tong">{{ number_format($tongCong, 0, ',', '.') }}₫</strong>
                    </div>
            </div>
    </div>
</div>

<div id="bank-overlay" style="display:none;">
    <div class="bank-box">
        <button class="close-btn" id="closeOverlay">&times;</button>

        <h4>Thông tin chuyển khoản</h4>

        <p><strong>Ngân hàng:</strong> Vietcombank (VCB)</p>
        <p><strong>Số tài khoản:</strong> <span id="stk">9388713126</span></p>
        <p><strong>Chủ tài khoản:</strong> VO TUAN KIET</p>

        <p><strong>Số tiền cần chuyển:</strong>
            <span id="soTien">{{ number_format($tongCong, 0, ',', '.') }}₫</span>
        </p>

        <p><strong>Nội dung chuyển khoản:</strong>
            <span id="noiDung">Thanh toan don hang #{{ uniqid() }}</span>
        </p>

        <div style="text-align:center; margin-top:15px;">
            <img id="qrImage" src="" alt="QR chuyển khoản" width="250" height="250">
        </div>

        <p style="margin-top:10px; font-style:italic; font-size:0.9rem; text-align:center;">
            Vui lòng chuyển khoản xong rồi quay lại bấm “Xác nhận thanh toán”.
        </p>
    </div>
</div>

<script>
    const amount = @json($tongCong);
    const overlay = document.getElementById('bank-overlay');
    const closeBtn = document.getElementById('closeOverlay');

    const form = document.querySelector('.checkout-left form');
    // form thanh toán

    document.querySelectorAll('input[name="phuong_thuc"]').forEach(radio => {
        radio.addEventListener('change', function() {

            // 🔹 Chuyển khoản ngân hàng → hiện overlay + QR
            if (this.value === 'chuyen_khoan') {
                overlay.style.display = 'flex';
                document.body.classList.add('modal-open');

                const bankCode = "VCB";
                const accountNo = "9388713126";
                const accountName = "VO TUAN KIET";
                const description = document.getElementById('noiDung').innerText;

                if (accountNo) {
                    const qrUrl = `https://img.vietqr.io/image/${bankCode}-${accountNo}-qr_only.png?amount=${amount}&addInfo=${encodeURIComponent(description)}&accountName=${encodeURIComponent(accountName)}`;
                    document.getElementById('qrImage').src = qrUrl;
                } else {
                    document.getElementById('qrImage').src = "";
                }
                return;
            }

            // 🔹 ZaloPay → ẩn overlay (nếu đang mở) và TỰ ĐỘNG SUBMIT FORM
            if (this.value === 'zalopay') {
                overlay.style.display = 'none';
                document.body.classList.remove('modal-open');
                console.log(">>> FORM SUBMITTED:", form, "ACTION:", form.action);
                if (form) form.submit();
                return;
            }

            // 🔹 Thanh toán khi nhận hàng → ẩn overlay, chờ user bấm nút
            overlay.style.display = 'none';
            document.body.classList.remove('modal-open');
        });
    });



    closeBtn.addEventListener('click', () => {
        overlay.style.display = 'none';
        document.body.classList.remove('modal-open');
    });
    overlay.addEventListener('click', e => {
        if (e.target === overlay) {
            overlay.style.display = 'none';
            document.body.classList.remove('modal-open');
        }
    });

    // ✅ Copy STK
    document.getElementById("copyStk")?.addEventListener("click", function() {
        const stk = document.getElementById("stk").innerText.trim();
        navigator.clipboard.writeText(stk).then(() => {
            alert("Đã sao chép số tài khoản: " + stk);
        });
    });
</script>
@include('layouts.footer')
@endsection