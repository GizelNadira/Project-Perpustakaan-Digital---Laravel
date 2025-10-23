@extends('layouts.app')

@section('content')
<div class="container-fluid" style="background-color: #f7f8fa; min-height: 100vh; padding: 40px;">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-cash-coin"></i> Laporan Denda Pengguna
                    </h4>
                    <small class="text-muted">Ringkasan denda yang belum dibayar oleh pengguna</small>
                </div>
                <div class="card-body">
                    @if($summary->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th><i class="bi bi-person"></i> Nama Pengguna</th>
                                        <th><i class="bi bi-person-badge"></i> Role</th>
                                        <th class="text-end"><i class="bi bi-cash"></i> Total Denda</th>
                                        <th class="text-center"><i class="bi bi-info-circle"></i> Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($summary as $s)
                                    <tr>
                                        <td>
                                            <strong>{{ $s->user->name }}</strong>
                                            @if($s->user->role === 'siswa')
                                                <br><small class="text-muted">{{ $s->user->siswa->kelas ?? 'N/A' }}</small>
                                            @elseif($s->user->role === 'guru')
                                                <br><small class="text-muted">Guru</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $s->user->role === 'admin' ? 'primary' : ($s->user->role === 'guru' ? 'success' : 'info') }}">
                                                {{ ucfirst($s->user->role) }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-danger">Rp {{ number_format($s->total_denda, 0, ',', '.') }}</strong>
                                        </td>
                                        <td class="text-center">
                                            @if($s->total_denda > 0)
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-exclamation-triangle"></i> Belum Dibayar
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle"></i> Lunas
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <td colspan="2" class="text-end">
                                            <strong>Total Keseluruhan:</strong>
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-danger fs-5">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card border-info">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-info">
                                            <i class="bi bi-people"></i> Total Pengguna dengan Denda
                                        </h5>
                                        <h2 class="text-info">{{ $summary->where('total_denda', '>', 0)->count() }}</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-danger">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-danger">
                                            <i class="bi bi-cash-coin"></i> Total Denda Belum Dibayar
                                        </h5>
                                        <h2 class="text-danger">Rp {{ number_format($total, 0, ',', '.') }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                            <h4 class="mt-3 text-success">Tidak Ada Denda</h4>
                            <p class="text-muted">Semua pengguna telah melunasi dendanya.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.table th {
    vertical-align: middle;
    font-weight: 600;
}

.table td {
    vertical-align: middle;
}

.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.card-header {
    background: linear-gradient(135deg, #0d1b2a 0%, #162d54 100%);
    color: white;
    border-radius: 12px 12px 0 0 !important;
    border: none;
}

.badge {
    font-size: 0.75rem;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }

    .card-body {
        padding: 1rem;
    }
}
</style>
@endsection
