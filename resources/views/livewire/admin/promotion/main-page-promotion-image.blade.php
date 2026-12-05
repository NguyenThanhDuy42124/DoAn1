<div>
    <div class="dashboard-page-header">
        <div>
            <h1 class="dashboard-page-title">Quản lý hình ảnh trang chủ</h1>
            <p class="dashboard-page-subtitle">Cập nhật banner quảng bá hiển thị tại phần đầu trang cửa hàng.</p>
        </div>
    </div>

    <nav class="console-nav-tabs" aria-label="Loại hình ảnh trang chủ">
        <button type="button" class="console-tab-link {{ $tab === 'banner' ? 'is-active' : '' }}"
            wire:click="setTab('banner')">
            <i class="bi bi-image"></i> Banner chính
        </button>
        <button type="button" class="console-tab-link {{ $tab === 'other' ? 'is-active' : '' }}"
            wire:click="setTab('other')">
            <i class="bi bi-collection"></i> Khu vực khác
        </button>
    </nav>

    <div>
        @if ($tab === 'banner')
            @livewire('admin.promotion.banner-upload')
        @else
            <div class="dashboard-card">
                <div class="dashboard-card-body text-muted">
                    Các khu vực hình ảnh mở rộng sẽ được cập nhật khi có cấu hình mới.
                </div>
            </div>
        @endif
    </div>
</div>
