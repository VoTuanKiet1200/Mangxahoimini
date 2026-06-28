<link rel="stylesheet" href="{{ asset('public/css/nav.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">


@php
use App\Models\ThongBao;
use Illuminate\Support\Facades\Auth;

$thongBaos = Auth::check()
? ThongBao::where('user_id', Auth::id())->orderByDesc('id')->take(15)->get()
: collect();

$coThongBaoMoi = $thongBaos->where('da_doc', 0)->count() > 0;
@endphp

<nav class="navbar">
    <div class="nav-left">
        <a href="/MangXaHoiMiNi/trangchu" class="navbar-logo">
            <img src="{{ asset('public/uploads/icons/metamini.png') }}" alt="MetaMini" class="logo-img">
            <span class="logo-text">MetaMini</span>

        </a>

        <div class="search-container">
            <a href="javascript:void(0)"
                title="Tìm kiếm"
                class="icon-link"
                onclick="toggleSearch()">
                <i class="bi bi-search"></i>
            </a>


            <form action="{{ route('timkiem') }}" method="GET">
                <input type="text" id="searchInput" name="q" class="search-input" placeholder="Tìm kiếm người dùng...">
            </form>
        </div>

    </div>
    <div class="nav-center">
        <a href="{{ url('/trangchu') }}"
            title="Trang chủ"
            class="icon-link {{ request()->is('MangXaHoiMiNi/trangchu') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill"></i>
        </a>
        <a href="{{ route('nhom.index') }}"
            title="Nhóm"
            class="icon-link {{ request()->routeIs('nhom.index') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
        </a>

        <a href="{{ route('bai-viet.video') }}"
            title="Video"
            class="icon-link {{ request()->routeIs('bai-viet.video') ? 'active' : '' }}">
            <i class="bi bi-play-btn-fill"></i>
        </a>

        <a href="{{ route('sanpham.index') }}"
            title="Cart"
            class="icon-link {{ request()->routeIs('sanpham.index') ? 'active' : '' }}">
            <i class="bi bi-cart-fill"></i>
        </a>
    </div>

    @auth
    <div class="navbar-user">

        <div class="notification-container">
            <div class="notification-icon" onclick="toggleThongBao()">
                <i class="bi bi-bell-fill"></i>
                <span class="dot" id="notifyDot" style="{{ $coThongBaoMoi ? '' : 'display:none' }}"></span>
            </div>

            <div id="notification-box" class="notification-box">
                <h4>Thông báo</h4>

                @forelse($thongBaos as $tb)
                @if($tb->link)

                <a href="{{ $tb->link }}"
                    class="noti-item {{ $tb->da_doc ? '' : 'chua-doc' }}"
                    onclick="danhDauDaDoc({{ $tb->id }})">
                    <p class="linktb">{{ $tb->noi_dung }}</p>
                    <small>{{ $tb->created_at->diffForHumans() }}</small>
                </a>
                @else

                <div class="noti-item {{ $tb->da_doc ? '' : 'chua-doc' }}"
                    onclick="danhDauDaDoc({{ $tb->id }})">
                    <p>{{ $tb->noi_dung }}</p>
                    <small>{{ $tb->created_at->diffForHumans() }}</small>
                </div>
                @endif
                @empty
                <p class="empty">Không có thông báo nào.</p>
                @endforelse
            </div>
        </div>
        @php
        $gioHangMini = \App\Models\GioHang::where('user_id', Auth::id())
        ->with('sanPham')
        ->latest('updated_at')
        ->get();
        $tongSoLuongGioHang = $gioHangMini->sum('so_luong');
        @endphp

        <div class="cart-container">
            <div class="cart-icon" id="cartIcon" onclick="toggleCart()">
                <i class="bi bi-cart3"></i>
                <span class="dot" id="cartDotgh">{{ $tongSoLuongGioHang ?? 0 }}</span>
            </div>
            <div id="cart-box" class="cart-box">
                <h4>Giỏ hàng</h4>

                <div class="cart-select-all" onclick="event.stopPropagation()">
                    <input type="checkbox" id="cartSelectAll">
                    <label for="cartSelectAll">Chọn tất cả</label>
                </div>

                @forelse($gioHangMini as $item)
                <div class="cart-item" onclick="goToProduct('{{ route('sanpham.chitiet', ['id' => $item->sanPham->id, 'slug' => $item->sanPham->ten_san_pham_slug]) }}')">
                    <div class="cart-check" onclick="event.stopPropagation()">
                        @php
                        $km = $item->sanPham->khuyenMaiHienTai()->first();
                        $giaTinh = $km ? $item->sanPham->gia_sau_khuyen_mai : $item->sanPham->gia;
                        @endphp

                        <input
                            type="checkbox"
                            class="cart-select"
                            value="{{ $item->id }}"
                            data-unit="{{ $giaTinh }}"
                            data-qty="{{ $item->so_luong }}">

                    </div>
                    @php
                    $images = is_array($item->sanPham->hinh_anh)
                    ? $item->sanPham->hinh_anh
                    : json_decode($item->sanPham->hinh_anh, true);
                    $firstImage = $images[0] ?? 'default.png';
                    @endphp

                    <img src="{{ asset('public/storage/' . $firstImage) }}" alt="Ảnh sản phẩm">
                    <div class="cart-info">
                        <p>{{ $item->sanPham->ten_san_pham }}</p>
                        <div class="quantity-control" data-id="{{ $item->id }}" onclick="event.stopPropagation()">
                            <form action="{{ route('giohang.giam', $item->id) }}" method="POST" class="inline-form" onsubmit="return updateQuantity(event, this)">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="qty-btn">−</button>
                            </form>

                            <span class="qty">{{ $item->so_luong }}</span>

                            <form action="{{ route('giohang.tang', $item->id) }}" method="POST" class="inline-form" onsubmit="return updateQuantity(event, this)">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="qty-btn">+</button>
                            </form>
                        </div>

                        <small class="item-total">{{ number_format($item->sanPham->gia * $item->so_luong, 0, ',', '.') }}₫</small>
                    </div>


                    <form action="{{ route('giohang.xoa', $item->id) }}"
                        method="POST"
                        class="cart-delete-form"
                        onsubmit="event.stopPropagation(); return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng không?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-cart-delete" title="Xóa" onclick="event.stopPropagation();">
                            <i class="bi bi-x"></i>
                        </button>
                    </form>
                </div>
                @empty
                <p class="empty">Giỏ hàng trống.</p>
                @endforelse
                <div class="cart-footer" onclick="event.stopPropagation()">
                    <div class="selected-summary">
                        <span class="selected-dachon">Đã chọn: <b id="selectedCount">0</b></span> |
                        <span class="selected-tong">Tổng: <b id="selectedTotal">0₫</b></span>
                    </div>

                    <div class="checkout-alert" id="checkoutAlert" style="display:none;">
                        Vui lòng chọn sản phẩm muốn xem.
                    </div>

                    <form id="checkoutSelectedForm" method="POST" action="{{ route('giohang.checkoutSelected') }}">
                        @csrf
                        <div id="selectedInputs"></div>
                        <button type="submit" id="btnCheckoutSelected" class="btn-checkout-nv" disabled>
                            <i class="bi bi-cart-check"></i> Xem sản phẩm
                        </button>
                    </form>
                </div>


            </div>

        </div>


        <img src="{{ Auth::user()->anh_dai_dien 
              ? asset('storage/app/public/' . Auth::user()->anh_dai_dien) 
              : asset('public/uploads/default.png') }}"
            alt="Avatar"
            class="avatar1"
            onclick="toggleDropdown()">


        <div id="dropdownMenu" class="dropdown-menu">
            <ul>

                @if(Auth::user()->role === 'admin')
                <li class="dropdown-item">
                    <a href="{{ route('admin.dashboard') }}">Quản lý</a>
                </li>

                @endif
                @if(Auth::user()->role === 'doanh_nghiep')

                <li class="dropdown-item">
                    <a href="{{ route('doanhnghiep.quanly') }}">
                        <i class="bi bi-building-fill"></i> Quản lý cửa hàng
                    </a>
                </li>
                @endif
                <li class="dropdown-item">
                    <a href="{{ route('user.show', Auth::id()) }}">
                        <i class="bi bi-person-circle"></i> Trang cá nhân
                    </a>
                </li>



                @auth
                @if(auth()->user()->role !== 'doanh_nghiep')
                <li class="dropdown-item">
                    <a href="{{ route('doanhnghiep.create') }}">
                        <i class="bi bi-pencil-square"></i> Đăng ký Dnghiệp
                    </a>
                </li>
                @endif
                @endauth


                <li class="dropdown-item">
                    <a href="{{ route('password.change') }}">
                        <i class="bi bi-pencil-fill"></i> Đổi mật khẩu
                    </a>
                </li>
                <li class="dropdown-item">
                    <a href="{{ route('user.dashboard', Auth::id()) }}">
                        <i class="bi bi-gear-fill"></i> Cài đặt
                    </a>
                </li>


                <li class="dropdown-item">
                    <button type="button" id="toggle-dark"><i class="bi bi-moon-stars-fill"></i> Chế độ tối</button>
                </li>


                <li class="dropdown-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="color:red;" class="logout-btn"><i class="bi bi-door-closed-fill"></i> Đăng xuất</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
    @endauth
