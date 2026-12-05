@extends('layouts.AdminDashBoard')

@section('title', 'Tạo thông báo mới — DDK Mobile Market')

@section('content')
    <div class="container-fluid px-0">
        <div class="dashboard-page-header">
            <div>
                <h1 class="dashboard-page-title">Gửi thông báo mới</h1>
                <p class="dashboard-page-subtitle">Gửi thông báo hệ thống hoặc cảnh báo tới tài khoản người dùng.</p>
            </div>
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.notifications.index') }}">
                <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
            </a>
        </div>

        <div class="dashboard-card mx-auto" style="max-width: 680px;">
            <div class="dashboard-card-body">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4" role="alert">
                        <div class="fw-semibold mb-1">Không thể gửi thông báo:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.notifications.store') }}" method="POST" class="row g-3">
                    @csrf

                    <div class="col-12 col-md-6">
                        <label for="user_id" class="form-label">ID người dùng nhận <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="user_id" name="user_id"
                            value="{{ old('user_id') }}" placeholder="VD: 12" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="type" class="form-label">Loại thông báo <span class="text-danger">*</span></label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">-- Chọn loại thông báo --</option>
                            <option value="system" {{ old('type') == 'system' ? 'selected' : '' }}>Hệ thống</option>
                            <option value="user" {{ old('type') == 'user' ? 'selected' : '' }}>Người dùng</option>
                            <option value="alert" {{ old('type') == 'alert' ? 'selected' : '' }}>Cảnh báo</option>
                            <option value="info" {{ old('type') == 'info' ? 'selected' : '' }}>Thông tin</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="message" class="form-label">Nội dung thông báo <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="message" name="message" rows="4"
                            placeholder="Nhập nội dung thông báo..." required>{{ old('message') }}</textarea>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="read" name="read" value="1">
                            <label class="form-check-label" for="read">Đánh dấu đã đọc ngay khi tạo</label>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top mt-3">
                        <a href="{{ route('admin.notifications.index') }}" class="btn btn-outline-secondary">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i> Gửi thông báo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
