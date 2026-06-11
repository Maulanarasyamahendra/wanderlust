<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 mb-1 text-gray-800 fw-bold">Dashboard Admin</h2>
            <p class="text-muted mb-0">Ringkasan performa dan statistik WanderLust.</p>
        </div>
    </div>

    <!-- Stats Row (5 Cards) -->
    <div class="row mb-4">
        <!-- Pendapatan (Primary) -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 py-3" style="border-left: 5px solid var(--primary-color) !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pendapatan</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-wallet2 text-primary fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-muted text-uppercase mb-1">Total User</div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['users'] }}</div>
                        <i class="bi bi-people text-primary fs-3 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-muted text-uppercase mb-1">Total Pemesanan</div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['bookings'] }}</div>
                        <i class="bi bi-bookmark-check text-warning fs-3 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-muted text-uppercase mb-1">Destinasi</div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['destinations'] }}</div>
                        <i class="bi bi-geo-alt text-success fs-3 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-muted text-uppercase mb-1">Paket Wisata</div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['trip_packages'] }}</div>
                        <i class="bi bi-box text-info fs-3 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Chart Section -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card shadow-sm border-0 rounded-4 mb-4 h-100">
                <div class="card-header py-3 bg-white border-bottom-0 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Grafik Pemesanan (6 Bulan Terakhir)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 300px;">
                        <canvas id="myAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow-sm border-0 rounded-4 mb-4 h-100">
                <div class="card-header py-3 bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary">Akses Cepat</h6>
                </div>
                <div class="card-body pt-0">
                    <div class="d-grid gap-3">
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-primary py-3 rounded-3 text-start d-flex justify-content-between align-items-center shadow-sm">
                            <span><i class="bi bi-bookmark-check me-2 fs-5"></i> Kelola Pemesanan</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                        <a href="{{ route('admin.trip-packages.index') }}" class="btn btn-outline-info py-3 rounded-3 text-start d-flex justify-content-between align-items-center shadow-sm">
                            <span><i class="bi bi-box me-2 fs-5"></i> Kelola Paket Wisata</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary py-3 rounded-3 text-start d-flex justify-content-between align-items-center shadow-sm">
                            <span><i class="bi bi-people me-2 fs-5"></i> Kelola Pengguna</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var ctx = document.getElementById("myAreaChart");
            var myLineChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode(array_reverse($chartData['labels'])) !!},
                    datasets: [{
                        label: "Pemesanan",
                        lineTension: 0.3,
                        backgroundColor: "rgba(88, 176, 191, 0.05)",
                        borderColor: "rgba(88, 176, 191, 1)",
                        pointRadius: 4,
                        pointBackgroundColor: "rgba(88, 176, 191, 1)",
                        pointBorderColor: "rgba(255, 255, 255, 0.8)",
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: "rgba(88, 176, 191, 1)",
                        pointHitRadius: 10,
                        pointBorderWidth: 2,
                        data: {!! json_encode(array_reverse($chartData['data'])) !!},
                        fill: true,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false, drawBorder: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { maxTicksLimit: 5, padding: 10 },
                            grid: { color: "rgb(234, 236, 244)", drawBorder: false, borderDash: [2], zeroLineBorderDash: [2] }
                        }
                    }
                }
            });
        });
    </script>
</x-dashboard-layout>