</nav>
<div id="overlay-cart" class="overlay-cart" onclick="closeCart()"></div>
<script>
    function toggleDropdown() {
        const menu = document.getElementById("dropdownMenu");
        menu.style.display = (menu.style.display === "block") ? "none" : "block";
    }

    // Ẩn dropdown nếu click ra ngoài
    document.addEventListener("click", function(event) {
        const menu = document.getElementById("dropdownMenu");
        const avatar = event.target.closest(".avatar1");

        if (!event.target.closest("#dropdownMenu") && !avatar) {
            menu.style.display = "none";
        }
    });
</script>
<script>
    function toggleSearch() {
        const searchInput = document.getElementById('searchInput');
        searchInput.classList.toggle('active');
        if (searchInput.classList.contains('active')) {
            searchInput.focus();
        } else {
            searchInput.blur();
        }
    }

    function toggleThongBao() {
        const box = document.getElementById('notification-box');
        const dot = document.getElementById('notifyDot'); // ✅ sửa id cho đúng
        const isOpen = box.style.display === 'block';

        // Ẩn/hiện khung
        box.style.display = isOpen ? 'none' : 'block';

        // Nếu vừa mở và có chấm đỏ → gửi AJAX đánh dấu đã đọc
        if (!isOpen && dot && dot.style.display !== 'none') {
            fetch("{{ route('thongbao.danhdau') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        dot.style.display = "none";
                    }
                });
        }
    }

    window.addEventListener('click', function(e) {
        const icon = document.querySelector('.notification-icon');
        const box = document.getElementById('notification-box');
        if (!icon.contains(e.target) && !box.contains(e.target)) {
            box.style.display = 'none';
        }
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const dot = document.getElementById("cartDotgh");
        if (dot) dot.style.display = "block";
    });


    const navLinks = document.querySelectorAll('.nav-center .icon-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            navLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });

        if (link.href === window.location.href) {
            navLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        }
    });

    function toggleCart() {
        const cartBox = document.getElementById("cart-box");
        const overlay = document.getElementById("overlay-cart");

        const isOpen = cartBox.style.display === "block";


        cartBox.style.display = isOpen ? "none" : "block";
        overlay.style.display = isOpen ? "none" : "block";
    }

    document.getElementById("overlay-cart").addEventListener("click", () => {
        document.getElementById("cart-box").style.display = "none";
        document.getElementById("overlay-cart").style.display = "none";
    });


    function hienDotGioHang(quantity = null) {
        const cartIcon = document.getElementById("cartIcon");
        if (!cartIcon) return;

        let dot = document.getElementById("cartDotgh");
        if (!dot) {
            dot = document.createElement("span");
            dot.id = "cartDotgh";
            dot.classList.add("dot");
            cartIcon.appendChild(dot);
            dot.textContent = "0";
        }


        let current = parseInt(dot.textContent || "0", 10);
        if (quantity === null) {
            current += 1;
        } else {
            current = quantity;
        }
        dot.textContent = current;
        dot.style.display = current > 0 ? "block" : "none";
    }



    async function updateQuantity(event, form) {
        event.preventDefault();
        event.stopPropagation();

        const url = form.action;
        const parent = form.closest(".quantity-control");
        const itemRow = form.closest(".cart-item");
        const qtySpan = parent.querySelector(".qty");
        const total = itemRow.querySelector(".item-total");

        try {
            const response = await fetch(url, {
                method: "PATCH",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
            });
            const data = await response.json();

            if (data.deleted) {
                itemRow.remove();
            } else if (data.success) {
                qtySpan.textContent = data.so_luong;
                total.textContent = data.tong;
            }

            // 🔹 Cập nhật dot tổng số lượng hiện có
            const allQty = Array.from(document.querySelectorAll(".qty"))
                .reduce((sum, el) => sum + parseInt(el.textContent || 0), 0);
            hienDotGioHang(allQty);
        } catch (error) {
            console.error("Lỗi cập nhật giỏ hàng:", error);
        }

        return false;
    }

    function goToProduct(url) {
        window.location.href = url;
    }
