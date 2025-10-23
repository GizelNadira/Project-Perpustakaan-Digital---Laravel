<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    /**
     * Dashboard umum (redirect otomatis sesuai role)
     */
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

        // fallback kalau role tidak dikenali
        return view('dashboard', [
            'user' => $user
        ]);
    }

    /**
     * Dashboard admin
     */
    public function admin()
    {
        $user = Auth::user();

        $totalUser = User::count();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();

        return view('admin.dashboard', [
            'user' => $user,
            'totalUser' => $totalUser,
            'totalBuku' => $totalBuku,
            'totalPeminjaman' => $totalPeminjaman
        ]);
    }

    /**
     * Dashboard guru
     */
    public function guru()
    {
        $user = Auth::user();

        $totalBuku = Buku::count();
        $bukuDipinjam = Peminjaman::where('id_user', $user->id)
            ->where('status', 'dipinjam')
            ->count();
        $riwayat = Peminjaman::where('id_user', $user->id)->count();

        return view('dashboard.guru', [
            'user' => $user,
            'totalBuku' => $totalBuku,
            'bukuDipinjam' => $bukuDipinjam,
            'riwayat' => $riwayat
        ]);
    }

    /**
     * Dashboard siswa
     */
    public function siswa()
    {
        $user = Auth::user();

        $totalBuku = Buku::count();
        $bukuDipinjam = Peminjaman::where('id_user', $user->id)
            ->where('status', 'dipinjam')
            ->count();
        $riwayat = Peminjaman::where('id_user', $user->id)->count();

        return view('dashboard.siswa', [
            'user' => $user,
            'totalBuku' => $totalBuku,
            'bukuDipinjam' => $bukuDipinjam,
            'riwayat' => $riwayat
        ]);
    }
}
