<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LaporanDendaController extends Controller
{
    public function index()
    {
        $laporan = DB::table('laporan_denda')
            ->join('users', 'laporan_denda.id_user', '=', 'users.id')
            ->select(
                'laporan_denda.*',
                'users.name as nama_user',
                'users.role'
            )
            ->orderByDesc('laporan_denda.created_at')
            ->get();

        return view('admin.laporan.denda', compact('laporan'));
    }
}
