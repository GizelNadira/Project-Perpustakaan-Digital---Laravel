@extends('layouts.app')

@section('content')
@include('layouts.sidebar')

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
                    <i class="bi bi-clock-fill"></i>
                    <span>Aktif</span>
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

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-lightbulb"></i> Tips & Info Admin</h5>
            </div>
            <div class="card-body">
                <div class="tips-list">
                    <div class="tip-item">
                        <div class="tip-icon info">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Manajemen Buku</h6>
                            <p>Kelola koleksi buku, tambah, edit, dan hapus data buku</p>
                        </div>
                    </div>
                    <div class="tip-item">
                        <div class="tip-icon warning">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Peminjaman</h6>
                            <p>Setujui atau tolak permintaan peminjaman dari siswa</p>
                        </div>
                    </div>
                    <div class="tip-item">
                        <div class="tip-icon success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Laporan</h6>
                            <p>Monitor aktivitas peminjaman dan denda melalui laporan</p>
                        </div>
                    </div>
                </div>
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

<style>
.dashboard-container {
    width: 100%;
    margin: 0;
    padding: 30px;
    font-family: 'Poppins', sans-serif;
    background-color: #f7f8fa;
    min-height: 100vh;
}

.welcome-section {
    background: linear-gradient(135deg, #0d1b2a 0%, #162d54 100%);
    border-radius: 20px;
    padding: 40px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    box-shadow: 0 10px 30px rgba(13, 27, 42, 0.3);
}

.welcome-content {
    flex: 1;
}

.welcome-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.welcome-title i {
    font-size: 3rem;
    opacity: 0.8;
}

.welcome-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 20px;
}

.welcome-stats {
    display: flex;
    gap: 30px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.95rem;
}

.welcome-image i {
    font-size: 8rem;
    opacity: 0.6;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-left: 5px solid;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.stat-card.primary {
    border-left-color: #0d1b2a;
}

.stat-card.warning {
    border-left-color: #ffc107;
}

.stat-card.info {
    border-left-color: #17a2b8;
}

.stat-card.success {
    border-left-color: #28a745;
}

.stat-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}

.stat-card.primary .stat-icon {
    background: linear-gradient(135deg, #0d1b2a, #162d54);
    color: white;
}

.stat-card.warning .stat-icon {
    background: linear-gradient(135deg, #ffc107, #fd7e14);
    color: white;
}

.stat-card.info .stat-icon {
    background: linear-gradient(135deg, #17a2b8, #5bc0de);
    color: white;
}

.stat-card.success .stat-icon {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    background: linear-gradient(135deg, #0d1b2a, #162d54);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-label {
    font-size: 1rem;
    color: #666;
    margin: 5px 0;
    font-weight: 500;
}

.stat-trend {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.85rem;
    font-weight: 500;
}

.stat-card.warning .stat-trend {
    color: #856404;
}

.stat-card.info .stat-trend {
    color: #0c5460;
}

.stat-card.primary .stat-trend {
    color: #0d1b2a;
}

.stat-card.success .stat-trend {
    color: #155724;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 25px;
}

.dashboard-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

.card-header-custom {
    background: linear-gradient(135deg, #0d1b2a 0%, #162d54 100%);
    color: white;
    padding: 20px 25px;
    margin: 0;
}

.card-header-custom h5 {
    margin: 0;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-body {
    padding: 25px;
}

.tips-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.tip-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 15px;
    border-radius: 10px;
    background: #f8f9fa;
    transition: background-color 0.3s ease;
}

.tip-item:hover {
    background: #e9ecef;
}

.tip-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.tip-icon.info {
    background: #d1ecf1;
    color: #0c5460;
}

.tip-icon.warning {
    background: #fff3cd;
    color: #856404;
}

.tip-icon.success {
    background: #d4edda;
    color: #155724;
}

.tip-content h6 {
    margin: 0 0 5px 0;
    font-weight: 600;
    color: #333;
}

.tip-content p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.quick-menu {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.menu-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    text-decoration: none;
    color: #495057;
    transition: all 0.3s ease;
    text-align: center;
}

.menu-item:hover {
    background: linear-gradient(135deg, #0d1b2a 0%, #162d54 100%);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(13, 27, 42, 0.3);
}

.menu-item i {
    font-size: 2rem;
    margin-bottom: 10px;
}

.menu-item span {
    font-weight: 500;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .dashboard-container {
        margin-left: 0;
        padding: 20px;
    }

    .welcome-section {
        flex-direction: column;
        text-align: center;
        padding: 30px 20px;
    }

    .welcome-title {
        font-size: 2rem;
    }

    .welcome-stats {
        justify-content: center;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .dashboard-grid {
        grid-template-columns: 1fr;
    }

    .quick-menu {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
