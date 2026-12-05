<div>
    <div class="dashboard-page-header">
        <div>
            <h1 class="dashboard-page-title">Quản lý danh mục</h1>
            <p class="dashboard-page-subtitle">Cấu hình danh mục sản phẩm và ánh xạ thuộc tính, thương hiệu đi kèm.</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" wire:click="createNewCategory">
            <i class="bi bi-plus-lg me-1"></i> Tạo danh mục mới
        </button>
    </div>

    <div class="dashboard-card">
        <div class="table-responsive">
            <table class="table console-table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên danh mục</th>
                        <th>Liên kết cấu hình</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr wire:key="cat-{{ $category->id }}">
                            <td class="font-mono text-muted">#{{ $category->id }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="status-pill status-pill-info font-mono">
                                        {{ $category->attributes_count }} thuộc tính
                                    </span>
                                    <span class="status-pill status-pill-neutral font-mono">
                                        {{ $category->brands_count }} thương hiệu
                                    </span>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        wire:click="editCategory({{ $category->id }})">
                                        <i class="bi bi-pencil me-1"></i> Sửa
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                        wire:click="deleteCategory({{ $category->id }})"
                                        wire:confirm="Xóa danh mục này sẽ ảnh hưởng đến sản phẩm. Chắc chắn xóa?">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Chưa có danh mục nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($showModal)
        <div class="modal fade show" style="display: block; background-color: rgba(17, 24, 39, 0.5);"
            tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            @if ($editingCategory->exists)
                                Sửa danh mục
                            @else
                                Tạo danh mục mới
                            @endif
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeModal" aria-label="Đóng"></button>
                    </div>

                    <div class="modal-body">
                        <form wire:submit.prevent="saveCategory" id="categoryManagerForm">
                            <div class="mb-4">
                                <label class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('state.name') is-invalid @enderror"
                                    wire:model.defer="state.name" placeholder="VD: Điện thoại, Laptop...">
                                @error('state.name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Thuộc tính áp dụng</label>
                                    <div class="border rounded p-3 bg-light" style="max-height: 240px; overflow-y: auto;">
                                        @forelse ($allAttributes as $attribute)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $attribute->id }}" id="attr-{{ $attribute->id }}"
                                                    wire:model.defer="selectedAttributes">
                                                <label class="form-check-label small" for="attr-{{ $attribute->id }}">
                                                    {{ $attribute->name }}
                                                    <span class="text-muted">({{ $attribute->type }})</span>
                                                </label>
                                            </div>
                                        @empty
                                            <div class="small text-muted">Chưa có thuộc tính nào.</div>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label">Thương hiệu liên kết</label>
                                    <div class="border rounded p-3 bg-light" style="max-height: 240px; overflow-y: auto;">
                                        @forelse ($allBrands as $brand)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $brand->id }}" id="brand-{{ $brand->id }}"
                                                    wire:model.defer="selectedBrands">
                                                <label class="form-check-label small" for="brand-{{ $brand->id }}">
                                                    {{ $brand->name }}
                                                </label>
                                            </div>
                                        @empty
                                            <div class="small text-muted">Chưa có thương hiệu nào.</div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" wire:click="closeModal">Hủy</button>
                        <button type="button" class="btn btn-primary" wire:click="saveCategory">
                            <i class="bi bi-check2 me-1"></i> Lưu danh mục
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
