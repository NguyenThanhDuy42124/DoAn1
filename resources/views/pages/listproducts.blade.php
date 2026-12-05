@extends('layouts.app')
@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Danh sách sản phẩm</h1>
            <p class="text-muted small mb-0">Lọc theo từ khóa, mức giá, thương hiệu và danh mục</p>
        </div>
    </div>

    <div class="filter-section">
        <form action="{{ route('products.list') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-4">
                    <label for="search" class="form-label">Tìm kiếm sản phẩm</label>
                    <input type="text" class="form-control" id="search" name="search"
                        placeholder="Nhập tên sản phẩm" value="{{ request('search') }}">
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label for="price_range" class="form-label">Khoảng giá</label>
                    <select class="form-select" name="price_range" id="price_range">
                        <option value="">Tất cả</option>
                        <option value="0-5000000" {{ request('price_range') == '0-5000000' ? 'selected' : '' }}>Dưới 5 triệu</option>
                        <option value="5000000-10000000" {{ request('price_range') == '5000000-10000000' ? 'selected' : '' }}>5 - 10 triệu</option>
                        <option value="10000000-20000000" {{ request('price_range') == '10000000-20000000' ? 'selected' : '' }}>10 - 20 triệu</option>
                        <option value="20000000-" {{ request('price_range') == '20000000-' ? 'selected' : '' }}>Trên 20 triệu</option>
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label for="brand" class="form-label">Thương hiệu</label>
                    <select class="form-select" name="brand" id="brand">
                        <option value="">Tất cả</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label for="category" class="form-label">Danh mục</label>
                    <select class="form-select" name="category" id="category">
                        <option value="">Tất cả</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-lg-2">
                    <div class="form-check mb-2 small">
                        <input class="form-check-input" type="checkbox" name="in_stock" id="in_stock" {{ request('in_stock') ? 'checked' : '' }}>
                        <label class="form-check-label text-muted" for="in_stock">Chỉ còn hàng</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i> Áp dụng
                    </button>
                </div>
            </div>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    <div class="row g-3">
        @forelse ($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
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
                                {{ Str::limit($product->category->name ?? 'Khác', 14) }}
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
                                title="Xem chi tiết" aria-label="Xem {{ $product->name }}">
                                <i class="bi bi-eye"></i>
                            </a>

                            <div class="flex-grow-1">
                                @if (Auth::check())
                                    @if (empty(Auth::user()->phoneNumber) || empty(Auth::user()->address))
                                        <a href="{{ route('general.users.edit', Auth::user()->id) }}"
                                            class="btn btn-warning btn-action-sm w-100" title="Cập nhật thông tin">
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
                    <h2 class="h5 text-muted">Không tìm thấy sản phẩm phù hợp</h2>
                    <p class="text-muted small mb-3">Hãy thử thay đổi bộ lọc hoặc từ khóa tìm kiếm khác.</p>
                    <a href="{{ route('products.list') }}" class="btn btn-outline-primary btn-sm">Xóa bộ lọc</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-5 pt-4 border-top d-md-flex justify-content-between align-items-center">
        <div class="text-center text-md-start mb-3 mb-md-0 text-muted small tabular-nums">
            @if ($products->total() > 0)
                Hiển thị <strong>{{ $products->firstItem() }}</strong> - <strong>{{ $products->lastItem() }}</strong>
                trong tổng số <strong>{{ $products->total() }}</strong> sản phẩm
            @endif
        </div>

        <div class="d-flex justify-content-center justify-content-md-end storefront-pagination">
            {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
