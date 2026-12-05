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
    @vite(['resources/css/tokens.css', 'resources/css/base.css', 'resources/css/layouts.css', 'resources/css/auth.css', 'resources/js/app.js'])
    <title>@yield('title', 'DDK Mobile Market — Thiết bị di động & Công nghệ')</title>
    @stack('styles')
    @livewireStyles
</head>

<body class="storefront-body d-flex flex-column min-vh-100">
    <a class="skip-link" href="#main-content">Bỏ qua điều hướng</a>

    @include('layouts.navbar')

    <main id="main-content" class="storefront-main flex-fill">
        @if (isset($slot))
            {{ $slot }}
        @else
            @yield('content')
        @endif
    </main>

    <footer class="storefront-footer mt-auto">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-lg-3">
                    <h6>Hỗ trợ khách hàng</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li>
                            <span class="text-muted">Hotline:</span>
                            <a href="tel:18000001" class="font-mono">1800.0001</a>
                        </li>
                        <li>
                            <span class="text-muted">Email:</span>
                            <a href="mailto:truongduy112098@gmail.com">hotro@ddkm.com</a>
                        </li>
                        <li><a href="{{ route('pages.faq') }}">Câu hỏi thường gặp</a></li>
                        <li><a href="{{ route('pages.warranty') }}">Chính sách bảo hành</a></li>
                        <li><a href="{{ route('pages.return') }}">Chính sách đổi trả</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h6>Kênh người bán</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li><a href="/dashboard">Đăng ký bán hàng</a></li>
                        <li><a href="{{ route('pages.seller-support') }}">Hỗ trợ người bán</a></li>
                        <li><a href="{{ route('pages.marketplace-rules') }}">Quy chế hoạt động sàn</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h6>Thông tin và chính sách</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('pages.about') }}">Giới thiệu DDK Mobile Market</a></li>
                        <li><a href="{{ route('pages.careers') }}">Tuyển dụng</a></li>
                        <li><a href="{{ route('pages.privacy') }}">Chính sách bảo mật</a></li>
                        <li><a href="{{ route('pages.terms') }}">Điều khoản sử dụng</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h6>Kết nối với chúng tôi</h6>
                    <div class="d-flex gap-3 mb-4">
                        <a href="#" aria-label="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Youtube" target="_blank"><i class="fab fa-youtube"></i></a>
                        <a href="#" aria-label="Tiktok" target="_blank"><i class="fab fa-tiktok"></i></a>
                    </div>

                    <h6>Phương thức thanh toán</h6>
                    <div class="d-flex flex-wrap gap-2 fs-4 text-muted">
                        <i class="fab fa-cc-visa" title="Visa"></i>
                        <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                        <i class="fab fa-cc-jcb" title="JCB"></i>
                        <i class="fab fa-paypal" title="Paypal"></i>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pt-4 mt-4 border-top small text-muted">
                <span>&copy; {{ date('Y') }} DDK Mobile Market</span>
                <span>255 Đường Nguyễn Văn Cừ, Phường Cái Khế, TP. Cần Thơ</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" data-livewire-eval="false"></script>
    @livewireScripts
    @if (config('chatify.pusher.key') != null)
        <button type="button" id="chat-bubble" class="btn btn-primary" aria-label="Mở tin nhắn"
            onclick="window.location.href='{{ route('chatify') }}'">
            <i class="bi bi-chat-dots-fill"></i>
        </button>
    @endif
    <script data-livewire-eval="false">
        document.addEventListener('DOMContentLoaded', function() {
            const megaMenuEl = document.querySelector('.mega-menu');
            if (megaMenuEl) {
                megaMenuEl.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
        });
    </script>
    @stack('modals')
    @stack('scripts')
</body>

</html>
