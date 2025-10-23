@extends('layouts.app')
@section('title','Daftar Buku')

@section('content')
@include('layouts.sidebar')

<div class="katalog-container">
    <h1>Daftar Buku</h1>
    <div class="book-grid">
      @foreach($bukus as $bk)
      <article class="book-card">
        <a href="{{ route('buku.show', $bk->id_buku) }}">
          <div class="cover" style="--cover-url: url('{{ asset('images/' . $bk->cover) }}')"></div>

          <h3>{{ $bk->judul_buku }}</h3>
          <p class="meta">{{ $bk->penulis }} • {{ $bk->penerbit }} • {{ $bk->tahun_terbit }}</p>
        </a>
      </article>
      @endforeach
    </div>

    <div class="pagination">{{ $bukus->links() }}</div>
</div>

<style>
.katalog-container {
    margin-left: 260px;
    padding: 40px;
    font-family: 'Poppins', sans-serif;
    background-color: #f7f8fa;
    min-height: 100vh;
}
.book-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
}
.book-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}
.book-card:hover {
    transform: translateY(-5px);
}
.book-card a {
    text-decoration: none;
    color: inherit;
}
.cover {
    height: 250px;
    background-color: #f0f0f0;
    background-image: var(--cover-url);
    background-size: cover;
    background-position: center;
}
.book-card h3 {
    font-size: 16px;
    padding: 15px 15px 5px;
    margin: 0;
    color: #0d1b2a;
}
.meta {
    font-size: 12px;
    color: #666;
    padding: 0 15px 15px;
    margin: 0;
}
.pagination {
    margin-top: 40px;
    text-align: center;
}
</style>
@endsection
