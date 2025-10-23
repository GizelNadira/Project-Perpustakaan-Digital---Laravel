@extends('layouts.app')

@section('title', 'Denda Saya')

@section('content')
@include('layouts.sidebar')

<div class="denda-container">
    <h1>Daftar Denda</h1>

    @if($denda->isEmpty())
        <div class="no-denda">
            <div class="no-denda-icon">🎉</div>
            <h3>Kamu tidak memiliki denda!</h3>
            <p>Selamat! Kamu telah mengembalikan semua buku tepat waktu.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tanggal Kembali</th>
                        <th>Denda</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($denda as $d)
                        <tr>
                            <td>{{ $d->buku->judul_buku }}</td>
                            <td>{{ $d->tgl_pinjam ? \Carbon\Carbon::parse($d->tgl_pinjam)->format('d M Y') : '-' }}</td>
                            <td>{{ $d->jatuh_tempo ? \Carbon\Carbon::parse($d->jatuh_tempo)->format('d M Y') : '-' }}</td>
                            <td>{{ $d->tgl_kembali ? \Carbon\Carbon::parse($d->tgl_kembali)->format('d M Y') : '-' }}</td>
                            <td class="denda-amount">Rp {{ number_format($d->denda ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <span class="status-badge status-terlambat">
                                    Terlambat
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="total-denda">
            <h4>Total Denda: Rp {{ number_format($denda->sum('denda'), 0, ',', '.') }}</h4>
        </div>
    @endif
</div>

<style>
.denda-container {
    margin-left: 260px;
    padding: 40px;
    font-family: 'Poppins', sans-serif;
    background-color: #f7f8fa;
    min-height: 100vh;
}

.denda-container h1 {
    color: #0d1b2a;
    margin-bottom: 30px;
    font-size: 28px;
}

.no-denda {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}

.no-denda-icon {
    font-size: 64px;
    margin-bottom: 20px;
}

.no-denda h3 {
    color: #0d1b2a;
    margin-bottom: 10px;
}

.no-denda p {
    color: #6c757d;
    font-size: 16px;
}

.table-responsive {
    overflow-x: auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.modern-table thead th {
    background: #0d1b2a;
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
    border: none;
}

.modern-table tbody td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.modern-table tbody tr:hover {
    background-color: #f8f9fa;
}

.denda-amount {
    font-weight: 600;
    color: #dc3545;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-terlambat {
    background: #f8d7da;
    color: #721c24;
}

.total-denda {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
}

.total-denda h4 {
    color: #856404;
    margin: 0;
    font-size: 20px;
    font-weight: 600;
}
</style>
@endsection
