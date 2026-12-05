<section class="hero-stage container">
    <div class="hero-banner-wrapper">
        <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            @if (count($banners) > 1)
                <div class="carousel-indicators mb-3">
                    @foreach ($banners as $index => $file)
                        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="{{ $index }}"
                            class="{{ $index === 0 ? 'active' : '' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                            aria-label="Banner {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            @endif

            <div class="carousel-inner">
                @forelse ($banners as $index => $file)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <div class="banner-item-content">
                            <img src="{{ asset('storage/' . $file) }}" class="banner-img" alt="Banner {{ $index + 1 }}">
                            <div class="banner-overlay"></div>
                        </div>
                    </div>
                @empty
                    <div class="carousel-item active">
                        <div class="banner-item-content d-flex align-items-center px-4 px-md-5 text-white">
                            <div style="max-width: 560px;">
                                <p class="small text-uppercase mb-2" style="color: #93c5fd;">DDK Mobile Market</p>
                                <h1 class="h2 text-white mb-3">Thiết bị di động và phụ kiện từ gian hàng xác minh</h1>
                                <a href="{{ route('products.list') }}" class="btn btn-primary">Khám phá sản phẩm</a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            @if (count($banners) > 1)
                <button class="carousel-control-prev custom-carousel-control" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev" aria-label="Banner trước">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="carousel-control-next custom-carousel-control" type="button" data-bs-target="#mainCarousel" data-bs-slide="next" aria-label="Banner tiếp theo">
                    <i class="bi bi-chevron-right"></i>
                </button>
            @endif
        </div>
    </div>
</section>
