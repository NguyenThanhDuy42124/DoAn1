@extends('layouts.app')

@section('content')
    @livewire('main-page')

    <div class="container">
        {{-- Danh mục sản phẩm --}}
        <section class="section-block category-section pt-0 pb-0">
            <div class="section-header-row">
                <div>
                    <h2 class="section-heading">Danh mục sản phẩm</h2>
                    <p class="section-subheading">Chọn nhóm thiết bị để lọc nhanh theo thương hiệu và mức giá</p>
                </div>
                <a href="{{ route('products.list') }}" class="section-link">
                    <span>Xem tất cả sản phẩm</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-3">
                @php
                    $categories = app(App\Http\Controllers\CategoryController::class)->getCategories();
                    $catIcons = ['bi-phone', 'bi-smartwatch', 'bi-headphones', 'bi-usb-plug'];
                @endphp

                @foreach ($categories as $index => $cat)
                    <div class="col-6 col-lg-3">
                        <a href="{{ route('products.list', ['category' => $cat->id]) }}" class="modern-cat-card">
                            <span class="cat-icon-placeholder" aria-hidden="true">
                                <i class="bi {{ $catIcons[$index % count($catIcons)] }}"></i>
                            </span>
                            <div class="min-w-0">
                                <h6>{{ $cat->name }}</h6>
                                <div class="cat-meta">Khám phá ngay</div>
                            </div>
                            <i class="bi bi-arrow-right cat-arrow" aria-hidden="true"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Sản phẩm nổi bật --}}
        <section class="section-block">
            <div class="section-header-row">
                <div>
                    <h2 class="section-heading">Sản phẩm nổi bật</h2>
                    <p class="section-subheading">Sắp xếp theo thời gian đăng, lượt mua hoặc điểm đánh giá</p>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="btn-group" role="group" aria-label="Sắp xếp sản phẩm">
                        <a href="{{ route('home', ['sort' => 'newest']) }}"
                            class="btn btn-sm {{ request('sort') == 'newest' || !request('sort') ? 'btn-primary' : 'btn-outline-primary' }}">Mới nhất</a>
                        <a href="{{ route('home', ['sort' => 'best_seller']) }}"
                            class="btn btn-sm {{ request('sort') == 'best_seller' ? 'btn-primary' : 'btn-outline-primary' }}">Bán chạy</a>
                        <a href="{{ route('home', ['sort' => 'top_rated']) }}"
                            class="btn btn-sm {{ request('sort') == 'top_rated' ? 'btn-primary' : 'btn-outline-primary' }}">Đánh giá cao</a>
                    </div>
                    <a href="{{ route('products.list') }}" class="section-link text-nowrap">
                        <span>Xem tất cả</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="row g-3">
                @forelse ($products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <article class="modern-product-card">
                            <a href="{{ route('products.detail', ['id' => $product->id]) }}" class="text-decoration-none text-dark">
                                <div class="product-img-wrapper">
                                    @if ($product->original_price && $product->original_price > $product->price)
                                        <span class="modern-discount-badge">
                                            -{{ round(100 - ($product->price / $product->original_price) * 100) }}%
                                        </span>
                                    @endif

                                    <img src="{{ $product->images->isNotEmpty() ? asset('storage/' . $product->images->first()->image_path) : asset('storage/product_images/default.jpg') }}"
                                        alt="{{ $product->name }}" class="modern-product-img">
                                </div>
                            </a>

                            <div class="product-body">
                                <a href="{{ route('products.detail', ['id' => $product->id]) }}" class="text-decoration-none">
                                    <h3 class="product-title" title="{{ $product->name }}">{{ $product->name }}</h3>
                                </a>

                                <div class="product-meta-row">
                                    <span class="text-truncate">{{ $product->brand->name ?? 'Phổ thông' }}</span>

                                    @if (request('sort') == 'top_rated' && isset($product->reviews_avg_rating))
                                        <span class="tabular-nums text-warning fw-medium">
                                            <i class="bi bi-star-fill"></i> {{ round($product->reviews_avg_rating, 1) }}
                                        </span>
                                    @elseif (request('sort') == 'best_seller' && isset($product->order_items_sum_quantity))
                                        <span class="tabular-nums text-success fw-medium">
                                            Đã bán {{ $product->order_items_sum_quantity }}
                                        </span>
                                    @else
                                        <span class="tabular-nums">Kho: {{ $product->stock }}</span>
                                    @endif
                                </div>

                                <div class="mt-auto d-flex align-items-baseline flex-wrap gap-2">
                                    <span class="product-price-highlight">
                                        {{ number_format($product->price, 0, ',', '.') }}₫
                                    </span>
                                    @if ($product->original_price > $product->price)
                                        <span class="product-price-old">
                                            {{ number_format($product->original_price, 0, ',', '.') }}₫
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="product-footer">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('products.detail', ['id' => $product->id]) }}"
                                        class="btn btn-outline-primary btn-action-sm d-inline-flex align-items-center justify-content-center"
                                        title="Xem chi tiết" aria-label="Xem {{ $product->name }}">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <div class="flex-grow-1">
                                        @if (Auth::check())
                                            @if (empty(Auth::user()->phoneNumber) || empty(Auth::user()->address))
                                                <a href="{{ route('general.users.edit', Auth::user()->id) }}"
                                                    class="btn btn-warning btn-action-sm w-100"
                                                    title="Cập nhật thông tin để mua hàng">
                                                    <i class="bi bi-person-gear me-1"></i> Cập nhật
                                                </a>
                                            @else
                                                @if ($product->stock > 0)
                                                    <form action="{{ route('buyer.carts.store') }}" method="POST">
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
                            <i class="bi bi-box-seam d-block"></i>
                            <p class="mb-0">Chưa có sản phẩm nào phù hợp.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Top cửa hàng uy tín --}}
        <section class="section-block">
            <div class="section-header-row">
                <div>
                    <h2 class="section-heading">Cửa hàng uy tín</h2>
                    <p class="section-subheading">Các gian hàng đối tác đang hoạt động trên sàn</p>
                </div>
            </div>

            <div class="row g-3">
                @forelse ($shops as $shop)
                    <div class="col-12 col-md-6">
                        <div class="modern-shop-card">
                            <div class="shop-avatar-wrapper">
                                <img src="{{ !empty($shop->img) ? asset('storage/' . $shop->img) : asset('storage/profile_images/default.jpg') }}"
                                    alt="{{ $shop->shop_name ?? $shop->name }}" class="shop-avatar-img">
                                <span class="verified-badge" title="Đã xác minh">
                                    <i class="bi bi-patch-check-fill"></i>
                                </span>
                            </div>

                            <div class="flex-grow-1 min-w-0">
                                <h3 class="shop-name text-truncate">{{ $shop->shop_name }}</h3>
                                <p class="small mb-0 text-muted tabular-nums">
                                    @if ($shop->seller_reviews_avg_rating)
                                        <span class="text-warning fw-medium">
                                            <i class="bi bi-star-fill"></i> {{ round($shop->seller_reviews_avg_rating, 1) }}
                                        </span>
                                        <span>/ 5.0</span>
                                    @else
                                        <span>Chưa có đánh giá</span>
                                    @endif
                                </p>
                            </div>

                            <a href="{{ route('shop.show', ['id' => $shop->id]) }}"
                                class="btn btn-outline-primary btn-sm btn-shop-view flex-shrink-0">
                                Xem gian hàng <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="surface-card empty-state">
                            <p class="mb-0">Chưa có cửa hàng nổi bật nào.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Khám phá nhanh --}}
        <section class="section-block">
            <div class="row g-3">
                <div class="col-md-6">
                    <a href="{{ route('products.list') }}" class="surface-card p-4 d-flex align-items-center justify-content-between text-decoration-none text-dark h-100">
                        <div>
                            <h3 class="h5 mb-1">Bộ lọc thông số chi tiết</h3>
                            <p class="small text-muted mb-0">Tìm theo mức giá, thương hiệu và tình trạng còn hàng</p>
                        </div>
                        <span class="btn btn-outline-primary btn-sm flex-shrink-0 ms-3">Lọc sản phẩm</span>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('home', ['sort' => 'best_seller']) }}" class="surface-card p-4 d-flex align-items-center justify-content-between text-decoration-none text-dark h-100">
                        <div>
                            <h3 class="h5 mb-1">Sản phẩm bán chạy trên sàn</h3>
                            <p class="small text-muted mb-0">Xem các thiết bị được nhiều người mua chọn nhất</p>
                        </div>
                        <span class="btn btn-outline-primary btn-sm flex-shrink-0 ms-3">Xem ngay</span>
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection
