<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use App\Support\RoleGuard;

class BukuController extends Controller
{
    public function index()
    {
        RoleGuard::ensure(['siswa','guru']);
        $bukus = Buku::orderBy('judul_buku')->paginate(12);
        return view('buku.index', compact('bukus'));
    }

    public function show($id)
    {
        RoleGuard::ensure(['siswa','guru']);
        $b = Buku::findOrFail($id);
        return view('buku.show', compact('b'));
    }
}
