@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('register') }}" id="registerForm">
    @csrf

    <div class="mb-4">
        <div class="form-floating">
            <input id="name" type="text"
                class="form-control @error('name') is-invalid @enderror"
                name="name" value="{{ old('name') }}" required autofocus placeholder="Nama lengkap kamu">
            <label for="name">Nama Lengkap</label>
        </div>
        @error('name')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <div class="form-floating">
            <input id="email" type="email"
                class="form-control @error('email') is-invalid @enderror"
                name="email" value="{{ old('email') }}" required placeholder="contoh@gmail.com">
            <label for="email">Email</label>
        </div>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <div class="form-floating">
            <select id="role" name="role" class="form-select" required style="font-size: 14px;">
                <option value="">Pilih Role</option>
                <option value="admin">Admin</option>
                <option value="guru">Guru</option>
                <option value="siswa">Siswa</option>
            </select>
            <label for="role">Pilih Role</label>
        </div>
    </div>

    <!-- Form khusus siswa -->
    <div id="siswaFields" style="display: none;">
        <div class="mb-4">
            <div class="form-floating">
                <input id="nisn" name="nisn" type="text" class="form-control"
                    placeholder="Nomor Induk Siswa Nasional">
                <label for="nisn">NISN</label>
            </div>
        </div>
        <div class="mb-4">
            <div class="form-floating">
                <input id="kelas" name="kelas" type="text" class="form-control"
                    placeholder="Contoh: XII IPA 1">
                <label for="kelas">Kelas</label>
            </div>
        </div>
        <div class="mb-4">
            <div class="form-floating">
                <input id="jurusan" name="jurusan" type="text" class="form-control"
                    placeholder="Contoh: RPL / TKJ / DKV">
                <label for="jurusan">Jurusan</label>
            </div>
        </div>
    </div>

    <!-- Form khusus guru -->
    <div id="guruFields" style="display: none;">
        <div class="mb-4">
            <div class="form-floating">
                <input id="kode_guru" name="kode_guru" type="text" class="form-control"
                    placeholder="Masukkan kode guru unik">
                <label for="kode_guru">Kode Guru</label>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <div class="form-floating">
            <input id="password" type="password"
                class="form-control @error('password') is-invalid @enderror"
                name="password" required placeholder="Minimal 8 karakter">
            <label for="password">Password</label>
        </div>
        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <div class="form-floating">
            <input id="password-confirm" type="password" class="form-control"
                name="password_confirmation" required placeholder="Ulangi password">
            <label for="password-confirm">Konfirmasi Password</label>
        </div>
    </div>

    <button type="submit" class="btn btn-auth">
        Register
    </button>
</form>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const roleSelect = document.getElementById('role');
    const siswaFields = document.getElementById('siswaFields');
    const guruFields = document.getElementById('guruFields');

    roleSelect.addEventListener('change', function() {
        const role = this.value;
        siswaFields.style.display = (role === 'siswa') ? 'block' : 'none';
        guruFields.style.display = (role === 'guru') ? 'block' : 'none';
    });
});
</script>
@endsection
