@extends('layouts.app')

@section('content')
@include('layouts.admin_sidebar')

<div class="dashboard-container">
    <div class="dashboard-content">
        <div class="welcome-section">
        <div class="welcome-content">
            <h1 class="welcome-title">
                <i class="bi bi-shield-check"></i>
                Halo, {{ Auth::user()->name }}!
            </h1>
            <p class="welcome-subtitle">Selamat datang di Dashboard Admin Perpustakaan Digital</p>
            <div class="welcome-stats">
                <div class="stat-item">
                    <i class="bi bi-calendar-date"></i>
                    <span>{{ now()->format('l, d F Y') }}</span>
                </div>
                <div class="stat-item">
                    <i class="bi bi-clock"></i>
                    <span>{{ now()->format('H:i') }} WIB</span>
                </div>
            </div>
        </div>
        <div class="welcome-image">
            <i class="bi bi-gear"></i>
        </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="bi bi-book"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ number_format($totalBuku) }}</h3>
                <p class="stat-label">Total Buku</p>
                <div class="stat-trend">
                    <i class="bi bi-bookmark-check-fill"></i>
                    <span>Dalam Sistem</span>
                </div>
            </div>
        </div>

        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="bi bi-journal-check"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ number_format($totalPeminjaman) }}</h3>
                <p class="stat-label">Total Peminjaman</p>
                <div class="stat-trend">
                    @if($loansTrend > 0)
                        <i class="bi bi-arrow-up-circle-fill text-success"></i>
                        <span class="text-success">+{{ number_format($loansTrend, 1) }}%</span>
                    @elseif($loansTrend < 0)
                        <i class="bi bi-arrow-down-circle-fill text-danger"></i>
                        <span class="text-danger">{{ number_format($loansTrend, 1) }}%</span>
                    @else
                        <i class="bi bi-dash-circle-fill text-muted"></i>
                        <span class="text-muted">0%</span>
                    @endif
                    <small class="text-muted ms-1">vs bulan lalu</small>
                </div>
            </div>
        </div>

        <div class="stat-card info">
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ number_format($totalUser) }}</h3>
                <p class="stat-label">Total User</p>
                <div class="stat-trend">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Terdaftar</span>
                </div>
            </div>
        </div>

        <div class="stat-card success">
            <div class="stat-icon">
                <i class="bi bi-person-badge"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ number_format($totalGuru ?? 0) }}</h3>
                <p class="stat-label">Total Guru</p>
                <div class="stat-trend">
                    <i class="bi bi-person-check-fill"></i>
                    <span>Aktif</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-section">
        <div class="dashboard-card chart-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-graph-up"></i> Tren Peminjaman Bulanan</h5>
            </div>
            <div class="card-body">
                <div class="chart-loading" id="monthlyLoansLoading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Memuat data...</p>
                </div>
                <canvas id="monthlyLoansChart" width="400" height="200" style="display: none;"></canvas>
            </div>
        </div>

        <div class="dashboard-card chart-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-star"></i> Buku Terpopuler</h5>
            </div>
            <div class="card-body">
                <div class="chart-loading" id="popularBooksLoading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Memuat data...</p>
                </div>
                <canvas id="popularBooksChart" width="400" height="200" style="display: none;"></canvas>
            </div>
        </div>
    </div>

    <!-- User Activity Metrics -->
    <div class="dashboard-card activity-card">
        <div class="card-header-custom">
            <h5><i class="bi bi-activity"></i> Aktivitas User</h5>
        </div>
        <div class="card-body">
            <div class="activity-grid">
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <div class="activity-content">
                        <h4>{{ number_format($userActivity['active_users']) }}</h4>
                        <p>User Aktif (30 hari)</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <div class="activity-content">
                        <h4>{{ number_format($userActivity['new_users_this_month']) }}</h4>
                        <p>User Baru Bulan Ini</p>
                        <div class="activity-trend">
                            @if($userActivity['new_users_trend'] > 0)
                                <i class="bi bi-arrow-up-circle-fill text-success"></i>
                                <span class="text-success">+{{ number_format($userActivity['new_users_trend'], 1) }}%</span>
                            @elseif($userActivity['new_users_trend'] < 0)
                                <i class="bi bi-arrow-down-circle-fill text-danger"></i>
                                <span class="text-danger">{{ number_format($userActivity['new_users_trend'], 1) }}%</span>
                            @else
                                <i class="bi bi-dash-circle-fill text-muted"></i>
                                <span class="text-muted">0%</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="login-trends-chart">
                <h6>Login Trends (7 hari terakhir)</h6>
                <div class="chart-loading" id="loginTrendsLoading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Memuat data...</p>
                </div>
                <canvas id="loginTrendsChart" width="400" height="150" style="display: none;"></canvas>
            </div>
        </div>
    </div>

    <!-- Alerts and Quick Actions -->
    <div class="dashboard-grid">
        <div class="dashboard-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-exclamation-triangle"></i> Peringatan Sistem
                    @if(count($overdueBooks) > 0 || count($lowStockBooks) > 0)
                        <span class="badge bg-danger ms-2">{{ count($overdueBooks) + count($lowStockBooks) }}</span>
                    @endif
                </h5>
            </div>
            <div class="card-body">
                @if(count($overdueBooks) > 0)
                    <div class="alert alert-warning">
                        <i class="bi bi-clock-history"></i>
                        <strong>{{ count($overdueBooks) }} buku</strong> melewati batas waktu pengembalian
                    </div>
                @endif
                @if(count($lowStockBooks) > 0)
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle"></i>
                        <strong>{{ count($lowStockBooks) }} buku</strong> stok rendah (kurang dari 5)
                    </div>
                @endif
                @if(count($overdueBooks) == 0 && count($lowStockBooks) == 0)
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i>
                        Semua sistem berjalan normal
                    </div>
                @endif
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-rocket"></i> Menu Cepat</h5>
            </div>
            <div class="card-body">
                <div class="quick-menu">
                    <a href="{{ route('admin.buku') }}" class="menu-item">
                        <i class="bi bi-book"></i>
                        <span>Kelola Buku</span>
                    </a>
                    <a href="{{ route('admin.users') }}" class="menu-item">
                        <i class="bi bi-people"></i>
                        <span>Kelola User</span>
                    </a>
                    <a href="{{ route('admin.peminjaman') }}" class="menu-item">
                        <i class="bi bi-journal-check"></i>
                        <span>Peminjaman</span>
                    </a>
                    <a href="{{ route('admin.laporan.peminjaman') }}" class="menu-item">
                        <i class="bi bi-bar-chart"></i>
                        <span>Laporan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



