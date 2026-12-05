@extends('layouts.AdminDashBoard')

@section('title', 'Thêm người dùng — DDK Mobile Market')

@section('content')
    <div class="container-fluid px-0">
        <div class="dashboard-page-header">
            <div>
                <h1 class="dashboard-page-title">Thêm người dùng mới</h1>
                <p class="dashboard-page-subtitle">Tạo tài khoản mới trực tiếp trong hệ thống quản trị.</p>
            </div>
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.users.manager') }}">
                <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
            </a>
        </div>

        <div class="dashboard-card mx-auto" style="max-width: 680px;">
            <div class="dashboard-card-body">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4" role="alert">
                        <div class="fw-semibold mb-1">Không thể tạo tài khoản:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.store') }}" method="POST" class="row g-3">
                    @csrf

                    <div class="col-12">
                        <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}"
                            placeholder="Nhập họ và tên đầy đủ" required>
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label">Địa chỉ email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                            placeholder="ten@example.com" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Tối thiểu 8 ký tự" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="password_confirmation" class="form-label">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                            placeholder="Nhập lại mật khẩu" required>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top mt-4">
                        <a href="{{ route('admin.users.manager') }}" class="btn btn-outline-secondary">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2 me-1"></i> Tạo tài khoản
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
