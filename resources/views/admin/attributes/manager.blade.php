<div>
    <div class="dashboard-page-header">
        <div>
            <h1 class="dashboard-page-title">Quản lý thuộc tính kỹ thuật</h1>
            <p class="dashboard-page-subtitle">Định nghĩa thông số sản phẩm dạng chữ, số đo hoặc danh sách lựa chọn.</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" wire:click="createNewAttribute">
            <i class="bi bi-plus-lg me-1"></i> Tạo thuộc tính mới
        </button>
    </div>

    <div class="dashboard-card">
        <div class="table-responsive">
            <table class="table console-table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên thuộc tính</th>
                        <th>Kiểu dữ liệu</th>
                        <th>Đơn vị</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allAttributes as $attribute)
                        <tr wire:key="attribute-row-{{ $attribute->id }}">
                            <td class="font-mono text-muted">#{{ $attribute->id }}</td>
                            <td class="fw-semibold">{{ $attribute->name }}</td>
                            <td>
                                @if ($attribute->type == 'text')
                                    <span class="status-pill status-pill-neutral">Text</span>
                                @elseif ($attribute->type == 'select')
                                    <span class="status-pill status-pill-info">Select</span>
                                @else
                                    <span class="status-pill status-pill-success">Number</span>
                                @endif
                            </td>
                            <td class="text-muted font-mono">
                                {{ $attribute->unit ?: '—' }}
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        wire:click="editAttribute({{ $attribute->id }})">
                                        <i class="bi bi-pencil me-1"></i> Sửa
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                        wire:click="deleteAttribute({{ $attribute->id }})"
                                        wire:confirm="Bạn có chắc chắn muốn xóa thuộc tính này?">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Chưa có thuộc tính nào.</td>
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
                            @if ($editingAttribute->exists)
                                Sửa thuộc tính
                            @else
                                Tạo thuộc tính mới
                            @endif
                        </h5>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)" aria-label="Đóng"></button>
                    </div>

                    <form wire:submit.prevent="saveAttribute">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Tên thuộc tính <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('state.name') is-invalid @enderror"
                                    wire:model.defer="state.name" placeholder="VD: Dung lượng RAM, Màn hình...">
                                @error('state.name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kiểu nhập liệu <span class="text-danger">*</span></label>
                                <select class="form-select @error('state.type') is-invalid @enderror"
                                    wire:model.live="state.type">
                                    <option value="text">Text (Người dùng tự nhập)</option>
                                    <option value="select">Select (Chọn từ danh sách)</option>
                                    <option value="number">Number (Nhập số)</option>
                                </select>
                                @error('state.type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if (isset($state['type']) && $state['type'] == 'number')
                                <div class="mb-3" wire:key="unit-field">
                                    <label class="form-label">Đơn vị đo (tùy chọn)</label>
                                    <input type="text" class="form-control @error('state.unit') is-invalid @enderror"
                                        wire:model.defer="state.unit" placeholder="VD: GB, inch, mAh...">
                                    @error('state.unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif

                            @if (isset($state['type']) && $state['type'] == 'select')
                                <div class="mb-3 border rounded p-3 bg-light" wire:key="options-field">
                                    <label class="form-label">Danh sách lựa chọn</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" wire:model="newOptionValue"
                                            wire:keydown.enter.prevent="addOption" placeholder="Nhập giá trị mới...">
                                        <button class="btn btn-primary" type="button" wire:click.prevent="addOption">
                                            Thêm
                                        </button>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2">
                                        @forelse ($options as $index => $option)
                                            <span class="status-pill status-pill-neutral">
                                                {{ $option }}
                                                <button type="button" class="btn-close ms-1" style="font-size: 0.6rem;"
                                                    wire:click.prevent="removeOption({{ $index }})"
                                                    aria-label="Xóa tùy chọn"></button>
                                            </span>
                                        @empty
                                            <span class="small text-muted">Chưa có lựa chọn nào được thêm.</span>
                                        @endforelse
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary"
                                wire:click="$set('showModal', false)">Hủy</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check2 me-1"></i> Lưu thuộc tính
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
