<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\LaporanPeminjaman;
use Illuminate\Support\Facades\Auth;
use App\Support\RoleGuard;

class PeminjamanController extends Controller
{
    public function requestForm($id)
    {
        RoleGuard::ensure(['siswa','guru']);
        $buku = Buku::findOrFail($id);
        return view('user.pinjam_form', compact('buku'));
    }
    public function index()
    {
        RoleGuard::ensure(['siswa','guru']);
        $peminjaman = Peminjaman::with('buku')
            ->where('id_user', Auth::id())
            ->get();

        return view('user.peminjaman.index', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        RoleGuard::ensure(['siswa','guru']);
        $request->validate([
            'id_buku' => 'required|exists:bukus,id_buku',
        ]);

        Peminjaman::create([
            'id_user' => Auth::id(),
            'id_buku' => $request->id_buku,
            'tgl_pinjam' => now(),
            'jatuh_tempo' => now()->addDays(7),
            'status' => 'dipinjam',
        ]);

        return redirect()->back()->with('success', 'Buku berhasil dipinjam');
    }

    public function destroy($id)
    {
        RoleGuard::ensure(['siswa','guru']);
        $peminjaman = Peminjaman::where('id_user', Auth::id())->findOrFail($id);
        $peminjaman->delete();

        return redirect()->back()->with('success', 'Peminjaman berhasil dihapus');
    }

    public function riwayat()
    {
        RoleGuard::ensure(['siswa','guru']);
        $riwayat = Peminjaman::with('buku')
            ->where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.history', compact('riwayat'));
    }

    public function denda()
    {
        RoleGuard::ensure(['siswa','guru']);
        $denda = Peminjaman::with('buku')
            ->where('id_user', Auth::id())
            ->where('status', 'terlambat')
            ->get();

        return view('user.denda', compact('denda'));
    }

    public function pinjam(Request $request, $id)
    {
        RoleGuard::ensure(['siswa','guru']);
        $buku = Buku::findOrFail($id);

        if ($buku->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis');
        }

        // Batas pinjam aktif per role: siswa=2, guru=5, admin=unlimited
        $role = Auth::user()->role ?? 'siswa';
        $limit = $role === 'guru' ? 5 : ($role === 'siswa' ? 2 : PHP_INT_MAX);
        if ($limit !== PHP_INT_MAX) {
            $activeCount = Peminjaman::where('id_user', Auth::id())
                ->whereIn('status', ['approved','return_requested'])
                ->count();
            if ($activeCount >= $limit) {
                return redirect()->back()->with('error', 'Batas pinjaman aktif tercapai untuk akun Anda.');
            }
        }

        // Cegah duplikasi permintaan/aktif untuk buku yang sama oleh user yang sama
        $exists = Peminjaman::where('id_user', Auth::id())
            ->where('id_buku', $id)
            ->whereIn('status', ['pending','approved','return_requested'])
            ->exists();
        if ($exists) {
            return redirect()->back()->with('error', 'Anda sudah memiliki peminjaman atau permintaan aktif untuk buku ini.');
        }

        // Validasi input saran
        $validated = $request->validate([
            'saran_hari' => 'nullable|integer|min:1|max:7',
            'catatan_saran' => 'nullable|string|max:1000',
        ]);

        $p = Peminjaman::create([
            'id_user' => Auth::id(),
            'id_buku' => $id,
            'status' => 'pending',
            'saran_hari' => $validated['saran_hari'] ?? null,
            'catatan_saran' => $validated['catatan_saran'] ?? null,
        ]);

        // Create laporan peminjaman entry (pending)
        if ($p) {
            LaporanPeminjaman::create([
                'id_user' => $p->id_user,
                'id_buku' => $p->id_buku,
                'id_peminjaman' => $p->id,
                'tanggal_pinjam' => null,
                'tanggal_kembali' => null,
                'status' => 'pending',
                'denda' => 0,
            ]);
        }

        return redirect()->back()->with('success', 'Permintaan peminjaman berhasil dikirim');
    }

    public function kembalikan($id)
    {
        RoleGuard::ensure(['siswa','guru']);
        $peminjaman = Peminjaman::where('id_user', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        $peminjaman->update([
            'status' => 'return_requested',
        ]);

        return redirect()->back()->with('success', 'Permintaan pengembalian dikirim ke admin');
    }

    public function katalog(Request $request)
    {
        RoleGuard::ensure(['siswa','guru']);
        $search = $request->get('search');
        $bukus = Buku::when($search, function ($query) use ($search) {
            $normalized = preg_replace('/[^0-9Xx]/', '', $search);
            // Prioritize exact match by ISBN or kode_buku if the search looks like an ISBN/code
            return $query->where(function($q) use ($search, $normalized) {
                        if (strlen($normalized) === 10 || strlen($normalized) === 13) {
                            $q->where('isbn', $normalized);
                        } else {
                            $q->where('kode_buku', $search);
                        }
                    })
                    ->orWhere(function($q) use ($search) {
                        $q->where('judul_buku', 'like', '%' . $search . '%')
                          ->orWhere('penulis', 'like', '%' . $search . '%')
                          ->orWhere('penerbit', 'like', '%' . $search . '%')
                          ->orWhere('kode_buku', 'like', '%' . $search . '%')
                          ->orWhere('isbn', 'like', '%' . preg_replace('/[^0-9Xx]/', '', $search) . '%');
                    });
        })->paginate(12)->appends($request->query());

        return view('user.katalog', compact('bukus'));
    }
}
