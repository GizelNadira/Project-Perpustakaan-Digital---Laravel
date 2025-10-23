@extends('layouts.app')
@section('content')
@include('layouts.sidebar')

<div class="history-container">
    <h1>Riwayat Peminjaman</h1>

    <div class="table-responsive">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $r)
                <tr>
                    <td>{{ $r->buku->judul_buku }}</td>
                    <td>{{ $r->tgl_pinjam ? \Carbon\Carbon::parse($r->tgl_pinjam)->format('d M Y') : '-' }}</td>
                    <td>{{ $r->jatuh_tempo ? \Carbon\Carbon::parse($r->jatuh_tempo)->format('d M Y') : '-' }}</td>
                    <td>
                        <span class="status-badge status-{{ $r->status }}">
                            {{ ucfirst($r->status) }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($r->denda ?? 0, 0, ',', '.') }}</td>
                    <td>
                        @if($r->status === 'approved')
                            <form method="POST" action="{{ route('siswa.kembalikan', $r->id_peminjaman) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn-return">Kembalikan</button>
                            </form>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada riwayat peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
.history-container {
    margin-left: 260px;
    padding: 40px;
    font-family: 'Poppins', sans-serif;
    background-color: #f7f8fa;
    min-height: 100vh;
}

.history-container h1 {
    color: #0d1b2a;
    margin-bottom: 30px;
    font-size: 28px;
}

.table-responsive {
    overflow-x: auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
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

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-approved {
    background: #d1ecf1;
    color: #0c5460;
}

.status-dikembalikan {
    background: #d4edda;
    color: #155724;
}

.status-terlambat {
    background: #f8d7da;
    color: #721c24;
}

.btn-return {
    background: #0d1b2a;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    transition: background-color 0.3s;
}

.btn-return:hover {
    background: #162d54;
}

.text-muted {
    color: #6c757d;
}

.text-center {
    text-align: center;
    color: #6c757d;
    font-style: italic;
}
</style>
@endsection
