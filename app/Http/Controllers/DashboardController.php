<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Support\RoleGuard;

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
        RoleGuard::ensure('admin');
        $user = Auth::user();

        // Basic counts
        $totalUser = User::count();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $totalGuru = User::where('role', 'guru')->count();

        // Analytics data for charts
        $monthlyLoans = $this->getMonthlyLoanTrends();
        $popularBooks = $this->getPopularBooks();

        // Alerts data
        $overdueBooks = $this->getOverdueBooks();
        $lowStockBooks = $this->getLowStockBooks();

        // Trend indicators
        $loansThisMonth = Peminjaman::whereMonth('created_at', now()->month)->count();
        $loansLastMonth = Peminjaman::whereMonth('created_at', now()->subMonth()->month)->count();
        $loansTrend = $loansLastMonth > 0 ? (($loansThisMonth - $loansLastMonth) / $loansLastMonth) * 100 : 0;

        // User activity metrics
        $userActivity = $this->getUserActivityMetrics();

        return view('admin.dashboard', compact(
            'user', 'totalUser', 'totalBuku', 'totalPeminjaman', 'totalGuru',
            'monthlyLoans', 'popularBooks', 'overdueBooks', 'lowStockBooks', 'loansTrend', 'userActivity'
        ));
    }

    // Get monthly loan trends for the last 12 months
    private function getMonthlyLoanTrends()
    {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = Peminjaman::whereYear('created_at', $date->year)
                              ->whereMonth('created_at', $date->month)
                              ->count();
            $data[] = [
                'month' => $date->format('M Y'),
                'count' => $count
            ];
        }
        return $data;
    }

    // Get top 10 most borrowed books
    private function getPopularBooks()
    {
        return Peminjaman::select('bukus.judul_buku as judul', DB::raw('COUNT(*) as borrow_count'))
                        ->join('bukus', 'peminjaman.id_buku', '=', 'bukus.id_buku')
                        ->groupBy('bukus.id_buku', 'bukus.judul_buku')
                        ->orderBy('borrow_count', 'desc')
                        ->limit(10)
                        ->get()
                        ->toArray();
    }

    // Get overdue books (past due date and not returned)
    private function getOverdueBooks()
    {
        return Peminjaman::where('jatuh_tempo', '<', now())
                        ->where('status', 'dipinjam')
                        ->with('buku', 'user')
                        ->get();
    }

    // Get books with low stock (quantity < 5)
    private function getLowStockBooks()
    {
        return Buku::where('stok', '<', 5)->get();
    }

    // Get user activity metrics
    private function getUserActivityMetrics()
    {
        // Active users (users who have logged in within the last 30 days)
        $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))->count();

        // New users this month
        $newUsersThisMonth = User::whereMonth('created_at', now()->month)->count();
        $newUsersLastMonth = User::whereMonth('created_at', now()->subMonth()->month)->count();
        $newUsersTrend = $newUsersLastMonth > 0 ? (($newUsersThisMonth - $newUsersLastMonth) / $newUsersLastMonth) * 100 : 0;

        // User login trends (last 7 days)
        $loginTrends = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = User::whereDate('last_login_at', $date)->count();
            $loginTrends[] = [
                'date' => $date->format('D'),
                'count' => $count
            ];
        }

        // User role distribution
        $roleDistribution = User::select('role', DB::raw('COUNT(*) as count'))
                               ->groupBy('role')
                               ->get()
                               ->pluck('count', 'role')
                               ->toArray();

        return [
            'active_users' => $activeUsers,
            'new_users_this_month' => $newUsersThisMonth,
            'new_users_trend' => $newUsersTrend,
            'login_trends' => $loginTrends,
            'role_distribution' => $roleDistribution
        ];
    }

    // FUNGSI GURU
    public function guru()
    {
        RoleGuard::ensure('guru');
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
        RoleGuard::ensure('siswa');
        $user = Auth::user();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $bukuDipinjam = Peminjaman::where('id_user', $user->id)->where('status', 'dipinjam')->count();
        $riwayat = Peminjaman::where('id_user', $user->id)->count();

        return view('dashboard.siswa', compact('user', 'totalBuku', 'totalPeminjaman', 'bukuDipinjam', 'riwayat'));
    }
}
