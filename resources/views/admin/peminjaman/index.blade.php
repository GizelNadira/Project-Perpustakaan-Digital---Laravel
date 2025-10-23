@extends('layouts.app')
@section('content')
<div style="background-color: #f7f8fa; min-height: 100vh; padding: 40px;">
<h1>Daftar Peminjaman</h1>
<table class="table">
  <thead><tr><th>#</th><th>User</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th>Denda</th><th>Aksi</th></tr></thead>
  <tbody>
    @foreach($items as $p)
    <tr>
      <td>{{ $p->id_peminjaman }}</td>
      <td>{{ $p->user->name }} ({{ $p->user->role }})</td>
      <td>{{ $p->buku->judul_buku }}</td>
      <td>{{ $p->tgl_pinjam ?? '-' }}</td>
      <td>{{ $p->jatuh_tempo ?? '-' }}</td>
      <td>{{ $p->status }}</td>
      <td>Rp {{ number_format($p->denda,0,',','.') }}</td>
      <td>
        @if($p->status === 'pending')
          <!-- Approve form: admin harus masukkan tgl_pinjam & jatuh_tempo -->
          <form style="display:inline" method="POST" action="{{ route('admin.peminjaman.approve', $p->id_peminjaman) }}">
            @csrf
            <input type="date" name="tgl_pinjam" required>
            <input type="date" name="jatuh_tempo" required>
            <button class="btn-primary">Approve</button>
          </form>
          <form style="display:inline" method="POST" action="{{ route('admin.peminjaman.reject', $p->id_peminjaman) }}">
            @csrf
            <button class="btn-ghost">Reject</button>
          </form>
        @elseif($p->status === 'return_requested' || $p->status === 'approved')
          <form method="POST" action="{{ route('admin.peminjaman.approveReturn', $p->id_peminjaman) }}">
            @csrf
            <input type="date" name="tgl_kembali" required>
            <button class="btn-primary">Setujui Pengembalian</button>
          </form>
        @else
          <span class="muted">Tidak ada aksi</span>
        @endif
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
{{ $items->links() }}
</div>
@endsection
