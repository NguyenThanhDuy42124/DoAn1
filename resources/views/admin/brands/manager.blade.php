<div>
    <div class="dashboard-page-header">
        <div>
            <h1 class="dashboard-page-title">Quản lý thương hiệu</h1>
            <p class="dashboard-page-subtitle">Danh sách các hãng sản xuất hiển thị trong bộ lọc và đăng bán sản phẩm.</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" wire:click="createNewBrand">
            <i class="bi bi-plus-lg me-1"></i> Tạo thương hiệu mới
        </button>
    </div>

    <div class="dashboard-card">
        <div class="table-responsive">
            <table class="table console-table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên thương hiệu</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($brands as $brand)
                        <tr wire:key="brand-row-{{ $brand->id }}">
                            <td class="font-mono text-muted">#{{ $brand->id }}</td>
                            <td class="fw-semibold">{{ $brand->name }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        wire:click="editBrand({{ $brand->id }})">
                                        <i class="bi bi-pencil me-1"></i> Sửa
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                        wire:click="deleteBrand({{ $brand->id }})"
                                        wire:confirm="Xóa thương hiệu này?">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">Chưa có thương hiệu nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($showModal)
        <div class="modal fade show" style="display: block; background-color: rgba(17, 24, 39, 0.5);"
            tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            @if ($editingBrand->exists)
                                Sửa thương hiệu
                            @else
                                Tạo thương hiệu mới
                            @endif
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeModal" aria-label="Đóng"></button>
                    </div>

                    <div class="modal-body">
                        <form wire:submit.prevent="saveBrand">
                            <div>
                                <label class="form-label">Tên thương hiệu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('state.name') is-invalid @enderror"
                                    wire:model.defer="state.name" placeholder="VD: Apple, Samsung, ASUS...">
                                @error('state.name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </form>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" wire:click="closeModal">Hủy</button>
                        <button type="button" class="btn btn-primary" wire:click="saveBrand">
                            <i class="bi bi-check2 me-1"></i> Lưu thương hiệu
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
