<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;

class PeminjamanAdminController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->get();
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $users = User::all();
        $bukus = Buku::all();
        return view('admin.peminjaman.create', compact('users', 'bukus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_buku' => 'required|exists:bukus,id_buku',
            'tgl_pinjam' => 'required|date',
            'jatuh_tempo' => 'required|date',
            'status' => 'required|string',
        ]);

        Peminjaman::create($validated);
        return redirect()->route('admin.peminjaman.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $users = User::all();
        $bukus = Buku::all();
        return view('admin.peminjaman.edit', compact('peminjaman', 'users', 'bukus'));
    }

    public function update(Request $request, $id)
    {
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

        return redirect()->route('admin.peminjaman.index')->with('success', 'Data berhasil diubah.');
    }

    public function destroy($id)
    {
        Peminjaman::findOrFail($id)->delete();
        return redirect()->route('admin.peminjaman.index')->with('success', 'Data berhasil dihapus.');
    }
}
