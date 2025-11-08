@extends('layouts.app')
@section('title','Daftar Buku')

@section('content')
@include('layouts.sidebar')

<div class="katalog-container">
    <div class="hero-section">
        <div class="hero-decoration">
            <div class="decoration-circle circle-1"></div>
            <div class="decoration-circle circle-2"></div>
            <div class="decoration-circle circle-3"></div>
        </div>
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">
                    <span class="hero-text-main">Perpustakaan</span>
                    <span class="hero-text-accent">Digital</span>
                </h1>
                <p class="hero-subtitle">Temukan berbagai koleksi buku untuk menambah wawasan dan pengetahuanmu</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">{{ $bukus->total() }}</span>
                        <span class="stat-label">Total Buku</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="search-section">
        <div class="search-container">
            <div class="search-input-group">
                <div class="search-input-wrapper">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Cari judul buku, penulis, atau penerbit...">
                </div>
                <button class="search-btn">
                    <i class="bi bi-search"></i>
                    Cari
                </button>
            </div>
            <div class="quick-filters">
                <button class="filter-btn active">
                    <i class="bi bi-grid"></i>
                    Semua
                </button>
                <button class="filter-btn">
                    <i class="bi bi-book"></i>
                    Akademik
                </button>
                <button class="filter-btn">
                    <i class="bi bi-journal-text"></i>
                    Non-Akademik
                </button>
            </div>
        </div>
    </div>

    <div class="book-grid">
        @foreach($bukus as $bk)
        <article class="book-card">
            <div class="card-ribbon">
                <span class="ribbon {{ $bk->stok > 0 ? 'available' : 'unavailable' }}">
                    {{ $bk->stok > 0 ? 'Tersedia' : 'Dipinjam' }}
                </span>
            </div>
            <div class="card-inner">
                <a href="{{ route('buku.show', $bk->id_buku) }}" class="book-link">
                    <div class="cover">
                        <img src="{{ asset('images/' . $bk->cover) }}" alt="Cover {{ $bk->judul_buku }}" loading="lazy">
                        <div class="cover-overlay">
                            <i class="bi bi-eye-fill"></i>
                            <span>Lihat Detail</span>
                        </div>
                    </div>
                    <div class="book-info">
                        <h3>{{ $bk->judul_buku }}</h3>
                        <div class="book-meta">
                            <div class="meta-item">
                                <i class="bi bi-person"></i>
                                {{ $bk->penulis }}
                            </div>
                            <div class="meta-item">
                                <i class="bi bi-building"></i>
                                {{ $bk->penerbit }}
                            </div>
                            <div class="meta-item">
                                <i class="bi bi-calendar3"></i>
                                {{ $bk->tahun_terbit }}
                            </div>
                        </div>
                        @if($bk->sinopsis)
                        <div class="sinopsis-preview">
                            <p class="sinopsis-text">{{ Str::limit($bk->sinopsis, 100) }}</p>
                        </div>
                        @endif
                        <div class="book-footer">
                            <div class="stok-indicator">
                                <div class="stok-bar">
                                    <div class="stok-fill" style="width: {{ ($bk->stok / 5) * 100 }}%"></div>
                                </div>
                                <span class="stok-text">{{ $bk->stok }} tersedia</span>
                            </div>
                        </div>
                    </div>
                </a>
                <div class="card-actions">
                    <button class="btn-favorite" aria-label="Tambah ke favorit">
                        <i class="bi bi-heart"></i>
                    </button>
                    @if($bk->stok > 0)
                    <a href="{{ route('peminjaman.create', $bk->id_buku) }}" class="btn-pinjam">
                        <i class="bi bi-journal-plus"></i>
                        Pinjam Buku
                    </a>
                    @else
                    <button class="btn-pinjam disabled" disabled>
                        <i class="bi bi-journal-x"></i>
                        Tidak Tersedia
                    </button>
                    @endif
                </div>
            </div>
        </article>
        @endforeach
    </div>

    <div class="pagination-container">
        <div class="pagination-info">
            Menampilkan {{ $bukus->firstItem() }}-{{ $bukus->lastItem() }} dari {{ $bukus->total() }} buku
        </div>
        <div class="pagination">
            {{ $bukus->links() }}
        </div>
    </div>
</div>

@endsection
