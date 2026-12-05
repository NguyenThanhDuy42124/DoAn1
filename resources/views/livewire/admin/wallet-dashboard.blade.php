<div>
    <div class="dashboard-page-header">
        <div>
            <h1 class="dashboard-page-title">Ví hệ thống &amp; Dòng tiền</h1>
            <p class="dashboard-page-subtitle">Theo dõi dòng tiền Stripe, doanh thu sàn và công nợ thanh toán cho người bán.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stats-card is-primary">
                <div>
                    <div class="stats-card-label">Tiền chờ đối soát (Stripe Pending)</div>
                    <div class="stats-card-value">
                        {{ number_format($StripeIncoming, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">đ</span>
                    </div>
                    <div class="stats-card-meta">Đang xử lý từ cổng thanh toán</div>
                </div>
                <span class="stats-card-icon"><i class="bi bi-hourglass-split"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stats-card">
                <div>
                    <div class="stats-card-label">Doanh thu thực nhận</div>
                    <div class="stats-card-value">
                        {{ number_format($realIncome, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">đ</span>
                    </div>
                    <div class="stats-card-meta">Doanh thu ròng hệ thống</div>
                </div>
                <span class="stats-card-icon"><i class="bi bi-graph-up-arrow"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stats-card">
                <div>
                    <div class="stats-card-label">Nợ trả người bán</div>
                    <div class="stats-card-value">
                        {{ number_format($totalLoanSeller, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">đ</span>
                    </div>
                    <div class="stats-card-meta">Khoản chờ giải ngân cho shop</div>
                </div>
                <span class="stats-card-icon"><i class="bi bi-bank"></i></span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stats-card">
                <div>
                    <div class="stats-card-label">Số dư khả dụng Stripe</div>
                    <div class="stats-card-value">
                        {{ number_format($Stripebalance, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">đ</span>
                    </div>
                    <div class="stats-card-meta">Sẵn sàng thanh toán</div>
                </div>
                <span class="stats-card-icon"><i class="bi bi-wallet2"></i></span>
            </div>
        </div>
    </div>

    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <h2 class="dashboard-card-title">Lịch sử giao dịch đơn hàng</h2>
            <span class="text-muted small">Đối soát thanh toán qua Stripe</span>
        </div>

        <div class="table-responsive">
            <table class="table console-table align-middle">
                <thead>
                    <tr>
                        <th>Thời gian / Mã đơn</th>
                        <th>Người mua</th>
                        <th>Người bán</th>
                        <th class="text-end">Giá trị đơn</th>
                        <th>Mã giao dịch</th>
                        <th class="text-end">Phí sàn</th>
                        <th>Trạng thái</th>
                        <th>Đối soát Stripe</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr wire:key="wallet-order-{{ $order->id }}">
                            <td>
                                <div class="font-mono small">
                                    {{ $order->created_at?->format('d/m/Y') }}
                                    <span class="text-muted">{{ $order->created_at?->format('H:i') }}</span>
                                </div>
                                <div class="text-muted small font-mono">#{{ $order->id }}</div>
                            </td>
                            <td>
                                <div class="fw-medium small">{{ $order->buyer->name ?? 'Unknown' }}</div>
                                <div class="text-muted small">{{ $order->buyer->email ?? '' }}</div>
                            </td>
                            <td>
                                <div class="fw-medium small">{{ $order->seller->name ?? 'Unknown' }}</div>
                                <div class="text-muted small">{{ $order->seller->email ?? '' }}</div>
                            </td>
                            <td class="text-end font-mono fw-semibold">
                                {{ number_format($order->total_price, 0, ',', '.') }} đ
                            </td>
                            <td class="font-mono small text-secondary">{{ $order->transaction_id ?? 'N/A' }}</td>
                            <td class="text-end font-mono small text-secondary">
                                {{ $order->transaction_fee ? number_format($order->transaction_fee, 0, ',', '.') : '0' }} đ
                            </td>
                            <td>
                                @if ($order->status == 'Pending')
                                    <span class="status-pill status-pill-warning">Chờ xử lý</span>
                                @elseif ($order->status == 'Completed')
                                    <span class="status-pill status-pill-success">Hoàn thành</span>
                                @elseif ($order->status == 'Shipped')
                                    <span class="status-pill status-pill-info">Đang giao</span>
                                @else
                                    <span class="status-pill status-pill-neutral">{{ $order->status }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($order->status == 'Completed')
                                    <span class="status-pill status-pill-success">Đã về ví</span>
                                @else
                                    <span class="status-pill status-pill-neutral">Đang xử lý</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">Chưa có giao dịch nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="px-4 py-3 border-top d-flex justify-content-end">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
