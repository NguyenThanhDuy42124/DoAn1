@extends('layouts.SellerDashBoard')

@section('title', 'Thống kê & Báo cáo — DDK Mobile Market')

@section('content')
    <div class="container-fluid px-0">
        <div class="dashboard-page-header">
            <div>
                <h1 class="dashboard-page-title">Thống kê &amp; Báo cáo doanh thu</h1>
                <p class="dashboard-page-subtitle">Phân tích khách hàng chi tiêu cao và xuất dữ liệu đơn hàng theo khoảng thời gian.</p>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-12 col-lg-5">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">Khách hàng mua nhiều nhất</h2>
                        <span class="text-muted small">Theo tổng giá trị</span>
                    </div>
                    <div class="dashboard-card-body">
                        <div class="chart-canvas-wrap">
                            <canvas id="topCustomersChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="dashboard-card h-100">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">Biểu đồ doanh thu</h2>
                        <div class="btn-group btn-group-sm" id="revenue-filter-group" role="group" aria-label="Chọn chu kỳ doanh thu">
                            <button type="button" class="btn btn-outline-primary active" data-range="7d" data-type="bar">7 ngày</button>
                            <button type="button" class="btn btn-outline-primary" data-range="1m" data-type="bar">1 tháng</button>
                            <button type="button" class="btn btn-outline-primary" data-range="1y" data-type="line">1 năm</button>
                        </div>
                    </div>
                    <div class="dashboard-card-body">
                        <div class="chart-canvas-wrap">
                            <canvas id="dynamicRevenueChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @livewire('seller.export-report-form')
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            const topCustomerLabels = @json($topCustomerLabels ?? []);
            const topCustomerValues = @json($topCustomerValues ?? []);

            const topCustomersEl = document.getElementById('topCustomersChart');
            if (topCustomersEl) {
                if (topCustomerLabels.length === 0) {
                    topCustomersEl.parentElement.innerHTML =
                        '<div class="d-flex h-100 justify-content-center align-items-center text-muted small">Chưa có dữ liệu khách hàng.</div>';
                } else {
                    new Chart(topCustomersEl.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: topCustomerLabels,
                            datasets: [{
                                label: 'Tổng chi tiêu (VND)',
                                data: topCustomerValues,
                                backgroundColor: ['#1d4ed8', '#3b82f6', '#60a5fa', '#93c5fd', '#cbd5e1'],
                                borderRadius: 4
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    grid: { color: 'rgba(17, 24, 39, 0.06)' },
                                    ticks: { font: { family: "'JetBrains Mono', monospace", size: 11 } }
                                },
                                y: {
                                    grid: { display: false }
                                }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                }
            }

            const dynamicCanvas = document.getElementById('dynamicRevenueChart');
            let dynamicChart = null;
            if (dynamicCanvas) {
                dynamicChart = new Chart(dynamicCanvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: [],
                        datasets: [{
                            label: 'Doanh thu (VND)',
                            data: [],
                            backgroundColor: '#1d4ed8',
                            borderColor: '#1d4ed8',
                            borderWidth: 2,
                            tension: 0.25,
                            fill: false,
                            borderRadius: 4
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
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });

                function loadRevenueChart(range, chartType) {
                    const url = `{{ route("seller.api.revenue.report") }}?range=${encodeURIComponent(range)}`;
                    fetch(url)
                        .then(res => res.json())
                        .then(data => {
                            dynamicChart.config.type = chartType;
                            dynamicChart.data.labels = data.labels || [];
                            dynamicChart.data.datasets[0].data = data.values || [];
                            dynamicChart.data.datasets[0].backgroundColor = chartType === 'line'
                                ? 'rgba(29, 78, 216, 0.1)'
                                : '#1d4ed8';
                            dynamicChart.data.datasets[0].fill = chartType === 'line';
                            dynamicChart.update();
                        })
                        .catch(function () {
                            if (dynamicCanvas.parentElement) {
                                dynamicCanvas.parentElement.innerHTML =
                                    '<div class="d-flex h-100 justify-content-center align-items-center text-danger small">Không thể tải dữ liệu biểu đồ.</div>';
                            }
                        });
                }

                const filterButtons = document.querySelectorAll('#revenue-filter-group button');
                filterButtons.forEach(btn => {
                    btn.addEventListener('click', function () {
                        filterButtons.forEach(b => b.classList.remove('active'));
                        this.classList.add('active');
                        loadRevenueChart(this.dataset.range || '7d', this.dataset.type || 'bar');
                    });
                });

                loadRevenueChart('7d', 'bar');
            }

            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const errorContainer = document.getElementById('date-range-error');
            if (startDateInput && endDateInput && errorContainer) {
                const validateRange = function () {
                    if (startDateInput.value && endDateInput.value && startDateInput.value > endDateInput.value) {
                        errorContainer.textContent = 'Ngày bắt đầu không được lớn hơn ngày kết thúc.';
                    } else {
                        errorContainer.textContent = '';
                    }
                };
                startDateInput.addEventListener('change', validateRange);
                endDateInput.addEventListener('change', validateRange);
            }
        });
    </script>
@endpush
