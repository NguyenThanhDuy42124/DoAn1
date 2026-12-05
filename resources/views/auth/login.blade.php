@extends('layouts.app')
@section('title', 'Đăng nhập')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card-modern">
        <aside class="auth-aside">
            <div>
                <div class="auth-aside-brand mb-5">
                    <span class="auth-aside-mark" aria-hidden="true"><i class="bi bi-phone"></i></span>
                    <span>DDK Mobile Market</span>
                </div>
                <h2 class="auth-aside-title">Mua bán thiết bị di động từ các cửa hàng đã xác minh</h2>
                <p class="auth-aside-copy">Theo dõi đơn hàng, lưu giỏ hàng giữa các phiên và trao đổi trực tiếp với người bán.</p>
            </div>

            <ul class="auth-aside-points">
                <li>
                    <i class="bi bi-shield-check"></i>
                    <span>Sản phẩm qua kiểm duyệt rõ ràng trước khi lên sàn</span>
                </li>
                <li>
                    <i class="bi bi-credit-card"></i>
                    <span>Thanh toán minh bạch, hỗ trợ hoàn tiền theo chính sách sàn</span>
                </li>
                <li>
                    <i class="bi bi-box-seam"></i>
                    <span>Cập nhật trạng thái vận chuyển theo từng bước xử lý</span>
                </li>
            </ul>
        </aside>

        <section class="auth-form-section">
            <div class="auth-form-header">
                <h1 class="form-title">Đăng nhập</h1>
                <p class="form-subtitle">Nhập email và mật khẩu tài khoản của bạn</p>
            </div>

            @if ($errors->has('login'))
                <div class="alert alert-danger py-2 small" role="alert">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first('login') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger py-2 small" role="alert">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf

                <div class="custom-form-group">
                    <label for="email" class="custom-label">Email</label>
                    <input type="email" class="custom-input" id="email" name="email"
                        placeholder="name@example.com" required autofocus>
                </div>

                <div class="custom-form-group">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label for="password" class="custom-label mb-0">Mật khẩu</label>
                        <a href="{{ route('forgetPassword.form') }}" class="forgot-password-link">Quên mật khẩu?</a>
                    </div>
                    <input type="password" class="custom-input" id="password" name="password"
                        placeholder="Nhập mật khẩu" required>
                </div>

                <button type="submit" class="btn-auth-primary">Đăng nhập</button>
            </form>

            <div class="modern-divider">
                <span>Hoặc tiếp tục với</span>
            </div>

            <div class="social-buttons">
                <a href="{{ route('google.auth.redirect') }}" class="btn-social-modern">
                    <i class="fab fa-google text-danger"></i>
                    <span>Google</span>
                </a>
            </div>

            <div class="auth-footer-link">
                Chưa có tài khoản? <a href="/register">Đăng ký ngay</a>
            </div>
        </section>
    </div>
</div>
@endsection
