@extends('doanhnghiep.quanly')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@section('quanly')


<style>
    .dark-mode body {
        background-color: #0b0b10;
    }

    /* Nền vùng dashboard */
    .dark-mode .dashboard-mini {
        background: transparent;
    }

    /* CARD */
    .dark-mode .mini-card {
        background: #181820;
        border-color: #2b2d3a;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.9);
    }

    /* TITLE + ICON */
    .dark-mode .card-title {
        color: #f9fafb;
    }

    /* Giữ màu icon nhưng sáng hơn trên nền tối */
    .dark-mode .card-title .text-primary {
        color: #60a5fa !important;
    }

    .dark-mode .card-title .text-success {
        color: #34d399 !important;
    }

    .dark-mode .card-title .text-warning {
        color: #fbbf24 !important;
    }

    /* STAT BADGE */
    .dark-mode .card-stat {
        background: #111118;
        color: #9ca3af;
        border: 1px solid #252632;
    }

    /* Vùng chứa chart nếu muốn hơi tối */
    .dark-mode .chart-wrapper-sm,
    .dark-mode .chart-wrapper-md {
        background: transparent;
    }

    :root {
        --bg-color: #f3f4f6;
        --card-bg: #ffffff;
        --text-main: #374151;
        --text-sub: #9ca3af;
        --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        --radius: 12px;
    }

    body {
        background-color: var(--bg-color);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        font-size: 0.875rem;
        /* Chữ nhỏ gọn */
    }

    .dashboard-mini {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Grid Layout: Compact */
    .grid-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        /* 2 cột bằng nhau */
        gap: 20px;
    }

    .grid-item-full {
        grid-column: span 2;
        /* Chiếm hết 2 cột */
    }

    /* Card Styling */
    .mini-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        padding: 20px;
        box-shadow: var(--shadow);
        border: 1px solid #e5e7eb;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /* Header nhỏ gọn */
    .card-header-mini {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .card-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-main);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-stat {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-sub);
        background: #f9fafb;
        padding: 4px 10px;
        border-radius: 6px;
    }

    /* Vùng chứa Canvas - Fix chiều cao nhỏ */
    .chart-wrapper-sm {
        position: relative;
        height: 200px;
        /* Chiều cao cố định nhỏ */
        width: 100%;
    }

    .chart-wrapper-md {
        position: relative;
        height: 280px;
        /* Chiều cao vừa phải cho biểu đồ tháng */
        width: 100%;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .grid-container {
            grid-template-columns: 1fr;
        }

        .grid-item-full {
            grid-column: span 1;
        }
    }
</style>

<div class="dashboard-mini">
    <div class="grid-container">

        <div class="mini-card" data-aos="fade-up">
            <div class="card-header-mini">
                <h5 class="card-title">
                    <i class="bi bi-bar-chart-fill text-primary"></i> Doanh thu ngày
                </h5>
                <span class="card-stat">7 ngày qua</span>
            </div>
            <div class="chart-wrapper-sm">
                <canvas id="doanhThuChart"></canvas>
            </div>
        </div>

        <div class="mini-card" data-aos="fade-up" data-aos-delay="100">
            <div class="card-header-mini">
                <h5 class="card-title">
                    <i class="bi bi-graph-up-arrow text-success"></i> Số đơn hàng
                </h5>
                <span class="card-stat text-success">Hoạt động</span>
            </div>
            <div class="chart-wrapper-sm">
                <canvas id="donHangChart"></canvas>
            </div>
        </div>

        <div class="mini-card grid-item-full" data-aos="fade-up" data-aos-delay="200">
            <div class="card-header-mini">
                <h5 class="card-title">
                    <i class="bi bi-calendar-check text-warning"></i> Tổng quan tháng
                </h5>
                <span class="card-stat">Năm {{ date('Y') }}</span>
            </div>
            <div class="chart-wrapper-md">
                <canvas id="doanhThuThangChart"></canvas>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ngay = @json($ngay);
        const doanhThu = @json($doanhThu);
        const soDonHang = @json($soDonHang);
        const thang = @json($thang ?? []);
        const doanhThuThang = @json($doanhThuThang ?? []);


        Chart.defaults.font.size = 11;
        Chart.defaults.font.family = "Inter, sans-serif";
        Chart.defaults.color = '#6b7280';

        const compactOptions = (isCurrency = false) => ({
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 8,
                    cornerRadius: 4,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            let val = context.parsed.y;
                            return isCurrency ? val.toLocaleString('vi-VN') + ' ₫' : val;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        maxRotation: 0,
                        autoSkip: true
                    }
                },
                y: {
                    border: {
                        display: false
                    },
                    grid: {
                        color: '#f3f4f6'
                    },
                    beginAtZero: true,
                    ticks: {

                        callback: function(value) {
                            if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
                            if (value >= 1000) return (value / 1000).toFixed(0) + 'k';
                            return value;
                        }
                    }
                }
            }
        });


        new Chart(document.getElementById('doanhThuChart'), {
            type: 'bar',
            data: {
                labels: ngay,
                datasets: [{
                    data: doanhThu,
                    backgroundColor: '#6366f1',
                    borderRadius: 4,
                    barThickness: 12,
                    hoverBackgroundColor: '#4f46e5'
                }]
            },
            options: compactOptions(true)
        });


        const ctx2 = document.getElementById('donHangChart').getContext('2d');

        let grad2 = ctx2.createLinearGradient(0, 0, 0, 200);
        grad2.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
        grad2.addColorStop(1, 'rgba(16, 185, 129, 0)');

        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: ngay,
                datasets: [{
                    data: soDonHang,
                    borderColor: '#10b981',
                    backgroundColor: grad2,
                    borderWidth: 2,
                    pointRadius: 2,
                    pointHoverRadius: 4,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: compactOptions(false)
        });


        const ctx3 = document.getElementById('doanhThuThangChart').getContext('2d');
        let grad3 = ctx3.createLinearGradient(0, 0, 0, 300);
        grad3.addColorStop(0, 'rgba(245, 158, 11, 0.2)');
        grad3.addColorStop(1, 'rgba(245, 158, 11, 0)');

        new Chart(ctx3, {
            type: 'line',
            data: {
                labels: thang,
                datasets: [{
                    data: doanhThuThang,
                    borderColor: '#f59e0b',
                    backgroundColor: grad3,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#f59e0b',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: compactOptions(true)
        });
    });
</script>

@endsection