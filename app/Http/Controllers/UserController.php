<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Dashboard utama user (siswa/guru)
    public function index()
    {
        return redirect()->route('user.dashboard');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::where('id_user', $user->id)->count();

        return view('user.index', compact('user', 'totalBuku', 'totalPeminjaman'));
    }

    public function katalog()
    {
        $bukus = Buku::all();
        return view('user.katalog', compact('bukus'));
    }

    public function riwayat()
    {
        $user = Auth::user();
        $riwayat = Peminjaman::where('id_user', $user->id)->orderBy('tanggal_pinjam', 'desc')->get();
        return view('user.history', compact('riwayat'));
    }

    public function denda()
    {
        $user = Auth::user();
        $dendaList = Peminjaman::where('id_user', $user->id)
            ->where('denda', '>', 0)
            ->get();

        return view('user.denda', compact('dendaList'));
    }
}
