@extends('doanhnghiep.quanly')

<link rel="stylesheet" href="{{ asset('public/css/dndonhang.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@section('quanly')
<div class="dnorder-wrapper">

    <div class="dnorder-card dnorder-header-card">
        <div class="dnorder-header-top" data-aos="zoom-in">
            <div class="dnorder-header-left">
                <h2 class="dnorder-page-title">
                    <i class="bi bi-receipt-cutoff"></i>
                    Quản lý đơn hàng
                </h2>
                <p class="dnorder-page-subtitle">
                    Theo dõi danh sách đơn hàng, cập nhật trạng thái thanh toán và xử lý giao hàng.
                </p>
            </div>

            <div class="dnorder-header-right">
                <div class="dnorder-stat-pill">
                    <span class="label">Tổng đơn</span>
                    <span class="value">{{ $donHangs->total() }}</span>
                </div>
            </div>
        </div>

        <div class="dnorder-header-bottom" data-aos="zoom-in">

            <form action="{{ route('doanhnghiep.donhang.index') }}" method="GET" class="dnorder-filter-form">
                <div class="dnorder-filter-group">
                    <label for="maDonInput">Mã đơn:</label>
                    <input
                        type="number"
                        id="maDonInput"
                        name="ma_don"
                        value="{{ request('ma_don') }}"
                        class="dnorder-filter-input"
                        placeholder="Nhập số đơn hàng">
                </div>

                <div class="dnorder-filter-group">
                    <label for="ttThanhToan">Thanh toán:</label>
                    <select id="ttThanhToan" name="tt_thanh_toan" class="dnorder-filter-select">
                        <option value="">Tất cả</option>
                        <option value="cho_thanh_toan"
                            {{ request('tt_thanh_toan') === 'cho_thanh_toan' ? 'selected' : '' }}>
                            Chờ thanh toán
                        </option>
                        <option value="da_thanh_toan"
                            {{ request('tt_thanh_toan') === 'da_thanh_toan' ? 'selected' : '' }}>
                            Đã thanh toán
                        </option>
                    </select>
                </div>

                <button type="submit" class="dnorder-filter-btn">Tìm / Lọc</button>
            </form>

            <form action="{{ url()->current() }}" method="GET" class="dnorder-page-jump-form">
                <label class="dnorder-page-label" for="pageInput">Nhảy đến trang:</label>
                <input
                    type="number"
                    id="pageInput"
                    name="page"
                    min="1"
                    max="{{ $donHangs->lastPage() }}"
                    value="{{ $donHangs->currentPage() }}"
                    class="dnorder-page-input">

                <input type="hidden" name="ma_don" value="{{ request('ma_don') }}">
                <input type="hidden" name="tt_thanh_toan" value="{{ request('tt_thanh_toan') }}">

                <button type="submit" class="dnorder-page-go">Go</button>
            </form>
        </div>
    </div>

    <div class="dnorder-card dnorder-table-card">

        <div class="dnorder-table-wrap">
            <table class="dnorder-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã đơn hàng</th>
                        <th>Mã giao dịch</th>
                        <th>Người nhận</th>
                        <th>Số điện thoại</th>
                        <th>Sản phẩm</th>
                        <th>Phương thức TT</th>
                        <th>Số tiền TT</th>
                        <th>Trạng thái TT</th>
                        <th>Trạng thái đơn</th>
                        <th>Ngày đặt</th>
                        <th>Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donHangs as $donHang)
                    @php
                    $thanhToan = $donHang->thanhToan ?? null;

                    $phuongThucLabels = [
                    'tien_mat' => 'Tiền mặt',
                    'chuyen_khoan' => 'Chuyển khoản',
                    'vi_dien_tu' => 'Ví điện tử',
                    ];

                    $trangThaiTTLabels = [
                    'cho_thanh_toan' => 'Chờ thanh toán',
                    'da_thanh_toan' => 'Đã thanh toán',
                    'that_bai' => 'Thất bại',
                    ];
                    @endphp

                    <tr>
                        <td class="hang">
                            {{ $donHangs->firstItem() + $loop->index }}
                        </td>
                        <td class="hang">
                            #{{ $donHang->id }}
                        </td>
                        <td class="dnorder-cell-tx">
                            @if($thanhToan && $thanhToan->ma_giao_dich)
                            #{{ $thanhToan->ma_giao_dich }}
                            @else
                            <span class="dnorder-tx-cash">Tiền mặt</span>
                            @endif
                        </td>

                        <td class="dnorder-cell-text">
                            {{ $donHang->ten_nguoi_nhan }}
                        </td>
                        <td class="dnorder-cell-text">
                            {{ $donHang->so_dien_thoai }}
                        </td>

                        <td class="dnorder-cell-products">
                            @foreach($donHang->chiTietDonHang as $ct)
                            <div class="dnorder-product-item">
                                <span class="name">{{ $ct->sanPham->ten_san_pham }}</span>
                                <span class="qty">x{{ $ct->so_luong }}</span>
                            </div>
                            @endforeach
                        </td>

                        <td class="dnorder-cell-text">
                            @if($thanhToan)
                            {{ $phuongThucLabels[$thanhToan->phuong_thuc] ?? $thanhToan->phuong_thuc }}
                            @else
                            <span class="dnorder-text-muted">—</span>
                            @endif
                        </td>

                        <td class="dnorder-cell-price">
                            @if($thanhToan)
                            {{ number_format($thanhToan->so_tien, 0, ',', '.') }}₫
                            @else
                            <span class="dnorder-text-muted">—</span>
                            @endif
                        </td>

                        <td class="dnorder-cell-select">
                            @if($thanhToan)
                            <form action="{{ route('doanhnghiep.thanhtoan.update', $thanhToan->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select
                                    name="trang_thai"
                                    class="dnorder-status-select tt-{{ $thanhToan->trang_thai }}"
                                    onchange="this.form.submit()">
                                    @foreach($trangThaiTTLabels as $key => $label)
                                    <option value="{{ $key }}"
                                        class="tt-{{ $key }}"
                                        {{ $thanhToan->trang_thai == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                            </form>
                            @else
                            <span class="dnorder-text-muted">Chưa tạo</span>
                            @endif
                        </td>

                        <td class="dnorder-cell-select">
                            <form action="{{ route('doanhnghiep.donhang.update', $donHang->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select
                                    name="trang_thai"
                                    class="dnorder-status-select dh-{{ $donHang->trang_thai }}"
                                    onchange="this.form.submit()">
                                    @foreach([
                                    'cho_xac_nhan' => 'Chờ xác nhận',
                                    'dang_giao' => 'Đang giao',
                                    'hoan_thanh' => 'Hoàn thành',
                                    'huy' => 'Hủy',
                                    ] as $key => $label)
                                    <option value="{{ $key }}"
                                        class="dh-{{ $key }}"
                                        {{ $donHang->trang_thai == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>

                        <td class="dnorder-cell-text">
                            {{ $donHang->created_at ? $donHang->created_at->format('d/m/Y') : '' }}
                        </td>

                        <td class="dnorder-cell-action">
                            <a href="{{ route('doanhnghiep.donhang.show', $donHang->id) }}"
                                class="dnorder-detail-link">
                                <i class="bi bi-eye-fill"></i>
                                <span>Xem</span>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="dnorder-pagination-wrap">
            {{ $donHangs->appends(request()->query())->links() }}
        </div>
    </div>
</div>
<script src="{{ asset('public/js/hieuungso.js') }}"></script>
@endsection