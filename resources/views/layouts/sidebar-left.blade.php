<aside class="sidebar-left" id="sidebarLeft">
    <ul>

        <p class="titel-left"></p>
        <a href="{{ route('ketban.ban_be') }}">
            <li> <i class="bi bi-people"></i> Bạn bè</li>
        </a>
        <a href="{{ route('donhang.daMua') }}" class="btn btn-primary">
            <li><i class="bi bi-cart-check-fill"></i> Đơn hàng của bạn</li>
        </a>
        <a href="{{ route('sanpham.index') }}">
            <li><i class="bi bi-shop"></i> Cửa hàng</li>
        </a>
        <a href="{{ route('nhom.index') }}">
            <li><i class="bi bi-people-fill"></i> Nhóm của tôi</li>
        </a>
        <a href="{{ route('bai-viet.video') }}">
            <li> <i class="bi bi-play-btn-fill"></i> Xem Video</li>
        </a>

    </ul>
</aside>