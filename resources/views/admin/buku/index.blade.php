@extends('layouts.app')

@section('content')
@include('layouts.admin_sidebar')
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">

<div class="admin-page admin-books">
    <div class="admin-container">
        <div class="content-wrapper max-w-6xl mx-auto">
            <div class="row">
                <div class="col-12">
                    <div class="admin-card">
                        <div class="admin-card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="admin-card-title mb-0">
                                    <i class="bi bi-book"></i> Kelola Buku
                                </h4>
                                <small class="admin-card-subtitle">Kelola koleksi buku perpustakaan digital</small>
                            </div>
                            <a href="{{ route('admin.buku.create') }}" class="admin-btn-primary">
                                <i class="bi bi-plus-circle"></i> Tambah Buku Baru
                            </a>
                        </div>
                        <div class="card-body">
                            <!-- Search and Filter Section -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <form method="GET" action="{{ route('admin.buku') }}" class="d-flex flex-wrap gap-2">
                                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, penerbit, atau kode buku..." class="admin-form-control" style="flex: 1; min-width: 300px;">
                                        <button type="submit" class="admin-btn-primary">
                                            <i class="bi bi-search"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        <select name="tahun" class="admin-form-control" style="width: auto; min-width: 120px;">
                                            <option value="">Semua Tahun</option>
                                            @foreach($availableYears as $year)
                                                <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                            @endforeach
                                        </select>

                                        <select name="sort_by" class="admin-form-control" style="width: auto; min-width: 140px;">
                                            <option value="created_at" {{ request('sort_by', 'created_at') == 'created_at' ? 'selected' : '' }}>Tanggal Dibuat</option>
                                            <option value="judul_buku" {{ request('sort_by') == 'judul_buku' ? 'selected' : '' }}>Judul</option>
                                            <option value="penulis" {{ request('sort_by') == 'penulis' ? 'selected' : '' }}>Penulis</option>
                                            <option value="tahun_terbit" {{ request('sort_by') == 'tahun_terbit' ? 'selected' : '' }}>Tahun Terbit</option>
                                            <option value="stok" {{ request('sort_by') == 'stok' ? 'selected' : '' }}>Stok</option>
                                        </select>

                                        <select name="sort_direction" class="admin-form-control" style="width: auto; min-width: 120px;">
                                            <option value="desc" {{ request('sort_direction', 'desc') == 'desc' ? 'selected' : '' }}>Terbaru</option>
                                            <option value="asc" {{ request('sort_direction') == 'asc' ? 'selected' : '' }}>Terlama</option>
                                        </select>

                                        <button type="submit" form="filter-form" class="admin-btn-primary">Filter</button>
                                        <a href="{{ route('admin.buku') }}" class="admin-btn-secondary">Reset</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Books Table -->
                            @if($bukus->count() > 0)
                                <div class="table-responsive">
                                    <table class="admin-table">
                                        <thead>
                                            <tr>
                                                <th>Cover</th>
                                                <th>Kode Buku</th>
                                                <th>Judul Buku</th>
                                                <th>Penulis</th>
                                                <th>Penerbit</th>
                                                <th>Tahun</th>
                                                <th>Stok</th>
                                                <th>Dipinjam</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($bukus as $buku)
                                                <tr>
                                                    <td>
                                                        @if($buku->cover)
                                                            <img src="{{ asset('images/' . $buku->cover) }}" alt="Cover {{ $buku->judul_buku }}" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                                        @else
                                                            <div style="width: 50px; height: 70px; display: flex; align-items: center; justify-content: center; background: #e2e8f0; border-radius: 4px; font-size: 24px;">📖</div>
                                                        @endif
                                                    </td>
                                                    <td>{{ $buku->kode_buku }}</td>
                                                    <td>
                                                        <div style="position: relative; cursor: help;">
                                                            {{ Str::limit($buku->judul_buku, 50) }}
                                                            @if(strlen($buku->judul_buku) > 50)
                                                                <span style="display: none; position: absolute; background: #333; color: white; padding: 5px 10px; border-radius: 4px; font-size: 12px; white-space: nowrap; z-index: 1000; bottom: 100%; left: 50%; transform: translateX(-50%);">{{ $buku->judul_buku }}</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>{{ $buku->penulis }}</td>
                                                    <td>{{ $buku->penerbit }}</td>
                                                    <td>{{ $buku->tahun_terbit }}</td>
                                                    <td>
                                                        <span class="admin-badge {{ $buku->stok > 5 ? 'admin-badge-success' : ($buku->stok > 0 ? 'admin-badge-warning' : 'admin-badge-danger') }}">
                                                            {{ $buku->stok }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $buku->peminjamans()->where('status', 'dipinjam')->count() }}</td>
                                                    <td class="text-center">
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <a href="{{ route('admin.buku.edit', $buku->id_buku) }}" class="admin-btn-warning">
                                                                <i class="bi bi-pencil"></i> Edit
                                                            </a>
                                                            <form method="POST" action="{{ route('admin.buku.delete', $buku->id_buku) }}" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="admin-btn-danger">
                                                                    <i class="bi bi-trash"></i> Hapus
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                <div class="d-flex justify-content-center mt-4">
                                    {{ $bukus->appends(request()->query())->links() }}
                                </div>
                            @else
                                <div class="admin-empty-state">
                                    <i class="bi bi-book"></i>
                                    <h3>Tidak ada buku ditemukan</h3>
                                    <p>Coba ubah kriteria pencarian atau filter yang Anda gunakan.</p>
                                    <a href="{{ route('admin.buku.create') }}" class="admin-btn-primary">Tambah Buku Pertama</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="filter-form" method="GET" action="{{ route('admin.buku') }}" style="display: none;">
    <input type="hidden" name="search" value="{{ request('search') }}">
    <input type="hidden" name="tahun" value="{{ request('tahun') }}">
    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
    <input type="hidden" name="sort_direction" value="{{ request('sort_direction') }}">
</form>

<script>
// Add tooltip functionality
document.addEventListener('DOMContentLoaded', function() {
    const tooltips = document.querySelectorAll('.book-title');
    tooltips.forEach(function(tooltip) {
        tooltip.addEventListener('mouseenter', function() {
            const span = this.querySelector('span');
            if (span) span.style.display = 'block';
        });
        tooltip.addEventListener('mouseleave', function() {
            const span = this.querySelector('span');
            if (span) span.style.display = 'none';
        });
    });
});
</script>
@endsection
