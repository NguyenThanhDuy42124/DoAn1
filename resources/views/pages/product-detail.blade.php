@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container">
    <nav aria-label="Breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.list') }}" class="text-decoration-none">Sản phẩm</a></li>
            <li class="breadcrumb-item active text-truncate" style="max-width: 260px;" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    @auth
        @php
            $restrictedStatuses = ['Pending', 'Rejected', 'Hidden'];
        @endphp
        @if (in_array($product->status, $restrictedStatuses) && (auth()->user()->role === 'admin' || auth()->user()->id === $seller->id))
            <div class="surface-card p-3 px-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-warning">
                <span class="fw-semibold text-warning mb-0">
                    <i class="bi bi-eye me-1"></i> Xem trước sản phẩm ({{ $product->status }})
                </span>
                @if (auth()->user()->role === 'admin')
                    @livewire('admin.product-approval', ['productId' => $product->id])
                @elseif (auth()->user()->id === $seller->id)
                    <a href="{{ route('seller.products.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Trở về quản lý sản phẩm
                    </a>
                @endif
            </div>
        @endif
    @endauth

    <div class="row g-4">
        <div class="col-lg-8">
            {{-- Tổng quan sản phẩm --}}
            <div class="surface-card p-4 mb-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        @if ($product && $product->images->count() > 0)
                            <div id="productCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
                                <div class="carousel-inner rounded border" style="background-color: var(--bg-subtle);">
                                    @foreach ($product->images as $index => $image)
                                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                            <div class="ratio ratio-1x1">
                                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                                    class="d-block w-100 h-100 rounded"
                                                    style="object-fit: contain; object-position: center;"
                                                    alt="{{ $product->name }} - ảnh {{ $index + 1 }}">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if ($product->images->count() > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Trước</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Tiếp</span>
                                    </button>
                                @endif
                            </div>

                            @if ($product->images->count() > 1)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($product->images as $index => $image)
                                        <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="{{ $index }}"
                                            class="{{ $loop->first ? 'active' : '' }} border rounded p-1 bg-white"
                                            aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                            aria-label="Ảnh {{ $index + 1 }}"
                                            style="width: 64px; height: 64px;">
                                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                                class="d-block w-100 h-100 rounded" style="object-fit: contain;"
                                                alt="Thumbnail {{ $index + 1 }}">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="ratio ratio-1x1 border rounded" style="background-color: var(--bg-subtle);">
                                <img src="{{ asset('storage/product_images/default.jpg') }}"
                                    class="d-block w-100 h-100 rounded"
                                    style="object-fit: contain; object-position: center;" alt="Ảnh sản phẩm mặc định">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6 d-flex flex-column">
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            @if ($product->brand)
                                <span class="badge bg-light text-dark border">{{ $product->brand->name }}</span>
                            @endif
                            @if ($product->category)
                                <span class="badge bg-light text-secondary border">{{ $product->category->name }}</span>
                            @endif
                        </div>

                        <h1 class="h4 mb-2">{{ $product->name }}</h1>

                        <div class="d-flex align-items-center gap-2 mb-3 small">
                            <span class="text-warning">
                                @php $rating = $product->reviews_avg_rating ?? 0; @endphp
                                @foreach (range(1, 5) as $star)
                                    <i class="bi {{ $rating >= $star ? 'bi-star-fill' : ($rating >= $star - 0.5 ? 'bi-star-half' : 'bi-star') }}"></i>
                                @endforeach
                            </span>
                            <span class="text-muted tabular-nums">({{ $product->reviews_count ?? 0 }} đánh giá)</span>
                        </div>

                        <div class="p-3 rounded mb-3" style="background-color: var(--bg-page); border: 1px solid var(--border-hairline);">
                            <div class="d-flex align-items-baseline gap-2 flex-wrap">
                                <span class="h3 mb-0 font-mono text-primary fw-semibold">
                                    {{ number_format($product->price, 0, ',', '.') }}₫
                                </span>
                                <span class="text-muted text-decoration-line-through font-mono small">
                                    {{ number_format($product->price * 1.1, 0, ',', '.') }}₫
                                </span>
                            </div>
                        </div>

                        <p class="small mb-4">
                            <span class="text-muted">Tình trạng:</span>
                            <span class="{{ $product->stock > 0 ? 'text-success fw-semibold' : 'text-danger fw-semibold' }}">
                                {{ $product->stock > 0 ? 'Còn hàng' : 'Hết hàng' }}
                            </span>
                            @if ($product->stock > 0)
                                <span class="text-muted tabular-nums">({{ $product->stock }} sản phẩm)</span>
                            @endif
                        </p>

                        <div class="mt-auto">
                            @if (Auth::check())
                                @if (empty(Auth::user()->phoneNumber) || empty(Auth::user()->email) || empty(Auth::user()->address))
                                    <a href="{{ route('general.users.edit', Auth::user()->id) }}" class="btn btn-warning w-100">
                                        <i class="bi bi-person-gear me-1"></i> Cập nhật thông tin để mua hàng
                                    </a>
                                @else
                                    @if ($product->stock > 0)
                                        <form id="product-cart-form" action="{{ route('buyer.carts.add') }}" method="POST" class="d-flex flex-column gap-3">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                                            <div class="d-flex align-items-center gap-2">
                                                <label for="quantity" class="form-label mb-0">Số lượng</label>
                                                <input type="number" name="quantity" id="quantity"
                                                    class="form-control form-control-sm font-mono"
                                                    value="1" min="1" max="{{ $product->stock }}"
                                                    style="width: 96px;" required>
                                                <span class="small text-muted tabular-nums">Tối đa {{ $product->stock }}</span>
                                            </div>

                                            <div class="d-grid gap-2">
                                                <button type="submit" class="btn btn-primary py-2">
                                                    <i class="bi bi-bag-plus me-2"></i> Thêm vào giỏ hàng
                                                </button>
                                                <button type="submit" class="btn btn-dark py-2"
                                                    formaction="{{ route('buyer.carts.store') }}" formmethod="POST">
                                                    <i class="bi bi-lightning me-2"></i> Mua ngay
                                                </button>
                                            </div>
                                        </form>

                                        <script>
                                            (function() {
                                                const form = document.getElementById('product-cart-form');
                                                if (!form) return;
                                                const qtyInput = document.getElementById('quantity');
                                                const max = Number(@json($product->stock));
                                                form.addEventListener('submit', function(e) {
                                                    const qty = Number(qtyInput.value) || 0;
                                                    if (qty < 1 || qty > max) {
                                                        e.preventDefault();
                                                        alert('Số lượng không hợp lệ.');
                                                        return;
                                                    }
                                                    form.querySelectorAll('button[type="submit"]').forEach(b => b.disabled = true);
                                                });
                                            })();
                                        </script>
                                    @else
                                        <button class="btn btn-secondary w-100" disabled>Hết hàng</button>
                                    @endif
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2">
                                    <i class="bi bi-bag-plus me-2"></i> Đăng nhập để mua hàng
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if (session()->has('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif

            {{-- Mô tả --}}
            <div class="surface-card mb-4">
                <div class="card-header">Mô tả sản phẩm</div>
                <div class="card-body product-description text-secondary">
                    {!! nl2br($product->description) !!}
                </div>
            </div>

            {{-- Thông số kỹ thuật --}}
            <div class="surface-card mb-4">
                <div class="card-header">Thông số kỹ thuật</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tbody>
                            @php
                                $productData = $product->attributes ?? [];
                                $hasData = false;
                            @endphp

                            @foreach ($specs as $spec)
                                @php
                                    $value = $productData[$spec->id] ?? $productData[(string) $spec->id] ?? $productData[$spec->name] ?? null;
                                @endphp

                                @if (!empty($value))
                                    @php $hasData = true; @endphp
                                    <tr>
                                        <th class="text-secondary fw-medium" style="width: 34%; background-color: var(--bg-page);">
                                            {{ $spec->name }}
                                        </th>
                                        <td>
                                            {{ $value }}
                                            @if (!empty($spec->unit))
                                                <span class="text-muted small">({{ $spec->unit }})</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach

                            @if (!$hasData)
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">
                                        Chưa cập nhật thông số kỹ thuật.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Đánh giá --}}
            <div class="surface-card" id="reviews">
                <div class="card-header">Đánh giá sản phẩm</div>
                <div class="card-body">
                    @if ($product->reviews_count > 0)
                        <div class="d-flex flex-wrap align-items-center gap-4 pb-4 mb-4 border-bottom">
                            <div>
                                <div class="h2 mb-1 font-mono fw-semibold">
                                    {{ number_format($product->reviews_avg_rating, 1) }}<span class="fs-5 text-muted">/5</span>
                                </div>
                                <div class="text-warning small">
                                    @php $avg_rating = $product->reviews_avg_rating; @endphp
                                    @foreach (range(1, 5) as $star)
                                        <i class="bi {{ $avg_rating >= $star ? 'bi-star-fill' : ($avg_rating >= $star - 0.5 ? 'bi-star-half' : 'bi-star') }}"></i>
                                    @endforeach
                                </div>
                            </div>
                            <div class="text-muted small tabular-nums">
                                Dựa trên {{ $product->reviews_count }} lượt đánh giá từ người mua.
                            </div>
                        </div>
                    @endif

                    <div class="review-list">
                        @forelse ($reviews as $review)
                            <div class="d-flex gap-3 {{ $review->is_hidden ? 'opacity-75 bg-light p-3 rounded border border-warning' : '' }}">
                                <img src="{{ $review->buyer && $review->buyer->img ? asset('storage/' . $review->buyer->img) : asset('storage/profile_images/default.jpg') }}"
                                    alt="{{ $review->buyer->name ?? 'Người dùng' }}"
                                    class="rounded-circle flex-shrink-0"
                                    style="width: 44px; height: 44px; object-fit: cover;">

                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <div class="fw-semibold">
                                                {{ $review->buyer->name ?? 'Người dùng' }}
                                                @if ($review->is_hidden)
                                                    <span class="badge bg-warning text-dark ms-1">Đang ẩn</span>
                                                @endif
                                            </div>
                                            <div class="text-warning small mb-1">
                                                @foreach (range(1, 5) as $star)
                                                    <i class="bi {{ $review->rating >= $star ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                @endforeach
                                            </div>
                                        </div>

                                        @if (auth()->check() && auth()->id() === $review->buyer_id)
                                            <form action="{{ route('reviews.toggleHidden', $review->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi {{ $review->is_hidden ? 'bi-eye' : 'bi-eye-slash' }} me-1"></i>
                                                    {{ $review->is_hidden ? 'Hiện lại' : 'Ẩn' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    <p class="mb-1" style="white-space: pre-wrap;">{{ $review->comment }}</p>
                                    <small class="text-muted tabular-nums">{{ $review->created_at->format('d/m/Y H:i') }}</small>

                                    @if ($review->reply)
                                        <div class="d-flex gap-2 mt-3 p-3 rounded" style="background-color: var(--bg-page);">
                                            <img src="{{ $seller->img ? asset('storage/' . $seller->img) : asset('storage/profile_images/default.jpg') }}"
                                                alt="{{ $seller->shop_name }}" class="rounded-circle flex-shrink-0"
                                                style="width: 34px; height: 34px; object-fit: cover;">
                                            <div>
                                                <div class="fw-semibold small mb-1">
                                                    {{ $seller->shop_name }}
                                                    <span class="badge bg-light text-secondary border ms-1">Người bán</span>
                                                </div>
                                                <p class="mb-0 small" style="white-space: pre-wrap;">{{ $review->reply }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($review->buyer_additional_feedback)
                                        <div class="d-flex gap-2 mt-2 p-3 rounded border">
                                            <img src="{{ $review->buyer && $review->buyer->img ? asset('storage/' . $review->buyer->img) : asset('storage/profile_images/default.jpg') }}"
                                                alt="{{ $review->buyer->name ?? 'Người dùng' }}" class="rounded-circle flex-shrink-0"
                                                style="width: 34px; height: 34px; object-fit: cover;">
                                            <div>
                                                <div class="fw-semibold small mb-1">
                                                    {{ $review->buyer->name ?? 'Người dùng' }}
                                                    <span class="badge bg-light text-dark border ms-1">Phản hồi bổ sung</span>
                                                </div>
                                                <p class="mb-0 small" style="white-space: pre-wrap;">{{ $review->buyer_additional_feedback }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @if (!$loop->last)
                                <hr class="my-4">
                            @endif
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-chat-square-text fs-3 d-block mb-2"></i>
                                <p class="mb-0">Chưa có đánh giá nào cho sản phẩm này.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4 d-flex justify-content-center">
                        {{ $reviews->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>

        <aside class="col-lg-4">
            {{-- Thông tin gian hàng --}}
            <div class="surface-card p-4 mb-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="shop-avatar-wrapper">
                        <img src="{{ $seller->img ? asset('storage/' . $seller->img) : asset('storage/profile_images/default.jpg') }}"
                            alt="{{ $seller->shop_name }}" class="shop-avatar-img">
                        <span class="verified-badge" title="Đã xác minh"><i class="bi bi-patch-check-fill"></i></span>
                    </div>
                    <div class="min-w-0 flex-grow-1">
                        <h2 class="h6 mb-1 text-truncate">{{ $seller->shop_name }}</h2>
                        <a href="/shop/{{ $seller->id }}" class="btn btn-outline-primary btn-sm">
                            Xem gian hàng
                        </a>
                    </div>
                </div>

                <div class="pt-3 border-top small text-muted d-flex flex-column gap-2">
                    <div><i class="bi bi-geo-alt me-2"></i>{{ $seller->address ?? 'Chưa cập nhật địa chỉ' }}</div>
                    <div class="tabular-nums"><i class="bi bi-calendar3 me-2"></i>Tham gia: {{ $seller->created_at->format('d/m/Y') }}</div>
                </div>
            </div>

            {{-- Sản phẩm liên quan --}}
            <div class="surface-card sticky-top overflow-hidden" style="top: 88px;">
                <div class="card-header">Sản phẩm liên quan</div>
                <div class="list-group list-group-flush">
                    @forelse ($relatedProducts as $related)
                        <a href="{{ route('products.detail', ['id' => $related->id]) }}" class="list-group-item list-group-item-action p-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $related->images->isNotEmpty() ? asset('storage/' . $related->images->first()->image_path) : asset('storage/product_images/default.jpg') }}"
                                    alt="{{ $related->name }}" class="rounded border flex-shrink-0"
                                    style="width: 56px; height: 56px; object-fit: cover;">
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-medium text-truncate text-dark small mb-1">{{ $related->name }}</div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="font-mono fw-semibold text-primary small">
                                            {{ number_format($related->price, 0, ',', '.') }}₫
                                        </span>
                                        @if ($related->stock == 0)
                                            <span class="badge bg-light text-muted border">Hết hàng</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted small">
                            Không có sản phẩm liên quan.
                        </div>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
