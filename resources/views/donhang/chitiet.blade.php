@extends('user.dashboard')

<<link rel="stylesheet" href="{{ asset('public/css/donhangchitiet.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @section('main')
    @php
    $query = $q ?? request()->query();

    $st = strtolower($o->trang_thai ?? 'cho_xac_nhan');

    // map DB -> key
    $mapKey = match($st) {
    'cho_xac_nhan' => 'pending',
    'dang_giao' => 'shipping',
    'hoan_thanh' => 'delivered',
    'huy' => 'canceled',
    default => 'pending',
    };

    $statusMap = [
    'pending' => ['text' => 'Chờ xử lý', 'cls' => 'is-pending'],
    'confirmed' => ['text' => 'Đã xác nhận', 'cls' => 'is-confirmed'], // nếu sau này bạn thêm
    'shipping' => ['text' => 'Đang giao', 'cls' => 'is-shipping'],
    'delivered' => ['text' => 'Đã giao', 'cls' => 'is-delivered'],
    'canceled' => ['text' => 'Đã hủy', 'cls' => 'is-canceled'],
    ];

    $sInfo = $statusMap[$mapKey] ?? $statusMap['pending'];
    $sText = $sInfo['text'];
    $sCls = $sInfo['cls'];

    $steps = [
    ['key' => 'pending', 'label' => 'Chờ xử lý', 'icon' => 'bi-hourglass-split'],
    ['key' => 'confirmed', 'label' => 'Xác nhận', 'icon' => 'bi-check2-circle'],
    ['key' => 'shipping', 'label' => 'Đang giao', 'icon' => 'bi-truck'],
    ['key' => 'delivered', 'label' => 'Hoàn tất', 'icon' => 'bi-bag-check'],
    ];

    // active index giống EJS
    $active = 0;
    if ($mapKey === 'canceled') $active = 0;
    elseif ($mapKey === 'delivered') $active = 3;
    elseif ($mapKey === 'shipping') $active = 2;
    elseif ($mapKey === 'confirmed') $active = 1;
    else $active = 0;

    $orderCode = $o->id ? ('DH' . str_pad($o->id, 8, '0', STR_PAD_LEFT)) : 'DONHANG';
    $payMethod = strtoupper(optional($o->thanhToan)->phuong_thuc ?? 'COD');
    @endphp

    <div class="od2">
        {{-- Header --}}
        <div class="od2-head">
            <div class="od2-head-left">
                <div class="od2-title">Chi tiết đơn hàng</div>
                <div class="od2-sub">Theo dõi trạng thái, địa chỉ và tổng thanh toán.</div>
            </div>

            <div class="od2-head-right">
                <a class="od2-back" href="{{ route('donhang.daMua') ?? url('/donhang') }}">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>

        {{-- Alerts --}}
        @if (($query['ok'] ?? null) === 'canceled')
        <div class="od2-alert od2-alert--ok"><i class="bi bi-check2-circle"></i> Đã hủy đơn hàng.</div>
        @endif

        @if (($query['err'] ?? null) === 'cannot_cancel')
        <div class="od2-alert od2-alert--err">
            <i class="bi bi-exclamation-triangle"></i>
            Không thể hủy vì đơn không còn ở trạng thái chờ xử lý.
        </div>
        @endif

        {{-- Top summary row --}}
        <div class="od2-top">
            <div class="od2-card od2-card--order">
                <div class="od2-card-head">
                    <div class="od2-card-title">Thông tin đơn</div>
                    <span class="od2-status {{ $sCls }}">{{ $sText }}</span>
                </div>

                <div class="od2-kv">
                    <div class="od2-kv-row">
                        <span>Mã đơn</span>
                        <b class="od2-code">{{ $orderCode }}</b>
                    </div>
                    <div class="od2-kv-row">
                        <span>Ngày tạo</span>
                        <b>{{ optional($o->created_at)->format('d/m/Y H:i') }}</b>
                    </div>
                    <div class="od2-kv-row">
                        <span>Thanh toán</span>
                        <b>{{ $payMethod }}</b>
                    </div>
                </div>

                {{-- Progress --}}
                <div class="od2-progress {{ $mapKey === 'canceled' ? 'is-canceled' : '' }}">
                    @if ($mapKey === 'canceled')
                    <div class="od2-canceled">
                        <i class="bi bi-x-circle"></i>
                        <div>
                            <div class="od2-canceled-title">Đơn hàng đã bị hủy</div>
                            <div class="od2-canceled-sub">
                                Nếu cần hỗ trợ, liên hệ trang <code>/lienhe</code>.
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="od2-steps" style="--active:{{ $active }};">
                        @foreach ($steps as $i => $s)
                        <div class="od2-step {{ $i <= $active ? 'is-done' : '' }}">
                            <div class="od2-step-dot">
                                <i class="bi {{ $s['icon'] }}"></i>
                            </div>
                            <div class="od2-step-label">{{ $s['label'] }}</div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Actions --}}
                @if ($st === 'cho_xac_nhan')
                <form method="POST" action="{{ route('donhang.huy', $o->id) }}" class="od2-actions">
                    @csrf
                    <button class="od2-btn od2-btn--danger" type="submit">
                        <i class="bi bi-x-circle"></i> Hủy đơn
                    </button>
                    <a class="od2-btn od2-btn--ghost" href="{{ url('/lienhe') }}">
                        <i class="bi bi-headset"></i> Cần hỗ trợ
                    </a>
                </form>
                @else
                <div class="od2-actions">
                    <a class="od2-btn od2-btn--ghost" href="{{ url('/lienhe') }}">
                        <i class="bi bi-headset"></i> Liên hệ hỗ trợ
                    </a>
                </div>
                @endif
            </div>

            <div class="od2-side">
                {{-- Address --}}
                <div class="od2-card">
                    <div class="od2-card-head">
                        <div class="od2-card-title">Địa chỉ giao hàng</div>
                        <i class="bi bi-geo-alt"></i>
                    </div>

                    <div class="od2-addr">
                        <div class="od2-addr-name">
                            <b>{{ $o->ten_nguoi_nhan ?? '' }}</b>
                            <span class="od2-addr-phone">{{ $o->so_dien_thoai ?? '' }}</span>
                        </div>
                        <div class="od2-addr-line">{{ $o->dia_chi_giao ?? '' }}</div>
                        <div class="od2-addr-line">{{ $o->email_nguoi_nhan ?? '' }}</div>
                    </div>
                </div>

                {{-- Payment summary --}}
                <div class="od2-card od2-card--sum">
                    <div class="od2-card-head">
                        <div class="od2-card-title">Tổng thanh toán</div>
                        <i class="bi bi-receipt"></i>
                    </div>

                    <div class="od2-sum">
                        <div class="od2-sum-row">
                            <span>Tạm tính</span>
                            <b>{{ number_format($tamTinh ?? 0, 0, ',', '.') }}₫</b>
                        </div>
                        <div class="od2-sum-row">
                            <span>VAT</span>
                            <b>{{ number_format($vat ?? 0, 0, ',', '.') }}₫</b>
                        </div>
                        <div class="od2-sum-row">
                            <span>Vận chuyển</span>
                            <b>{{ number_format($phiVanChuyen ?? 0, 0, ',', '.') }}₫</b>
                        </div>

                        <div class="od2-divider"></div>

                        <div class="od2-sum-row od2-sum-total">
                            <span>Tổng</span>
                            <b class="is-red">{{ number_format($tong ?? 0, 0, ',', '.') }}₫</b>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Items --}}
        <div class="od2-card od2-card--items">
            <div class="od2-card-head">
                <div class="od2-card-title">Sản phẩm</div>
                <div class="od2-muted">{{ count($items ?? []) }} sản phẩm</div>
            </div>

            <div class="od2-items">
                @foreach (($items ?? []) as $it)
                <div class="od2-item">
                    <div class="od2-item-img">
                        <img src="{{ $it['img'] ? asset('public/storage/' . $it['img']) : asset('images/robo.png') }}" alt="">


                    </div>

                    <div class="od2-item-info">
                        <div class="od2-item-name">{{ $it['name'] }}</div>
                        <div class="od2-item-meta">
                            SL: <b>{{ $it['qty'] }}</b>
                            <span class="od2-dot">•</span>
                            Đơn giá: <b>{{ number_format($it['unit'] ?? 0, 0, ',', '.') }}₫</b>
                        </div>
                    </div>

                    <div class="od2-item-total">
                        <b class="is-red">{{ number_format($it['total'] ?? 0, 0, ',', '.') }}₫</b>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endsection