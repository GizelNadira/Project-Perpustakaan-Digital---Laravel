@extends('layouts.app')

@section('content')
@include('layouts.admin_sidebar')

<div class="admin-form-container">
    <div class="admin-form-header">
        <h1 class="admin-form-title">
            <i class="bi bi-pencil-square"></i>
            Edit User
        </h1>
        <p class="admin-form-subtitle">Perbarui informasi user {{ $user->name }}</p>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="admin-form">
        @csrf
        @method('PUT')

        <div class="admin-form-grid">
            <div class="admin-form-group">
                <label for="name" class="admin-form-label">Nama Lengkap *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="admin-form-control" required>
                @error('name')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="email" class="admin-form-label">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="admin-form-control" required>
                @error('email')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="role" class="admin-form-label">Role *</label>
                <select id="role" name="role" class="admin-form-control" required>
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="guru" {{ old('role', $user->role) == 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                </select>
                @error('role')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="password" class="admin-form-label">Password Baru (Opsional)</label>
                <input type="password" id="password" name="password" class="admin-form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                <div class="admin-form-help">Biarkan kosong jika tidak ingin mengubah password</div>
                @error('password')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="password_confirmation" class="admin-form-label">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="admin-form-control" placeholder="Konfirmasi password baru">
                @error('password_confirmation')
                    <div class="admin-form-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="admin-form-current-cover">
            <div class="admin-form-current-cover-title">
                <i class="bi bi-info-circle"></i>
                Informasi User
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
                <div style="font-size: 14px; color: var(--admin-gray-dark);">
                    <strong style="color: var(--admin-navy);">Tanggal Daftar:</strong> {{ $user->created_at->format('d/m/Y H:i') }}
                </div>
                <div style="font-size: 14px; color: var(--admin-gray-dark);">
                    <strong style="color: var(--admin-navy);">Terakhir Update:</strong> {{ $user->updated_at->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>

        <div class="admin-form-actions">
            <a href="{{ route('admin.users') }}" class="admin-btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="admin-btn-primary">
                <i class="bi bi-check-circle"></i> Update User
            </button>
        </div>
    </form>
</div>
@endsection