<script>
// Function to hide loading and show chart
function showChart(loadingId, chartId) {
    document.getElementById(loadingId).style.display = 'none';
    document.getElementById(chartId).style.display = 'block';
}

// Monthly Loans Chart
setTimeout(() => {
    const monthlyLoansCtx = document.getElementById('monthlyLoansChart').getContext('2d');
    const monthlyLoansData = @json($monthlyLoans);

    new Chart(monthlyLoansCtx, {
        type: 'line',
        data: {
            labels: monthlyLoansData.map(item => item.month),
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: monthlyLoansData.map(item => item.count),
                borderColor: '#0d1b2a',
                backgroundColor: 'rgba(13, 27, 42, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    showChart('monthlyLoansLoading', 'monthlyLoansChart');
}, 1000);

// Popular Books Chart
setTimeout(() => {
    const popularBooksCtx = document.getElementById('popularBooksChart').getContext('2d');
    const popularBooksData = @json($popularBooks);

    new Chart(popularBooksCtx, {
        type: 'bar',
        data: {
            labels: popularBooksData.map(item => item.judul.length > 20 ? item.judul.substring(0, 20) + '...' : item.judul),
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: popularBooksData.map(item => item.borrow_count),
                backgroundColor: '#17a2b8',
                borderColor: '#17a2b8',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    showChart('popularBooksLoading', 'popularBooksChart');
}, 1500);

// Login Trends Chart
setTimeout(() => {
    const loginTrendsCtx = document.getElementById('loginTrendsChart').getContext('2d');
    const loginTrendsData = @json($userActivity['login_trends']);

    new Chart(loginTrendsCtx, {
        type: 'line',
        data: {
            labels: loginTrendsData.map(item => item.date),
            datasets: [{
                label: 'Login Count',
                data: loginTrendsData.map(item => item.count),
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    showChart('loginTrendsLoading', 'loginTrendsChart');
}, 2000);
</script>
@endsection
