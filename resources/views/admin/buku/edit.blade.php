@extends('layouts.app')

@section('content')
@include('layouts.admin_sidebar')
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">

<div class="admin-form-container">
    <div class="admin-form-header">
        <h1 class="admin-form-title">
            <i class="bi bi-pencil-square"></i>
            Edit Buku
        </h1>
        <p class="admin-form-subtitle">Perbarui informasi buku yang dipilih</p>
    </div>

    <form method="POST" action="{{ route('admin.buku.update', $buku->id_buku) }}" enctype="multipart/form-data" class="admin-form">
        @csrf
        @method('PUT')

        <div class="admin-form-grid">
            <div class="admin-form-group">
                <label for="kode_buku" class="admin-form-label">Kode Buku *</label>
                <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku) }}" class="admin-form-control" required>
                @error('kode_buku')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="isbn" class="admin-form-label">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $buku->isbn) }}" class="admin-form-control" placeholder="Contoh: 9786231234567">
                @error('isbn')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="judul_buku" class="admin-form-label">Judul Buku *</label>
                <input type="text" id="judul_buku" name="judul_buku" value="{{ old('judul_buku', $buku->judul_buku) }}" class="admin-form-control" required>
                @error('judul_buku')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="penulis" class="admin-form-label">Penulis *</label>
                <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}" class="admin-form-control" required>
                @error('penulis')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="penerbit" class="admin-form-label">Penerbit *</label>
                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" class="admin-form-control" required>
                @error('penerbit')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="tahun_terbit" class="admin-form-label">Tahun Terbit *</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1900" max="{{ date('Y') }}" class="admin-form-control" required>
                @error('tahun_terbit')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="stok" class="admin-form-label">Stok *</label>
                <input type="number" id="stok" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" class="admin-form-control" required>
                @error('stok')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group admin-form-full">
                <label for="sinopsis" class="admin-form-label">Sinopsis</label>
                <textarea id="sinopsis" name="sinopsis" rows="4" class="admin-form-control" placeholder="Masukkan sinopsis buku...">{{ old('sinopsis', $buku->sinopsis) }}</textarea>
                @error('sinopsis')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group admin-form-full">
                <label for="cover" class="admin-form-label">Cover Buku</label>
                <input type="file" id="cover" name="cover" accept="image/*" class="admin-form-control">
                <div class="admin-form-help">
                    Format: JPG, PNG, GIF. Maksimal 2MB.
                    @if($buku->cover)
                        <br>Abaikan jika tidak ingin mengubah cover.
                    @endif
                </div>
                @if($buku->cover)
                    <div class="admin-form-current-cover">
                        <p class="admin-form-current-cover-title">
                            <i class="bi bi-image"></i>
                            Cover Saat Ini:
                        </p>
                        <img src="{{ asset('images/' . $buku->cover) }}" alt="Current Cover" class="admin-form-current-cover-image">
                    </div>
                @endif
                @error('cover')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="admin-form-actions">
            <a href="{{ route('admin.buku') }}" class="admin-btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="admin-btn-primary">
                <i class="bi bi-check-circle"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
