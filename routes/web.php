<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\Admin\BukuAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\PeminjamanAdminController;
use App\Http\Controllers\Admin\LaporanPeminjamanController;
use App\Http\Controllers\Admin\LaporanDendaController;

// =======================
// AUTH ROUTES
// =======================
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->middleware('guest');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->middleware('guest');

// =======================
// REDIRECT UTAMA
// =======================
Route::get('/', function () {
    // kalau sudah login, arahkan sesuai role
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role === 'admin') return redirect('/admin/dashboard');
        if ($user->role === 'guru') return redirect('/guru/dashboard');
        return redirect('/siswa/dashboard');
    }
    // kalau belum login
    return redirect('/login');
});

// =======================
// HANYA UNTUK USER LOGIN
// =======================
Route::middleware(['auth'])->group(function () {

    // DASHBOARD UMUM
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =======================
    // ADMIN
    // =======================
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

        // Kelola User
        Route::get('/users', [UserAdminController::class, 'index'])->name('admin.users');
        Route::get('/users/edit/{id}', [UserAdminController::class, 'edit'])->name('admin.users.edit');
        Route::post('/users/update/{id}', [UserAdminController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/delete/{id}', [UserAdminController::class, 'destroy'])->name('admin.users.delete');

        // Kelola Buku
        Route::get('/buku', [BukuAdminController::class, 'index'])->name('admin.buku');
        Route::get('/buku/create', [BukuAdminController::class, 'create'])->name('admin.buku.create');
        Route::post('/buku/store', [BukuAdminController::class, 'store'])->name('admin.buku.store');
        Route::get('/buku/edit/{id}', [BukuAdminController::class, 'edit'])->name('admin.buku.edit');
        Route::post('/buku/update/{id}', [BukuAdminController::class, 'update'])->name('admin.buku.update');
        Route::delete('/buku/delete/{id}', [BukuAdminController::class, 'destroy'])->name('admin.buku.delete');

        // Laporan
        Route::get('/laporan/peminjaman', [LaporanPeminjamanController::class, 'index'])->name('admin.laporan.peminjaman');
        Route::get('/laporan/denda', [LaporanDendaController::class, 'index'])->name('admin.laporan.denda');

        // Peminjaman konfirmasi
        Route::get('/peminjaman', [PeminjamanAdminController::class, 'index'])->name('admin.peminjaman');
        Route::post('/peminjaman/konfirmasi/{id}', [PeminjamanAdminController::class, 'konfirmasi'])->name('admin.peminjaman.konfirmasi');
        Route::post('/peminjaman/tolak/{id}', [PeminjamanAdminController::class, 'tolak'])->name('admin.peminjaman.tolak');
    });

    // =======================
    // SISWA
    // =======================
    Route::prefix('siswa')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'siswa'])->name('siswa.dashboard');
        Route::get('/katalog', [PeminjamanController::class, 'katalog'])->name('siswa.katalog');
        Route::get('/buku/{id}', [BukuController::class, 'show'])->name('buku.show');
        Route::get('/riwayat', [PeminjamanController::class, 'riwayat'])->name('siswa.riwayat');
        Route::get('/denda', [PeminjamanController::class, 'denda'])->name('siswa.denda');
        Route::post('/pinjam/{id}', [PeminjamanController::class, 'pinjam'])->name('siswa.pinjam');
        Route::post('/kembalikan/{id}', [PeminjamanController::class, 'kembalikan'])->name('siswa.kembalikan');
    });

    // =======================
    // GURU
    // =======================
    Route::prefix('guru')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'guru'])->name('guru.dashboard');
        Route::get('/katalog', [PeminjamanController::class, 'katalog'])->name('guru.katalog');
        Route::get('/riwayat', [PeminjamanController::class, 'riwayat'])->name('guru.riwayat');
        Route::post('/pinjam/{id}', [PeminjamanController::class, 'pinjam'])->name('guru.pinjam');
        Route::post('/kembalikan/{id}', [PeminjamanController::class, 'kembalikan'])->name('guru.kembalikan');
    });
});
