<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    <div class="account-card">
        <div class="card-header">
            <h2 class="h5 mb-0">Lịch sử đơn hàng</h2>
        </div>

        <div class="card-body">
            <ul class="nav nav-tabs mb-3" id="orderTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $status === 'Pending' ? 'active' : '' }}" href="#"
                        wire:click.prevent="updateStatus('Pending')">
                        Chờ xác nhận <span class="tabular-nums">({{ $pendingCount }})</span>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $status === 'Shipping' ? 'active' : '' }}" href="#"
                        wire:click.prevent="updateStatus('Shipping')">
                        Đang giao <span class="tabular-nums">({{ $shippingCount }})</span>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $status === 'Delivered' ? 'active' : '' }}" href="#"
                        wire:click.prevent="updateStatus('Delivered')">
                        Đã giao <span class="tabular-nums">({{ $deliveredCount }})</span>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $status === 'Cancelled' ? 'active' : '' }}" href="#"
                        wire:click.prevent="updateStatus('Cancelled')">
                        Đã hủy <span class="tabular-nums">({{ $cancelledCount }})</span>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $status === 'Returned' ? 'active' : '' }}" href="#"
                        wire:click.prevent="updateStatus('Returned')">
                        Trả hàng <span class="tabular-nums">({{ $returnedCount }})</span>
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" role="tabpanel">
                    @if ($orders->isEmpty())
                        <div class="empty-state">
                            <i class="bi bi-receipt d-block"></i>
                            <h3 class="h5 text-dark mt-2">Không có đơn hàng nào</h3>
                            <p class="text-muted small mb-0">Bạn chưa có đơn hàng nào ở trạng thái này.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Mã đơn</th>
                                        <th>Ngày đặt</th>
                                        <th>Sản phẩm</th>
                                        <th>SL</th>
                                        <th class="text-end">Đơn mục</th>
                                        <th class="text-end">Tổng đơn</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                        <th>Đánh giá</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        @foreach ($order->items as $index => $item)
                                            <tr>
                                                @if ($index === 0)
                                                    <td rowspan="{{ count($order->items) }}" class="font-mono">#{{ $order->id }}</td>
                                                    <td rowspan="{{ count($order->items) }}" class="tabular-nums small text-muted">
                                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                                    </td>
                                                @endif

                                                <td>
                                                    <a href="{{ route('products.detail', ['id' => $item->product->id]) }}" class="text-decoration-none text-dark fw-medium">
                                                        {{ $item->product->name }}
                                                    </a>
                                                </td>
                                                <td class="tabular-nums">{{ $item->quantity }}</td>
                                                <td class="text-end font-mono">{{ number_format($item->price * $item->quantity, 0, ',', '.') }}₫</td>

                                                @if ($index === 0)
                                                    <td rowspan="{{ count($order->items) }}" class="text-end font-mono fw-semibold">
                                                        {{ number_format($order->total_price, 0, ',', '.') }}₫
                                                    </td>
                                                    <td rowspan="{{ count($order->items) }}">
                                                        @php
                                                            $statusColors = [
                                                                'Pending' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                                                'Shipping' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                                                'Delivered' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
                                                                'Completed' => 'bg-success-subtle text-success-emphasis border border-success-subtle',
                                                                'Cancelled' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
                                                                'Returned' => 'bg-secondary-subtle text-secondary-emphasis border',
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

                                                        <span class="badge {{ $statusColors[$order->status] ?? 'bg-secondary' }}">
                                                            {{ $statusNames[$order->status] ?? $order->status }}
                                                        </span>
                                                    </td>

                                                    <td rowspan="{{ count($order->items) }}">
                                                        @if ($order->status === 'Pending')
                                                            <button type="button"
                                                                wire:click.prevent="cancelOrder({{ $order->id }})"
                                                                onclick="if(!confirm('Bạn có chắc muốn hủy đơn hàng?')) return false;"
                                                                class="btn btn-outline-danger btn-sm">Hủy đơn</button>
                                                        @elseif ($order->status === 'Delivered')
                                                            <div class="d-flex flex-column gap-1">
                                                                <button type="button"
                                                                    wire:click.prevent="confirmOrder({{ $order->id }})"
                                                                    onclick="if(!confirm('Xác nhận đã nhận hàng?')) return false;"
                                                                    class="btn btn-success btn-sm">Đã nhận</button>
                                                                <button type="button"
                                                                    wire:click.prevent="returnOrder({{ $order->id }})"
                                                                    onclick="if(!confirm('Yêu cầu trả hàng?')) return false;"
                                                                    class="btn btn-outline-secondary btn-sm">Trả hàng</button>
                                                            </div>
                                                        @elseif ($order->status === 'Completed' || $order->status == 'Cancelled')
                                                            <form action="{{ route('orders.repurchase', $order->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-outline-primary btn-sm">Mua lại</button>
                                                            </form>
                                                        @endif
                                                    </td>
                                                @endif

                                                <td>
                                                    @if ($order->status === 'Completed')
                                                        @php
                                                            $reviewed = $order->reviews
                                                                ->where('product_id', $item->product_id)
                                                                ->where('order_id', $order->id)
                                                                ->isNotEmpty();
                                                        @endphp

                                                        <button type="button"
                                                            class="btn btn-sm {{ $reviewed ? 'btn-outline-secondary' : 'btn-primary' }}"
                                                            wire:click.prevent="openReviewModal({{ $item->product_id }}, {{ $order->id }})">
                                                            {{ $reviewed ? 'Xem đánh giá' : 'Đánh giá' }}
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($showReviewModal)
        <div class="modal fade show" tabindex="-1"
            style="display: block; background-color: rgba(17, 24, 39, 0.5); padding-top: 80px; z-index: 10050;"
            aria-labelledby="reviewModalLabel" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="padding-bottom: 48px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="reviewModalLabel">Đánh giá và nhận xét</h5>
                        <button type="button" class="btn-close" wire:click="closeReviewModal" aria-label="Đóng"></button>
                    </div>

                    <div class="modal-body">
                        @if (session()->has('error_modal'))
                            <div class="alert alert-danger">{{ session('error_modal') }}</div>
                        @endif

                        @if ($productToReview)
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="{{ $productToReview->images && $productToReview->images->isNotEmpty()
                                    ? asset('storage/' . $productToReview->images->first()->image_path)
                                    : asset('storage/product_images/default.jpg') }}"
                                    alt="{{ $productToReview->name }}" class="rounded border"
                                    style="width: 56px; height: 56px; object-fit: cover;">
                                <h6 class="mb-0">{{ $productToReview->name }}</h6>
                            </div>
                            <hr>

                            @if ($alreadyReviewed && $existingReview)
                                <div class="mb-3 text-center">
                                    <label class="form-label d-block">Đánh giá ban đầu</label>
                                    <div class="rating-stars">
                                        @foreach (range(1, 5) as $star)
                                            <i class="bi bi-star-fill"
                                                style="font-size: 1.75rem; color: {{ $existingReview->rating >= $star ? '#f59e0b' : '#d1d5db' }};"></i>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nhận xét ban đầu</label>
                                    <textarea class="form-control" rows="3" readonly disabled>{{ $comment }}</textarea>
                                </div>

                                @if (!empty($existingReview->reply))
                                    <div class="p-3 rounded mb-3" style="background-color: var(--bg-page); border: 1px solid var(--border-hairline);">
                                        <div class="fw-semibold small mb-1">Phản hồi từ người bán</div>
                                        <p class="mb-0 small" style="white-space: pre-wrap;">{{ $existingReview->reply }}</p>
                                    </div>

                                    @if (!empty($existingReview->buyer_additional_feedback))
                                        <div class="alert alert-info mb-0">
                                            <div class="fw-semibold small mb-1 tabular-nums">
                                                Phản hồi bổ sung ({{ $existingReview->rating }} sao)
                                            </div>
                                            <p class="mb-0 small" style="white-space: pre-wrap;">{{ $existingReview->buyer_additional_feedback }}</p>
                                        </div>
                                    @else
                                        <form wire:submit.prevent="submitAdditionalFeedback" class="mt-3 border p-3 rounded" style="background-color: var(--bg-page);">
                                            <div class="mb-3 text-center">
                                                <label class="form-label d-block">Thay đổi số sao (nếu muốn)</label>
                                                <p class="small text-muted tabular-nums">Hiện tại: {{ $rating }} sao</p>
                                                <div class="rating-stars">
                                                    @foreach (range(1, 5) as $star)
                                                        <i class="bi bi-star-fill"
                                                            wire:click="$set('rating', {{ $star }})"
                                                            style="font-size: 1.75rem; cursor: pointer; color: {{ $rating >= $star ? '#f59e0b' : '#d1d5db' }}; transition: color 150ms ease;"></i>
                                                    @endforeach
                                                </div>
                                                @error('rating') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="additionalFeedbackText" class="form-label">Gửi phản hồi bổ sung</label>
                                                <textarea class="form-control @error('additionalFeedback') is-invalid @enderror"
                                                    id="additionalFeedbackText" rows="4"
                                                    wire:model.defer="additionalFeedback"
                                                    placeholder="Nhập phản hồi của bạn (tối thiểu 10 ký tự)"></textarea>
                                                @error('additionalFeedback') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                            </div>

                                            <button type="submit" class="btn btn-primary w-100"
                                                wire:loading.attr="disabled" wire:target="submitAdditionalFeedback">
                                                <span wire:loading.remove wire:target="submitAdditionalFeedback">Gửi phản hồi và cập nhật</span>
                                                <span wire:loading wire:target="submitAdditionalFeedback">
                                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                                    Đang gửi...
                                                </span>
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <div class="alert alert-warning text-center small mb-0">
                                        <i class="bi bi-clock me-1"></i> Người bán chưa phản hồi đánh giá này.
                                    </div>
                                @endif
                            @else
                                <form wire:submit.prevent="submitReview">
                                    <div class="mb-3 text-center">
                                        <label class="form-label d-block">Đánh giá chung</label>
                                        <div class="rating-stars">
                                            @foreach (range(1, 5) as $star)
                                                <i class="bi bi-star-fill"
                                                    wire:click="$set('rating', {{ $star }})"
                                                    style="font-size: 1.75rem; cursor: pointer; color: {{ $rating >= $star ? '#f59e0b' : '#d1d5db' }}; transition: color 150ms ease;"></i>
                                            @endforeach
                                        </div>
                                        @error('rating') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="commentText" class="form-label">Chia sẻ cảm nhận về sản phẩm</label>
                                        <textarea class="form-control @error('comment') is-invalid @enderror"
                                            id="commentText" rows="4"
                                            wire:model.defer="comment"
                                            placeholder="Nhận xét của bạn (tối thiểu 15 ký tự)"></textarea>
                                        @error('comment') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="submitReview">Gửi đánh giá</span>
                                        <span wire:loading wire:target="submitReview">
                                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                            Đang gửi...
                                        </span>
                                    </button>
                                </form>
                            @endif
                        @else
                            <div class="alert alert-danger mb-0">Đã có lỗi xảy ra. Vui lòng thử lại.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show" style="z-index: 10040;"></div>
    @endif
</div>
