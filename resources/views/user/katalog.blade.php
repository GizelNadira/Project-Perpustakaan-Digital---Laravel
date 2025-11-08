@extends('layouts.app')
@section('content')
@include('layouts.sidebar')
<div class="katalog-container">
    <div class="catalog-inner">
    <!-- Enhanced Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">
                    <span class="hero-text-main">Katalog Buku</span>
                    <span class="hero-text-accent">Digital</span>
                </h1>
                <p class="hero-subtitle">Temukan buku favoritmu di perpustakaan digital ini</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">{{ $bukus->total() }}</span>
                        <span class="stat-label">Buku Tersedia</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">{{ $bukus->where('stok', '>', 0)->count() }}</span>
                        <span class="stat-label">Siap Dipinjam</span>
                    </div>
                </div>
            </div>

        </div>
        <div class="hero-decoration">
            <div class="decoration-circle circle-1"></div>
            <div class="decoration-circle circle-2"></div>
            <div class="decoration-circle circle-3"></div>
        </div>
    </div>

    <!-- Enhanced Search Bar -->
    <div class="search-section">
        <div class="search-container">
            @php $role = auth()->user()->role === 'guru' ? 'guru' : 'siswa'; @endphp
            <form method="GET" action="{{ route($role.'.katalog') }}" class="search-form">
                <input type="hidden" name="filter" id="filterInput" value="{{ request('filter') }}">
                <div class="search-input-group">
                    <div class="search-input-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, penerbit, kode, atau ISBN..." class="search-input" autocomplete="off">
                        <div class="search-suggestions" id="searchSuggestions"></div>
                    </div>
                    <button type="submit" class="search-btn">
                        <span class="btn-text">Cari</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </form>

            <!-- Quick Filters -->
            <div class="quick-filters">
                <button class="filter-btn {{ !request('filter') ? 'active' : '' }}" onclick="setFilter('')">
                    <i class="bi bi-grid"></i> Semua
                </button>
                <button class="filter-btn {{ request('filter') === 'available' ? 'active' : '' }}" onclick="setFilter('available')">
                    <i class="bi bi-check-circle"></i> Tersedia
                </button>
                <button class="filter-btn {{ request('filter') === 'unavailable' ? 'active' : '' }}" onclick="setFilter('unavailable')">
                    <i class="bi bi-x-circle"></i> Habis
                </button>
            </div>

    <!-- Book Grid with Enhanced Cards -->
    <div class="book-grid">
        @forelse($bukus as $bk)
        <article class="book-card" data-book-id="{{ $bk->id_buku }}">
            <div class="card-inner">
                <div class="card-ribbon">
                    @if($bk->stok > 0)
                        <span class="ribbon available">Tersedia</span>
                    @else
                        <span class="ribbon unavailable">Habis</span>
                    @endif
                </div>

                <a href="{{ route('buku.show', $bk->id_buku) }}" class="book-link">
                    <div class="cover-container">
                        <div class="cover">
                            <img src="{{ asset('images/' . $bk->cover) }}" alt="Cover {{ $bk->judul_buku }}" loading="lazy" width="400" height="600">
                            <div class="cover-shine"></div>
                            <div class="cover-overlay">
                                <div class="overlay-content">
                                    <i class="bi bi-eye"></i>
                                    <span>Lihat Detail</span>
                                </div>
                            </div>
                            <div class="cover-reflection"></div>
                        </div>
                    </div>

                    <div class="book-info">
                        <div class="book-header">
                            <h3 class="book-title">{{ Str::limit($bk->judul_buku, 50) }}</h3>
                            <div class="book-rating">
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-half"></i>
                                </div>
                                <span class="rating-text">4.5</span>
                            </div>
                        </div>

                        <div class="book-meta">
                            <div class="meta-item">
                                <i class="bi bi-person"></i>
                                <span>{{ Str::limit($bk->penulis, 25) }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="bi bi-building"></i>
                                <span>{{ Str::limit($bk->penerbit, 20) }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="bi bi-calendar"></i>
                                <span>{{ $bk->tahun_terbit }}</span>
                            </div>
                            @if(!empty($bk->isbn))
                            <div class="meta-item">
                                <i class="bi bi-upc-scan"></i>
                                <span>ISBN: {{ $bk->isbn }}</span>
                            </div>
                            @endif
                        </div>

                        @if($bk->sinopsis)
                        <div class="sinopsis-preview">
                            <p class="sinopsis-text">{{ Str::limit($bk->sinopsis, 120) }}</p>
                        </div>
                        @endif

                        <div class="book-footer">
                            <div class="stok-indicator">
                                <div class="stok-bar">
                                    <div class="stok-fill" data-stok="{{ (int) min(($bk->stok / 10) * 100, 100) }}"></div>
                                </div>
                                <span class="stok-text">{{ $bk->stok }} tersedia</span>
                            </div>
                        </div>
                    </div>
                </a>

                @if(auth()->user()->role !== 'admin')
                <div class="card-actions">
                    @php $role = auth()->user()->role === 'guru' ? 'guru' : 'siswa'; @endphp
                    <a class="btn-pinjam {{ $bk->stok <= 0 ? 'disabled' : '' }}" href="{{ $bk->stok <= 0 ? '#' : route($role.'.pinjam.form', $bk->id_buku) }}" {{ $bk->stok <= 0 ? 'aria-disabled=true' : '' }}>
                        <i class="bi bi-bookmark-plus"></i>
                        <span>{{ $bk->stok <= 0 ? 'Stok Habis' : 'Ajukan Peminjaman' }}</span>
                    </a>
                </div>
                @endif
            </div>


        </article>
        @empty
        <div class="no-books">
            <div class="no-books-visual">
                <div class="empty-bookshelf">
                    <div class="shelf"></div>
                    <div class="shelf"></div>
                    <div class="shelf"></div>
                </div>
                <div class="no-books-icon"><i class="bi bi-search"></i></div>
            </div>
            <div class="no-books-content">
                <h3>Tidak ada buku yang ditemukan</h3>
                <p>Coba kata kunci lain atau jelajahi kategori lainnya.</p>
                <button class="btn-reset" onclick="resetSearch()">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset Pencarian
                </button>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Enhanced Pagination -->
    <div class="pagination-container">
        <div class="pagination-info">
            Menampilkan {{ $bukus->firstItem() ?? 0 }} - {{ $bukus->lastItem() ?? 0 }} dari {{ $bukus->total() }} buku
        </div>
        <div class="pagination">
            {{ $bukus->appends(request()->query())->links() }}
        </div>
    </div>
    </div>
</div>


<script>
function setFilter(val) {
  var input = document.getElementById('filterInput');
  if (input) input.value = val;
  var form = document.querySelector('.search-form');
  if (form) form.submit();
}
document.addEventListener('DOMContentLoaded', function () {
  // Set stok bar width from data attribute
  document.querySelectorAll('.stok-fill').forEach(function (el) {
    var pct = parseInt(el.getAttribute('data-stok') || '0', 10);
    if (!isNaN(pct)) el.style.width = Math.max(0, Math.min(100, pct)) + '%';
  });

  // Handle favorite button click (no inline JS)
  document.querySelectorAll('.btn-favorite').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      btn.classList.toggle('active');
      // TODO: optionally send AJAX to save favorite state
    });
  });
});
</script>
