@extends('layouts.account')

@section('title', 'Thông tin cá nhân')

@section('account_content')
<div class="account-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0">Hồ sơ của tôi</h2>

        @if (Auth::user()->role == 'admin')
            <a href="{{ route('users.edit', Auth::user()->id) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Chỉnh sửa
            </a>
        @elseif (Auth::user()->role == 'buyer' || Auth::user()->role == 'seller')
            <a href="{{ route('general.users.edit', Auth::user()->id) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Chỉnh sửa
            </a>
        @endif
    </div>

    <div class="card-body">
        <div class="info-item">
            <div class="info-label">Họ và tên</div>
            <div class="info-value">{{ Auth::user()->name ?? 'Chưa cập nhật' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Email</div>
            <div class="info-value">{{ Auth::user()->email ?? 'Chưa cập nhật' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Số điện thoại</div>
            <div class="info-value font-mono">{{ Auth::user()->phoneNumber ?? 'Chưa cập nhật' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Ngày sinh</div>
            <div class="info-value tabular-nums">
                {{ Auth::user()->date_of_birth ? \Carbon\Carbon::parse(Auth::user()->date_of_birth)->format('d/m/Y') : 'Chưa cập nhật' }}
            </div>
        </div>

        <div class="info-item">
            <div class="info-label">Giới tính</div>
            <div class="info-value">
                {{ Auth::user()->gender === 'male' ? 'Nam' : (Auth::user()->gender === 'female' ? 'Nữ' : 'Chưa cập nhật') }}
            </div>
        </div>

        @if (Auth::user()->role !== 'admin' && auth()->user()->address != null)
            <div class="info-item">
                <div class="info-label">Địa chỉ</div>
                <div class="info-value">{{ Auth::user()->address ?? 'Chưa cập nhật' }}</div>
            </div>
        @endif

        <div class="info-item">
            <div class="info-label">Quyền hạn</div>
            <div class="info-value">{{ Auth::user()->role_label }}</div>
        </div>

        @if (Auth::user()->role == 'seller')
            <div class="info-item">
                <div class="info-label">Tên cửa hàng</div>
                <div class="info-value">{{ Auth::user()->shop_name ?? 'Chưa cập nhật' }}</div>
            </div>
        @endif

        <div class="info-item">
            <div class="info-label">Trạng thái eKYC</div>
            <div class="info-value">
                @if (Auth::user()->ekyc_status == 'pending')
                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                        <i class="bi bi-clock me-1"></i> Đang chờ duyệt
                    </span>
                @elseif (Auth::user()->ekyc_status == 'verified')
                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">
                        <i class="bi bi-check-circle me-1"></i> Đã xác minh
                    </span>
                @elseif (Auth::user()->ekyc_status == 'rejected')
                    <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle">
                        <i class="bi bi-x-circle me-1"></i> Bị từ chối
                    </span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary-emphasis border">
                        <i class="bi bi-dash-circle me-1"></i> Chưa nộp
                    </span>
                @endif
            </div>
        </div>

        @if (Auth::user()->role == 'buyer')
            <div class="info-item flex-wrap gap-2">
                <div class="info-label">Trở thành người bán</div>
                <div class="info-value d-flex flex-wrap align-items-center gap-3">
                    <form action="{{ route('buyer.requestToBecomeSeller') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-primary btn-sm" type="submit">
                            <i class="bi bi-shop me-1"></i> Đăng ký bán hàng
                        </button>
                    </form>
                    <span class="text-muted small">Yêu cầu hoàn tất xác thực eKYC trước khi đăng ký.</span>
                </div>
            </div>

            @if (session('message'))
                <div class="alert alert-success mt-3 mb-0">{{ session('message') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mt-3 mb-0">{{ session('error') }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
