@extends('layouts.AdminDashBoard')

@section('title', 'Tổng quan quản trị — DDK Mobile Market')

@section('content')
    <div class="container-fluid px-0">
        <div class="dashboard-page-header">
            <div>
                <h1 class="dashboard-page-title">Tổng quan hệ thống</h1>
                <p class="dashboard-page-subtitle">Theo dõi quy mô người dùng, đơn hàng và doanh thu toàn sàn.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-check2-square me-1"></i> Duyệt sản phẩm
                </a>
                <a href="{{ route('admin.wallet') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-wallet2 me-1"></i> Xem ví &amp; dòng tiền
                </a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats-card is-primary">
                    <div>
                        <div class="stats-card-label">Tổng người dùng</div>
                        <div class="stats-card-value">{{ number_format($users->count()) }}</div>
                        <div class="stats-card-meta">Tài khoản đăng ký trên sàn</div>
                    </div>
                    <span class="stats-card-icon"><i class="bi bi-people"></i></span>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats-card">
                    <div>
                        <div class="stats-card-label">Tổng đơn hàng</div>
                        <div class="stats-card-value">{{ number_format($totalOrders) }}</div>
                        <div class="stats-card-meta">Đơn đã ghi nhận hệ thống</div>
                    </div>
                    <span class="stats-card-icon"><i class="bi bi-bag-check"></i></span>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats-card">
                    <div>
                        <div class="stats-card-label">Tổng sản phẩm</div>
                        <div class="stats-card-value">{{ number_format($totalProducts) }}</div>
                        <div class="stats-card-meta">Sản phẩm đang quản lý</div>
                    </div>
                    <span class="stats-card-icon"><i class="bi bi-box-seam"></i></span>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats-card">
                    <div>
                        <div class="stats-card-label">Tổng doanh thu</div>
                        <div class="stats-card-value">{{ number_format($totalRevenue, 0, ',', '.') }} đ</div>
                        <div class="stats-card-meta">Giá trị giao dịch tích lũy</div>
                    </div>
                    <span class="stats-card-icon"><i class="bi bi-cash-stack"></i></span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-7">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">Trạng thái sản phẩm trên sàn</h2>
                        <span class="text-muted small">Phân bổ kiểm duyệt</span>
                    </div>
                    <div class="dashboard-card-body">
                        <div class="chart-canvas-wrap">
                            <canvas id="productStatusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">Cơ cấu người dùng</h2>
                        <span class="text-muted small">Theo vai trò tài khoản</span>
                    </div>
                    <div class="dashboard-card-body">
                        <div class="chart-canvas-wrap">
                            <canvas id="userTypeChart"></canvas>
                        </div>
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

            const userChartData = @json($userChartData ?? ['labels' => [], 'values' => []]);
            const productStatusData = @json($productStatusData ?? ['labels' => [], 'values' => []]);

            const userCanvas = document.getElementById('userTypeChart');
            if (userCanvas) {
                new Chart(userCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: userChartData.labels,
                        datasets: [{
                            data: userChartData.values,
                            backgroundColor: ['#1d4ed8', '#475569', '#94a3b8', '#cbd5e1'],
                            borderColor: '#ffffff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    padding: 16,
                                    font: { family: "'Plus Jakarta Sans', sans-serif", size: 12 }
                                }
                            }
                        }
                    }
                });
            }

            const productCanvas = document.getElementById('productStatusChart');
            if (productCanvas) {
                new Chart(productCanvas, {
                    type: 'bar',
                    data: {
                        labels: productStatusData.labels,
                        datasets: [{
                            label: 'Số lượng sản phẩm',
                            data: productStatusData.values,
                            backgroundColor: '#1d4ed8',
                            borderRadius: 6,
                            maxBarThickness: 44
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(17, 24, 39, 0.06)' },
                                ticks: { precision: 0, font: { family: "'JetBrains Mono', monospace", size: 11 } }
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
            }
        });
    </script>
@endpush
