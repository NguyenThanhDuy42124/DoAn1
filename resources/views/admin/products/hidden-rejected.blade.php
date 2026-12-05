<div>
    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <label class="small text-muted mb-0" for="hiddenRejectedTab">Trạng thái:</label>
                <select id="hiddenRejectedTab" wire:model.live="tab" class="form-select form-select-sm" style="width: auto;">
                    <option value="hidden">Sản phẩm đang ẩn</option>
                    <option value="rejected">Sản phẩm bị từ chối</option>
                </select>
            </div>

            <div class="d-flex flex-wrap gap-2 flex-grow-1 justify-content-md-end">
                <input type="text" wire:model.live.debounce.500ms="search"
                    class="form-control form-control-sm" style="max-width: 240px;"
                    placeholder="Tìm tên sản phẩm...">
                <select wire:model.live="reason_filter" class="form-select form-select-sm" style="max-width: 220px;">
                    <option value="">Tất cả lý do</option>
                    @foreach ($reasonOptions ?? [] as $reason)
                        <option value="{{ $reason }}">{{ $reason }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table console-table align-middle">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Người bán</th>
                        <th>Cập nhật gần nhất</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr wire:key="hidden-row-{{ $product->id }}" wire:click="toggleExpand({{ $product->id }})"
                            style="cursor: pointer;">
                            <td>
                                <div class="fw-medium">{{ Str::limit($product->name, 42) }}</div>
                                <div class="small text-muted font-mono">ID #{{ $product->id }}</div>
                            </td>
                            <td>{{ $product->seller?->name ?? '—' }}</td>
                            <td class="font-mono small text-muted">{{ $product->updated_at?->format('d/m/Y') }}</td>
                            <td class="text-end">
                                <button type="button" wire:click.stop="restore({{ $product->id }})"
                                    class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Khôi phục
                                </button>
                            </td>
                        </tr>

                        @if ($selectedProduct && $selectedProduct->id === $product->id)
                            <tr wire:key="hidden-detail-{{ $product->id }}" class="bg-light">
                                <td colspan="4" class="p-3">
                                    <div class="small mb-2">
                                        <strong>Lý do hiện tại:</strong>
                                        {{ $selectedProduct->notifications->first()?->message ?? 'Không có lý do ghi nhận' }}
                                    </div>
                                    <div class="small text-muted">
                                        @foreach (\App\Models\ModerationLog::where('product_id', $product->id)->latest()->take(2)->get() as $log)
                                            <div>
                                                <i class="bi bi-dot"></i>
                                                {{ $log->admin?->name ?? 'Admin' }} &rarr; {{ $log->action }}
                                                ({{ $log->created_at?->diffForHumans() }})
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                Không có sản phẩm nào {{ $tab === 'hidden' ? 'đang bị ẩn' : 'bị từ chối' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($products, 'hasPages') && $products->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