</script>
<script>
    function formatVND(n) {
        return (n || 0).toLocaleString('vi-VN') + '₫';
    }

    function calcSelected() {
        const checks = Array.from(document.querySelectorAll(".cart-select"));
        let count = 0,
            total = 0;

        checks.forEach(chk => {
            if (chk.checked) {
                count++;
                const unit = parseInt(chk.dataset.unit || "0", 10);
                const qty = parseInt(chk.dataset.qty || "0", 10);
                total += unit * qty;
            }
        });

        const countEl = document.getElementById("selectedCount");
        const totalEl = document.getElementById("selectedTotal");
        const btn = document.getElementById("btnCheckoutSelected");

        if (countEl) countEl.textContent = count;
        if (totalEl) totalEl.textContent = formatVND(total);
        if (btn) btn.disabled = false; // luôn cho bấm


        // sync select-all
        const selectAll = document.getElementById("cartSelectAll");
        if (selectAll) {
            const all = checks.length > 0 && checks.every(c => c.checked);
            const any = checks.some(c => c.checked);
            selectAll.indeterminate = (!all && any);
            selectAll.checked = all;
        }
    }

    document.addEventListener("change", (e) => {
        if (e.target.classList.contains("cart-select")) {
            calcSelected();
        }
        if (e.target.id === "cartSelectAll") {
            const checks = document.querySelectorAll(".cart-select");
            checks.forEach(c => c.checked = e.target.checked);
            calcSelected();
        }
    });

    // submit: tạo hidden inputs selected[]
    // submit: tạo hidden inputs selected[]
    document.addEventListener("submit", (e) => {
        if (e.target && e.target.id === "checkoutSelectedForm") {
            const container = document.getElementById("selectedInputs");
            const alertBox = document.getElementById("checkoutAlert");

            container.innerHTML = "";

            const selected = Array.from(document.querySelectorAll(".cart-select:checked"))
                .map(c => c.value);

            // ❌ chưa chọn -> hiện thông báo + chặn submit
            if (selected.length === 0) {
                e.preventDefault();

                if (alertBox) {
                    alertBox.style.display = "block";
                    clearTimeout(window.__checkoutAlertTimer);
                    window.__checkoutAlertTimer = setTimeout(() => {
                        alertBox.style.display = "none";
                    }, 2500);
                } else {
                    alert("Vui lòng chọn sản phẩm muốn xem.");
                }
                return false;
            }

            // ✅ có chọn -> tạo hidden inputs
            selected.forEach(id => {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = "selected[]";
                input.value = id;
                container.appendChild(input);
            });
        }
    });


    // ✅ cập nhật lại selected total khi mở giỏ hoặc sau load
    document.addEventListener("DOMContentLoaded", () => calcSelected());

    // ✅ Hook vào updateQuantity của bạn: sau khi update qty => update dataset + recalc
    const _oldUpdateQuantity = window.updateQuantity;
    window.updateQuantity = async function(event, form) {
        const result = await _oldUpdateQuantity(event, form);

        // cố gắng sync dataset qty theo UI hiện tại
        const itemRow = form.closest(".cart-item");
        if (itemRow) {
            const qtySpan = itemRow.querySelector(".qty");
            const chk = itemRow.querySelector(".cart-select");
            if (chk && qtySpan) chk.dataset.qty = qtySpan.textContent.trim();
        }
        calcSelected();

        return result;
    };
</script>