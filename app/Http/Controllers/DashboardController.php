<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    // FUNGSI INDEX
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'guru') {
            return redirect()->route('guru.dashboard');
        } elseif ($user->role === 'siswa') {
            return redirect()->route('siswa.dashboard');
        }

        return view('dashboard', ['user' => $user]);
    }

    // FUNGSI ADMIN
    public function admin()
    {
        $user = Auth::user();

        $totalUser = User::count();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $totalGuru = User::where('role', 'guru')->count();

        return view('admin.dashboard', compact('user', 'totalUser', 'totalBuku', 'totalPeminjaman', 'totalGuru'));
    }

    // FUNGSI GURU
    public function guru()
    {
        $user = Auth::user();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $bukuDipinjam = Peminjaman::where('id_user', $user->id)->where('status', 'dipinjam')->count();
        $riwayat = Peminjaman::where('id_user', $user->id)->count();

        return view('dashboard.guru', compact('user', 'totalBuku', 'totalPeminjaman', 'bukuDipinjam', 'riwayat'));
    }

    // FUNGSI SISWA
    public function siswa()
    {
        $user = Auth::user();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $bukuDipinjam = Peminjaman::where('id_user', $user->id)->where('status', 'dipinjam')->count();
        $riwayat = Peminjaman::where('id_user', $user->id)->count();

        return view('dashboard.siswa', compact('user', 'totalBuku', 'totalPeminjaman', 'bukuDipinjam', 'riwayat'));
    }
}
