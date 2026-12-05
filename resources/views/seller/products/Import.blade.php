<div class="container-fluid px-0">
    <div class="dashboard-page-header">
        <div>
            <h1 class="dashboard-page-title">Nhập &amp; Cập nhật sản phẩm qua Excel</h1>
            <p class="dashboard-page-subtitle">Tải file mẫu theo danh mục, điền dữ liệu và tải lên cùng ảnh sản phẩm.</p>
        </div>
        <a href="{{ route('seller.products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    @if (count($errorRows ?? []) > 0)
        <div class="alert alert-danger d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" role="alert">
            <div>
                <div class="fw-semibold">Phát hiện dữ liệu không hợp lệ trong tệp Excel</div>
                <div class="small">Tải file chi tiết lỗi bên dưới để chỉnh sửa các dòng chưa đạt và nhập lại.</div>
            </div>
            <button type="button" wire:click="downloadErrorFile" wire:loading.attr="disabled" class="btn btn-danger btn-sm">
                <i class="bi bi-download me-1"></i> Tải file báo lỗi ({{ count($errorRows) }})
            </button>
        </div>
    @endif

    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <div class="seller-tab-bar border-0 pb-0" id="excelTab" role="tablist">
                <a class="seller-tab-btn {{ $activeTab == 'new' ? 'is-active' : '' }}"
                    wire:click.prevent="setTab('new')" href="#">
                    <i class="bi bi-file-earmark-plus"></i> Nhập sản phẩm mới
                </a>
                <a class="seller-tab-btn {{ $activeTab == 'update' ? 'is-active' : '' }}"
                    wire:click.prevent="setTab('update')" href="#">
                    <i class="bi bi-pencil-square"></i> Sửa sản phẩm hàng loạt
                </a>
            </div>
        </div>

        <div class="dashboard-card-body">
            <form wire:submit.prevent="submit" class="row g-4">
                <div class="col-12 col-lg-5">
                    <div class="p-4 rounded border bg-light h-100">
                        <div class="fw-semibold mb-2">
                            Bước 1: Chọn danh mục {{ $activeTab == 'new' ? 'cần nhập' : 'cần sửa' }}
                        </div>

                        <select wire:model.live="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Chọn danh mục --</option>
                            @foreach ($allCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        @if ($category_id)
                            <div class="mt-3 pt-3 border-top">
                                <div class="small fw-medium text-muted mb-2">Các cột thuộc tính tương ứng:</div>
                                <div class="d-flex flex-wrap gap-1 mb-3">
                                    @forelse ($previewAttributes as $attr)
                                        <span class="status-pill status-pill-neutral">
                                            {{ $attr->name }}
                                            @if ($attr->unit)
                                                <span class="text-muted">({{ $attr->unit }})</span>
                                            @endif
                                        </span>
                                    @empty
                                        <span class="small text-muted">Danh mục này chưa có thuộc tính phụ.</span>
                                    @endforelse
                                </div>

                                @if ($activeTab == 'new')
                                    <button type="button" wire:click="downloadTemplate" class="btn btn-outline-primary btn-sm w-100">
                                        <i class="bi bi-download me-1"></i> Tải file Excel mẫu
                                    </button>
                                @else
                                    <button type="button" wire:click="downloadExportData" class="btn btn-outline-primary btn-sm w-100">
                                        <i class="bi bi-download me-1"></i> Xuất danh sách sản phẩm hiện có
                                    </button>
                                @endif

                                <div wire:loading wire:target="downloadTemplate, downloadExportData" class="small text-primary mt-2">
                                    <span class="spinner-border spinner-border-sm me-1"></span> Đang tạo file Excel...
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <div class="p-4 rounded border bg-white h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="fw-semibold mb-3">
                                Bước 2: Tải lên file Excel {{ $activeTab == 'new' ? 'nhập mới' : 'đã chỉnh sửa' }}
                            </div>

                            <div class="mb-3">
                                <label for="excel_file_input" class="form-label">Tệp Excel (.xlsx, .xls, .csv)</label>
                                <input id="excel_file_input" type="file" wire:model="excel_file"
                                    class="form-control @error('excel_file') is-invalid @enderror"
                                    accept=".xlsx,.xls,.csv">
                                @error('excel_file')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="excel_images_input" class="form-label">Hình ảnh sản phẩm (tùy chọn nhiều ảnh)</label>
                                <input id="excel_images_input" type="file" wire:model="images" multiple
                                    class="form-control @error('images.*') is-invalid @enderror" accept="image/*">
                                @error('images.*')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100"
                            wire:loading.attr="disabled" wire:target="submit">
                            <span wire:loading.remove wire:target="submit">
                                @if ($activeTab == 'new')
                                    <i class="bi bi-upload me-1"></i> Tiến hành nhập sản phẩm mới
                                @else
                                    <i class="bi bi-check2-circle me-1"></i> Tiến hành cập nhật hàng loạt
                                @endif
                            </span>
                            <span wire:loading wire:target="submit">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                Đang xử lý dữ liệu...
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
