@extends('layouts.app')
@section('title',$b->judul_buku)

@section('content')
@include('layouts.sidebar')

<div class="book-detail-container">
    <div class="book-detail">
      <div class="cover" style="--cover-url: url('{{ asset('images/' . $b->cover) }}')"></div>

      <div class="info">
        <h1>{{ $b->judul_buku }}</h1>
        <p><strong>Penulis:</strong> {{ $b->penulis }}</p>
        <p><strong>Penerbit:</strong> {{ $b->penerbit }}</p>
        <p><strong>Tahun:</strong> {{ $b->tahun_terbit }}</p>
        <p><strong>Stok:</strong> {{ $b->stok }}</p>
        <a class="btn-primary" href="{{ route('siswa.pinjam', $b->id_buku) }}">Pinjam</a>
      </div>
    </div>
</div>

<style>
.book-detail-container {
    margin-left: 260px;
    padding: 40px;
    font-family: 'Poppins', sans-serif;
    background-color: #f7f8fa;
    min-height: 100vh;
}
.book-detail {
    display: flex;
    gap: 40px;
    max-width: 800px;
    margin: 0 auto;
}
.cover {
    width: 300px;
    height: 400px;
    background-color: #f0f0f0;
    background-image: var(--cover-url);
    background-size: cover;
    background-position: center;
    border-radius: 8px;
    flex-shrink: 0;
}
.info {
    flex: 1;
}
.info h1 {
    font-size: 28px;
    color: #0d1b2a;
    margin-bottom: 20px;
}
.info p {
    font-size: 16px;
    margin-bottom: 10px;
    color: #333;
}
.btn-primary {
    display: inline-block;
    background-color: #0d1b2a;
    color: white;
    padding: 12px 24px;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 20px;
    transition: background-color 0.3s;
}
.btn-primary:hover {
    background-color: #162d54;
}
</style>
@endsection
