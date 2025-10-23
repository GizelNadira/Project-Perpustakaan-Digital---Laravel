@extends('layouts.app')
@section('content')
@include('layouts.sidebar')

<div class="katalog-container">
    <div class="hero-section">
        <h1>📚 Katalog Buku</h1>
        <p>Temukan buku favoritmu di perpustakaan digital ini</p>
    </div>

    <div class="search-bar">
        <form method="GET" action="{{ route('siswa.katalog') }}" class="search-form">
            <div class="search-input-wrapper">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul buku..." class="search-input">
                <button type="submit" class="search-btn">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>

    <div class="book-grid">
        @forelse($bukus as $bk)
        <article class="book-card">
            <div class="card-inner">
                <a href="{{ route('buku.show', $bk->id_buku) }}" class="book-link">
                    <div class="cover" style="--cover-url: url('{{ asset('images/' . $bk->cover) }}')">
                        <div class="cover-overlay">
                            <span class="view-details">Lihat Detail</span>
                        </div>
                    </div>
                    <div class="book-info">
                        <h3>{{ $bk->judul_buku }}</h3>
                        <p class="meta">
                            <span class="author">✍️ {{ $bk->penulis }}</span><br>
                            <span class="publisher">🏢 {{ $bk->penerbit }}</span><br>
                            <span class="year">📅 {{ $bk->tahun_terbit }}</span>
                        </p>
                        <div class="stok-info">
                            <span class="stok-badge {{ $bk->stok > 0 ? 'available' : 'unavailable' }}">
                                {{ $bk->stok > 0 ? '✅ Tersedia' : '❌ Stok Habis' }}
                            </span>
                        </div>
                    </div>
                </a>
                @if(auth()->user()->role !== 'admin')
                <form method="POST" action="{{ route('siswa.pinjam', $bk->id_buku) }}" class="pinjam-form">
                    @csrf
                    <button class="btn-primary" type="submit" {{ $bk->stok <= 0 ? 'disabled' : '' }}>
                        <i class="bi bi-book"></i> {{ $bk->stok <= 0 ? 'Stok Habis' : 'Pinjam Sekarang' }}
                    </button>
                </form>
                @endif
            </div>
        </article>
        @empty
        <div class="no-books">
            <div class="no-books-icon">🔍</div>
            <h3>Tidak ada buku yang ditemukan</h3>
            <p>Coba kata kunci lain atau jelajahi kategori lainnya.</p>
        </div>
        @endforelse
    </div>

    <div class="pagination">
        {{ $bukus->appends(request()->query())->links() }}
    </div>
</div>

<style>
.katalog-container {
    width: 100vw;
    min-height: 100vh;
    padding: 40px;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0d1b2a 0%, #1a2332 50%, #0d1b2a 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
}

.hero-section {
    text-align: center;
    margin-bottom: 40px;
    padding: 60px 40px;
    background: linear-gradient(135deg, #0d1b2a 0%, rgba(13, 27, 42, 0.95) 50%, #0d1b2a 100%);
    border-radius: 20px;
    color: white;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    position: relative;
    overflow: hidden;
    width: 100%;
    max-width: 800px;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translate(-50%, -50%) rotate(0deg); }
    50% { transform: translate(-50%, -50%) rotate(180deg); }
}

.hero-section h1 {
    font-size: 42px;
    margin-bottom: 10px;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.hero-section p {
    font-size: 18px;
    opacity: 0.9;
    margin: 0;
}

.search-bar {
    margin-bottom: 40px;
    display: flex;
    justify-content: center;
}

.search-form {
    width: 100%;
    max-width: 600px;
}

.search-input-wrapper {
    position: relative;
    display: flex;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border-radius: 50px;
    overflow: hidden;
}

.search-input {
    flex: 1;
    padding: 16px 24px;
    border: none;
    font-size: 16px;
    outline: none;
    background: white;
    border-radius: 50px 0 0 50px;
}

.search-btn {
    padding: 16px 24px;
    background: #0d1b2a;
    color: white;
    border: none;
    border-radius: 0 50px 50px 0;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-btn:hover {
    background: #162d54;
    transform: scale(1.05);
}

.book-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.book-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.book-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.card-inner {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.book-link {
    text-decoration: none;
    color: inherit;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.cover {
    height: 320px;
    background-color: #f8f9fa;
    background-image: var(--cover-url);
    background-size: cover;
    background-position: center;
    position: relative;
    overflow: hidden;
}

.cover-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(13, 27, 42, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.book-card:hover .cover-overlay {
    opacity: 1;
}

.view-details {
    color: white;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.book-info {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.book-info h3 {
    font-size: 18px;
    margin: 0 0 15px 0;
    color: #2d3748;
    font-weight: 700;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.meta {
    font-size: 13px;
    color: #718096;
    margin: 0 0 15px 0;
    line-height: 1.5;
}

.meta span {
    display: block;
    margin-bottom: 3px;
}

.stok-info {
    margin-top: auto;
}

.stok-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stok-badge.available {
    background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
    color: white;
}

.stok-badge.unavailable {
    background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
    color: white;
}

.pinjam-form {
    padding: 0 20px 20px;
}

.btn-primary {
    width: 100%;
    background: #0d1b2a;
    color: white;
    padding: 14px 20px;
    border: none;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-primary:hover:not(:disabled) {
    background: #162d54;
    transform: translateY(-2px);
}

.btn-primary:disabled {
    background: #a0aec0;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.no-books {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 20px;
    color: #718096;
}

.no-books-icon {
    font-size: 64px;
    margin-bottom: 20px;
    opacity: 0.5;
}

.no-books h3 {
    font-size: 24px;
    margin-bottom: 10px;
    color: #4a5568;
}

.no-books p {
    font-size: 16px;
    margin: 0;
}

.pagination {
    text-align: center;
    margin-top: 50px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .katalog-container {
        margin-left: 0;
        padding: 20px;
    }

    .hero-section h1 {
        font-size: 32px;
    }

    .book-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .cover {
        height: 280px;
    }
}
</style>
@endsection
