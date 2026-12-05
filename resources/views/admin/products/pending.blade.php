<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <div class="flex-grow-1" style="max-width: 360px;">
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Tìm sản phẩm chờ duyệt..." class="form-control">
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button wire:click="bulkApprove" class="btn btn-primary btn-sm"
                    @if (empty($selected)) disabled @endif>
                    <i class="bi bi-check2-all me-1"></i> Duyệt đã chọn ({{ count($selected) }})
                </button>
                <button wire:click="openBulkRejectModal" class="btn btn-outline-danger btn-sm"
                    @if (empty($selected)) disabled @endif>
                    <i class="bi bi-x-circle me-1"></i> Từ chối đã chọn ({{ count($selected) }})
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table console-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 42px;">
                            <input type="checkbox" class="form-check-input" wire:model.live="selectAll" aria-label="Chọn tất cả">
                        </th>
                        <th>ID</th>
                        <th>Sản phẩm</th>
                        <th>Giá niêm yết</th>
                        <th>Người bán</th>
                        <th>Danh mục</th>
                        <th>Ngày đăng</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr wire:key="pending-product-{{ $product->id }}">
                            <td>
                                <input type="checkbox" class="form-check-input" wire:model.live="selected"
                                    value="{{ $product->id }}" aria-label="Chọn sản phẩm {{ $product->id }}">
                            </td>
                            <td class="font-mono text-muted">#{{ $product->id }}</td>
                            <td class="fw-medium">{{ $product->name }}</td>
                            <td class="font-mono fw-semibold">{{ number_format($product->price, 0, ',', '.') }} đ</td>
                            <td>{{ $product->seller?->name ?? '—' }}</td>
                            <td>
                                <span class="status-pill status-pill-neutral">{{ $product->category?->name ?? '—' }}</span>
                            </td>
                            <td class="font-mono text-muted small">{{ $product->created_at?->format('d/m/Y') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                    <a href="{{ route('products.detail', ['id' => $product->id]) }}"
                                        class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-eye me-1"></i> Xem
                                    </a>
                                    <button type="button" wire:click="approve({{ $product->id }})"
                                        class="btn btn-primary btn-sm">
                                        Duyệt
                                    </button>
                                    <button type="button" wire:click="openRejectModal({{ $product->id }})"
                                        class="btn btn-outline-danger btn-sm">
                                        Từ chối
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Hiện không có sản phẩm nào đang chờ duyệt.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($products, 'hasPages') && $products->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <div x-data="{ open: @entangle('reasonModalOpen') }" x-show="open" x-cloak
        class="modal fade show" style="display: block; background-color: rgba(17, 24, 39, 0.5);"
        tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        @if ($actionType == 'reject')
                            Từ chối sản phẩm
                        @elseif ($actionType == 'hidden')
                            Ẩn sản phẩm
                        @else
                            Duyệt sản phẩm
                        @endif
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeRejectModal" aria-label="Đóng"></button>
                </div>

                <div class="modal-body">
                    @if ($isBulk)
                        <div class="alert alert-light border small mb-3">
                            Áp dụng cho <strong>{{ count($selected) }}</strong> sản phẩm đã chọn.
                        </div>
                    @endif

                    @if ($actionType !== 'approve')
                        <div class="mb-3">
                            <label class="form-label">Lý do chính <span class="text-danger">*</span></label>
                            <select wire:model="reasonType" class="form-select">
                                <option value="">-- Chọn lý do --</option>
                                @foreach ($reasonOptions ?? [] as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('reasonType')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div>
                        <label class="form-label">Ghi chú bổ sung</label>
                        <textarea wire:model="reasonNote" class="form-control" rows="3"
                            placeholder="Nhập thêm chi tiết để thông báo cho người bán..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" wire:click="closeRejectModal" class="btn btn-outline-secondary">Hủy</button>
                    <button type="button" wire:click="confirmReject"
                        class="btn {{ $actionType == 'approve' ? 'btn-primary' : 'btn-danger' }}">
                        Xác nhận
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
