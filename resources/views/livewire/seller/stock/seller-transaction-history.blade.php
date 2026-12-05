<div class="container-fluid px-0">
    <div class="dashboard-page-header">
        <div>
            <h1 class="dashboard-page-title">Lịch sử Xuất / Nhập kho</h1>
            <p class="dashboard-page-subtitle">Theo dõi biến động tồn kho và lập phiếu nhập, điều chỉnh xuất kho.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" wire:click="openExportModal">
                <i class="bi bi-dash-circle me-1"></i> Tạo phiếu xuất
            </button>
            <button type="button" class="btn btn-primary btn-sm" wire:click="openImportModal">
                <i class="bi bi-plus-circle me-1"></i> Tạo phiếu nhập
            </button>
        </div>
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

    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <div class="row g-2 w-100 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="filterProduct" class="form-label small text-muted">Tên sản phẩm</label>
                    <input type="text" wire:model.live.debounce.300ms="filterProduct" class="form-control"
                        id="filterProduct" placeholder="Nhập tên sản phẩm...">
                </div>
                <div class="col-12 col-md-4">
                    <label for="filterType" class="form-label small text-muted">Loại giao dịch</label>
                    <select wire:model.live="filterType" class="form-select" id="filterType">
                        <option value="">Tất cả loại giao dịch</option>
                        <option value="import">Nhập kho (Import)</option>
                        <option value="export">Xuất kho (Export)</option>
                        <option value="sale">Bán hàng (Sale)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table console-table align-middle">
                <thead>
                    <tr>
                        <th>Ngày tạo</th>
                        <th>Sản phẩm</th>
                        <th>Loại giao dịch</th>
                        <th class="text-end">Số lượng</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $tx)
                        <tr wire:key="stock-tx-{{ $tx->id }}">
                            <td class="font-mono small text-muted">{{ $tx->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="fw-medium">{{ $tx->product->name ?? '[Sản phẩm đã xóa]' }}</td>
                            <td>
                                @if ($tx->transaction_type == 'import')
                                    <span class="status-pill status-pill-success">Nhập kho</span>
                                @elseif ($tx->transaction_type == 'export')
                                    <span class="status-pill status-pill-warning">Xuất kho</span>
                                @else
                                    <span class="status-pill status-pill-info">Bán hàng</span>
                                @endif
                            </td>
                            <td class="text-end font-mono fw-semibold">
                                @if ($tx->transaction_type == 'import')
                                    <span class="text-success">+{{ $tx->quantity }}</span>
                                @else
                                    <span class="text-danger">-{{ $tx->quantity }}</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ Str::limit($tx->notes, 60) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Chưa có giao dịch xuất/nhập kho nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($transactions, 'hasPages') && $transactions->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $transactions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    @if ($showImportModal)
        <div class="modal fade show" style="display: block; background-color: rgba(17, 24, 39, 0.5);"
            tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tạo phiếu nhập kho</h5>
                        <button type="button" class="btn-close" wire:click="closeImportModal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        @foreach ($importItems as $index => $item)
                            <div class="row g-2 mb-2 align-items-end" wire:key="import-item-{{ $index }}">
                                <div class="col-12 col-md-7">
                                    @if ($index == 0)
                                        <label class="form-label">Sản phẩm</label>
                                    @endif
                                    <select wire:model="importItems.{{ $index }}.product_id"
                                        class="form-select @error('importItems.' . $index . '.product_id') is-invalid @enderror">
                                        <option value="">-- Chọn sản phẩm --</option>
                                        @foreach ($importableProducts as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('importItems.' . $index . '.product_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-9 col-md-3">
                                    @if ($index == 0)
                                        <label class="form-label">Số lượng</label>
                                    @endif
                                    <input type="number" wire:model="importItems.{{ $index }}.quantity"
                                        class="form-control font-mono @error('importItems.' . $index . '.quantity') is-invalid @enderror"
                                        min="1">
                                    @error('importItems.' . $index . '.quantity')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-3 col-md-2 text-end">
                                    @if (count($importItems) > 1)
                                        <button type="button" class="btn btn-outline-danger btn-sm w-100"
                                            wire:click.prevent="removeImportItem({{ $index }})" aria-label="Xóa dòng">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-3">
                            <button type="button" class="btn btn-sm btn-outline-primary" wire:click.prevent="addImportItem">
                                <i class="bi bi-plus-lg me-1"></i> Thêm sản phẩm
                            </button>
                        </div>

                        <hr class="my-3">

                        <div>
                            <label class="form-label">Ghi chú chung (tùy chọn)</label>
                            <textarea wire:model="import_notes" class="form-control" rows="3"
                                placeholder="VD: Nhập lô hàng tháng mới..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" wire:click="closeImportModal">Hủy</button>
                        <button type="button" class="btn btn-primary" wire:click="saveImport" wire:loading.attr="disabled">
                            <span wire:loading wire:target="saveImport" class="spinner-border spinner-border-sm me-1" role="status"></span>
                            Lưu phiếu nhập
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($showExportModal)
        <div class="modal fade show" style="display: block; background-color: rgba(17, 24, 39, 0.5);"
            tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tạo phiếu xuất kho</h5>
                        <button type="button" class="btn-close" wire:click="closeExportModal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Chọn sản phẩm <span class="text-danger">*</span></label>
                            <select wire:model="export_product_id"
                                class="form-select @error('export_product_id') is-invalid @enderror">
                                <option value="">-- Chọn sản phẩm --</option>
                                @foreach ($importableProducts as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                            @error('export_product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Số lượng xuất <span class="text-danger">*</span></label>
                            <input type="number" wire:model="export_quantity"
                                class="form-control font-mono @error('export_quantity') is-invalid @enderror" min="1">
                            @error('export_quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Lý do xuất kho <span class="text-danger">*</span></label>
                            <textarea wire:model="export_notes"
                                class="form-control @error('export_notes') is-invalid @enderror" rows="3"
                                placeholder="Ví dụ: Hàng lỗi, điều chuyển kho..."></textarea>
                            @error('export_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" wire:click="closeExportModal">Hủy</button>
                        <button type="button" class="btn btn-primary" wire:click="saveExport" wire:loading.attr="disabled">
                            <span wire:loading wire:target="saveExport" class="spinner-border spinner-border-sm me-1" role="status"></span>
                            Lưu phiếu xuất
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
