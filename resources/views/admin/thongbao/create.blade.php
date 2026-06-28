@extends('admin.dashboard')

@section('title', 'Gửi thông báo cho doanh nghiệp')

<link rel="stylesheet" href="{{ asset('public/css/adminthongbao.css') }}">

@section('quanly')
<div class="notify-management">

    <div class="admin-card notify-header-card">
        <div class="notify-header-left">
            <h2 class="notify-page-title">
                <i class="bi bi-bell-fill"></i>
                Gửi thông báo cho doanh nghiệp
            </h2>
            <p class="notify-page-subtitle">
                Nhập mã giao dịch để hệ thống tự xác định cửa hàng nhận thông báo,
                sau đó chọn nội dung và gửi.
            </p>
        </div>
    </div>

    <div class="admin-card notify-form-card">

        @if(session('success'))
        <div class="alert-box alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
        <div class="alert-box alert-error">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="notify-block">
            <div class="notify-block-header">
                <h3 class="notify-block-title">Tìm cửa hàng theo mã giao dịch</h3>
                <p class="notify-block-desc">
                    Nhập mã giao dịch của đơn hàng, hệ thống sẽ tự tìm đúng doanh nghiệp.
                </p>
            </div>

            <div class="notify-row">
                <div class="notify-field">
                    <label class="notify-label">Mã giao dịch</label>
                    <input type="text"
                        id="ma_giao_dich_input"
                        class="notify-input"
                        placeholder="ABC123">
                </div>

                <div class="notify-field notify-field-small">
                    <label class="notify-label">&nbsp;</label>
                    <button type="button"
                        id="btnTimMaGD"
                        class="notify-btn notify-btn-secondary w-100">
                        Tìm cửa hàng
                    </button>
                </div>

                <div class="notify-field notify-field-flex">
                    <label class="notify-label">Kết quả</label>
                    <div id="thong_tin_cua_hang" class="notify-shop-info">
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.thongbao.store') }}" method="POST" class="notify-form">
            @csrf

            <div class="notify-field">
                <label class="notify-label">Doanh nghiệp nhận thông báo</label>
                <input type="text"
                    id="ten_cua_hang_hien_thi"
                    class="notify-input"
                    value="{{ old('ten_cua_hang_hien_thi') }}"
                    placeholder="Chưa chọn cửa hàng"
                    readonly>
                <input type="hidden"
                    name="doanh_nghiep_id"
                    id="doanh_nghiep_id_hidden"
                    value="{{ old('doanh_nghiep_id') }}">
                <small class="notify-help">
                    Trường này sẽ được tự động điền sau khi bạn tìm theo mã giao dịch.
                </small>
            </div>

            <div class="notify-field">
                <label class="notify-label">Nội dung thông báo</label>
                <select name="noi_dung" class="notify-input" required>
                    <option value="">-- Chọn nội dung --</option>
                    <option value="Đã chuyển tiền đến bạn"
                        {{ old('noi_dung') == 'Đã chuyển tiền đến bạn' ? 'selected' : '' }}>
                        Đã nhận tiền và sẽ chuyển tiền đến bạn
                    </option>
                    <option value="Đã hủy"
                        {{ old('noi_dung') == 'Đã hủy' ? 'selected' : '' }}>
                        Đã hủy
                    </option>
                </select>
            </div>

            <div class="notify-field">
                <label class="notify-label">Link (tùy chọn, ví dụ link đến chi tiết đơn hàng)</label>
                <input type="text"
                    name="link"
                    id="link_input"
                    class="notify-input"
                    value="{{ old('link') }}"
                    placeholder="/doanhnghiep/donhang/123">
                <small class="notify-help">
                    Khi nhập mã giao dịch, hệ thống sẽ tự điền link chi tiết đơn:
                    <code>http://.../doanhnghiep/donhang/{id}</code>.
                </small>
            </div>

            <div class="notify-actions">
                <button type="submit" class="notify-btn notify-btn-primary">
                    Gửi thông báo
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnTimMaGD = document.getElementById('btnTimMaGD');
        const codeInput = document.getElementById('ma_giao_dich_input');
        const infoBox = document.getElementById('thong_tin_cua_hang');
        const tenCH = document.getElementById('ten_cua_hang_hien_thi');
        const hiddenId = document.getElementById('doanh_nghiep_id_hidden');
        const linkInput = document.getElementById('link_input');
        const baseUrl = "{{ url('/') }}";

        btnTimMaGD.addEventListener('click', function() {
            const code = codeInput.value.trim();

            if (!code) {
                infoBox.textContent = 'Vui lòng nhập mã giao dịch.';
                infoBox.classList.remove('notify-text-success');
                infoBox.classList.add('notify-text-error');
                tenCH.value = '';
                hiddenId.value = '';
                return;
            }

            infoBox.textContent = 'Đang tìm kiếm...';
            infoBox.classList.remove('notify-text-error', 'notify-text-success');
            tenCH.value = '';
            hiddenId.value = '';

            fetch("{{ route('admin.ajax.cuahang_theo_ma_gd') }}?ma_giao_dich=" + encodeURIComponent(code))
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        infoBox.textContent = data.message || 'Không tìm thấy.';
                        infoBox.classList.add('notify-text-error');
                        return;
                    }

                    const text = data.ten_cua_hang + ' (' + data.ten_chu + ')';
                    infoBox.textContent = text;
                    infoBox.classList.add('notify-text-success');

                    tenCH.value = text;
                    hiddenId.value = data.doanh_nghiep_id;


                    if (data.don_hang_id && linkInput) {
                        linkInput.value = baseUrl + '/doanhnghiep/donhang/' + data.don_hang_id;
                    }
                })
                .catch(() => {
                    infoBox.textContent = 'Có lỗi khi tìm kiếm, vui lòng thử lại.';
                    infoBox.classList.add('notify-text-error');
                    tenCH.value = '';
                    hiddenId.value = '';
                });
        });
    });
</script>
@endsection