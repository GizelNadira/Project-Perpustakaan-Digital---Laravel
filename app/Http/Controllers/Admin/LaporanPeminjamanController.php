<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Support\RoleGuard;

class LaporanPeminjamanController extends Controller
{
    public function index()
    {
        RoleGuard::ensure('admin');
        $laporan = DB::table('laporan_peminjaman')
            ->join('users', 'laporan_peminjaman.id_user', '=', 'users.id')
            ->join('bukus', 'laporan_peminjaman.id_buku', '=', 'bukus.id_buku')
            ->select(
                'laporan_peminjaman.*',
                'users.name as nama_peminjam',
                'users.role',
                'bukus.judul_buku',
                'bukus.kode_buku',
                DB::raw("CASE 
                    WHEN laporan_peminjaman.tanggal_pinjam IS NULL THEN 0
                    WHEN laporan_peminjaman.tanggal_kembali IS NULL THEN DATEDIFF(CURDATE(), laporan_peminjaman.tanggal_pinjam)
                    ELSE DATEDIFF(laporan_peminjaman.tanggal_kembali, laporan_peminjaman.tanggal_pinjam)
                END as durasi_pinjam")
            )
            ->orderByDesc('laporan_peminjaman.created_at')
            ->get();

        $totalDenda = $laporan->sum('denda');
        return view('admin.laporan.peminjaman', compact('laporan', 'totalDenda'));
    }
}
