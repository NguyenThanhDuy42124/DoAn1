<div class="container py-3">
    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="surface-card overflow-hidden">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-funnel"></i>
                    <span>Bộ lọc</span>
                </div>

                <div class="card-body p-0">
                    <div class="p-3 border-bottom">
                        <h6 class="fw-semibold mb-3">Khoảng giá</h6>
                        <div class="d-grid gap-2 mb-3">
                            <button type="button" class="btn btn-sm text-start {{ $priceRange == '0-5000000' ? 'btn-primary' : 'btn-outline-primary' }}"
                                wire:click="setPrice('0-5000000')">Dưới 5 triệu</button>
                            <button type="button" class="btn btn-sm text-start {{ $priceRange == '5000000-10000000' ? 'btn-primary' : 'btn-outline-primary' }}"
                                wire:click="setPrice('5000000-10000000')">5 - 10 triệu</button>
                            <button type="button" class="btn btn-sm text-start {{ $priceRange == '10000000-20000000' ? 'btn-primary' : 'btn-outline-primary' }}"
                                wire:click="setPrice('10000000-20000000')">10 - 20 triệu</button>
                            <button type="button" class="btn btn-sm text-start {{ $priceRange == '20000000-999999999' ? 'btn-primary' : 'btn-outline-primary' }}"
                                wire:click="setPrice('20000000-999999999')">Trên 20 triệu</button>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" class="form-control form-control-sm font-mono" placeholder="Tối thiểu" wire:model.live.debounce.800ms="minPrice">
                            <span class="text-muted">-</span>
                            <input type="number" class="form-control form-control-sm font-mono" placeholder="Tối đa" wire:model.live.debounce.800ms="maxPrice">
                        </div>
                    </div>

                    <div class="p-3 border-bottom">
                        <h6 class="fw-semibold mb-2">Thương hiệu</h6>
                        <div style="max-height: 200px; overflow-y: auto;">
                            @foreach ($categoryBrands as $brand)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox"
                                        value="{{ $brand->id }}"
                                        wire:model.live="selectedBrands"
                                        id="brand-{{ $brand->id }}">
                                    <label class="form-check-label" for="brand-{{ $brand->id }}">
                                        {{ $brand->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @foreach ($filterableAttributes as $attribute)
                        <div class="p-3 border-bottom">
                            <h6 class="fw-semibold mb-2">{{ $attribute->name }}</h6>
                            <div class="d-flex flex-column gap-1">
                                @foreach ($attribute->options as $option)
                                    @php
                                        $val = $option->value;
                                        $label = $option->label ? $option->label : $val;
                                    @endphp
                                    <div class="form-check" wire:key="attr-{{ $attribute->id }}-opt-{{ $option->id }}">
                                        <input class="form-check-input" type="checkbox"
                                            value="{{ $val }}"
                                            wire:model.live="selectedAttributes.{{ $attribute->id }}"
                                            id="opt-{{ $option->id }}">
                                        <label class="form-check-label" for="opt-{{ $option->id }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <div class="p-3">
                        <button type="button" class="btn btn-outline-danger btn-sm w-100" wire:click="$set('selectedAttributes', [])">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Xóa bộ lọc thuộc tính
                        </button>
                    </div>
                </div>
            </div>
        </aside>

        <div class="col-lg-9">
            <div wire:loading class="alert alert-info w-100 mb-3 small">
                <i class="bi bi-arrow-repeat me-2"></i> Đang cập nhật danh sách sản phẩm...
            </div>

            <div class="row g-3">
                @forelse ($products as $product)
                    <div class="col-6 col-md-4">
                        <article class="modern-product-card">
                            <a href="{{ route('products.detail', ['id' => $product->id]) }}" class="text-decoration-none">
                                <div class="product-img-wrapper">
                                    @if ($product->original_price && $product->original_price > $product->price)
                                        <span class="modern-discount-badge">
                                            -{{ round(100 - ($product->price / $product->original_price) * 100) }}%
                                        </span>
                                    @endif
                                    <img src="{{ $product->images->isNotEmpty()
                                        ? asset('storage/' . $product->images->first()->image_path)
                                        : asset('storage/product_images/default.jpg') }}"
                                        alt="{{ $product->name }}" class="modern-product-img">
                                </div>
                            </a>

                            <div class="product-body">
                                <a href="{{ route('products.detail', ['id' => $product->id]) }}" class="text-decoration-none">
                                    <h5 class="product-title" title="{{ $product->name }}">{{ $product->name }}</h5>
                                </a>

                                <div class="product-meta-row">
                                    <span class="badge bg-light text-dark border fw-normal">
                                        {{ Str::limit($product->category->name ?? 'Khác', 12) }}
                                    </span>
                                    <span class="text-truncate">{{ $product->brand->name ?? '' }}</span>
                                </div>

                                <div class="mt-auto d-flex align-items-baseline flex-wrap gap-2">
                                    <span class="product-price-highlight">{{ number_format($product->price, 0, ',', '.') }}₫</span>
                                    @if ($product->original_price > $product->price)
                                        <span class="product-price-old">{{ number_format($product->original_price, 0, ',', '.') }}₫</span>
                                    @endif
                                </div>
                            </div>

                            <div class="product-footer">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('products.detail', ['id' => $product->id]) }}"
                                        class="btn btn-outline-primary btn-action-sm d-inline-flex align-items-center justify-content-center"
                                        title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <div class="flex-grow-1">
                                        @if (Auth::check())
                                            @if (empty(Auth::user()->phoneNumber) || empty(Auth::user()->address))
                                                <a href="{{ route('general.users.edit', Auth::user()->id) }}"
                                                    class="btn btn-warning btn-action-sm w-100">
                                                    <i class="bi bi-person-gear me-1"></i> Cập nhật
                                                </a>
                                            @else
                                                @if ($product->stock > 0)
                                                    <form action="{{ route('buyer.carts.add') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <button type="submit" class="btn btn-primary btn-action-sm w-100">
                                                            <i class="bi bi-bag-plus me-1"></i>
                                                            <span class="d-none d-sm-inline">Thêm vào giỏ</span>
                                                            <span class="d-inline d-sm-none">Thêm giỏ</span>
                                                        </button>
                                                    </form>
                                                @else
                                                    <button class="btn btn-secondary btn-action-sm w-100" disabled>Hết hàng</button>
                                                @endif
                                            @endif
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-primary btn-action-sm w-100">
                                                <i class="bi bi-bag-plus me-1"></i>
                                                <span class="d-none d-sm-inline">Thêm vào giỏ</span>
                                                <span class="d-inline d-sm-none">Thêm giỏ</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="surface-card empty-state">
                            <i class="bi bi-inbox d-block"></i>
                            <p class="mt-2 mb-0 text-muted">Không tìm thấy sản phẩm phù hợp với bộ lọc.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
