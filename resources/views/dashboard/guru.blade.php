@extends('layouts.app')

@section('content')
@include('layouts.sidebar')

<div class="dashboard-container">
    <div class="dashboard-content">
        <div class="welcome-section">
        <div class="welcome-content">
            <h1 class="welcome-title">
                <i class="bi bi-person-badge"></i>
                Halo, {{ $user->name }}!
            </h1>
            <p class="welcome-subtitle">Selamat datang di Dashboard Guru Perpustakaan Digital</p>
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
                <p class="stat-label">Buku Tersedia</p>
                <div class="stat-trend">
                    <i class="bi bi-bookmark-check-fill"></i>
                    <span>Siap Dipinjam</span>
                </div>
            </div>
        </div>

        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="bi bi-journal-check"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ number_format($bukuDipinjam) }}</h3>
                <p class="stat-label">Buku Dipinjam</p>
                <div class="stat-trend">
                    <i class="bi bi-clock-fill"></i>
                    <span>Dalam Proses</span>
                </div>
            </div>
        </div>

        <div class="stat-card info">
            <div class="stat-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ number_format($riwayat) }}</h3>
                <p class="stat-label">Riwayat Peminjaman</p>
                <div class="stat-trend">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Total</span>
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
                            <h6>Masa Peminjaman</h6>
                            <p>Buku dapat dipinjam maksimal 7 hari dari tanggal peminjaman</p>
                        </div>
                    </div>
                    <div class="tip-item">
                        <div class="tip-icon warning">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Denda Keterlambatan</h6>
                            <p>Denda Rp 1.000 per hari keterlambatan pengembalian buku</p>
                        </div>
                    </div>
                    <div class="tip-item">
                        <div class="tip-icon success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Pengembalian</h6>
                            <p>Kembalikan buku tepat waktu untuk menghindari denda</p>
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
                    <a href="{{ route('guru.katalog') }}" class="menu-item">
                        <i class="bi bi-search"></i>
                        <span>Cari Buku</span>
                    </a>
                    <a href="{{ route('guru.riwayat') }}" class="menu-item">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat</span>
                    </a>
                    <a href="{{ route('guru.denda') }}" class="menu-item">
                        <i class="bi bi-cash-coin"></i>
                        <span>Denda</span>
                    </a>
                    <a href="#" class="menu-item" onclick="alert('Fitur sedang dikembangkan')">
                        <i class="bi bi-star"></i>
                        <span>Favorit</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
 </div>

@endsection

<!-- styles moved to perpus.css -->
<!-- removed inline <style> for konsistensi -->
<!-- .dashboard-container {
    width: 100%;
    margin: 0;
    padding: 30px;
    font-family: 'Poppins', sans-serif;
    background-color: #f7f8fa;
    min-height: 100vh;
    animation: fadeInUp 0.8s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.welcome-section {
    background: linear-gradient(135deg, #0B1D3A 0%, #162d54 100%);
    border-radius: 20px;
    padding: 40px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #FFFFFF;
    box-shadow: 0 15px 40px rgba(11, 29, 58, 0.4);
    position: relative;
    overflow: hidden;
    animation: slideInLeft 0.8s ease-out 0.2s both;
}

.welcome-section::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(43, 79, 255, 0.1) 0%, transparent 70%);
    border-radius: 50%;
    transform: translate(50%, -50%);
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.welcome-content {
    flex: 1;
    z-index: 1;
}

.welcome-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 15px;
    animation: fadeInUp 0.8s ease-out 0.4s both;
}

.welcome-title i {
    font-size: 3rem;
    opacity: 0.9;
    color: #2B4FFF;
    filter: drop-shadow(0 0 10px rgba(43, 79, 255, 0.3));
}

.welcome-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 20px;
    animation: fadeInUp 0.8s ease-out 0.6s both;
}

.welcome-stats {
    display: flex;
    gap: 30px;
    animation: fadeInUp 0.8s ease-out 0.8s both;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.95rem;
}

.stat-item i {
    color: #2B4FFF;
}

