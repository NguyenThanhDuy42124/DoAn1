@extends('layouts.app')

@section('title', $shop->shop_name ?? 'Gian hàng')

@section('content')
<div class="container">
    <section class="surface-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-center gap-4">
            <img src="{{ !empty($shop->img) ? asset('storage/' . $shop->img) : asset('storage/profile_images/default.jpg') }}"
                alt="{{ $shop->shop_name ?? $shop->name }}" class="rounded-circle border flex-shrink-0"
                style="width: 96px; height: 96px; object-fit: cover;">

            <div class="text-center text-md-start flex-grow-1 min-w-0">
                <h1 class="h3 mb-1 text-truncate">{{ $shop->shop_name }}</h1>
                <p class="text-muted small mb-3 tabular-nums">Tham gia từ {{ $shop->created_at->format('d/m/Y') }}</p>

                <form action="{{ route('seller.follow.toggle', $shop->id) }}" method="POST" class="d-inline-block">
                    @csrf
                    @if (Auth::check())
                        @if (Auth::id() != $shop->id)
                            @if ($isFollowing)
                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-check2 me-1"></i> Đang theo dõi
                                </button>
                            @else
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i> Theo dõi gian hàng
                                </button>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Theo dõi gian hàng
                        </a>
                    @endif
                </form>
            </div>

            <div class="d-flex gap-4 text-center border-top border-md-0 pt-3 pt-md-0">
                <div class="px-2">
                    <div class="h4 mb-0 font-mono tabular-nums">{{ $totalProductCount }}</div>
                    <div class="text-muted small">Sản phẩm</div>
                </div>
                <div class="px-2">
                    <div class="h4 mb-0 font-mono tabular-nums">
                        {{ $shopRating ? number_format($shopRating, 1) : 'Mới' }}
                        <i class="bi bi-star-fill text-warning fs-6"></i>
                    </div>
                    <div class="text-muted small tabular-nums">Đánh giá ({{ $shopReviewCount }})</div>
                </div>
                <div class="px-2">
                    <div class="h4 mb-0 font-mono tabular-nums">{{ $followerCount }}</div>
                    <div class="text-muted small">Theo dõi</div>
                </div>
            </div>
        </div>
    </section>

    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="surface-card sticky-top overflow-hidden" style="top: 88px;">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-list-ul"></i>
                    <span>Danh mục</span>
                </div>
                <div class="list-group list-group-flush p-2">
                    <a href="{{ route('shop.show', array_merge(['id' => $shop->id], request()->except('category', 'page'))) }}"
                        class="list-group-item list-group-item-action rounded border-0 mb-1 {{ !$selectedCategory ? 'active' : '' }}"
                        aria-current="{{ !$selectedCategory ? 'true' : 'false' }}">
                        Tất cả sản phẩm
                    </a>

                    @foreach ($categories as $category)
                        <a href="{{ route('shop.show', array_merge(['id' => $shop->id], request()->query(), ['category' => $category->id, 'page' => 1])) }}"
                            class="list-group-item list-group-item-action rounded border-0 mb-1 {{ (int) $selectedCategory === $category->id ? 'active' : '' }}"
                            aria-current="{{ (int) $selectedCategory === $category->id ? 'true' : 'false' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>

        <div class="col-lg-9">
            <div class="surface-card p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="fw-medium small text-muted">Sắp xếp theo</span>
                <div class="nav nav-pills gap-1" role="tablist">
                    <a class="nav-link btn-sm py-1 px-3 {{ $sort === 'newest' ? 'active' : '' }}"
                        href="{{ route('shop.show', array_merge(['id' => $shop->id], request()->query(), ['sort' => 'newest'])) }}">
                        Mới nhất
                    </a>

                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle btn-sm py-1 px-3 {{ in_array($sort, ['price_asc', 'price_desc']) ? 'active' : '' }}"
                            data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                            Giá
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item {{ $sort === 'price_asc' ? 'active' : '' }}"
                                    href="{{ route('shop.show', array_merge(['id' => $shop->id], request()->query(), ['sort' => 'price_asc'])) }}">
                                    Giá: Thấp đến cao
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ $sort === 'price_desc' ? 'active' : '' }}"
                                    href="{{ route('shop.show', array_merge(['id' => $shop->id], request()->query(), ['sort' => 'price_desc'])) }}">
                                    Giá: Cao đến thấp
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <section class="shop-products">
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
                                        <h2 class="product-title" title="{{ $product->name }}">{{ $product->name }}</h2>
                                    </a>

                                    <div class="product-meta-row">
                                        <span class="badge bg-light text-dark border fw-normal">
                                            {{ Str::limit($product->category->name ?? 'Khác', 12) }}
                                        </span>
                                        <span class="tabular-nums">Kho: {{ $product->stock }}</span>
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
                                                @if (empty(Auth::user()->phoneNumber) || empty(Auth::user()->email) || empty(Auth::user()->address))
                                                    <a href="{{ route('general.users.edit', Auth::user()->id) }}"
                                                        class="btn btn-warning btn-action-sm w-100">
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
                                <p class="mt-2 mb-0">Cửa hàng này chưa có sản phẩm nào.</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="mt-5 d-flex justify-content-center">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
