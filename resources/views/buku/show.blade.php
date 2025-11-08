@extends('layouts.app')
@section('title',$b->judul_buku)

@section('content')
@include('layouts.sidebar')

<div class="book-detail-container">
    <div class="book-detail">
      <div class="cover">
        <img src="{{ asset('images/' . $b->cover) }}" alt="Cover {{ $b->judul_buku }}" loading="lazy" width="500" height="700">
      </div>

      <div class="info">
        <h1>{{ $b->judul_buku }}</h1>
        <p><strong>Penulis:</strong> {{ $b->penulis }}</p>
        <p><strong>Penerbit:</strong> {{ $b->penerbit }}</p>
        <p><strong>Tahun:</strong> {{ $b->tahun_terbit }}</p>
        <p><strong>Stok:</strong> {{ $b->stok }}</p>
        @if(!empty($b->isbn))
        <div class="isbn-block">
            <p><strong>ISBN:</strong> <span id="isbnText">{{ $b->isbn }}</span></p>
            <div class="isbn-barcode">
                <svg id="isbnBarcode" data-isbn="{{ $b->isbn }}"></svg>
            </div>
            <div class="isbn-qr">
                <div id="isbnQRCode"
                     data-isbn="{{ $b->isbn }}"
                     data-url="{{ url()->current() }}"
                     aria-label="QR Code ISBN"></div>
            </div>
        </div>
        @endif
        @if($b->sinopsis)
        <div class="sinopsis-section">
            <h3>Sinopsis</h3>
            <p class="sinopsis-text">{{ $b->sinopsis }}</p>
        </div>
        @endif
        @php $role = auth()->user()->role === 'guru' ? 'guru' : 'siswa'; @endphp
        <div class="btn-row">
            <a class="btn-secondary" href="{{ route($role.'.katalog') }}">Kembali</a>
            <a class="btn-primary" href="{{ route($role.'.pinjam.form', $b->id_buku) }}">Ajukan Peminjaman</a>
        </div>
      </div>
    </div>
</div>

@if(!empty($b->isbn))
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" integrity="sha512-Mn0Q0bXkqQeY2m0wqYw7oJz3wX0lq8o5lVjWk3YyG6V5YgHqYQhOe4x0Z9nqg3fVvE7vWm2zvQ4lY8GJwPpG1w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
  (function(){
    var el = document.getElementById('isbnBarcode');
    if (!el) return;
    var raw = (el.getAttribute('data-isbn') || '').toUpperCase().replace(/[^0-9X]/g,'');
    if (!raw) return;
    var format = raw.length === 13 ? 'EAN13' : (raw.length === 10 ? 'ISBN10' : null);
    try {
      if (format === 'EAN13') {
        JsBarcode(el, raw, {format:'EAN13', displayValue:true, fontSize:14, height:60, margin:8});
      } else if (format === 'ISBN10') {
        JsBarcode(el, raw, {format:'CODE128', displayValue:true, fontSize:14, height:60, margin:8});
      }
    } catch(e) { /* silently ignore */ }
    // Render QR code that encodes ISBN and URL
    var qrEl = document.getElementById('isbnQRCode');
    if (qrEl && window.QRCode) {
      var isbn = qrEl.getAttribute('data-isbn') || '';
      var url = qrEl.getAttribute('data-url') || window.location.href;
      var payload = JSON.stringify({ isbn: isbn, url: url });
      new QRCode(qrEl, { text: payload, width: 132, height: 132, correctLevel: QRCode.CorrectLevel.M });
    }
  })();
  </script>
@endif
@endsection
