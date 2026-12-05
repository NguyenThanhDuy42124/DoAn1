<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    @vite(['resources/css/tokens.css', 'resources/css/base.css', 'resources/css/dashboard_admin.css', 'resources/js/app.js'])
    @livewireStyles
    <title>@yield('title', 'Quản trị hệ thống — DDK Mobile Market')</title>
    @stack('styles')
</head>

<body class="dashboard-shell admin-dashboard">
    <a class="skip-link" href="#admin-main-content">Bỏ qua điều hướng</a>

    @php
        $catalogActive = request()->routeIs('admin.categories.manager', 'admin.attributes.manager', 'admin.brands.manager');
    @endphp

    <nav id="sidebar" aria-label="Điều hướng quản trị">
        <div class="sidebar-header">
            <span class="sidebar-brand-mark">DDK</span>
            <div class="sidebar-brand-text">
                <span class="sidebar-brand-title">DDK Console</span>
                <span class="sidebar-brand-role">Quản trị viên</span>
            </div>
        </div>

        <div class="sidebar-nav-scroll">
            <div class="sidebar-section-heading">Vận hành sàn</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span class="sidebar-label">Tổng quan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.homepage.images.manager') }}"
                        class="sidebar-link {{ request()->routeIs('admin.homepage.images.manager') ? 'is-active' : '' }}">
                        <i class="bi bi-images"></i>
                        <span class="sidebar-label">Quản lý Giao diện</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users.manager') }}"
                        class="sidebar-link {{ request()->routeIs('admin.users.*', 'admin.user.*') ? 'is-active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span class="sidebar-label">Quản lý Người dùng</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.products.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">
                        <i class="bi bi-box-seam"></i>
                        <span class="sidebar-label">Quản lý Sản phẩm</span>
                    </a>
                </li>
                <li>
                    <a href="#storeSetupSubmenu" data-bs-toggle="collapse"
                        aria-expanded="{{ $catalogActive ? 'true' : 'false' }}"
                        class="sidebar-link {{ $catalogActive ? 'is-active' : '' }}">
                        <i class="bi bi-sliders"></i>
                        <span class="sidebar-label">Danh mục & Thông số</span>
                        <i class="bi bi-chevron-down sidebar-caret"></i>
                    </a>
                    <ul class="collapse sidebar-submenu {{ $catalogActive ? 'show' : '' }}" id="storeSetupSubmenu">
                        <li>
                            <a href="{{ route('admin.categories.manager') }}"
                                class="sidebar-sublink {{ request()->routeIs('admin.categories.manager') ? 'is-active' : '' }}">
                                Danh mục
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.attributes.manager') }}"
                                class="sidebar-sublink {{ request()->routeIs('admin.attributes.manager') ? 'is-active' : '' }}">
                                Thuộc tính
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.brands.manager') }}"
                                class="sidebar-sublink {{ request()->routeIs('admin.brands.manager') ? 'is-active' : '' }}">
                                Thương hiệu
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

            <div class="sidebar-section-heading mt-3">Tài chính & Hệ thống</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.wallet') }}"
                        class="sidebar-link {{ request()->routeIs('admin.wallet') ? 'is-active' : '' }}">
                        <i class="bi bi-wallet2"></i>
                        <span class="sidebar-label">Quản lý Ví & Dòng tiền</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.notifications.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'is-active' : '' }}">
                        <i class="bi bi-bell"></i>
                        <span class="sidebar-label">Quản lý Thông báo</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <a href="/" class="sidebar-storefront-btn">
                <i class="bi bi-shop"></i>
                <span class="sidebar-label">Về trang chủ</span>
            </a>
        </div>
    </nav>

    <div id="content">
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" id="sidebarCollapse" class="console-toggle-btn" aria-label="Thu gọn hoặc mở điều hướng">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>
                <span class="d-none d-sm-inline text-muted small">Bảng điều khiển quản trị</span>
            </div>

            <div class="d-flex align-items-center gap-2">
                @php
                    $unreadCount = auth()->check()
                        ? \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count()
                        : 0;
                    $notifications = auth()->check()
                        ? \App\Models\Notification::where('user_id', auth()->id())->orderBy('created_at', 'desc')->take(5)->get()
                        : collect();
                @endphp

                <div class="dropdown">
                    <button class="btn console-topbar-pill position-relative" type="button"
                        id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                        aria-label="Thông báo">
                        <i class="bi bi-bell"></i>
                        @if ($unreadCount > 0)
                            <span class="badge rounded-pill text-bg-danger font-mono">{{ $unreadCount }}</span>
                        @endif
                    </button>

                    <div class="dropdown-menu dropdown-menu-end console-noti-menu" aria-labelledby="notificationDropdown">
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light">
                            <span class="fw-semibold small">Thông báo</span>
                            @if ($unreadCount > 0)
                                <form action="{{ route('notifications.markAllAsRead') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none">Đánh dấu đã đọc</button>
                                </form>
                            @endif
                        </div>

                        <div class="dropdown-notifications">
                            @forelse($notifications as $notification)
                                <div class="dropdown-item py-2 px-3 border-bottom {{ $notification->is_read ? '' : 'bg-light' }}">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div class="flex-grow-1" style="min-width: 0;">
                                            <a href="{{ route('notifications.markAsRead', $notification->id) }}"
                                                class="text-decoration-none text-dark d-block small {{ $notification->is_read ? '' : 'fw-semibold' }}">
                                                {{ Str::limit($notification->message, 60) }}
                                            </a>
                                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        </div>
                                        @if (!$notification->is_read)
                                            <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-1" title="Đánh dấu đã đọc">
                                                    <i class="bi bi-check2"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="px-3 py-4 text-center text-muted small">Không có thông báo mới.</div>
                            @endforelse
                        </div>

                        <a class="dropdown-item text-center py-2 small fw-medium text-primary" href="{{ route('notifications.index') }}">
                            Xem tất cả thông báo
                        </a>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="btn console-topbar-pill dropdown-toggle" type="button"
                        id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="console-avatar-fallback">{{ mb_substr(Auth::user()->name ?? 'A', 0, 1) }}</span>
                        <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="/dashboard">
                                <i class="bi bi-person-circle"></i> Hồ sơ tài khoản
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form id="logout-form" action="/logout" method="POST" class="d-none">@csrf</form>
                            <a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="#"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right"></i> Đăng xuất
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main id="admin-main-content" class="dashboard-main">
            @if (isset($header))
                <div class="dashboard-page-header">
                    <div>{{ $header }}</div>
                    @if (isset($actions))
                        <div>{{ $actions }}</div>
                    @endif
                </div>
            @endif

            @if (isset($slot))
                {{ $slot }}
            @else
                @yield('content')
            @endif
        </main>
    </div>

    <div class="overlay" aria-hidden="true"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" data-livewire-eval="false"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js" data-livewire-eval="false"></script>
    <script>
        (function () {
            const toggleBtn = document.getElementById('sidebarCollapse');
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const overlay = document.querySelector('.overlay');
            if (!toggleBtn || !sidebar || !content) return;

            toggleBtn.addEventListener('click', function () {
                if (window.innerWidth <= 991.98) {
                    sidebar.classList.toggle('active');
                    if (overlay) overlay.classList.toggle('active');
                } else {
                    sidebar.classList.toggle('collapsed');
                    content.classList.toggle('expanded');
                }
            });

            if (overlay) {
                overlay.addEventListener('click', function () {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                });
            }
        })();
    </script>

    @livewireScripts
    @stack('scripts')
</body>

</html>
