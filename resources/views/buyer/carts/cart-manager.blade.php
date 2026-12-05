<div>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    <div class="account-card">
        <div class="card-header">
            <h2 class="h5 mb-0">Giỏ hàng của tôi</h2>
        </div>

        @if (empty($cartItems))
            <div class="card-body empty-state">
                <i class="bi bi-cart d-block"></i>
                <h3 class="h5 text-dark mt-2">Giỏ hàng đang trống</h3>
                <p class="text-muted small mb-3">Hãy quay lại danh sách sản phẩm để chọn thiết bị phù hợp.</p>
                <a href="{{ route('products.list') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Tiếp tục mua hàng
                </a>
            </div>
        @else
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 48px;"></th>
                                <th colspan="2">Sản phẩm</th>
                                <th class="text-end" style="width: 15%;">Đơn giá</th>
                                <th class="text-center" style="width: 14%;">Số lượng</th>
                                <th class="text-end" style="width: 15%;">Thành tiền</th>
                                <th class="text-center" style="width: 72px;">Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($groupedItems as $sellerId => $items)
                                @php
                                    $firstItem = $items->first();
                                    $shopName = $firstItem['product']['seller']['shop_name']
                                        ?? $firstItem['product']['seller']['name']
                                        ?? 'Shop #' . $sellerId;
                                @endphp

                                <tr style="background-color: var(--bg-page);">
                                    <td colspan="7" class="py-2 px-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-shop text-primary"></i>
                                            <a href="{{ route('shop.show', ['id' => $sellerId]) }}"
                                                class="text-decoration-none fw-semibold text-dark">
                                                {{ $shopName }}
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                @foreach ($items as $item)
                                    @php
                                        $maxStock = $item['product']['stock'];
                                        $outOfStock = $maxStock == 0;
                                        $itemTotal = $item['price'] * ($quantities[$item['id']] ?? 0);
                                    @endphp

                                    <tr wire:key="cart-item-{{ $item['id'] }}" class="{{ $outOfStock ? 'table-danger' : '' }}">
                                        <td class="text-center">
                                            <input type="checkbox"
                                                class="form-check-input"
                                                wire:model.live="selectedItems"
                                                value="{{ $item['id'] }}"
                                                aria-label="Chọn {{ $item['product']['name'] }}"
                                                {{ $outOfStock ? 'disabled' : '' }}>
                                        </td>

                                        <td style="width: 76px;">
                                            <img src="{{ !empty($item['product']['images'])
                                                ? asset('storage/' . $item['product']['images'][0]['image_path'])
                                                : asset('storage/product_images/default.jpg') }}"
                                                alt="{{ $item['product']['name'] }}"
                                                class="rounded border"
                                                style="width: 56px; height: 56px; object-fit: cover;">
                                        </td>

                                        <td>
                                            <a href="{{ route('products.detail', ['id' => $item['product']['id']]) }}"
                                                class="text-decoration-none text-dark fw-medium">
                                                {{ $item['product']['name'] }}
                                            </a>
                                            @if ($outOfStock)
                                                <div class="mt-1"><span class="badge bg-danger">Hết hàng</span></div>
                                            @endif
                                        </td>

                                        <td class="text-end font-mono">{{ number_format($item['price'], 0, ',', '.') }}₫</td>

                                        <td>
                                            @if (!$outOfStock)
                                                <input type="number"
                                                    wire:model.live.debounce.500ms="quantities.{{ $item['id'] }}"
                                                    min="1"
                                                    max="{{ $maxStock }}"
                                                    class="form-control form-control-sm mx-auto text-center font-mono"
                                                    style="width: 72px;">
                                            @endif
                                        </td>

                                        <td class="text-end font-mono fw-semibold">{{ number_format($itemTotal, 0, ',', '.') }}₫</td>

                                        <td class="text-center">
                                            <button type="button" wire:click="removeItem({{ $item['id'] }})"
                                                class="btn btn-sm btn-link text-danger" aria-label="Xóa sản phẩm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 sticky-bottom border-top" style="bottom: 0; z-index: 100;">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('products.list') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Tiếp tục mua hàng
                    </a>

                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" id="selectAllCheckbox" wire:model.live="selectAll">
                        <label class="form-check-label small" for="selectAllCheckbox">Chọn tất cả</label>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between justify-content-md-end gap-3">
                    <div class="text-end">
                        <div class="small text-muted tabular-nums">Tổng ({{ count($selectedItems) }} sản phẩm)</div>
                        <div class="h5 mb-0 font-mono text-primary fw-semibold">{{ number_format($this->totalPrice, 0, ',', '.') }}₫</div>
                    </div>
                    <button type="button" wire:click="checkout" class="btn btn-primary px-4 py-2" @if (empty($selectedItems)) disabled @endif>
                        Thanh toán
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>
