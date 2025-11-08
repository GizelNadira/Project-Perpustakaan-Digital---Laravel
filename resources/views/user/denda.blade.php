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
@endsection
