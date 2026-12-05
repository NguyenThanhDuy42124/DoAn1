@extends('layouts.SellerDashBoard')

@section('title', 'Quản lý sản phẩm — DDK Mobile Market')

@section('content')
    <div class="container-fluid px-0">
        <div class="dashboard-page-header">
            <div>
                <h1 class="dashboard-page-title">Sản phẩm của cửa hàng</h1>
                <p class="dashboard-page-subtitle">Quản lý danh sách thiết bị đang bán, chờ duyệt hoặc nhập hàng loạt.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('seller.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-speedometer2 me-1"></i> Tổng quan
                </a>
                <a href="{{ route('seller.stock.history') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left-right me-1"></i> Quản lý kho
                </a>
                <a href="{{ route('products.import') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> Nhập Excel
                </a>
                <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Thêm sản phẩm
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        @endif

        <div class="dashboard-card mb-4">
            <div class="dashboard-card-body">
                <form action="{{ route('seller.products.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-12 col-md-4">
                        <label for="search" class="form-label small text-muted">Tìm theo tên</label>
                        <input type="text" class="form-control" id="search" name="search"
                            placeholder="Nhập tên sản phẩm..." value="{{ request('search') }}">
                    </div>

                    <div class="col-6 col-md-2">
                        <label for="status" class="form-label small text-muted">Trạng thái</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Tất cả</option>
                            <option value="Pending" @if (request('status') == 'Pending') selected @endif>Pending</option>
                            <option value="Approved" @if (request('status') == 'Approved') selected @endif>Approved</option>
                            <option value="Hidden" @if (request('status') == 'Hidden') selected @endif>Hidden</option>
                            <option value="Rejected" @if (request('status') == 'Rejected') selected @endif>Rejected</option>
                        </select>
                    </div>

                    <div class="col-6 col-md-2">
                        <label for="category" class="form-label small text-muted">Danh mục</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">Tất cả</option>
                            @isset($categories)
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @if (request('category') == $category->id) selected @endif>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            @endisset
                        </select>
                    </div>

                    <div class="col-6 col-md-2">
                        <label for="brand_id" class="form-label small text-muted">Thương hiệu</label>
                        <select class="form-select" id="brand_id" name="brand_id">
                            <option value="">Tất cả</option>
                            @isset($brands)
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}" @if (request('brand_id') == $brand->id) selected @endif>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            @endisset
                        </select>
                    </div>

                    <div class="col-6 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Lọc</button>
                        <a href="{{ route('seller.products.index') }}" class="btn btn-outline-secondary" title="Đặt lại bộ lọc">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        @php
            $statusOrder = ['Pending', 'Approved', 'Hidden', 'Rejected'];
            $sortedProducts = $products->sortBy(function ($product) use ($statusOrder) {
                $index = array_search($product->status, $statusOrder);
                return $index !== false ? $index : 99;
            });
        @endphp

        @if ($sortedProducts && $sortedProducts->count() > 0)
            <div class="row g-3">
                @foreach ($sortedProducts as $product)
                    @php
                        $status = $product->status;
                        $pillClass = match ($status) {
                            'Approved' => 'status-pill-success',
                            'Pending' => 'status-pill-warning',
                            'Rejected' => 'status-pill-danger',
                            default => 'status-pill-neutral',
                        };
                        $statusText = match ($status) {
                            'Approved' => 'Đang bán',
                            'Pending' => 'Chờ duyệt',
                            'Hidden' => 'Đang ẩn',
                            'Rejected' => 'Từ chối',
                            default => ucfirst($status),
                        };
                        $imgPath = $product->images->isNotEmpty()
                            ? asset('storage/' . $product->images->first()->image_path)
                            : asset('storage/product_images/default.jpg');
                    @endphp

                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                        <div class="seller-product-card">
                            <div class="seller-product-media">
                                <img src="{{ $imgPath }}" alt="{{ $product->name }}">
                                <span class="status-pill {{ $pillClass }} position-absolute top-0 start-0 m-2">
                                    {{ $statusText }}
                                </span>
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="small text-muted mb-1">
                                    {{ $product->category->name ?? 'Chưa phân loại' }} &middot; {{ $product->brand->name ?? 'Chưa có hãng' }}
                                </div>
                                <h2 class="h6 mb-2 text-truncate" title="{{ $product->name }}">{{ $product->name }}</h2>

                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <span class="fw-bold font-mono text-primary">
                                        {{ number_format($product->price, 0, ',', '.') }} đ
                                    </span>
                                    <span class="small text-muted font-mono">
                                        Kho: {{ $product->stock }}
                                    </span>
                                </div>

                                <div class="mt-auto d-grid gap-2">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('products.detail', ['id' => $product->id]) }}"
                                            class="btn btn-outline-secondary btn-sm flex-fill">
                                            Xem
                                        </a>
                                        <a href="{{ route('seller.products.edit', $product->id) }}"
                                            class="btn btn-primary btn-sm flex-fill">
                                            Chỉnh sửa
                                        </a>
                                    </div>

                                    @if ($product->status == 'Approved')
                                        <form action="{{ route('seller.products.hidden', $product->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
                                                Ẩn sản phẩm
                                            </button>
                                        </form>
                                    @elseif ($product->status == 'Pending')
                                        <div class="text-center small text-warning py-1 bg-light rounded">
                                            Đang chờ quản trị viên duyệt
                                        </div>
                                    @elseif ($product->status == 'Rejected')
                                        <div class="text-center small text-danger py-1 bg-light rounded">
                                            Tin bị từ chối, hãy cập nhật lại
                                        </div>
                                    @elseif ($product->status == 'Hidden' && $product->previous_status == 'Approved')
                                        <form action="{{ route('seller.products.restore', $product->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                                Hiển thị lại sản phẩm
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (method_exists($products, 'hasPages') && $products->hasPages())
                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            <div class="dashboard-card">
                <div class="dashboard-card-body text-center py-5">
                    <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-3">Không có sản phẩm nào phù hợp với bộ lọc hiện tại.</p>
                    <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Đăng sản phẩm đầu tiên
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
