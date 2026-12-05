<div class="container-fluid px-0">
    <div class="dashboard-page-header">
        <div>
            <h1 class="dashboard-page-title">Quản lý mã giảm giá (Voucher)</h1>
            <p class="dashboard-page-subtitle">Tạo chương trình khuyến mãi cố định hoặc theo phần trăm cho đơn hàng.</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" wire:click="openCreateModal">
            <i class="bi bi-plus-lg me-1"></i> Tạo voucher mới
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    <div class="dashboard-card">
        <div class="table-responsive">
            <table class="table console-table align-middle">
                <thead>
                    <tr>
                        <th>Mã voucher</th>
                        <th>Loại giảm giá</th>
                        <th>Mức giảm &amp; Điều kiện</th>
                        <th>Lượt sử dụng</th>
                        <th>Hiệu lực</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vouchers as $voucher)
                        <tr wire:key="voucher-{{ $voucher->id }}">
                            <td>
                                <div class="fw-semibold font-mono text-primary">{{ $voucher->code }}</div>
                                <div class="text-muted small">{{ $voucher->name }}</div>
                            </td>
                            <td>
                                @if ($voucher->type == 'fixed')
                                    <span class="status-pill status-pill-info">Tiền mặt</span>
                                @else
                                    <span class="status-pill status-pill-warning">Phần trăm</span>
                                @endif
                            </td>
                            <td>
                                <div class="font-mono fw-semibold">
                                    @if ($voucher->type == 'fixed')
                                        {{ number_format($voucher->value, 0, ',', '.') }} đ
                                    @else
                                        {{ $voucher->value }}%
                                        @if ($voucher->max_discount_amount)
                                            <span class="text-muted fw-normal small">
                                                (Tối đa {{ number_format($voucher->max_discount_amount, 0, ',', '.') }} đ)
                                            </span>
                                        @endif
                                    @endif
                                </div>
                                <div class="text-muted small font-mono">
                                    Đơn tối thiểu: {{ number_format($voucher->min_order_value, 0, ',', '.') }} đ
                                </div>
                            </td>
                            <td style="min-width: 140px;">
                                <div class="small font-mono mb-1">
                                    <strong>{{ $voucher->used_count }}</strong> / {{ $voucher->quantity }}
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-primary"
                                        style="width: {{ ($voucher->used_count / max($voucher->quantity, 1)) * 100 }}%"></div>
                                </div>
                            </td>
                            <td class="small font-mono">
                                <div class="text-secondary">Từ: {{ $voucher->start_date ? $voucher->start_date->format('d/m/Y H:i') : 'Ngay lập tức' }}</div>
                                <div class="text-danger">Đến: {{ $voucher->expiry_date ? $voucher->expiry_date->format('d/m/Y H:i') : 'Không thời hạn' }}</div>
                            </td>
                            <td>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox"
                                        wire:change="toggleStatus({{ $voucher->id }})"
                                        {{ $voucher->is_active ? 'checked' : '' }}
                                        aria-label="Bật tắt voucher {{ $voucher->code }}">
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        wire:click="openEditModal({{ $voucher->id }})">
                                        Sửa
                                    </button>
                                    @if ($voucher->used_count == 0)
                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                            wire:confirm="Bạn có chắc chắn muốn xóa voucher này không?"
                                            wire:click="delete({{ $voucher->id }})">
                                            Xóa
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Chưa có mã giảm giá nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($vouchers, 'hasPages') && $vouchers->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $vouchers->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    @if ($showModal)
        <div class="modal fade show" style="display: block; background-color: rgba(17, 24, 39, 0.5);"
            tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $isEditMode ? 'Chỉnh sửa voucher' : 'Tạo voucher mới' }}</h5>
                        <button type="button" class="btn-close" wire:click="closeModal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="save">
                            @if ($isEditMode && !$canEditSensitiveData)
                                <div class="alert alert-warning small mb-3">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    Voucher đã có lượt sử dụng nên chỉ cho phép sửa tên, số lượng và ngày kết thúc.
                                </div>
                            @endif

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Mã voucher <span class="text-danger">*</span></label>
                                    <input type="text" wire:model.blur="code"
                                        class="form-control font-mono @error('code') is-invalid @enderror"
                                        placeholder="VD: SALE50" style="text-transform: uppercase;"
                                        @if ($isEditMode && !$canEditSensitiveData) disabled @endif>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label">Tên chương trình <span class="text-danger">*</span></label>
                                    <input type="text" wire:model.blur="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="VD: Ưu đãi nâng cấp điện thoại">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-4">
                                    <label class="form-label">Loại giảm giá <span class="text-danger">*</span></label>
                                    <select wire:model.live="type" class="form-select"
                                        @if ($isEditMode && !$canEditSensitiveData) disabled @endif>
                                        <option value="fixed">Giảm tiền mặt (VNĐ)</option>
                                        <option value="percent">Giảm phần trăm (%)</option>
                                    </select>
                                </div>

                                <div class="col-12 col-md-4">
                                    <label class="form-label">Giá trị giảm <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" wire:model.blur="value"
                                            class="form-control font-mono @error('value') is-invalid @enderror"
                                            min="1" @if ($isEditMode && !$canEditSensitiveData) disabled @endif>
                                        <span class="input-group-text">{{ $type == 'fixed' ? 'đ' : '%' }}</span>
                                    </div>
                                    @error('value')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-4">
                                    <label class="form-label">Số lượng phát hành <span class="text-danger">*</span></label>
                                    <input type="number" wire:model.blur="quantity"
                                        class="form-control font-mono @error('quantity') is-invalid @enderror" min="1">
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            @if ($type == 'percent')
                                <div class="mb-3">
                                    <label class="form-label">Giảm tối đa (VNĐ)</label>
                                    <input type="number" wire:model.blur="max_discount_amount"
                                        class="form-control font-mono" placeholder="Để trống nếu không giới hạn"
                                        @if ($isEditMode && !$canEditSensitiveData) disabled @endif>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Đơn hàng tối thiểu (VNĐ)</label>
                                <input type="number" wire:model.blur="min_order_value" class="form-control font-mono"
                                    @if ($isEditMode && !$canEditSensitiveData) disabled @endif>
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Ngày bắt đầu</label>
                                    <input type="datetime-local" wire:model.blur="start_date"
                                        class="form-control @error('start_date') is-invalid @enderror"
                                        min="{{ now()->format('Y-m-d\TH:i') }}"
                                        @if ($isEditMode && !$canEditSensitiveData) disabled @endif>
                                    @error('start_date')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Bỏ trống để kích hoạt ngay lập tức.</div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label">Ngày kết thúc</label>
                                    <input type="datetime-local" wire:model.blur="expiry_date"
                                        class="form-control @error('expiry_date') is-invalid @enderror">
                                    @error('expiry_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Bỏ trống nếu không giới hạn thời gian.</div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                <button type="button" class="btn btn-outline-secondary" wire:click="closeModal">Hủy</button>
                                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                                    <span wire:loading wire:target="save" class="spinner-border spinner-border-sm me-1"></span>
                                    {{ $isEditMode ? 'Cập nhật' : 'Tạo voucher' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
