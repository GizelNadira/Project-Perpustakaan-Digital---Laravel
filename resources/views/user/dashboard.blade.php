@extends('layouts.app')

@section('title', 'Dashboard Pengguna')

@section('content')
<div class="container mt-4">
    <h3>Halo, {{ Auth::user()->name }}</h3>
    <h5>Riwayat Peminjaman Buku</h5>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat as $r)
                <tr>
                    <td>{{ $r->buku->judul_buku ?? '-' }}</td>
                    <td>{{ $r->tgl_pinjam }}</td>
                    <td>{{ $r->jatuh_tempo }}</td>
                    <td>{{ ucfirst($r->status) }}</td>
                    <td>Rp {{ number_format($r->denda, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
