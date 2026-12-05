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
    @vite(['resources/css/tokens.css', 'resources/css/base.css', 'resources/css/dashboard_seller.css', 'resources/js/app.js'])
    @livewireStyles
    <title>@yield('title', 'Kênh người bán — DDK Mobile Market')</title>
    @stack('styles')
</head>

<body class="dashboard-shell seller-dashboard">
    <a class="skip-link" href="#seller-main-content">Bỏ qua điều hướng</a>

    <nav id="sidebar" aria-label="Điều hướng người bán">
        <div class="sidebar-header">
            <span class="sidebar-brand-mark">DDK</span>
            <div class="sidebar-brand-text">
                <span class="sidebar-brand-title">DDK Seller</span>
                <span class="sidebar-brand-role">Kênh người bán</span>
            </div>
        </div>

        <div class="sidebar-nav-scroll">
            <div class="sidebar-section-heading">Quản lý cửa hàng</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('seller.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('seller.dashboard') ? 'is-active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span class="sidebar-label">Tổng quan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('seller.products.index') }}"
                        class="sidebar-link {{ request()->routeIs('seller.products.*') ? 'is-active' : '' }}">
                        <i class="bi bi-box-seam"></i>
                        <span class="sidebar-label">Quản lý sản phẩm</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('seller.stock.history') }}"
                        class="sidebar-link {{ request()->routeIs('seller.stock.*') ? 'is-active' : '' }}">
                        <i class="bi bi-arrow-left-right"></i>
                        <span class="sidebar-label">Xuất / Nhập kho</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('seller.orders.index') }}"
                        class="sidebar-link {{ request()->routeIs('seller.orders.*') ? 'is-active' : '' }}">
                        <i class="bi bi-receipt"></i>
                        <span class="sidebar-label">Quản lý đơn hàng</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('seller.vouchers.index') }}"
                        class="sidebar-link {{ request()->routeIs('seller.vouchers.*') ? 'is-active' : '' }}">
                        <i class="bi bi-ticket-perforated"></i>
                        <span class="sidebar-label">Khuyến mãi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('seller.reports.index') }}"
                        class="sidebar-link {{ request()->routeIs('seller.reports.*') ? 'is-active' : '' }}">
                        <i class="bi bi-bar-chart-line"></i>
                        <span class="sidebar-label">Thống kê & Báo cáo</span>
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
                <span class="d-none d-sm-inline text-muted small">Không gian quản lý bán hàng</span>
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
                                            <a href="{{ route('notifications.index') }}"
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
                        <span class="console-avatar-fallback">{{ mb_substr(Auth::user()->name ?? 'S', 0, 1) }}</span>
                        <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'Người bán' }}</span>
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

        <main id="seller-main-content" class="dashboard-main">
            @if (isset($header))
                <div class="dashboard-page-header">
                    <div>{{ $header }}</div>
                    @if (isset($actions))
                        <div class="d-flex flex-wrap gap-2">{{ $actions }}</div>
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
