@extends('layouts.account')

@section('title', 'Thông báo của tôi')

@section('account_content')
<div class="account-card">
    <div class="card-header">
        <h2 class="h5 mb-0">Thông báo</h2>
    </div>

    <div class="card-body p-0">
        @if ($notifications->isNotEmpty())
            <div class="list-group list-group-flush">
                @foreach ($notifications as $notification)
                    <div class="list-group-item list-group-item-action py-3 px-4 notification-item {{ $notification->is_read ? '' : 'unread' }}"
                        data-bs-toggle="modal"
                        data-bs-target="#notificationModal-{{ $notification->id }}">
                        <div class="d-flex align-items-center gap-3">
                            <div class="notification-icon">
                                @if ($notification->type === 'order_status_updated')
                                    <i class="bi bi-truck text-primary"></i>
                                @elseif ($notification->type === 'review_replied')
                                    <i class="bi bi-chat-dots text-success"></i>
                                @else
                                    <i class="bi bi-bell text-secondary"></i>
                                @endif
                            </div>

                            <div class="flex-grow-1 min-w-0">
                                <div class="notification-message-summary {{ $notification->is_read ? '' : 'fw-semibold' }}">
                                    {!! strip_tags(\Illuminate\Support\Str::before($notification->message, '||---REPLY---||')) !!}
                                </div>
                                <small class="text-muted tabular-nums">{{ $notification->created_at->locale('vi')->diffForHumans() }}</small>
                            </div>

                            <div class="ms-auto d-flex align-items-center gap-1">
                                @if (!$notification->is_read)
                                    <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-link text-primary" title="Đánh dấu đã đọc" onclick="event.stopPropagation();">
                                            <i class="bi bi-check-circle fs-5"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger" title="Xóa" onclick="event.stopPropagation(); return confirm('Bạn có chắc muốn xóa thông báo này?')">
                                        <i class="bi bi-trash fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($notifications->hasPages())
                <div class="card-footer bg-white">
                    {{ $notifications->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="bi bi-bell-slash d-block"></i>
                <h3 class="h5 text-dark mt-2">Không có thông báo nào</h3>
                <p class="text-muted small mb-0">Tất cả thông báo về đơn hàng và phản hồi sẽ hiển thị tại đây.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('modals')
    @foreach ($notifications as $notification)
        <div class="modal fade" id="notificationModal-{{ $notification->id }}" tabindex="-1"
            aria-labelledby="notificationModalLabel-{{ $notification->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="notificationModalLabel-{{ $notification->id }}">
                            @if ($notification->type === 'review_replied')
                                <i class="bi bi-chat-dots text-success me-2"></i> Phản hồi đánh giá
                            @elseif ($notification->type === 'order_status_updated')
                                <i class="bi bi-truck text-primary me-2"></i> Cập nhật đơn hàng
                            @else
                                <i class="bi bi-bell me-2"></i> Chi tiết thông báo
                            @endif
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>

                    <div class="modal-body">
                        @php
                            $separator = '||---REPLY---||';
                            $messageParts = explode($separator, $notification->message, 2);
                            $summary = strip_tags(trim($messageParts[0]));
                            $replyContent = isset($messageParts[1]) ? strip_tags(trim($messageParts[1])) : null;
                        @endphp

                        <p class="text-dark">{{ $summary }}</p>

                        @if ($replyContent && $notification->type === 'review_replied')
                            <hr>
                            <div class="p-3 rounded" style="background-color: var(--bg-page);">
                                <p class="mb-0 small">{!! nl2br($replyContent) !!}</p>
                            </div>
                        @endif

                        <small class="text-muted d-block mt-3 tabular-nums">
                            {{ $notification->created_at->diffForHumans() }} ({{ $notification->created_at->format('H:i d/m/Y') }})
                        </small>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.notification-item form button').forEach(button => {
            button.addEventListener('click', function(event) {
                event.stopPropagation();
            });
        });
    });
</script>
@endpush
