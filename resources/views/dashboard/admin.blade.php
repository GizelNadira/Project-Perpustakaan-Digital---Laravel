@extends('layouts.app')

@section('content')
@include('layouts.admin_sidebar')
<div class="admin-dashboard">
    <div class="dashboard-container">
    <div class="dashboard-content">
        <div class="welcome-section">
        <div class="welcome-content">
            <h1 class="welcome-title">
                <i class="bi bi-person-circle"></i>
                Halo, {{ $user->name }}!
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
            <i class="bi bi-book-half"></i>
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
                    <i class="bi bi-arrow-up-circle-fill"></i>
                    <span>Koleksi Lengkap</span>
                </div>
            </div>
        </div>

        <div class="stat-card success">
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ number_format($totalUser) }}</h3>
                <p class="stat-label">Total Pengguna</p>
                <div class="stat-trend">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>Aktif</span>
                </div>
            </div>
        </div>

        <div class="stat-card info">
            <div class="stat-icon">
                <i class="bi bi-journal-check"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ number_format($totalPeminjaman) }}</h3>
                <p class="stat-label">Total Peminjaman</p>
                <div class="stat-trend">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Bulanan</span>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-lightbulb"></i> Tips & Info</h5>
            </div>
            <div class="card-body">
                <div class="tips-list">
                    <div class="tip-item">
                        <div class="tip-icon info">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Manajemen Sistem</h6>
                            <p>Kelola pengguna, buku, dan peminjaman dengan mudah melalui menu admin</p>
                        </div>
                    </div>
                    <div class="tip-item">
                        <div class="tip-icon warning">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Laporan & Monitoring</h6>
                            <p>Pantau aktivitas peminjaman dan denda melalui laporan yang tersedia</p>
                        </div>
                    </div>
                    <div class="tip-item">
                        <div class="tip-icon success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Sistem Terintegrasi</h6>
                            <p>Semua data terhubung dan terupdate secara real-time</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-gear"></i> Menu Cepat</h5>
            </div>
            <div class="card-body">
                <div class="quick-menu">
                    <a href="{{ route('admin.buku') }}" class="menu-item">
                        <i class="bi bi-book"></i>
                        <span>Kelola Buku</span>
                    </a>
                    <a href="{{ route('admin.peminjaman') }}" class="menu-item">
                        <i class="bi bi-journal-check"></i>
                        <span>Peminjaman</span>
                    </a>
                    <a href="{{ route('admin.laporan.peminjaman') }}" class="menu-item">
                        <i class="bi bi-graph-up"></i>
                        <span>Laporan</span>
                    </a>
                    <a href="{{ route('admin.laporan.denda') }}" class="menu-item">
                        <i class="bi bi-cash-coin"></i>
                        <span>Denda</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
