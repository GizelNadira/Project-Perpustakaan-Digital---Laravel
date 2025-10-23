<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::orderBy('judul_buku')->paginate(12);
        return view('buku.index', compact('bukus'));
    }

    public function show($id)
    {
        $b = Buku::findOrFail($id);
        return view('buku.show', compact('b'));
    }
}
