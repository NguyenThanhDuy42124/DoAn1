@extends('layouts.SellerDashBoard')

@section('title', 'Tổng quan cửa hàng — DDK Mobile Market')

@section('content')
    <div class="container-fluid px-0">
        <div class="dashboard-page-header">
            <div>
                <h1 class="dashboard-page-title">Tổng quan cửa hàng</h1>
                <p class="dashboard-page-subtitle">Theo dõi doanh thu trong ngày, đơn hàng mới và trạng thái kho sản phẩm.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('seller.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-receipt me-1"></i> Xử lý đơn hàng
                </a>
                <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Đăng sản phẩm mới
                </a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats-card is-primary">
                    <div>
                        <div class="stats-card-label">Doanh thu hôm nay</div>
                        <div class="stats-card-value">{{ number_format($todayRevenue ?? 0, 0, ',', '.') }} đ</div>
                        <div class="stats-card-meta">Cập nhật theo đơn trong ngày</div>
                    </div>
                    <span class="stats-card-icon"><i class="bi bi-cash-coin"></i></span>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats-card">
                    <div>
                        <div class="stats-card-label">Đơn hàng hôm nay</div>
                        <div class="stats-card-value">{{ number_format($todayOrderCount ?? 0) }}</div>
                        <div class="stats-card-meta">Đơn phát sinh 24h qua</div>
                    </div>
                    <span class="stats-card-icon"><i class="bi bi-bag"></i></span>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats-card">
                    <div>
                        <div class="stats-card-label">Sản phẩm đang bán</div>
                        <div class="stats-card-value">{{ number_format($approvedProductCount) }}</div>
                        <div class="stats-card-meta">Đã duyệt hiển thị trên sàn</div>
                    </div>
                    <span class="stats-card-icon"><i class="bi bi-check2-circle"></i></span>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats-card">
                    <div>
                        <div class="stats-card-label">Sản phẩm chờ duyệt</div>
                        <div class="stats-card-value">{{ number_format($pendingProductCount) }}</div>
                        <div class="stats-card-meta">Đang đợi quản trị kiểm duyệt</div>
                    </div>
                    <span class="stats-card-icon"><i class="bi bi-hourglass-split"></i></span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-header">
                        <div>
                            <h2 class="dashboard-card-title">Doanh thu 7 ngày qua</h2>
                        </div>
                        <a href="{{ route('seller.reports.index') }}" class="btn btn-outline-secondary btn-sm">
                            Xem báo cáo chi tiết
                        </a>
                    </div>
                    <div class="dashboard-card-body">
                        <div class="chart-canvas-wrap">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="dashboard-card h-100 d-flex flex-column">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">Đơn hàng mới nhất</h2>
                        <a href="{{ route('seller.orders.index') }}" class="small text-decoration-none">Tất cả</a>
                    </div>

                    <div class="flex-grow-1">
                        @forelse ($latestOrders as $order)
                            <a href="{{ route('seller.orders.show', $order->id) }}" class="latest-order-item">
                                <div class="min-w-0">
                                    <div class="fw-semibold font-mono small">Đơn #{{ $order->id }}</div>
                                    <div class="text-muted small text-truncate">{{ $order->buyer_name }}</div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="fw-semibold font-mono small text-primary">
                                        {{ number_format($order->total_price, 0, ',', '.') }} đ
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        {{ $order->created_at?->locale('vi')->diffForHumans() }}
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="p-4 text-center text-muted small">
                                Chưa có đơn hàng nào gần đây.
                            </div>
                        @endforelse
                    </div>

                    <div class="px-4 py-3 border-top bg-light text-center">
                        <a href="{{ route('seller.orders.index') }}" class="small fw-medium text-decoration-none">
                            Xem tất cả đơn hàng
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;
            const canvas = document.getElementById('revenueChart');
            if (!canvas) return;

            fetch('{{ route("seller.api.revenue.report") }}')
                .then(response => response.json())
                .then(data => {
                    new Chart(canvas, {
                        type: 'line',
                        data: {
                            labels: data.labels || [],
                            datasets: [{
                                label: 'Doanh thu (VND)',
                                data: data.values || [],
                                borderColor: '#1d4ed8',
                                backgroundColor: 'rgba(29, 78, 216, 0.08)',
                                borderWidth: 2,
                                tension: 0.3,
                                fill: true,
                                pointRadius: 3,
                                pointBackgroundColor: '#1d4ed8'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: 'rgba(17, 24, 39, 0.06)' },
                                    ticks: { font: { family: "'JetBrains Mono', monospace", size: 11 } }
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 12 } }
                                }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                })
                .catch(function (err) {
                    console.error('Error loading revenue chart:', err);
                });
        });
    </script>
@endpush
