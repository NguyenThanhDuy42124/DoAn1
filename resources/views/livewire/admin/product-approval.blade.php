<div>
    <div class="d-flex flex-wrap align-items-center gap-2 my-3">
        <button type="button" class="btn btn-primary btn-sm" wire:click="approve">
            <i class="bi bi-check2-circle me-1"></i> Duyệt sản phẩm
        </button>

        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="openRejectModal('reject')">
            <i class="bi bi-x-circle me-1"></i> Từ chối
        </button>

        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm ms-auto">
            <i class="bi bi-arrow-left me-1"></i> Về trang kiểm duyệt
        </a>
    </div>

    <div x-data="{ open: @entangle('reasonModalOpen') }" x-show="open" x-cloak
        class="modal fade show" style="display: block; background-color: rgba(17, 24, 39, 0.5);"
        tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ $actionType == 'hidden' ? 'Ẩn sản phẩm' : 'Từ chối sản phẩm' }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeModal" aria-label="Đóng"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Lý do chính <span class="text-danger">*</span></label>
                        <select wire:model="reasonType" class="form-select">
                            <option value="">-- Chọn lý do --</option>
                            @foreach ($reasonOptions ?? [] as $opt)
                                <option value="{{ $opt }}">{{ $opt }}</option>
                            @endforeach
                        </select>
                        @error('reasonType')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">Ghi chú bổ sung</label>
                        <textarea wire:model="reasonNote" class="form-control" rows="3" placeholder="Nhập chi tiết lỗi..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" wire:click="closeModal" class="btn btn-outline-secondary">Hủy</button>
                    <button type="button" wire:click="confirmReject" class="btn btn-danger">Xác nhận</button>
                </div>
            </div>
        </div>
    </div>
</div>
