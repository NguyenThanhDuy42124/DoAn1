@extends('layouts.app')
@section('title', 'Đặt lại mật khẩu')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card-modern">
        <aside class="auth-aside">
            <div>
                <div class="auth-aside-brand mb-5">
                    <span class="auth-aside-mark" aria-hidden="true"><i class="bi bi-phone"></i></span>
                    <span>DDK Mobile Market</span>
                </div>
                <h2 class="auth-aside-title">Thiết lập mật khẩu mới cho tài khoản</h2>
                <p class="auth-aside-copy">Sử dụng mật khẩu từ 8 ký tự trở lên để bảo vệ thông tin đơn hàng và ví tài khoản.</p>
            </div>

            <ul class="auth-aside-points">
                <li>
                    <i class="bi bi-key"></i>
                    <span>Nên kết hợp chữ hoa, chữ thường và chữ số</span>
                </li>
                <li>
                    <i class="bi bi-lock"></i>
                    <span>Không dùng lại mật khẩu đã sử dụng ở dịch vụ khác</span>
                </li>
            </ul>
        </aside>

        <section class="auth-form-section">
            <div class="auth-form-header">
                <h1 class="form-title">Đặt lại mật khẩu</h1>
                <p class="form-subtitle">Nhập mật khẩu mới cho tài khoản của bạn</p>
            </div>

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="custom-form-group">
                    <label for="reset-email" class="custom-label">Email</label>
                    <input type="email" id="reset-email" name="email" class="custom-input"
                        placeholder="name@example.com" value="{{ request('email') }}" readonly>
                    @error('email')
                        <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="custom-form-group">
                    <label for="reset-password" class="custom-label">Mật khẩu mới</label>
                    <input type="password" id="reset-password" name="password" class="custom-input"
                        placeholder="Tối thiểu 8 ký tự" autocomplete="new-password" minlength="8" required>
                    @error('password')
                        <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="custom-form-group">
                    <label for="reset-password-confirm" class="custom-label">Nhập lại mật khẩu mới</label>
                    <input type="password" id="reset-password-confirm" name="password_confirmation" class="custom-input"
                        placeholder="Xác nhận mật khẩu mới" autocomplete="new-password" minlength="8" required>
                </div>

                <button type="submit" class="btn-auth-primary">Lưu mật khẩu mới</button>
            </form>
        </section>
    </div>
</div>
@endsection
