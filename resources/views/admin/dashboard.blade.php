<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-Dashboard</title>
    <link rel="stylesheet" href="{{ asset('public/css/admin.css') }}">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="{{ asset('public/uploads/icons/metamini.png?v=3') }}">

</head>

<body>

    <div class="admin-shell">
        <nav class="admin-navbar">
            <div class="admin-navbar-left">
                <button class="sidebar-toggle" id="sidebarToggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
                <a class="admin-logo" href="{{route('admin.dashboard')}}">
                    <img src="{{ asset('public/uploads/icons/metamini.png') }}" alt="MetaMini" class="logo-img">
                    <span class="logo-text">MetaMini</span>
                </a>
            </div>



            <div class="admin-navbar-right">
                <div class="admin-quick-info">
                    <span class="env-badge">Trang admin</span>
                </div>

                <div class="admin-user-dropdown">
                    <button class="admin-user-btn" type="button">
                        <div class="admin-user-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div class="admin-user-meta">
                            <span class="admin-user-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                            <span class="admin-user-role">Quản trị viên</span>
                        </div>
                        <i class="bi bi-chevron-down chevron-icon"></i>
                    </button>

                    <div class="admin-user-menu">
                        <a href="{{ route('admin.profile') }}" class="user-menu-item">
                            <i class="bi bi-person-circle"></i> Hồ sơ cá nhân
                        </a>
                        <!-- <a href="#" class="user-menu-item">
                            <i class="bi bi-gear"></i> Cài đặt hệ thống
                        </a> -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="user-menu-item user-menu-logout">
                                <i class="bi bi-door-closed-fill"></i> Đăng xuất
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <div class="admin-layout">

            <aside class="admin-sidebar" id="adminSidebar">
                <div class="sidebar-header">
                    <h3>Bảng điều khiển</h3>
                    <p class="sidebar-subtitle">Quản lý toàn bộ hệ thống mạng xã hội mini</p>
                </div>

                <div class="sidebar-section">
                    <p class="sidebar-section-title">Quản lý chung</p>
                    <div class="admin-menu">
                        <a href="{{ route('admin.nguoidung') }}"
                            class="admin-link {{ request()->routeIs('admin.nguoidung', 'admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i>
                            <span>Người dùng</span>
                        </a>

                        <a href="{{ route('admin.baiviet') }}"
                            class="admin-link {{ request()->routeIs('admin.baiviet') ? 'active' : '' }}">
                            <i class="bi bi-journal-text"></i>
                            <span>Bài viết & tương tác</span>
                        </a>
                    </div>
                </div>

                <div class="sidebar-section">
                    <p class="sidebar-section-title">Thương mại điện tử</p>
                    <div class="admin-menu">
                        <a href="{{ route('admin.doanhnghiep.list') }}"
                            class="admin-link {{ request()->routeIs('admin.doanhnghiep.list') ? 'active' : '' }}">
                            <i class="bi bi-building"></i>
                            <span>Doanh nghiệp đã duyệt</span>
                        </a>
                        <a href="{{ route('admin.doanhnghiep.index') }}"
                            class="admin-link {{ request()->routeIs('admin.doanhnghiep.index') ? 'active' : '' }}">
                            <i class="bi bi-building-check"></i>
                            <span>Yêu cầu đăng ký DN</span>
                        </a>
                        <a href="{{ route('admin.loaisp.danhsach') }}"
                            class="admin-link {{ request()->routeIs('admin.loaisp.danhsach') ? 'active' : '' }}">
                            <i class="bi bi-box-seam"></i>
                            <span>Loại sản phẩm</span>
                        </a>
                    </div>
                </div>

                <div class="sidebar-section">
                    <p class="sidebar-section-title">Khác</p>
                    <div class="admin-menu">
                        <a href="{{ route('admin.profile') }}" class="admin-link  {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i>
                            <span>Hồ sơ cá nhân</span>
                        </a>

                        <a href="{{ route('admin.thongbao.create') }}" class="admin-link  {{ request()->routeIs('admin.thongbao.create') ? 'active' : '' }}">
                            <i class="bi bi-newspaper"></i>
                            <span>Thông báo đơn hàng</span>
                        </a>
                    </div>
                </div>

                <div class="sidebar-footer">
                    <p class="sidebar-version">Phiên bản 1.0 • MXH tích hợp TMĐT</p>
                </div>
            </aside>

            <main class="admin-main" data-aos="fade-up">
                <header class="admin-main-header">
                    <div class="header-left">
                        <h1 class="page-title">
                            @yield('page_title', 'Bảng điều khiển')
                        </h1>
                        <p class="page-subtitle">
                            Giám sát người dùng, bài viết và hoạt động thương mại điện tử trên cùng một giao diện.
                        </p>
                    </div>
                    <div class="header-right">
                        <div class="header-pill">
                            <i class="bi bi-activity"></i>
                            <span>Hệ thống hoạt động ổn định</span>
                        </div>
                    </div>
                </header>

                <section class="admin-stats-row">
                    <div class="stat-card">
                        <div class="stat-main">
                            <p class="stat-label">Người dùng</p>
                            <h2 class="stat-value counter"
                                data-target="@yield('stat_users', 0)">
                                @yield('stat_users', 0)
                            </h2>
                        </div>
                        <div class="stat-icon stat-icon-blue">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <p class="stat-footer">@yield('stat_users_note', 'Tổng tài khoản đã đăng ký')</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-main">
                            <p class="stat-label">Doanh nghiệp</p>
                            <h2 class="stat-value counter"
                                data-target="@yield('stat_companies', 0)">
                                @yield('stat_companies', 0)
                            </h2>
                        </div>
                        <div class="stat-icon stat-icon-green">
                            <i class="bi bi-building"></i>
                        </div>
                        <p class="stat-footer">@yield('stat_companies_note', 'Gian hàng đang hoạt động')</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-main">
                            <p class="stat-label">Bài viết </p>
                            <h2 class="stat-value counter"
                                data-target="@yield('stat_posts', 0)">
                                @yield('stat_posts', 0)
                            </h2>
                        </div>
                        <div class="stat-icon stat-icon-yellow">
                            <i class="bi bi-file-text"></i>
                        </div>
                        <p class="stat-footer">@yield('stat_posts_note', 'Bao gồm bài kèm sản phẩm')</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-main">
                            <p class="stat-label">Cảnh báo</p>
                            <h2 class="stat-value counter"
                                data-target="@yield('stat_alerts', 0)">
                                @yield('stat_alerts', 0)
                            </h2>
                        </div>
                        <div class="stat-icon stat-icon-red">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <p class="stat-footer">@yield('stat_alerts_note', 'Báo cáo vi phạm/chờ duyệt')</p>
                    </div>


                </section>

                <section class="admin-main-content">

                    @yield('quanly')

                </section>
            </main>
        </div>
    </div>
    <script src="{{ asset('public/js/hieuungso.js') }}"></script>
</body>

</html>
<script>
    AOS.init({
        duration: 800,
        once: true
    });


    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminSidebar = document.getElementById('adminSidebar');

    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', () => {
            adminSidebar.classList.toggle('sidebar-open');
        });
    }


    const userBtn = document.querySelector('.admin-user-btn');
    const userMenu = document.querySelector('.admin-user-menu');

    if (userBtn && userMenu) {
        userBtn.addEventListener('click', () => {
            userMenu.classList.toggle('open');
        });

        document.addEventListener('click', (e) => {
            if (!userBtn.contains(e.target) && !userMenu.contains(e.target)) {
                userMenu.classList.remove('open');
            }
        });
    }
</script>