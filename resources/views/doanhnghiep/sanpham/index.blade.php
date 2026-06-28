@extends('doanhnghiep.quanly')

@section('title', 'Quản lý sản phẩm')
<link rel="stylesheet" href="{{ asset('public/css/dnsanpham.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="{{ asset('public/vendor/font-awesome/css/all.min.css') }}" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@section('quanly')

<div class="dnsp-wrapper">

    <div class="dnsp-card dnsp-header-card">
        <div class="dnsp-header-top">
            <div class="dnsp-header-left" data-aos="zoom-in">
                <h2 class="dnsp-page-title">
                    <i class="bi bi-box-seam"></i>
                    Quản lý sản phẩm
                </h2>
                <p class="dnsp-page-subtitle">
                    Theo dõi tồn kho, cập nhật thông tin sản phẩm và xem đánh giá của khách hàng.
                </p>
            </div>

            <div class="dnsp-header-stats" data-aos="zoom-in">
                <div class="dnsp-stat-pill">
                    <span class="label">Tổng sản phẩm</span>
                    <span class="value">{{ $tongSanPham }}</span>
                </div>
                <div class="dnsp-stat-pill">
                    <span class="label">Còn hàng</span>
                    <span class="value">{{ $tongConHang }}</span>
                </div>
                <div class="dnsp-stat-pill">
                    <span class="label">Hết hàng</span>
                    <span class="value">{{ $tongHetHang }}</span>
                </div>
            </div>
        </div>

        <div class="dnsp-header-bottom">
            <div class="dnsp-actions">
                <a href="{{ route('doanhnghiep.dangsanpham') }}" class="dnsp-btn dnsp-btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    <span>Thêm sản phẩm</span>
                </a>

                <button class="dnsp-btn dnsp-btn-warning"
                    data-bs-toggle="modal"
                    data-bs-target="#importModal">
                    <i class="bi bi-box-arrow-in-left"></i>
                    <span>Nhập Excel</span>
                </button>

                <a href="{{ route('doanhnghiep.sanpham.xuat') }}" class="dnsp-btn dnsp-btn-success">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Xuất Excel</span>
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="dn-alert dn-alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="dn-alert dn-alert-error">{{ session('error') }}</div>
    @endif

    <div class="dnsp-card dnsp-table-card">

        <div class="dnsp-toolbar">
            <form action="{{ route('doanhnghiep.sanpham.index') }}" method="GET"
                class="dnsp-search-form">
                <div class="dnsp-search-input-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text"
                        name="keyword"
                        value="{{ $keyword ?? request('keyword') }}"
                        class="dnsp-search-input"
                        placeholder="Tìm theo tên sản phẩm...">
                </div>
                <button type="submit" class="dnsp-search-btn">Tìm kiếm</button>
                @if(request('keyword'))
                <a href="{{ route('doanhnghiep.sanpham.index') }}"
                    class="dnsp-search-clear">Xóa lọc</a>
                @endif
            </form>

            <form action="{{ url()->current() }}" method="GET" class="dnsp-page-jump-form">
                @if(request('keyword'))
                <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                @endif
                <label for="pageInput" class="dnsp-page-label">Nhảy đến trang:</label>
                <input type="number"
                    id="pageInput"
                    name="page"
                    min="1"
                    max="{{ $sanPhams->lastPage() }}"
                    value="{{ $sanPhams->currentPage() }}"
                    class="dnsp-page-input">
                <button type="submit" class="dnsp-page-go">Go</button>
            </form>
        </div>

        <div class="dnsp-table-wrap">
            <table class="dnsp-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Loại</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Trạng thái</th>
                        <th>Ngày đăng</th>
                        <th class="text-center">Hành động</th>
                        <th>Đánh giá</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sanPhams as $sp)
                    <tr>
                        <td>{{ ($sanPhams->currentPage() - 1) * $sanPhams->perPage() + $loop->iteration }}</td>

                        <td>
                            @php $images = json_decode($sp->hinh_anh, true); @endphp
                            @if($images && count($images) > 0)
                            <img src="{{ asset('public/storage/' . $images[0]) }}"
                                class="dnsp-product-img"
                                alt="Ảnh sản phẩm">
                            @else
                            <img src="{{ asset('public/storage/img/no-image.png') }}"
                                class="dnsp-product-img"
                                alt="Không có ảnh">
                            @endif
                        </td>

                        <td class="dnsp-name-cell">
                            <span class="dnsp-name">{{ $sp->ten_san_pham }}</span>
                        </td>

                        <td>{{ $sp->loaiSanPham->ten_loai ?? 'Không xác định' }}</td>

                        <td>{{ number_format($sp->gia) }}₫</td>

                        <td>{{ $sp->so_luong }}</td>

                        <td>
                            @if($sp->so_luong == 0)
                            <span class="dnsp-status dnsp-status-out">Hết hàng</span>
                            @elseif($sp->trang_thai == 'an')
                            <span class="dnsp-status dnsp-status-hidden">Ẩn</span>
                            @else
                            <span class="dnsp-status dnsp-status-instock">Còn hàng</span>
                            @endif
                        </td>

                        <td>{{ $sp->created_at->format('d/m/Y') }}</td>

                        <td class="text-center">
                            <div class="dnsp-actions-cell">
                                <a href="{{ route('doanhnghiep.sanpham.edit', $sp->id) }}"
                                    class="dnsp-action-btn dnsp-action-edit"
                                    title="Chỉnh sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('doanhnghiep.sanpham.delete', $sp->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="dnsp-action-btn dnsp-action-delete"
                                        title="Xóa">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>

                        <td>
                            <a href="{{ route('doanhnghiep.sanpham.danhgia', $sp->id) }}"
                                class="dnsp-review-link">
                                <i class="bi bi-chat-dots-fill"></i>
                                <span>Đánh giá</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">
                            Chưa có sản phẩm nào.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="dnsp-pagination-wrap">
            {{ $sanPhams->withQueryString()->links() }}
        </div>

    </div>
</div>

<form action="{{ route('sanpham.nhap') }}"
    method="POST"
    enctype="multipart/form-data">
    @csrf
    <div class="modal fade dn-modal" id="importModal" tabindex="-1"
        role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog dn-modal-dialog">
            <div class="modal-content dn-modal-content">

                <div class="modal-header dn-modal-header">
                    <h5 class="modal-title dn-modal-title" id="importModalLabel">
                        Nhập sản phẩm từ Excel
                    </h5>
                    <button type="button"
                        class="modal-close-btn"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                        ✕
                    </button>
                </div>

                <div class="modal-body dn-modal-body">
                    <label for="file_excel" class="dn-form-label">Chọn tập tin Excel</label>
                    <input type="file"
                        class="dn-input-file"
                        id="file_excel"
                        name="file_excel"
                        required />
                    <small class="dn-help-text">
                        Hỗ trợ các định dạng Excel phổ biến (xlsx, xls).
                    </small>
                </div>

                <div class="modal-footer dn-modal-footer">
                    <button type="submit" class="modal-btn modal-btn-import">
                        <i class="fa-light fa-upload"></i>
                        Nhập dữ liệu
                    </button>
                    <button type="button"
                        class="modal-btn modal-btn-cancel"
                        data-bs-dismiss="modal">
                        Hủy bỏ
                    </button>
                </div>

            </div>
        </div>
    </div>
</form>
<script src="{{ asset('public/js/hieuungso.js') }}"></script>
@endsection