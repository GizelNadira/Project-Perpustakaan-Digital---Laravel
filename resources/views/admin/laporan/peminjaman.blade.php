@extends('layouts.app')

@section('content')
@include('layouts.admin_sidebar')
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">
<!-- Small responsive tweak & wider content area: define .content-main to control width/margin -->
<style>
    /* content-main: set margin-left to match sidebar width and allow wider max width */
    .content-main{
        margin-left: 260px; /* slightly wider than 240 to give breathing room */
        max-width: 1400px; /* make content area wider */
        width: calc(100% - 260px);
    }

    @media (max-width: 1024px) {
        .content-main{ margin-left: 220px; width: calc(100% - 220px); padding-left: 1rem; padding-right: 1rem; }
    }

    @media (max-width: 768px) {
        .content-main { margin-left: 0 !important; width: 100% !important; padding-left: 1rem !important; padding-right: 1rem !important; }
    }
</style>

<div class="flex">
    <!-- main content: use flex to place content after sidebar (sidebar may be fixed) -->
    <main class="flex-1 content-main mx-auto px-6 py-8 mt-8 gap-6">
        <div class="admin-card">
            <div class="admin-card-header">
                        <h4 class="admin-card-title mb-0">
                            <i class="bi bi-bar-chart"></i> Laporan Peminjaman
                        </h4>
                        <small class="admin-card-subtitle">Ringkasan aktivitas peminjaman buku</small>
                    </div>
                    <div class="card-body">
                        @if($laporan->count() > 0)
                            <div class="table-responsive">
                                <table class="admin-table">
                                    <thead>
                                        <tr>
                                            <th><i class="bi bi-person"></i> Peminjam</th>
                                            <th><i class="bi bi-book"></i> Buku</th>
                                            <th><i class="bi bi-calendar"></i> Tanggal Pinjam</th>
                                            <th><i class="bi bi-calendar-check"></i> Tanggal Kembali</th>
                                            <th><i class="bi bi-clock"></i> Durasi</th>
                                            <th><i class="bi bi-info-circle"></i> Status</th>
                                            <th class="text-end"><i class="bi bi-cash"></i> Denda</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($laporan as $l)
                                        <tr>
                                            <td>
                                                <strong>{{ $l->nama_peminjam }}</strong>
                                                @if($l->role === 'siswa')
                                                    <br><small class="text-muted">{{ ucfirst($l->role) }}</small>
                                                @elseif($l->role === 'guru')
                                                    <br><small class="text-muted">{{ ucfirst($l->role) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ Str::limit($l->judul_buku, 30) }}</strong>
                                                <br><small class="text-muted">Kode: {{ $l->kode_buku }}</small>
                                            </td>
                                            <td>{{ $l->tanggal_pinjam ? \Carbon\Carbon::parse($l->tanggal_pinjam)->format('d/m/Y') : '-' }}</td>
                                            <td>{{ $l->tanggal_kembali ? \Carbon\Carbon::parse($l->tanggal_kembali)->format('d/m/Y') : '-' }}</td>
                                            <td>{{ $l->durasi_pinjam }} hari</td>
                                            <td>
                                                @if($l->status === 'returned')
                                                    <span class="admin-badge admin-badge-success">
                                                        <i class="bi bi-check-circle"></i> Dikembalikan
                                                    </span>
                                                @else
                                                    <span class="admin-badge admin-badge-warning">
                                                        <i class="bi bi-clock"></i> Belum Dikembalikan
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($l->denda > 0)
                                                    <strong class="text-danger">Rp {{ number_format($l->denda, 0, ',', '.') }}</strong>
                                                @else
                                                    <span class="text-success">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-dark">
                                            <td colspan="6" class="text-end">
                                                <strong>Total Denda:</strong>
                                            </td>
                                            <td class="text-end">
                                                <strong class="text-danger fs-5">Rp {{ number_format($totalDenda, 0, ',', '.') }}</strong>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-4 mb-3">
                                    <div class="admin-stats-card border-info">
                                        <div class="card-body text-center">
                                            <h5 class="admin-stats-card-title text-info">
                                                <i class="bi bi-book"></i> Total Peminjaman
                                            </h5>
                                            <h2 class="text-info">{{ $laporan->count() }}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="admin-stats-card border-success">
                                        <div class="card-body text-center">
                                            <h5 class="admin-stats-card-title text-success">
                                                <i class="bi bi-check-circle"></i> Sudah Dikembalikan
                                            </h5>
                                            <h2 class="text-success">{{ $laporan->where('status', 'returned')->count() }}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="admin-stats-card border-danger">
                                        <div class="card-body text-center">
                                            <h5 class="admin-stats-card-title text-danger">
                                                <i class="bi bi-cash-coin"></i> Total Denda
                                            </h5>
                                            <h2 class="text-danger">Rp {{ number_format($totalDenda, 0, ',', '.') }}</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="admin-empty-state">
                                <i class="bi bi-bar-chart"></i>
                                <h3>Tidak Ada Data Laporan</h3>
                                <p>Belum ada aktivitas peminjaman yang tercatat.</p>
                            </div>
                        @endif
                    </div>
                </div>
        </main>
</div>
@endsection
