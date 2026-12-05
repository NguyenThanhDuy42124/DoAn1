@extends('layouts.AdminDashBoard')

@section('title', 'Quản lý người dùng — DDK Mobile Market')

@section('content')
    <div class="container-fluid px-0">
        <div class="dashboard-page-header">
            <div>
                <h1 class="dashboard-page-title">Quản lý người dùng</h1>
                <p class="dashboard-page-subtitle">Theo dõi vai trò tài khoản, trạng thái hoạt động và hồ sơ xác minh eKYC.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="collapse"
                    data-bs-target="#searchPanel" aria-expanded="{{ request('keyword') ? 'true' : 'false' }}"
                    aria-controls="searchPanel">
                    <i class="bi bi-search me-1"></i> Tìm kiếm
                </button>
                <a class="btn btn-primary btn-sm" href="{{ route('users.create') }}">
                    <i class="bi bi-person-plus me-1"></i> Thêm người dùng
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        @endif

        <div class="collapse {{ request('keyword') ? 'show' : '' }} mb-3" id="searchPanel">
            <div class="dashboard-card">
                <div class="dashboard-card-body py-3">
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-2 align-items-center">
                        <div class="col-12 col-md-6">
                            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control"
                                placeholder="Tìm theo tên hoặc email người dùng...">
                        </div>
                        <div class="col-auto d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                            @if (request('keyword'))
                                <a href="{{ route('admin.users.manager') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="table-responsive">
                <table class="table console-table align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Xác minh eKYC</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="font-mono text-muted">#{{ $user->id }}</td>
                                <td class="fw-medium">{{ $user->name }}</td>
                                <td class="text-secondary">{{ $user->email }}</td>
                                <td>
                                    <span class="status-pill status-pill-neutral">
                                        {{ $user->role_label ?? ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($user->status == 'inactive')
                                        <span class="status-pill status-pill-neutral">Tạm ngưng</span>
                                    @else
                                        <span class="status-pill status-pill-success">Hoạt động</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($user->ekyc_status == 'verified')
                                        <span class="status-pill status-pill-success">Đã xác minh</span>
                                    @elseif ($user->ekyc_status == 'pending')
                                        <span class="status-pill status-pill-warning">Chờ duyệt</span>
                                    @elseif ($user->ekyc_status == 'rejected')
                                        <span class="status-pill status-pill-danger">Từ chối</span>
                                    @else
                                        <span class="status-pill status-pill-neutral">Chưa nộp</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-pencil me-1"></i> Sửa
                                        </a>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa người dùng này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Không có người dùng nào phù hợp.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($users, 'hasPages') && $users->hasPages())
                <div class="px-4 py-3 border-top">
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
