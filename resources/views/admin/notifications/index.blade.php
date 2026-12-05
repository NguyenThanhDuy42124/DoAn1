@extends('layouts.AdminDashBoard')

@section('title', 'Quản lý thông báo — DDK Mobile Market')

@section('content')
    <div class="container-fluid px-0">
        <div class="dashboard-page-header">
            <div>
                <h1 class="dashboard-page-title">Quản lý thông báo</h1>
                <p class="dashboard-page-subtitle">Tìm kiếm, gửi mới và kiểm soát trạng thái thông báo tới người dùng.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="collapse"
                    data-bs-target="#searchPanel"
                    aria-expanded="{{ request('keyword') || request('type') || request('status') ? 'true' : 'false' }}"
                    aria-controls="searchPanel">
                    <i class="bi bi-funnel me-1"></i> Bộ lọc
                </button>
                <a class="btn btn-primary btn-sm" href="{{ route('admin.notifications.create') }}">
                    <i class="bi bi-plus-lg me-1"></i> Tạo thông báo mới
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        @endif

        <div class="collapse {{ request('keyword') || request('type') || request('status') ? 'show' : '' }} mb-3" id="searchPanel">
            <div class="dashboard-card">
                <div class="dashboard-card-body py-3">
                    <form method="GET" action="{{ route('admin.notifications.index') }}" class="row g-2 align-items-end">
                        <div class="col-12 col-md-3">
                            <label for="filter-type" class="form-label small text-muted">Loại thông báo</label>
                            <select id="filter-type" name="type" class="form-select">
                                <option value="">Tất cả</option>
                                <option value="system" {{ request('type') == 'system' ? 'selected' : '' }}>Hệ thống</option>
                                <option value="user" {{ request('type') == 'user' ? 'selected' : '' }}>Người dùng</option>
                                <option value="alert" {{ request('type') == 'alert' ? 'selected' : '' }}>Cảnh báo</option>
                                <option value="info" {{ request('type') == 'info' ? 'selected' : '' }}>Thông tin</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-3">
                            <label for="filter-status" class="form-label small text-muted">Trạng thái đọc</label>
                            <select id="filter-status" name="status" class="form-select">
                                <option value="">Tất cả</option>
                                <option value="read" {{ request('status') == 'read' || request('status') == '1' ? 'selected' : '' }}>Đã đọc</option>
                                <option value="unread" {{ request('status') == 'unread' || request('status') == '0' ? 'selected' : '' }}>Chưa đọc</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="filter-keyword" class="form-label small text-muted">Từ khóa</label>
                            <input type="text" id="filter-keyword" name="keyword" value="{{ request('keyword') }}"
                                class="form-control" placeholder="Tìm nội dung hoặc mã người dùng...">
                        </div>

                        <div class="col-12 col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Lọc</button>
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
                            <th>Người nhận</th>
                            <th>Loại</th>
                            <th>Nội dung</th>
                            <th>Trạng thái</th>
                            <th>Thời gian tạo</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($notifications as $notification)
                            <tr class="{{ $notification->is_read ? '' : 'fw-medium' }}">
                                <td class="font-mono text-muted">#{{ $notification->id }}</td>
                                <td class="font-mono">{{ $notification->user_id }}</td>
                                <td>
                                    <span class="status-pill status-pill-neutral">{{ $notification->type }}</span>
                                </td>
                                <td>{{ Str::limit($notification->message, 70) }}</td>
                                <td>
                                    @if ($notification->is_read)
                                        <span class="status-pill status-pill-neutral">Đã đọc</span>
                                    @else
                                        <span class="status-pill status-pill-info">Chưa đọc</span>
                                    @endif
                                </td>
                                <td class="text-muted small font-mono">{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if (!$notification->is_read)
                                            <form action="{{ route('admin.notifications.markAsRead', $notification->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-secondary btn-sm" title="Đánh dấu đã đọc">
                                                    <i class="bi bi-check2"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.notifications.markAsUnread', $notification->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-secondary btn-sm" title="Đánh dấu chưa đọc">
                                                    <i class="bi bi-envelope"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa thông báo này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Xóa thông báo">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Không có thông báo nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($notifications, 'hasPages') && $notifications->hasPages())
                <div class="px-4 py-3 border-top">
                    {{ $notifications->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
