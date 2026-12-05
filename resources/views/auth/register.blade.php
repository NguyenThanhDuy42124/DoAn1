@extends('layouts.app')
@section('title', 'Đăng ký')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card-modern auth-card-wide">
        <aside class="auth-aside">
            <div>
                <div class="auth-aside-brand mb-5">
                    <span class="auth-aside-mark" aria-hidden="true"><i class="bi bi-phone"></i></span>
                    <span>DDK Mobile Market</span>
                </div>
                <h2 class="auth-aside-title">Tạo tài khoản mua sắm và bán hàng trên cùng một nền tảng</h2>
                <p class="auth-aside-copy">Chỉ mất một phút để thiết lập hồ sơ cá nhân, quản lý đơn hàng và sử dụng voucher.</p>
            </div>

            <ul class="auth-aside-points">
                <li>
                    <i class="bi bi-bag-check"></i>
                    <span>Đặt hàng nhanh chóng, lưu lịch sử giao dịch tập trung</span>
                </li>
                <li>
                    <i class="bi bi-ticket-perforated"></i>
                    <span>Áp dụng mã giảm giá trực tiếp từ các gian hàng</span>
                </li>
                <li>
                    <i class="bi bi-shop"></i>
                    <span>Có thể nâng cấp thành gian hàng sau khi hoàn tất eKYC</span>
                </li>
            </ul>
        </aside>

        <section class="auth-form-section">
            <div class="auth-form-header">
                <h1 class="form-title">Đăng ký tài khoản</h1>
                <p class="form-subtitle">Điền thông tin cơ bản để tạo tài khoản mới</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/register" method="POST">
                @csrf

                <div class="form-row">
                    <div class="custom-form-group">
                        <label for="name" class="custom-label">Họ và tên</label>
                        <input type="text" class="custom-input" id="name" name="name" placeholder="Nguyễn Văn A" required>
                    </div>
                    <div class="custom-form-group">
                        <label for="phoneNumber" class="custom-label">Số điện thoại</label>
                        <input type="text" class="custom-input" id="phoneNumber" name="phoneNumber" placeholder="0912345678" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="custom-form-group">
                        <label for="dateOfBirth" class="custom-label">Ngày sinh</label>
                        <input type="date" class="custom-input" id="dateOfBirth" name="dateOfBirth" required>
                    </div>
                    <div class="custom-form-group">
                        <label for="gender" class="custom-label">Giới tính</label>
                        <select class="custom-input" id="gender" name="gender" required>
                            <option value="">Chọn giới tính</option>
                            <option value="male">Nam</option>
                            <option value="female">Nữ</option>
                            <option value="other">Khác</option>
                        </select>
                    </div>
                </div>

                <div class="custom-form-group">
                    <label for="email" class="custom-label">Email</label>
                    <input type="email" class="custom-input" id="email" name="email" placeholder="name@example.com" required>
                </div>

                <div class="custom-form-group">
                    <label for="password" class="custom-label">Mật khẩu</label>
                    <input type="password" class="custom-input" id="password" name="password" placeholder="Tối thiểu 8 ký tự" required>
                </div>

                <button type="submit" class="btn-auth-primary">Tạo tài khoản</button>
            </form>

            <div class="modern-divider">
                <span>Hoặc đăng ký với</span>
            </div>

            <div class="social-buttons">
                <a href="{{ route('google.auth.redirect') }}" class="btn-social-modern">
                    <i class="fab fa-google text-danger"></i>
                    <span>Google</span>
                </a>
            </div>

            <div class="auth-footer-link">
                Đã có tài khoản? <a href="/login">Đăng nhập</a>
            </div>
        </section>
    </div>
</div>
@endsection
