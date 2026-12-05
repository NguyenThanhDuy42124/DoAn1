<div class="dashboard-card">
    <div class="dashboard-card-header">
        <div>
            <h2 class="dashboard-card-title">Xuất báo cáo doanh thu</h2>
        </div>
        <span class="small text-muted">Mặc định xuất 15 đơn mới nhất nếu bỏ trống ngày</span>
    </div>

    <div class="dashboard-card-body">
        <form wire:submit.prevent="exportExcel" class="mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="start_date_livewire" class="form-label small text-muted">Từ ngày</label>
                    <input type="date" id="start_date_livewire"
                        class="form-control @error('start_date') is-invalid @enderror"
                        wire:model.lazy="start_date">
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-5">
                    <label for="end_date_livewire" class="form-label small text-muted">Đến ngày</label>
                    <input type="date" id="end_date_livewire"
                        class="form-control @error('end_date') is-invalid @enderror"
                        wire:model.lazy="end_date">
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-primary w-100"
                        wire:loading.attr="disabled"
                        @if ($errors->any()) disabled @endif>
                        <span wire:loading.remove wire:target="exportExcel">
                            <i class="bi bi-file-earmark-excel me-1"></i> Xuất file
                        </span>
                        <span wire:loading wire:target="exportExcel">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                            Đang xuất...
                        </span>
                    </button>
                </div>
            </div>

            @error('date_range')
                <div class="text-danger small mt-2 fw-medium">{{ $message }}</div>
            @enderror
        </form>

        <div class="table-responsive">
            <table class="table console-table align-middle" id="ordersTable">
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Ngày đặt</th>
                        <th class="text-end">Tổng tiền</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="font-mono text-muted">#{{ $order->id }}</td>
                            <td class="font-mono small">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-end font-mono fw-semibold">
                                {{ number_format($order->total_price, 0, ',', '.') }} đ
                            </td>
                            <td>
                                <span class="status-pill status-pill-neutral">{{ ucfirst($order->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Không có đơn hàng nào để hiển thị.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
