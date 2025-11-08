<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Support\RoleGuard;

class LaporanDendaController extends Controller
{
    public function index()
    {
        RoleGuard::ensure('admin');
        $summary = DB::table('laporan_denda')
            ->join('users', 'laporan_denda.id_user', '=', 'users.id')
            ->select(
                'laporan_denda.id_user',
                'users.name',
                'users.role',
                DB::raw('SUM(laporan_denda.total_denda) as total_denda')
            )
            ->groupBy('laporan_denda.id_user', 'users.name', 'users.role')
            ->having('total_denda', '>', 0)
            ->orderByDesc('total_denda')
            ->get();

        $total = $summary->sum('total_denda');

        return view('admin.laporan.denda', compact('summary', 'total'));
    }
}
