<div class="container-fluid px-0">
    <div class="dashboard-page-header">
        <div>
            <h1 class="dashboard-page-title">Quản lý đơn hàng</h1>
            <p class="dashboard-page-subtitle">Xác nhận đơn mới, cập nhật tiến trình vận chuyển và phản hồi đánh giá khách hàng.</p>
        </div>
    </div>

    <div class="seller-tab-bar mb-4" id="orderTabs" role="tablist">
        <a class="seller-tab-btn {{ $status === 'Pending' ? 'is-active' : '' }}" href="#"
            wire:click.prevent="filterByStatus('Pending')">
            Chờ xác nhận <span class="badge text-bg-light font-mono">{{ $pendingCount }}</span>
        </a>
        <a class="seller-tab-btn {{ $status === 'Shipping' ? 'is-active' : '' }}" href="#"
            wire:click.prevent="filterByStatus('Shipping')">
            Đang giao hàng <span class="badge text-bg-light font-mono">{{ $shippingCount }}</span>
        </a>
        <a class="seller-tab-btn {{ $status === 'Delivered' ? 'is-active' : '' }}" href="#"
            wire:click.prevent="filterByStatus('Delivered')">
            Đã giao <span class="badge text-bg-light font-mono">{{ $deliveredCount }}</span>
        </a>
        <a class="seller-tab-btn {{ $status === 'Completed' ? 'is-active' : '' }}" href="#"
            wire:click.prevent="filterByStatus('Completed')">
            Hoàn thành <span class="badge text-bg-light font-mono">{{ $completedCount }}</span>
        </a>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    <div class="dashboard-card">
        @if ($status === 'Pending')
            <form wire:submit.prevent="bulkApprove">
                @csrf
                <div class="dashboard-card-header">
                    <span class="small text-muted">Chọn nhiều đơn chờ để xác nhận giao hàng hàng loạt</span>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-check2-all me-1"></i> Duyệt đơn đã chọn
                    </button>
                </div>
        @endif

        <div class="table-responsive">
            <table class="table console-table align-middle">
                <thead>
                    <tr>
                        @if ($status === 'Pending')
                            <th style="width: 42px;">
                                <input type="checkbox" class="form-check-input" wire:model.live="selectAll" aria-label="Chọn tất cả">
                            </th>
                        @endif
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th class="text-end">Tổng giá trị</th>
                        <th>Trạng thái</th>
                        <th>Thanh toán</th>
                        <th>Ngày tạo</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php
                            $statusColors = [
                                'Pending' => 'status-pill-warning',
                                'Shipping' => 'status-pill-info',
                                'Delivered' => 'status-pill-info',
                                'Completed' => 'status-pill-success',
                                'Cancelled' => 'status-pill-danger',
                                'Returned' => 'status-pill-neutral',
                            ];
                            $statusNames = [
                                'Pending' => 'Chờ xác nhận',
                                'Shipping' => 'Đang giao',
                                'Delivered' => 'Đã giao',
                                'Completed' => 'Hoàn thành',
                                'Cancelled' => 'Đã hủy',
                                'Returned' => 'Trả hàng',
                            ];
                        @endphp
                        <tr wire:key="seller-order-{{ $order->id }}">
                            @if ($status === 'Pending')
                                <td>
                                    <input type="checkbox" class="form-check-input" wire:model.live="selectedOrders"
                                        value="{{ $order->id }}" aria-label="Chọn đơn {{ $order->id }}">
                                </td>
                            @endif
                            <td class="font-mono text-muted">#{{ $order->id }}</td>
                            <td class="fw-medium">{{ $order->buyer->name ?? $order->buyer_name }}</td>
                            <td class="text-end font-mono fw-semibold">
                                {{ number_format($order->total_price, 0, ',', '.') }} đ
                            </td>
                            <td>
                                <span class="status-pill {{ $statusColors[$order->status] ?? 'status-pill-neutral' }}">
                                    {{ $statusNames[$order->status] ?? $order->status }}
                                </span>
                            </td>
                            <td class="small text-secondary">{{ $order->payment_status_vn }}</td>
                            <td class="font-mono small text-muted">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                    <a href="{{ route('seller.orders.show', $order->id) }}"
                                        class="btn btn-outline-secondary btn-sm">
                                        Chi tiết
                                    </a>
                                    @if ($order->status === 'Pending')
                                        <button type="button" wire:click="updateStatus({{ $order->id }}, 'Shipping')"
                                            class="btn btn-primary btn-sm">
                                            Xác nhận
                                        </button>
                                    @elseif ($order->status === 'Shipping')
                                        <button type="button" wire:click="updateStatus({{ $order->id }}, 'Delivered')"
                                            class="btn btn-primary btn-sm">
                                            Đã giao hàng
                                        </button>
                                    @elseif ($order->status === 'Completed')
                                        <button type="button" wire:click.prevent="openReviewModal({{ $order->id }})"
                                            class="btn btn-outline-primary btn-sm">
                                            Xem đánh giá
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $status === 'Pending' ? 8 : 7 }}" class="text-center py-5 text-muted">
                                Không có đơn hàng nào ở trạng thái này.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($orders, 'hasPages') && $orders->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif

        @if ($status === 'Pending')
            </form>
        @endif
    </div>

    @if ($showReviewModal && $orderForReview)
        <div class="modal fade show" tabindex="-1" style="display: block; background-color: rgba(17, 24, 39, 0.5);"
            aria-labelledby="reviewModalLabel" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="reviewModalLabel">
                            Đánh giá đơn hàng #{{ $orderForReview->id }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeReviewModal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        @if (session()->has('reply_success'))
                            <div class="alert alert-success">{{ session('reply_success') }}</div>
                        @endif
                        @if (session()->has('reply_error'))
                            <div class="alert alert-danger">{{ session('reply_error') }}</div>
                        @endif

                        @php $allReviews = $orderForReview->reviews; @endphp

                        @if ($allReviews->isEmpty())
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-chat-square-text fs-2 d-block mb-2"></i>
                                <div class="fw-medium">Chưa có đánh giá nào</div>
                                <div class="small">Người mua chưa gửi nhận xét cho đơn hàng này.</div>
                            </div>
                        @else
                            @foreach ($allReviews as $review)
                                <div class="border rounded p-3 mb-3" wire:key="order-review-{{ $review->id }}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong class="small">{{ $review->product->name ?? 'Sản phẩm' }}</strong>
                                        <span class="text-muted small font-mono">{{ $review->created_at?->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <img src="{{ !empty($review->buyer->img)
                                            ? asset('storage/' . $review->buyer->img)
                                            : asset('storage/profile_images/default.jpg') }}"
                                            class="rounded-circle flex-shrink-0 border"
                                            style="width: 44px; height: 44px; object-fit: cover;"
                                            alt="{{ $review->buyer->name ?? 'Người mua' }}">

                                        <div class="flex-grow-1">
                                            <div class="fw-semibold small">{{ $review->buyer->name ?? 'Người dùng' }}</div>
                                            <div class="text-warning small mb-2">
                                                @for ($i = 0; $i < 5; $i++)
                                                    <i class="bi {{ $i < $review->rating ? 'bi-star-fill' : 'bi-star text-muted' }}"></i>
                                                @endfor
                                            </div>
                                            <p class="small mb-3">{{ $review->comment }}</p>

                                            <div class="bg-light p-3 rounded border">
                                                <form wire:submit.prevent="submitReply({{ $review->id }})">
                                                    <label for="reply-{{ $review->id }}" class="form-label small fw-semibold">
                                                        Phản hồi của cửa hàng
                                                    </label>
                                                    <textarea class="form-control mb-2" id="reply-{{ $review->id }}" rows="2"
                                                        placeholder="Viết phản hồi tới khách hàng..."
                                                        wire:model.defer="replies.{{ $review->id }}"></textarea>
                                                    <button type="submit" class="btn btn-primary btn-sm"
                                                        wire:loading.attr="disabled"
                                                        wire:target="submitReply({{ $review->id }})">
                                                        <span wire:loading.remove wire:target="submitReply({{ $review->id }})">
                                                            <i class="bi bi-reply me-1"></i> Lưu phản hồi
                                                        </span>
                                                        <span wire:loading wire:target="submitReply({{ $review->id }})">
                                                            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                                                            Đang lưu...
                                                        </span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" wire:click="closeReviewModal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
