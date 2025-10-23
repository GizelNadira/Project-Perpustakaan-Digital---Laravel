<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('id_user', Auth::id())
            ->get();

        return view('user.peminjaman.index', compact('peminjaman'));
    }

    public function store(Request $request)
    {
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
        $peminjaman = Peminjaman::where('id_user', Auth::id())->findOrFail($id);
        $peminjaman->delete();

        return redirect()->back()->with('success', 'Peminjaman berhasil dihapus');
    }

    public function riwayat()
    {
        $riwayat = Peminjaman::with('buku')
            ->where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.history', compact('riwayat'));
    }

    public function denda()
    {
        $denda = Peminjaman::with('buku')
            ->where('id_user', Auth::id())
            ->where('status', 'terlambat')
            ->get();

        return view('user.denda', compact('denda'));
    }

    public function pinjam($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis');
        }

        Peminjaman::create([
            'id_user' => Auth::id(),
            'id_buku' => $id,
            'tgl_pinjam' => now(),
            'jatuh_tempo' => now()->addDays(7),
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Permintaan peminjaman berhasil dikirim');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::where('id_user', Auth::id())
            ->where('id_peminjaman', $id)
            ->firstOrFail();

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tgl_kembali' => now(),
        ]);

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan');
    }

    public function katalog(Request $request)
    {
        $search = $request->get('search');
        $bukus = Buku::when($search, function ($query) use ($search) {
            return $query->where('judul_buku', 'like', '%' . $search . '%')
                        ->orWhere('penulis', 'like', '%' . $search . '%')
                        ->orWhere('penerbit', 'like', '%' . $search . '%');
        })->paginate(12);

        return view('user.katalog', compact('bukus'));
    }
}
