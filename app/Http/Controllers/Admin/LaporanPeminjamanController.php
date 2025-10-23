<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LaporanPeminjamanController extends Controller
{
    public function index()
    {
        $laporan = DB::table('laporan_peminjaman')
            ->join('users', 'laporan_peminjaman.id_user', '=', 'users.id')
            ->join('bukus', 'laporan_peminjaman.id_buku', '=', 'bukus.id_buku')
            ->select(
                'laporan_peminjaman.*',
                'users.name as nama_user',
                'users.role',
                'bukus.judul_buku',
                'bukus.kode_buku'
            )
            ->orderByDesc('laporan_peminjaman.created_at')
            ->get();

        return view('admin.laporan.peminjaman', compact('laporan'));
    }
}
