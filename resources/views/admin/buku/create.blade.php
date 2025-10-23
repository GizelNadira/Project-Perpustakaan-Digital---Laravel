@extends('layouts.app')

@section('content')
@include('layouts.sidebar')

<div class="create-book-container">
    <div class="header">
        <h1>➕ Tambah Buku Baru</h1>
        <p>Masukkan informasi lengkap buku yang akan ditambahkan ke perpustakaan</p>
    </div>

    <form method="POST" action="{{ route('admin.buku.store') }}" enctype="multipart/form-data" class="book-form">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="kode_buku">Kode Buku *</label>
                <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku') }}" required>
                @error('kode_buku')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="judul_buku">Judul Buku *</label>
                <input type="text" id="judul_buku" name="judul_buku" value="{{ old('judul_buku') }}" required>
                @error('judul_buku')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="penulis">Penulis *</label>
                <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}" required>
                @error('penulis')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="penerbit">Penerbit *</label>
                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}" required>
                @error('penerbit')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit *</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}" min="1900" max="{{ date('Y') }}" required>
                @error('tahun_terbit')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="stok">Stok *</label>
                <input type="number" id="stok" name="stok" value="{{ old('stok', 1) }}" min="0" required>
                @error('stok')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group full-width">
            <label for="sinopsis">Sinopsis</label>
            <textarea id="sinopsis" name="sinopsis" rows="4" placeholder="Masukkan sinopsis buku...">{{ old('sinopsis') }}</textarea>
            @error('sinopsis')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group full-width">
            <label for="cover">Cover Buku</label>
            <input type="file" id="cover" name="cover" accept="image/*">
            <small class="help-text">Format: JPG, PNG, GIF. Maksimal 2MB</small>
            @error('cover')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.buku.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Buku</button>
        </div>
    </form>
</div>

<style>
.create-book-container {
    margin-left: 260px;
    padding: 40px;
    font-family: 'Poppins', sans-serif;
    background-color: #f7f8fa;
    min-height: 100vh;
}

.header {
    margin-bottom: 40px;
    text-align: center;
}

.header h1 {
    font-size: 32px;
    color: #0d1b2a;
    margin-bottom: 10px;
}

.header p {
    color: #666;
    font-size: 16px;
}

.book-form {
    background: white;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    max-width: 800px;
    margin: 0 auto;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    font-weight: 600;
    color: #0d1b2a;
    margin-bottom: 8px;
    font-size: 14px;
}

.form-group input,
.form-group textarea {
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s ease;
    font-family: 'Poppins', sans-serif;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #0d1b2a;
    box-shadow: 0 0 0 3px rgba(13, 27, 42, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.form-group input[type="file"] {
    padding: 8px;
    border-style: dashed;
}

.help-text {
    font-size: 12px;
    color: #666;
    margin-top: 4px;
}

.error {
    color: #e53e3e;
    font-size: 12px;
    margin-top: 4px;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 40px;
}

.btn-primary,
.btn-secondary {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    font-family: 'Poppins', sans-serif;
}

.btn-primary {
    background: #0d1b2a;
    color: white;
}

.btn-primary:hover {
    background: #162d54;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #e2e8f0;
    color: #4a5568;
}

.btn-secondary:hover {
    background: #cbd5e0;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .create-book-container {
        margin-left: 0;
        padding: 20px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-actions {
        flex-direction: column;
    }

    .btn-primary,
    .btn-secondary {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection
