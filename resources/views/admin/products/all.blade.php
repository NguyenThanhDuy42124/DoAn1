<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stats-card is-primary">
                <div>
                    <div class="stats-card-label">Tổng sản phẩm</div>
                    <div class="stats-card-value">{{ number_format($stats['total'] ?? 0) }}</div>
                </div>
                <span class="stats-card-icon"><i class="bi bi-box-seam"></i></span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stats-card">
                <div>
                    <div class="stats-card-label">Tỷ lệ đã duyệt</div>
                    <div class="stats-card-value text-success">{{ $stats['approved_percent'] ?? 0 }}%</div>
                </div>
                <span class="stats-card-icon"><i class="bi bi-check-circle"></i></span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stats-card">
                <div>
                    <div class="stats-card-label">Đang chờ duyệt</div>
                    <div class="stats-card-value">{{ number_format($stats['pending'] ?? 0) }}</div>
                </div>
                <span class="stats-card-icon"><i class="bi bi-clock"></i></span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stats-card">
                <div>
                    <div class="stats-card-label">Đã từ chối</div>
                    <div class="stats-card-value text-danger">{{ number_format($stats['rejected'] ?? 0) }}</div>
                </div>
                <span class="stats-card-icon"><i class="bi bi-x-circle"></i></span>
            </div>
        </div>
    </div>

    <div class="dashboard-card mb-4">
        <div class="dashboard-card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="search" class="form-label small text-muted">Tìm kiếm</label>
                    <input type="text" id="search" wire:model.live.debounce.500ms="search"
                        class="form-control" placeholder="Tên hoặc mô tả...">
                </div>

                <div class="col-6 col-md-2">
                    <label for="status" class="form-label small text-muted">Trạng thái</label>
                    <select id="status" wire:model.live="status" class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending">Chờ duyệt</option>
                        <option value="approved">Đã duyệt</option>
                        <option value="rejected">Bị từ chối</option>
                        <option value="hidden">Ẩn</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label for="category" class="form-label small text-muted">Danh mục</label>
                    <select id="category" wire:model.live="category_id" class="form-select">
                        <option value="">Tất cả danh mục</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <label for="seller" class="form-label small text-muted">Người bán</label>
                    <select id="seller" wire:model.live="seller_id" class="form-select">
                        <option value="">Tất cả seller</option>
                        @foreach ($users as $seller)
                            <option value="{{ $seller->id }}">{{ $seller->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label small text-muted">Khoảng giá (đ)</label>
                    <div class="input-group">
                        <input type="number" wire:model.live="price_min" class="form-control" placeholder="Từ">
                        <input type="number" wire:model.live="price_max" class="form-control" placeholder="Đến">
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if (!empty($selected))
                        <span class="small text-secondary me-1">
                            Đã chọn <strong class="font-mono">{{ count($selected) }}</strong> sản phẩm:
                        </span>
                        <button type="button" wire:click="openRejectModal(null, 'approve')" class="btn btn-sm btn-primary">
                            Duyệt
                        </button>
                        <button type="button" wire:click="openRejectModal(null, 'hidden')" class="btn btn-sm btn-outline-secondary">
                            Ẩn
                        </button>
                        <button type="button" wire:click="openRejectModal(null, 'reject')" class="btn btn-sm btn-outline-danger">
                            Từ chối
                        </button>
                    @endif
                </div>

                <div class="d-flex gap-2 ms-auto">
                    <button type="button" wire:click="export" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-download me-1"></i> Xuất danh sách
                    </button>
                    <button type="button" wire:click="$set('search', '')" class="btn btn-outline-secondary btn-sm">
                        Xóa tìm kiếm
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-card">
        <div class="table-responsive">
            <table class="table console-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 42px;">
                            <input type="checkbox" class="form-check-input" wire:model.live="selectAll" aria-label="Chọn tất cả">
                        </th>
                        <th wire:click="sortBy('name')" style="cursor: pointer;">
                            Tên sản phẩm
                            @if ($sortField === 'name')
                                <span>{!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}</span>
                            @endif
                        </th>
                        <th wire:click="sortBy('price')" style="cursor: pointer;">
                            Giá
                            @if ($sortField === 'price')
                                <span>{!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}</span>
                            @endif
                        </th>
                        <th>Danh mục</th>
                        <th>Người bán</th>
                        <th wire:click="sortBy('status')" style="cursor: pointer;">
                            Trạng thái
                            @if ($sortField === 'status')
                                <span>{!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}</span>
                            @endif
                        </th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php $st = strtolower($product->status); @endphp
                        <tr wire:key="all-product-{{ $product->id }}">
                            <td>
                                <input type="checkbox" class="form-check-input" wire:model.live="selected"
                                    value="{{ $product->id }}" aria-label="Chọn {{ $product->name }}">
                            </td>
                            <td class="fw-medium">{{ Str::limit($product->name, 42) }}</td>
                            <td class="font-mono fw-semibold">{{ number_format($product->price, 0, ',', '.') }} đ</td>
                            <td>{{ $product->category?->name ?? '—' }}</td>
                            <td>{{ $product->seller?->name ?? '—' }}</td>
                            <td>
                                @if ($st === 'approved')
                                    <span class="status-pill status-pill-success">Đã duyệt</span>
                                @elseif ($st === 'rejected')
                                    <span class="status-pill status-pill-danger">Từ chối</span>
                                @elseif ($st === 'hidden')
                                    <span class="status-pill status-pill-neutral">Đang ẩn</span>
                                @else
                                    <span class="status-pill status-pill-warning">Chờ duyệt</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                    @if ($st === 'pending')
                                        <button type="button" wire:click="openRejectModal({{ $product->id }}, 'approve')"
                                            class="btn btn-primary btn-sm">Duyệt</button>
                                        <button type="button" wire:click="openRejectModal({{ $product->id }}, 'reject')"
                                            class="btn btn-outline-danger btn-sm">Từ chối</button>
                                    @elseif ($st === 'approved')
                                        <button type="button" wire:click="openRejectModal({{ $product->id }}, 'hidden')"
                                            class="btn btn-outline-secondary btn-sm">Ẩn</button>
                                    @elseif (in_array($st, ['rejected', 'hidden']))
                                        <button type="button" wire:click="openRejectModal({{ $product->id }}, 'approve')"
                                            class="btn btn-outline-primary btn-sm">Khôi phục</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Không tìm thấy sản phẩm nào phù hợp.</td>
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
                        @if ($actionType === 'reject')
                            Từ chối sản phẩm
                        @elseif ($actionType === 'hidden')
                            Ẩn sản phẩm
                        @else
                            Duyệt / Khôi phục sản phẩm
                        @endif
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeRejectModal" aria-label="Đóng"></button>
                </div>

                <div class="modal-body">
                    @if ($selectedProductId)
                        <p class="text-muted small mb-3">Mã sản phẩm: <strong class="font-mono">#{{ $selectedProductId }}</strong></p>
                    @endif

                    @if ($actionType === 'approve')
                        <p class="small text-secondary mb-3">
                            Sản phẩm sẽ được chuyển sang trạng thái đã duyệt và hiển thị công khai trên sàn.
                        </p>
                    @else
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
                        <textarea wire:model="reasonNote" class="form-control" rows="3" placeholder="Nhập chi tiết..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" wire:click="closeRejectModal" class="btn btn-outline-secondary">Hủy</button>
                    <button type="button" wire:click="confirmReject"
                        class="btn @if ($actionType == 'approve') btn-primary @elseif ($actionType == 'hidden') btn-secondary @else btn-danger @endif">
                        Xác nhận
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
