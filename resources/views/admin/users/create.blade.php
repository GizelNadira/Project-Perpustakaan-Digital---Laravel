@extends('layouts.app')

@section('content')
@include('layouts.admin_sidebar')

<div class="admin-form-container">
    <div class="admin-form-header">
        <h1 class="admin-form-title">
            <i class="bi bi-person-plus-fill"></i>
            Tambah User Baru
        </h1>
        <p class="admin-form-subtitle">Masukkan informasi lengkap untuk menambahkan user baru ke sistem</p>
    </div>

    <form method="POST" action="{{ route('admin.users.store') }}" class="admin-form">
        @csrf

        <div class="admin-form-grid">
            <div class="admin-form-group">
                <label for="name" class="admin-form-label">Nama Lengkap *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="admin-form-control" required>
                @error('name')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="email" class="admin-form-label">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="admin-form-control" required>
                @error('email')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="role" class="admin-form-label">Role *</label>
                <select id="role" name="role" class="admin-form-control" required>
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                </select>
                @error('role')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="password" class="admin-form-label">Password *</label>
                <input type="password" id="password" name="password" class="admin-form-control" required>
                @error('password')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="password_confirmation" class="admin-form-label">Konfirmasi Password *</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="admin-form-control" required>
                @error('password_confirmation')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="admin-form-actions">
            <a href="{{ route('admin.users') }}" class="admin-btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="admin-btn-primary">
                <i class="bi bi-person-plus"></i> Tambah User
            </button>
        </div>
    </form>
</div>
@endsection
