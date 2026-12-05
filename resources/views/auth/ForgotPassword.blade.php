@extends('layouts.app')
@section('title', 'Quên mật khẩu')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card-modern">
        <aside class="auth-aside">
            <div>
                <div class="auth-aside-brand mb-5">
                    <span class="auth-aside-mark" aria-hidden="true"><i class="bi bi-phone"></i></span>
                    <span>DDK Mobile Market</span>
                </div>
                <h2 class="auth-aside-title">Khôi phục quyền truy cập tài khoản</h2>
                <p class="auth-aside-copy">Nhập email đã đăng ký để nhận liên kết đặt lại mật khẩu an toàn.</p>
            </div>

            <ul class="auth-aside-points">
                <li>
                    <i class="bi bi-envelope-check"></i>
                    <span>Liên kết xác nhận được gửi trực tiếp về email tài khoản</span>
                </li>
                <li>
                    <i class="bi bi-clock"></i>
                    <span>Đường dẫn có thời hạn sử dụng để đảm bảo an toàn</span>
                </li>
            </ul>
        </aside>

        <section class="auth-form-section">
            <div class="auth-form-header">
                <h1 class="form-title">Quên mật khẩu</h1>
                <p class="form-subtitle">Chúng tôi sẽ gửi liên kết đặt lại mật khẩu qua email</p>
            </div>

            @if (session('message'))
                <div class="alert alert-success small" role="alert">
                    {{ session('message') }}
                </div>
            @endif

            <form action="{{ route('forgetPassword.link') }}" method="POST">
                @csrf
                <div class="custom-form-group">
                    <label for="email" class="custom-label">Địa chỉ email</label>
                    <input type="email" class="custom-input" id="email" name="email"
                        placeholder="name@example.com" required autofocus>
                    @error('email')
                        <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-auth-primary">Gửi liên kết khôi phục</button>
            </form>

            <div class="auth-footer-link">
                <a href="/login"><i class="bi bi-arrow-left me-1"></i> Quay lại đăng nhập</a>
            </div>
        </section>
    </div>
</div>
@endsection
