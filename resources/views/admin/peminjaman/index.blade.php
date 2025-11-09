@extends('layouts.app')

@section('content')
@include('layouts.admin_sidebar')
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">
<style>
    /* Kelola Peminjaman Styles - Full Code */
    .content-main {
        margin-left: 260px;
        max-width: 1400px;
        width: calc(100% - 260px);
        background: #f5f7fb;
        min-height: 100vh;
        padding: 2rem;
    }

    /* Admin Card */
    .admin-card {
        max-width: none !important;
        width: 100% !important;
        margin: 0 auto !important;
        background: var(--admin-white) !important;
        border-radius: var(--admin-border-radius-xl) !important;
        box-shadow: var(--admin-shadow-xl) !important;
        overflow: hidden !important;
    }

    /* Admin Card Header dengan Navy Theme */
    .admin-card-header {
        background: linear-gradient(135deg, var(--admin-navy) 0%, var(--admin-navy-dark) 100%) !important;
        color: var(--admin-white) !important;
        padding: 2rem !important;
        border-radius: var(--admin-border-radius-xl) var(--admin-border-radius-xl) 0 0 !important;
    }

    .admin-card-title {
        color: var(--admin-white) !important;
        font-size: var(--admin-font-size-3xl) !important;
        font-weight: 800 !important;
        display: flex !important;
        align-items: center !important;
        gap: 1rem !important;
        margin-bottom: 0.5rem !important;
    }

    .admin-card-title i {
        color: var(--admin-blue-light) !important;
        filter: drop-shadow(0 0 10px var(--admin-blue-glow)) !important;
    }

    .admin-card-subtitle {
        color: rgba(255, 255, 255, 0.9) !important;
        font-size: var(--admin-font-size-lg) !important;
        margin: 0 !important;
    }

    /* Stats Cards Enhancement */
    .admin-stats-card {
        background: var(--admin-white) !important;
        border-radius: var(--admin-border-radius-lg) !important;
        box-shadow: var(--admin-shadow) !important;
        transition: var(--admin-transition-smooth) !important;
        border-top: 4px solid !important;
        height: 100% !important;
    }

    .admin-stats-card:hover {
        transform: translateY(-5px) !important;
        box-shadow: var(--admin-shadow-lg) !important;
    }

    .admin-stats-card.border-warning {
        border-top-color: var(--admin-warning) !important;
    }

    .admin-stats-card.border-info {
        border-top-color: var(--admin-info) !important;
    }

    .admin-stats-card.border-success {
        border-top-color: var(--admin-success) !important;
    }

    .admin-stats-card.border-danger {
        border-top-color: var(--admin-danger) !important;
    }

    .admin-stats-card .card-body {
        padding: 1.5rem !important;
        text-align: center !important;
    }

    .admin-stats-card-title {
        font-size: var(--admin-font-size-base) !important;
        font-weight: 600 !important;
        margin-bottom: 1rem !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.5rem !important;
    }

    .admin-stats-card h2 {
        font-size: var(--admin-font-size-3xl) !important;
        font-weight: 800 !important;
        margin: 0 !important;
        line-height: 1.2 !important;
    }

    /* Filter Section dengan Biru Muda */
    .admin-filter-section {
        background: var(--admin-white) !important;
        border-radius: var(--admin-border-radius-lg) !important;
        padding: 1.5rem !important;
        margin-bottom: 2rem !important;
        box-shadow: var(--admin-shadow) !important;
        border: 1px solid rgba(139, 198, 255, 0.2) !important;
    }

    /* Search Input dengan Biru Muda */
    .admin-filter-section .position-relative .form-control {
        border: 2px solid var(--admin-gray-medium) !important;
        border-radius: 10px !important;
        padding: 12px 12px 12px 40px !important;
        font-size: var(--admin-font-size-base) !important;
        transition: var(--admin-transition-smooth) !important;
    }

    .admin-filter-section .position-relative .form-control:focus {
        border-color: var(--admin-blue-light) !important;
        box-shadow: 0 0 0 3px rgba(139, 198, 255, 0.2) !important;
        outline: none !important;
    }

    /* Select Filter dengan Biru Muda */
    .admin-filter-section .form-select {
        border: 2px solid var(--admin-gray-medium) !important;
        border-radius: 10px !important;
        padding: 12px !important;
        font-size: var(--admin-font-size-base) !important;
        transition: var(--admin-transition-smooth) !important;
        min-width: 200px !important;
    }

    .admin-filter-section .form-select:focus {
        border-color: var(--admin-blue-light) !important;
        box-shadow: 0 0 0 3px rgba(139, 198, 255, 0.2) !important;
        outline: none !important;
    }

    /* Tombol dengan Biru Muda Accent */
    .admin-filter-section .btn-primary {
        background: linear-gradient(135deg, var(--admin-blue-light) 0%, #A8D4FF 100%) !important;
        color: var(--admin-navy) !important;
        border: none !important;
        border-radius: 10px !important;
        padding: 12px 24px !important;
        font-weight: 600 !important;
        font-size: var(--admin-font-size-base) !important;
        transition: var(--admin-transition-smooth) !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        box-shadow: 0 4px 12px rgba(139, 198, 255, 0.3) !important;
    }

    .admin-filter-section .btn-primary:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 18px rgba(139, 198, 255, 0.4) !important;
        background: linear-gradient(135deg, #A8D4FF 0%, var(--admin-blue-light) 100%) !important;
        color: var(--admin-navy) !important;
    }

    .admin-filter-section .btn-light {
        background: transparent !important;
        color: var(--admin-gray-dark) !important;
        border: 2px solid var(--admin-gray-medium) !important;
        border-radius: 10px !important;
        padding: 12px 24px !important;
        font-weight: 600 !important;
        font-size: var(--admin-font-size-base) !important;
        transition: var(--admin-transition-smooth) !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        text-decoration: none !important;
    }

    .admin-filter-section .btn-light:hover {
        background: var(--admin-gray-light) !important;
        color: var(--admin-navy) !important;
        border-color: var(--admin-blue-light) !important;
        transform: translateY(-2px) !important;
    }

    /* Table Styles */
    .table-responsive {
        width: 100% !important;
        overflow-x: visible !important;
        padding: 0 !important;
    }

    .admin-table {
        width: 100% !important;
        min-width: 100% !important;
        table-layout: fixed !important;
    }

    .admin-table th {
        background: linear-gradient(135deg, var(--admin-navy) 0%, var(--admin-navy-light) 100%) !important;
        color: var(--admin-white) !important;
        padding: 1rem !important;
        font-weight: 600 !important;
        border: none !important;
        text-align: left !important;
    }

    .admin-table th.text-center {
        text-align: center !important;
    }

    .admin-table td {
        padding: 1rem !important;
        border-bottom: 1px solid var(--admin-gray-light) !important;
        vertical-align: middle !important;
    }

    .admin-table tr:hover {
        background: rgba(139, 198, 255, 0.05) !important;
    }

    /* Column Widths sesuai dengan inline style */
    .admin-table th:nth-child(1),
    .admin-table td:nth-child(1) { 
        width: 3% !important;  /* ID */
    }

    .admin-table th:nth-child(2),
    .admin-table td:nth-child(2) { 
        width: 10% !important;  /* Peminjam */
    }

    .admin-table th:nth-child(3),
    .admin-table td:nth-child(3) { 
        width: 12% !important;  /* Buku */
    }

    .admin-table th:nth-child(4),
    .admin-table td:nth-child(4) { 
        width: 10% !important;  /* Tgl Pinjam */
        white-space: nowrap !important;
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
    }

    .admin-table th:nth-child(5),
    .admin-table td:nth-child(5) { 
        width: 10% !important;  /* Jatuh Tempo */
        white-space: nowrap !important;
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
    }

    .admin-table th:nth-child(6),
    .admin-table td:nth-child(6) { 
        width: 13% !important;  /* Status */
        white-space: nowrap !important;
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
    }

    .admin-table th:nth-child(7),
    .admin-table td:nth-child(7) { 
        width: 10% !important;  /* Denda */
        white-space: nowrap !important;
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
    }

    .admin-table th:nth-child(8),
    .admin-table td:nth-child(8) { 
        width: 32% !important;  /* Aksi */
    }

    /* Badge Status - Prevent Overflow */
    .admin-badge {
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.25rem !important;
        white-space: nowrap !important;
        max-width: 100% !important;
        overflow: visible !important;
        font-size: 11px !important;
        padding: 6px 10px !important;
    }

    /* Action Grid */
    .action-grid {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 1rem !important;
        min-width: 300px !important;
    }

    .col-left, .col-right {
        display: flex !important;
        flex-direction: column !important;
        gap: 0.5rem !important;
    }

    .col-title {
        font-size: var(--admin-font-size-sm) !important;
        font-weight: 600 !important;
        color: var(--admin-navy) !important;
        display: flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        margin-bottom: 0.5rem !important;
    }

    .col-title i {
        color: var(--admin-blue-light) !important;
    }

    .action-group {
        background: rgba(139, 198, 255, 0.05) !important;
        padding: 0.75rem !important;
        border-radius: var(--admin-border-radius) !important;
        border: 1px solid rgba(139, 198, 255, 0.2) !important;
    }

    .form-label-small {
        font-size: var(--admin-font-size-xs) !important;
        font-weight: 600 !important;
        color: var(--admin-navy) !important;
        margin-bottom: 0.5rem !important;
    }

    .saran-box {
        background: rgba(255, 243, 205, 0.3) !important;
        padding: 0.5rem !important;
        border-radius: var(--admin-border-radius) !important;
        border-left: 3px solid var(--admin-warning) !important;
        margin-bottom: 0.5rem !important;
    }

    .saran-badge {
        font-size: var(--admin-font-size-xs) !important;
        font-weight: 600 !important;
        color: var(--admin-warning) !important;
        display: flex !important;
        align-items: center !important;
        gap: 0.25rem !important;
    }

    .saran-note {
        font-size: var(--admin-font-size-xs) !important;
        color: var(--admin-gray-dark) !important;
        font-style: italic !important;
        margin-top: 0.25rem !important;
    }

    .approval-actions {
        display: flex !important;
        flex-direction: column !important;
        gap: 0.5rem !important;
    }

    .btn-group {
        display: flex !important;
        gap: 0.5rem !important;
    }

    /* Tombol Aksi */
    .admin-btn-success {
        background: linear-gradient(135deg, var(--admin-success) 0%, #2ECC71 100%) !important;
        color: var(--admin-white) !important;
        border: none !important;
        border-radius: var(--admin-border-radius) !important;
        padding: 0.5rem 1rem !important;
        font-size: var(--admin-font-size-sm) !important;
        font-weight: 600 !important;
        transition: var(--admin-transition-smooth) !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        cursor: pointer !important;
        box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3) !important;
    }

    .admin-btn-success:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.4) !important;
        background: linear-gradient(135deg, #2ECC71 0%, var(--admin-success) 100%) !important;
    }

    .admin-btn-danger {
        background: linear-gradient(135deg, var(--admin-danger) 0%, #E74C3C 100%) !important;
        color: var(--admin-white) !important;
        border: none !important;
        border-radius: var(--admin-border-radius) !important;
        padding: 0.5rem 1rem !important;
        font-size: var(--admin-font-size-sm) !important;
        font-weight: 600 !important;
        transition: var(--admin-transition-smooth) !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        cursor: pointer !important;
        box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3) !important;
    }

    .admin-btn-danger:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 12px rgba(231, 76, 60, 0.4) !important;
        background: linear-gradient(135deg, #E74C3C 0%, var(--admin-danger) 100%) !important;
    }

    .delete-slot {
        margin-top: auto !important;
        padding-top: 0.5rem !important;
        border-top: 1px solid var(--admin-gray-light) !important;
    }

    .delete-slot.right {
        text-align: right !important;
    }

    /* Empty State */
    .admin-empty-state {
        text-align: center !important;
        padding: 3rem 2rem !important;
        color: var(--admin-gray-dark) !important;
    }

    .admin-empty-state i {
        font-size: 4rem !important;
        margin-bottom: 1rem !important;
        opacity: 0.5 !important;
        color: var(--admin-blue-light) !important;
    }

    .admin-empty-state h3 {
        font-size: var(--admin-font-size-xl) !important;
        margin-bottom: 0.5rem !important;
        color: var(--admin-navy) !important;
    }

    .admin-empty-state p {
        font-size: var(--admin-font-size-base) !important;
        margin: 0 !important;
    }

    /* Pagination */
    .mt-6 {
        margin-top: 3rem !important;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .content-main {
            margin-left: 220px;
            width: calc(100% - 220px);
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        .action-grid {
            grid-template-columns: 1fr !important;
        }
    }

    @media (max-width: 768px) {
        .content-main {
            margin-left: 0 !important;
            width: 100% !important;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
        
        .admin-card-header {
            padding: 1.5rem !important;
            text-align: center;
        }
        
        .admin-card-title {
            justify-content: center !important;
            font-size: var(--admin-font-size-2xl) !important;
        }
        
        .admin-filter-section .d-flex {
            flex-direction: column !important;
            gap: 1rem !important;
        }
        
        .admin-filter-section .form-select {
            min-width: 100% !important;
        }
        
        .admin-filter-section .btn-primary,
        .admin-filter-section .btn-light {
            width: 100% !important;
            justify-content: center !important;
        }
        
        .table-responsive {
            overflow-x: auto !important;
        }
        
        /* Reset column widths on mobile */
        .admin-table th:nth-child(1),
        .admin-table td:nth-child(1),
        .admin-table th:nth-child(2),
        .admin-table td:nth-child(2),
        .admin-table th:nth-child(3),
        .admin-table td:nth-child(3),
        .admin-table th:nth-child(4),
        .admin-table td:nth-child(4),
        .admin-table th:nth-child(5),
        .admin-table td:nth-child(5),
        .admin-table th:nth-child(6),
        .admin-table td:nth-child(6),
        .admin-table th:nth-child(7),
        .admin-table td:nth-child(7),
        .admin-table th:nth-child(8),
        .admin-table td:nth-child(8) {
            width: auto !important;
            min-width: 120px !important;
        }
        
        .admin-table td:nth-child(8) {
            min-width: 300px !important;
        }
    }

    @media (max-width: 480px) {
        .content-main {
            padding: 1rem 0.5rem !important;
        }
        
        .admin-card {
            margin: 0.5rem !important;
            width: calc(100% - 1rem) !important;
        }
        
        .admin-stats-card .card-body {
            padding: 1rem !important;
        }
        
        .admin-stats-card h2 {
            font-size: var(--admin-font-size-2xl) !important;
        }
        
        .action-grid {
            min-width: 250px !important;
        }
    }
</style>

<div class="flex">
    <main class="flex-1 content-main mx-auto px-6 py-8 mt-8 gap-6">
        <div class="admin-card" style="max-width: none; width: 100%;">
            <div class="admin-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="admin-card-title mb-0">
                        <i class="bi bi-arrow-left-right"></i> Kelola Peminjaman
                    </h4>
                    <small class="admin-card-subtitle">Manajemen peminjaman dan pengembalian buku</small>
                </div>
            </div>
            <div class="card-body px-4">
                <!-- Summary Stats -->
                <div class="row mt-4">
                    <div class="col-md-3 mb-3">
                        <div class="admin-stats-card border-warning">
                            <div class="card-body text-center">
                                <h5 class="admin-stats-card-title text-warning">
                                    <i class="bi bi-clock"></i> Menunggu
                                </h5>
                                <h2 class="text-warning">{{ $peminjaman->where('status', 'pending')->count() }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="admin-stats-card border-info">
                            <div class="card-body text-center">
                                <h5 class="admin-stats-card-title text-info">
                                    <i class="bi bi-check-circle"></i> Disetujui
                                </h5>
                                <h2 class="text-info">{{ $peminjaman->where('status', 'approved')->count() }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="admin-stats-card border-success">
                            <div class="card-body text-center">
                                <h5 class="admin-stats-card-title text-success">
                                    <i class="bi bi-check2-all"></i> Dikembalikan
                                </h5>
                                <h2 class="text-success">{{ $peminjaman->where('status', 'returned')->count() }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="admin-stats-card border-danger">
                            <div class="card-body text-center">
                                <h5 class="admin-stats-card-title text-danger">
                                    <i class="bi bi-cash-coin"></i> Total Denda
                                </h5>
                                <h2 class="text-danger">Rp {{ number_format($peminjaman->sum('denda'), 0, ',', '.') }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search & Filter Section -->
                <div class="admin-filter-section mb-4">
                    <form method="GET" action="{{ route('admin.peminjaman') }}" class="d-flex gap-3 align-items-center">
                        <div class="position-relative flex-grow-1">
                            <i class="bi bi-search position-absolute start-3 top-50 translate-middle-y text-muted"></i>
                            <input type="text" 
                                   name="search" 
                                   class="form-control ps-5" 
                                   placeholder="Cari peminjaman berdasarkan nama atau judul buku..." 
                                   value="{{ request('search') }}"
                                   style="border-radius: 10px; padding: 12px 12px 12px 40px;">
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <select name="status" class="form-select" style="min-width: 200px; border-radius: 10px; padding: 12px;">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                <option value="return_requested" {{ request('status') == 'return_requested' ? 'selected' : '' }}>Permintaan Kembali</option>
                            </select>
                            <button type="submit" class="btn btn-primary" style="padding: 12px 24px; border-radius: 10px;">
                                <i class="bi bi-search"></i> Cari
                            </button>
                            <a href="{{ route('admin.peminjaman') }}" class="btn btn-light" style="padding: 12px 24px; border-radius: 10px;">
                                <i class="bi bi-x-circle"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Peminjaman Table -->
                @if($peminjaman->count() > 0)
                    <div class="table-responsive px-0">
                        <table class="admin-table" style="width: 100%; min-width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 3%;">ID</th>
                                    <th style="width: 10%;">Peminjam</th>
                                    <th style="width: 12%;">Buku</th>
                                    <th style="width: 10%;">Tgl Pinjam</th>
                                    <th style="width: 10%;">Jatuh Tempo</th>
                                    <th style="width: 13%;">Status</th>
                                    <th style="width: 10%;">Denda</th>
                                    <th style="width: 32%;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjaman as $p)
                                    <tr>
                                        <td>{{ $p->id }}</td>
                                        <td>
                                            <strong>{{ $p->user->name }}</strong>
                                            <br><small class="text-muted">{{ ucfirst($p->user->role) }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ Str::limit($p->buku->judul_buku, 30) }}</strong>
                                            <br><small class="text-muted">Kode: {{ $p->buku->kode_buku }}</small>
                                        </td>
                                        <td>{{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $p->jatuh_tempo ? \Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y') : '-' }}</td>
                                        <td>
                                            @if($p->status === 'pending')
                                                <span class="admin-badge admin-badge-warning">
                                                    <i class="bi bi-clock"></i> Menunggu
                                                </span>
                                            @elseif($p->status === 'approved')
                                                <span class="admin-badge admin-badge-info">
                                                    <i class="bi bi-check-circle"></i> Disetujui
                                                </span>
                                            @elseif($p->status === 'returned')
                                                <span class="admin-badge admin-badge-success">
                                                    <i class="bi bi-check2-all"></i> Dikembalikan
                                                </span>
                                            @elseif($p->status === 'rejected')
                                                <span class="admin-badge admin-badge-danger">
                                                    <i class="bi bi-x-circle"></i> Ditolak
                                                </span>
                                            @elseif($p->status === 'return_requested')
                                                <span class="admin-badge admin-badge-primary">
                                                    <i class="bi bi-arrow-left-circle"></i> Permintaan Kembali
                                                </span>
                                            @else
                                                <span class="admin-badge admin-badge-secondary">{{ $p->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($p->denda > 0)
                                                <span class="text-danger fw-bold">Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-success">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="action-grid">
                                                <div class="col-left">
                                                    <div class="col-title"><i class="bi bi-shield-check"></i> Persetujuan</div>
                                                    @if($p->status === 'pending')
                                                        <!-- Kiri: Setujui + Tolak (disandingkan) -->
                                                        <div class="action-group">
                                                            <label class="form-label-small">Tgl Pinjam: <span>{{ now()->format('d/m/Y') }}</span></label>
                                                            @if(!empty($p->saran_hari) || !empty($p->catatan_saran))
                                                                <div class="saran-box">
                                                                    @if(!empty($p->saran_hari))
                                                                        <span class="saran-badge"><i class="bi bi-lightbulb"></i> Saran {{ $p->saran_hari }} hari</span>
                                                                    @endif
                                                                    @if(!empty($p->catatan_saran))
                                                                        <div class="saran-note">"{{ Str::limit($p->catatan_saran, 80) }}"</div>
                                                                    @endif
                                                                </div>
                                                            @endif
                                                            <div class="approval-actions">
                                                                <form class="approve-form confirmable" data-confirm-message="Setujui peminjaman ini?" method="POST" action="{{ route('admin.peminjaman.approve', $p->id) }}">
                                                                    @csrf
                                                                    <input type="date" name="jatuh_tempo" class="form-control form-control-sm mb-2" required value="{{ !empty($p->saran_hari) ? \Carbon\Carbon::now()->addDays($p->saran_hari)->format('Y-m-d') : '' }}">
                                                                    <div class="btn-group">
                                                                        <button type="submit" class="admin-btn-success btn-sm">
                                                                            <i class="bi bi-check"></i> Setujui
                                                                        </button>
                                                                        <button type="button" class="admin-btn-danger btn-sm reject-btn">
                                                                            <i class="bi bi-x"></i> Tolak
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                                <form class="reject-form d-none" method="POST" action="{{ route('admin.peminjaman.reject', $p->id) }}">
                                                                    @csrf
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="col-spacer"></div>
                                                    @endif
                                                </div>
                                                <div class="col-right">
                                                    <div class="col-title"><i class="bi bi-arrow-repeat"></i> Pengembalian</div>
                                                    @if($p->status === 'return_requested' || $p->status === 'approved')
                                                        <!-- Kanan: Tanggal Kembali + Setujui Kembali -->
                                                        <div class="action-group">
                                                            <form class="confirmable" data-confirm-message="Setujui pengembalian buku ini?" method="POST" action="{{ route('admin.peminjaman.approveReturn', $p->id) }}">
                                                                @csrf
                                                                <div class="d-flex flex-column gap-2">
                                                                    <input type="date" name="tgl_kembali" class="form-control form-control-sm w-100" required>
                                                                    <button type="submit" class="admin-btn-success btn-sm w-100">
                                                                        <i class="bi bi-check2-all"></i> Setujui Kembali
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    @else
                                                        <span class="text-muted small">-</span>
                                                    @endif

                                                    <!-- Kanan bawah: tombol Hapus -->
                                                    <div class="delete-slot right">
                                                        <form class="confirmable" data-confirm-message="Hapus data peminjaman ini? Tindakan tidak bisa dibatalkan." method="POST" action="{{ route('admin.peminjaman.delete', $p->id) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="admin-btn-danger btn-sm">
                                                                <i class="bi bi-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-6">
                        {{ $peminjaman->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="admin-empty-state">
                        <i class="bi bi-arrow-left-right"></i>
                        <h3>Tidak ada data peminjaman</h3>
                        <p>Belum ada permintaan peminjaman yang tercatat dalam sistem.</p>
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>

<script>
// JavaScript untuk tombol tolak
document.addEventListener('DOMContentLoaded', function() {
    // Tombol tolak
    const rejectButtons = document.querySelectorAll('.reject-btn');
    rejectButtons.forEach(button => {
        button.addEventListener('click', function() {
            const confirmMessage = "Tolak peminjaman ini? Tindakan tidak bisa dibatalkan.";
            if (confirm(confirmMessage)) {
                const rejectForm = this.closest('.action-group').querySelector('.reject-form');
                rejectForm.submit();
            }
        });
    });

    // Confirmable forms
    const confirmableForms = document.querySelectorAll('.confirmable');
    confirmableForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const confirmMessage = this.getAttribute('data-confirm-message');
            if (confirmMessage && !confirm(confirmMessage)) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection