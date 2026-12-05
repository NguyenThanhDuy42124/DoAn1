<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    <div class="dashboard-card mb-4">
        <div class="dashboard-card-header">
            <h2 class="dashboard-card-title">Tải lên banner mới</h2>
            <span class="text-muted small">Khuyến nghị tỷ lệ 1200 x 500 px</span>
        </div>

        <div class="dashboard-card-body">
            <form wire:submit.prevent="save" class="row g-3 align-items-end">
                <div class="col-12 col-md-9">
                    <label for="bannerUpload" class="form-label">Chọn tệp ảnh banner</label>
                    <input type="file" wire:model="banner" class="form-control @error('banner') is-invalid @enderror"
                        id="bannerUpload" accept="image/*">
                    @error('banner')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save">
                            <i class="bi bi-upload me-1"></i> Tải lên banner
                        </span>
                        <span wire:loading wire:target="save">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                            Đang tải...
                        </span>
                    </button>
                </div>
            </form>

            @if ($banner)
                <div class="mt-4 pt-3 border-top">
                    <div class="small fw-medium text-muted mb-2">Xem trước ảnh vừa chọn:</div>
                    <img src="{{ $banner->temporaryUrl() }}" alt="Xem trước banner"
                        class="img-fluid rounded border" style="max-height: 240px; object-fit: cover;">
                </div>
            @endif
        </div>
    </div>

    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <h2 class="dashboard-card-title">Danh sách banner đang lưu</h2>
            <span class="text-muted small font-mono">{{ count($banners ?? []) }} ảnh</span>
        </div>

        <div class="dashboard-card-body">
            @if (!empty($banners) && count($banners) > 0)
                <div class="row g-3">
                    @foreach ($banners as $index => $file)
                        <div class="col-12 col-md-6 col-xl-4" wire:key="banner-item-{{ $index }}">
                            <div class="media-thumb-card">
                                <img src="{{ asset('storage/' . $file) }}" alt="Banner {{ $index + 1 }}"
                                    style="height: 160px;">
                                <div class="p-3 d-flex justify-content-between align-items-center bg-white border-top">
                                    <span class="small text-muted font-mono text-truncate me-2">Banner #{{ $index + 1 }}</span>
                                    <button type="button" wire:click="deleteBanner('{{ $file }}')"
                                        class="btn btn-outline-danger btn-sm"
                                        wire:loading.attr="disabled"
                                        wire:target="deleteBanner('{{ $file }}')">
                                        <span wire:loading.remove wire:target="deleteBanner('{{ $file }}')">
                                            <i class="bi bi-trash me-1"></i> Xóa
                                        </span>
                                        <span wire:loading wire:target="deleteBanner('{{ $file }}')">
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4 text-muted">Chưa có banner nào được tải lên.</div>
            @endif
        </div>
    </div>
</div>
