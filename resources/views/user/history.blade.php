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
                            <form method="POST" action="{{ route('siswa.kembalikan', $r->id) }}" style="display: inline;">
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

@endsection
