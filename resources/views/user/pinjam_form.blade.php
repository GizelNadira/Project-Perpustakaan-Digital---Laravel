@extends('layouts.app')
@section('content')
@include('layouts.sidebar')

<div class="pinjam-container">
  <div class="pinjam-card">
    <h1 class="title">Form Pengajuan Peminjaman</h1>

    <div class="book-summary">
      <div class="cover">
        <img src="{{ asset('images/' . $buku->cover) }}" alt="Cover {{ $buku->judul_buku }}" loading="lazy" width="300" height="420">
      </div>
      <div class="meta">
        <h2 class="book-title">{{ $buku->judul_buku }}</h2>
        <p><strong>Penulis:</strong> {{ $buku->penulis }}</p>
        <p><strong>Penerbit:</strong> {{ $buku->penerbit }}</p>
        <p><strong>Tahun:</strong> {{ $buku->tahun_terbit }}</p>
        <p><strong>Stok:</strong> {{ $buku->stok }}</p>
      </div>
    </div>

    <div class="info">
      <p>Setelah Anda mengajukan, permintaan akan berstatus <strong>pending</strong> dan menunggu <strong>persetujuan admin</strong>. Tanggal pinjam dan jatuh tempo akan ditetapkan oleh admin saat menyetujui.</p>
    </div>

    @php 
      $role = auth()->user()->role === 'guru' ? 'guru' : 'siswa'; 
      $detailUrl = $role === 'guru' ? route('guru.buku.show', $buku->id_buku) : route('buku.show', $buku->id_buku);
    @endphp
    <form method="POST" action="{{ route($role.'.pinjam', $buku->id_buku) }}" class="actions">
      @csrf
      <div class="saran-section" style="width:100%; margin-right:auto; margin-left:auto;">
        <h3 class="section-title">Saran Lama Peminjaman</h3>
        <div class="saran-grid">
          <div class="form-group">
            <label for="saran_hari">Berapa hari? (maks 7)</label>
            <input type="number" id="saran_hari" name="saran_hari" class="form-control" min="1" max="7" placeholder="Misal: 3">
            <small class="hint">Admin dapat menyetujui berbeda dari saran Anda.</small>
          </div>
          <div class="form-group">
            <label for="catatan_saran">Catatan untuk Admin (opsional)</label>
            <textarea id="catatan_saran" name="catatan_saran" class="form-control" rows="3" placeholder="Contoh: Saya butuh waktu 3 hari untuk menyelesaikan bacaan."></textarea>
          </div>
        </div>
      </div>
      <a id="btnCancel" href="{{ $detailUrl }}" class="btn-secondary">Batal</a>
      <button type="submit" class="btn-primary">Ajukan Sekarang</button>
    </form>
  </div>
</div>

<script>
  (function(){
    var btn = document.getElementById('btnCancel');
    if (!btn) return;
    btn.addEventListener('click', function(e){
      var sameOrigin = document.referrer && new URL(document.referrer).origin === window.location.origin;
      if (sameOrigin) {
        e.preventDefault();
        history.back();
      }
    });
  })();
</script>
@endsection
