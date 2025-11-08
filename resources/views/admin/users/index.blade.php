@extends('layouts.app')

@section('content')
@include('layouts.admin_sidebar')
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">

<div class="admin-page admin-users">
    <div class="admin-container">
        <div class="content-wrapper max-w-6xl mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="admin-card-title mb-0">
                        <i class="bi bi-people"></i> Kelola Pengguna
                    </h1>
                    <small class="admin-card-subtitle">Manajemen pengguna sistem perpustakaan</small>
                </div>
                <a href="{{ route('admin.users.create') }}" class="admin-btn-primary">
                    <i class="bi bi-person-plus"></i> Tambah Pengguna
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-6">
            <div class="col-md-3 mb-3">
                <div class="admin-stats-card border-primary">
                    <div class="card-body text-center">
                        <h5 class="admin-stats-card-title text-primary">
                            <i class="bi bi-person-gear"></i> Admin
                        </h5>
                        <h2 class="text-primary">{{ $users->where('role', 'admin')->count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="admin-stats-card border-success">
                    <div class="card-body text-center">
                        <h5 class="admin-stats-card-title text-success">
                            <i class="bi bi-person-check"></i> Guru
                        </h5>
                        <h2 class="text-success">{{ $users->where('role', 'guru')->count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="admin-stats-card border-info">
                    <div class="card-body text-center">
                        <h5 class="admin-stats-card-title text-info">
                            <i class="bi bi-person"></i> Siswa
                        </h5>
                        <h2 class="text-info">{{ $users->where('role', 'siswa')->count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="admin-stats-card border-secondary">
                    <div class="card-body text-center">
                        <h5 class="admin-stats-card-title text-secondary">
                            <i class="bi bi-people"></i> Total
                        </h5>
                        <h2 class="text-secondary">{{ $users->count() }}</h2>
                    </div>
                </div>
            </div>
            </div>

            <!-- Filter Section -->
            <div class="row mb-4 mt-8">
            <div class="col-12">
                <form method="GET" action="{{ route('admin.users') }}" class="d-flex flex-wrap gap-2">
                    <input type="text" name="search" class="admin-form-control" placeholder="Cari nama atau email..." value="{{ request('search') }}" style="flex: 1; min-width: 250px;">
                    <select name="role" class="admin-form-control" style="width: auto; min-width: 140px;">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="siswa" {{ request('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                    </select>
                    <button type="submit" class="admin-btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('admin.users') }}" class="admin-btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                </form>
            </div>
        </div>

        <!-- Users Table -->
        @if($users->count() > 0)
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Terakhir Login</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>
                                    <strong>{{ $user->name }}</strong>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->role === 'admin')
                                        <span class="admin-badge admin-badge-primary">
                                            <i class="bi bi-person-gear"></i> Admin
                                        </span>
                                    @elseif($user->role === 'guru')
                                        <span class="admin-badge admin-badge-success">
                                            <i class="bi bi-person-check"></i> Guru
                                        </span>
                                    @elseif($user->role === 'siswa')
                                        <span class="admin-badge admin-badge-info">
                                            <i class="bi bi-person"></i> Siswa
                                        </span>
                                    @else
                                        <span class="admin-badge admin-badge-secondary">{{ $user->role }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->last_login_at)
                                        {{ \Carbon\Carbon::parse($user->last_login_at)->format('d/m/Y H:i') }}
                                    @else
                                        <span class="text-muted">Belum pernah</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="admin-btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="admin-btn-danger">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $users->appends(request()->query())->links() }}
            </div>
        @else
            <div class="admin-empty-state">
                <i class="bi bi-people"></i>
                <h3>Tidak ada pengguna ditemukan</h3>
                <p>Coba ubah kriteria pencarian atau filter yang Anda gunakan.</p>
                <a href="{{ route('admin.users.create') }}" class="admin-btn-primary">Tambah Pengguna Pertama</a>
            </div>
        @endif
        </div>
    </div>
</div>
@endsection