.welcome-image {
    z-index: 1;
    animation: slideInRight 0.8s ease-out 0.4s both;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.welcome-image i {
    font-size: 8rem;
    opacity: 0.7;
    color: #2B4FFF;
    filter: drop-shadow(0 0 20px rgba(43, 79, 255, 0.2));
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
    animation: fadeInUp 0.8s ease-out 1s both;
}

.stat-card {
    background: #FFFFFF;
    border-radius: 20px;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 25px;
    box-shadow: 0 10px 30px rgba(11, 29, 58, 0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border-left: 6px solid;
    position: relative;
    overflow: hidden;
    animation: slideInUp 0.6s ease-out calc(1.2s + var(--delay, 0)) both;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #2B4FFF, #0B1D3A);
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.stat-card:hover::before {
    transform: scaleX(1);
}

.stat-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 50px rgba(11, 29, 58, 0.2);
}

.stat-card.primary {
    border-left-color: #0B1D3A;
}

.stat-card.warning {
    border-left-color: #ffc107;
}

.stat-card.info {
    border-left-color: #17a2b8;
}

.stat-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    position: relative;
    z-index: 1;
}

.stat-card.primary .stat-icon {
    background: linear-gradient(135deg, #0B1D3A, #162d54);
    color: #FFFFFF;
    box-shadow: 0 8px 25px rgba(11, 29, 58, 0.3);
}

.stat-card.warning .stat-icon {
    background: linear-gradient(135deg, #ffc107, #fd7e14);
    color: #FFFFFF;
}

.stat-card.info .stat-icon {
    background: linear-gradient(135deg, #17a2b8, #5bc0de);
    color: #FFFFFF;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    background: linear-gradient(135deg, #0B1D3A, #2B4FFF);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: countUp 2s ease-out forwards;
}

@keyframes countUp {
    from {
        opacity: 0;
        transform: scale(0.5);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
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
    color: #0B1D3A;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 25px;
    animation: fadeInUp 0.8s ease-out 1.4s both;
}

.dashboard-card {
    background: #FFFFFF;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(11, 29, 58, 0.1);
    overflow: hidden;
    transition: all 0.4s ease;
    animation: slideInUp 0.6s ease-out 1.6s both;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 50px rgba(11, 29, 58, 0.15);
}

.card-header-custom {
    background: linear-gradient(135deg, #0B1D3A 0%, #162d54 100%);
    color: #FFFFFF;
    padding: 25px 30px;
    margin: 0;
    position: relative;
}

.card-header-custom::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2B4FFF, transparent);
}

.card-header-custom h5 {
    margin: 0;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
}

.card-header-custom h5 i {
    color: #2B4FFF;
    filter: drop-shadow(0 0 8px rgba(43, 79, 255, 0.4));
}

.card-body {
    padding: 30px;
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
    padding: 20px;
    border-radius: 15px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    transition: all 0.3s ease;
    border: 1px solid rgba(43, 79, 255, 0.1);
    animation: fadeInLeft 0.5s ease-out calc(1.8s + var(--delay, 0)) both;
}

.tip-item:hover {
    background: linear-gradient(135deg, #2B4FFF 0%, #0B1D3A 100%);
    color: #FFFFFF;
    transform: translateX(10px);
    box-shadow: 0 8px 25px rgba(43, 79, 255, 0.2);
}

@keyframes fadeInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.tip-icon {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.tip-icon.info {
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
    color: #0c5460;
}

.tip-icon.warning {
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
    color: #856404;
}

.tip-icon.success {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
}

.tip-item:hover .tip-icon.info {
    background: linear-gradient(135deg, #17a2b8, #138496);
    color: #FFFFFF;
}

.tip-item:hover .tip-icon.warning {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    color: #FFFFFF;
}

.tip-item:hover .tip-icon.success {
    background: linear-gradient(135deg, #28a745, #1e7e34);
    color: #FFFFFF;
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

.tip-item:hover .tip-content h6,
.tip-item:hover .tip-content p {
    color: #FFFFFF;
}

.quick-menu {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.menu-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 25px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 15px;
    text-decoration: none;
    color: #495057;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    text-align: center;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
    animation: bounceIn 0.6s ease-out calc(2s + var(--delay, 0)) both;
}

.menu-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(43, 79, 255, 0.1), transparent);
    transition: left 0.5s ease;
}

.menu-item:hover::before {
    left: 100%;
}

.menu-item:hover {
    background: linear-gradient(135deg, #0B1D3A 0%, #162d54 100%);
    color: #FFFFFF;
    transform: translateY(-8px) scale(1.05);
    box-shadow: 0 15px 40px rgba(11, 29, 58, 0.3);
    border-color: #2B4FFF;
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.3);
    }
    50% {
        opacity: 1;
        transform: scale(1.05);
    }
    70% {
        transform: scale(0.9);
    }
    100% {
        opacity: 1;
        transform: scale(1);
    }
}

.menu-item i {
    font-size: 2.5rem;
    margin-bottom: 12px;
    transition: all 0.3s ease;
}

.menu-item:hover i {
    color: #2B4FFF;
    transform: scale(1.2);
    filter: drop-shadow(0 0 10px rgba(43, 79, 255, 0.5));
}

.menu-item span {
    font-weight: 600;
    font-size: 0.95rem;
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

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #0B1D3A, #2B4FFF);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #2B4FFF, #0B1D3A);
} -->
