<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;
use App\Support\RoleGuard;
use App\Models\LaporanPeminjaman;
use App\Notifications\LoanApproved;
use App\Notifications\LoanRejected;
use App\Notifications\ReturnApproved;

class PeminjamanAdminController extends Controller
{
    public function index()
    {
        RoleGuard::ensure('admin');
        $status = request('status');
        $from = request('from');
        $to = request('to');
        $q = request('q');

        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->when($status, function ($qB) use ($status) {
                return $qB->where('status', $status);
            })
            ->when($from, function ($qB) use ($from) {
                return $qB->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($qB) use ($to) {
                return $qB->whereDate('created_at', '<=', $to);
            })
            ->when($q, function ($qB) use ($q) {
                return $qB->whereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', '%'.$q.'%');
                    })
                    ->orWhereHas('buku', function ($b) use ($q) {
                        $b->where('judul_buku', 'like', '%'.$q.'%')
                          ->orWhere('kode_buku', 'like', '%'.$q.'%');
                    });
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->appends(request()->query());

        return view('admin.peminjaman.index', compact('peminjaman', 'status', 'from', 'to', 'q'));
    }

    public function create()
    {
        RoleGuard::ensure('admin');
        $users = User::all();
        $bukus = Buku::all();
        return view('admin.peminjaman.create', compact('users', 'bukus'));
    }

    public function store(Request $request)
    {
        RoleGuard::ensure('admin');
        $validated = $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_buku' => 'required|exists:bukus,id_buku',
            'tgl_pinjam' => 'required|date',
            'jatuh_tempo' => 'required|date',
            'status' => 'required|string',
        ]);

        Peminjaman::create($validated);
        return redirect()->route('admin.peminjaman')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        RoleGuard::ensure('admin');
        $peminjaman = Peminjaman::findOrFail($id);
        $users = User::all();
        $bukus = Buku::all();
        return view('admin.peminjaman.edit', compact('peminjaman', 'users', 'bukus'));
    }

    public function update(Request $request, $id)
    {
        RoleGuard::ensure('admin');
        $validated = $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_buku' => 'required|exists:bukus,id_buku',
            'tgl_pinjam' => 'required|date',
            'jatuh_tempo' => 'required|date',
            'tgl_kembali' => 'nullable|date',
            'status' => 'required|string',
            'denda' => 'nullable|numeric',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update($validated);

        return redirect()->route('admin.peminjaman')->with('success', 'Data berhasil diubah.');
    }

    public function destroy($id)
    {
        RoleGuard::ensure('admin');
        $p = Peminjaman::findOrFail($id);
        // Jika sedang dipinjam/menunggu pengembalian, pulihkan stok
        if (in_array($p->status, ['approved','return_requested'])) {
            $buku = Buku::where('id_buku', $p->id_buku)->first();
            if ($buku) { $buku->increment('stok'); }
        }
        // Hapus laporan terkait
        LaporanPeminjaman::where('id_peminjaman', $p->id)->delete();
        // Hapus peminjaman
        $p->delete();
        return redirect()->route('admin.peminjaman')->with('success', 'Data berhasil dihapus.');
    }

    public function approve(Request $request, $id)
    {
        RoleGuard::ensure('admin');
        $today = now()->toDateString();
        $data = $request->validate([
            'jatuh_tempo' => 'required|date|after_or_equal:'.$today,
        ]);

        $p = Peminjaman::findOrFail($id);
        // Validasi stok buku masih tersedia saat approve
        $buku = Buku::where('id_buku', $p->id_buku)->firstOrFail();
        if (($buku->stok ?? 0) <= 0) {
            return redirect()->route('admin.peminjaman')->with('error', 'Stok buku habis, tidak bisa menyetujui peminjaman.');
        }
        $p->update([
            'tgl_pinjam' => $today,
            'jatuh_tempo' => $data['jatuh_tempo'],
            'status' => 'approved',
        ]);

        // Kurangi stok buku setelah disetujui
        $buku->decrement('stok');

        // Upsert laporan peminjaman
        LaporanPeminjaman::updateOrCreate(
            [
                'id_peminjaman' => $p->id,
            ],
            [
                'id_user' => $p->id_user,
                'id_buku' => $p->id_buku,
                'tanggal_pinjam' => $p->tgl_pinjam,
                'tanggal_kembali' => null,
                'status' => 'approved',
                'denda' => $p->denda ?? 0,
            ]
        );

        // Notify user (in-app + email)
        if ($p->relationLoaded('user')) { $user = $p->user; } else { $user = User::find($p->id_user); }
        if ($user) {
            try {
                $user->notify(new LoanApproved($p->id, $buku, $p->jatuh_tempo));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('admin.peminjaman')->with('success', 'Peminjaman disetujui.');
    }

    public function reject($id)
    {
        RoleGuard::ensure('admin');
        $p = Peminjaman::findOrFail($id);
        $p->update([
            'status' => 'rejected',
        ]);

        LaporanPeminjaman::updateOrCreate(
            [ 'id_peminjaman' => $p->id ],
            [
                'id_user' => $p->id_user,
                'id_buku' => $p->id_buku,
                'status' => 'rejected',
            ]
        );
        // Notify user (in-app + email)
        $buku = Buku::where('id_buku', $p->id_buku)->first();
        $user = $p->relationLoaded('user') ? $p->user : User::find($p->id_user);
        if ($user && $buku) {
            try {
                $user->notify(new LoanRejected($p->id, $buku));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('admin.peminjaman')->with('success', 'Peminjaman ditolak.');
    }

    public function approveReturn(Request $request, $id)
    {
        RoleGuard::ensure('admin');
        $p = Peminjaman::findOrFail($id);
        $validated = $request->validate([
            'tgl_kembali' => 'nullable|date',
        ]);
        $tglKembali = $validated['tgl_kembali'] ?? now()->toDateString();
        if ($p->tgl_pinjam && $tglKembali < $p->tgl_pinjam) {
            $tglKembali = $p->tgl_pinjam; // guard: minimal sama dengan tgl_pinjam
        }
        $p->update([
            'tgl_kembali' => $tglKembali,
            'status' => 'returned',
        ]);

        // Tambah stok buku setelah dikembalikan
        $buku = Buku::where('id_buku', $p->id_buku)->first();
        if ($buku) { $buku->increment('stok'); }

        LaporanPeminjaman::updateOrCreate(
            [ 'id_peminjaman' => $p->id ],
            [
                'id_user' => $p->id_user,
                'id_buku' => $p->id_buku,
                'tanggal_pinjam' => $p->tgl_pinjam,
                'tanggal_kembali' => $p->tgl_kembali,
                'status' => 'returned',
                'denda' => $p->denda ?? 0,
            ]
        );
        // Notify user (in-app + email)
        $user = $p->relationLoaded('user') ? $p->user : User::find($p->id_user);
        if (!isset($buku) || !$buku) { $buku = Buku::where('id_buku', $p->id_buku)->first(); }
        if ($user && $buku) {
            try {
                $user->notify(new ReturnApproved($p->id, $buku, $p->tgl_kembali));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('admin.peminjaman')->with('success', 'Pengembalian disetujui.');
    }
}
