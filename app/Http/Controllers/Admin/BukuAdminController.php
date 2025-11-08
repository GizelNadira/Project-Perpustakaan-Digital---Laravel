<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Support\RoleGuard;

class BukuAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        RoleGuard::ensure('admin');
        $query = Buku::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul_buku', 'LIKE', "%{$search}%")
                  ->orWhere('penulis', 'LIKE', "%{$search}%")
                  ->orWhere('penerbit', 'LIKE', "%{$search}%")
                  ->orWhere('kode_buku', 'LIKE', "%{$search}%")
                  ->orWhere('isbn', 'LIKE', "%{$search}%");
            });
        }

        // Filter by year
        if ($request->has('tahun') && !empty($request->tahun)) {
            $query->where('tahun_terbit', $request->tahun);
        }

        // Sort functionality (sanitized)
        $allowedSorts = ['created_at','judul_buku','tahun_terbit','stok','kode_buku','isbn'];
        $sortBy = trim((string)$request->get('sort_by'));
        $sortDirection = strtolower(trim((string)$request->get('sort_direction')));
        if ($sortBy === '' || !in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDirection, ['asc','desc'], true)) {
            $sortDirection = 'desc';
        }
        $query->orderBy($sortBy, $sortDirection);

        $bukus = $query->paginate(10)->withQueryString();

        // Get available years for filter
        $availableYears = Buku::select('tahun_terbit')
            ->distinct()
            ->orderBy('tahun_terbit', 'desc')
            ->pluck('tahun_terbit');

        return view('admin.buku.index', compact('bukus', 'availableYears'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        RoleGuard::ensure('admin');
        return view('admin.buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        RoleGuard::ensure('admin');
        $request->validate([
            'kode_buku' => 'required|string|max:255|unique:bukus,kode_buku',
            'isbn' => 'nullable|string|max:20|unique:bukus,isbn',
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'sinopsis' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        if (!empty($data['isbn'])) {
            $data['isbn'] = preg_replace('/[^0-9Xx]/', '', $data['isbn']);
            if (!$this->isValidIsbn($data['isbn'])) {
                return back()->withErrors(['isbn' => 'ISBN tidak valid (cek panjang dan checksum).'])->withInput();
            }
        }

        // Handle file upload
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['cover'] = $filename;
        }

        Buku::create($data);

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        RoleGuard::ensure('admin');
        $buku = Buku::findOrFail($id);
        return view('admin.buku.edit', compact('buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        RoleGuard::ensure('admin');
        $buku = Buku::findOrFail($id);

        $request->validate([
            'kode_buku' => 'required|string|max:255|unique:bukus,kode_buku,' . $id . ',id_buku',
            'isbn' => 'nullable|string|max:20|unique:bukus,isbn,' . $id . ',id_buku',
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'sinopsis' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        if (!empty($data['isbn'])) {
            $data['isbn'] = preg_replace('/[^0-9Xx]/', '', $data['isbn']);
            if (!$this->isValidIsbn($data['isbn'])) {
                return back()->withErrors(['isbn' => 'ISBN tidak valid (cek panjang dan checksum).'])->withInput();
            }
        }

        // Handle file upload
        if ($request->hasFile('cover')) {
            // Delete old cover if exists
            if ($buku->cover && file_exists(public_path('images/' . $buku->cover))) {
                unlink(public_path('images/' . $buku->cover));
            }

            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['cover'] = $filename;
        }

        $buku->update($data);

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        RoleGuard::ensure('admin');
        $buku = Buku::findOrFail($id);

        // Delete cover image if exists
        if ($buku->cover && file_exists(public_path('images/' . $buku->cover))) {
            unlink(public_path('images/' . $buku->cover));
        }

        $buku->delete();

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil dihapus!');
    }

    // Validate ISBN checksum (ISBN-10 or ISBN-13)
    private function isValidIsbn(string $isbn): bool
    {
        $isbn = strtoupper($isbn);
        if (strlen($isbn) === 10) {
            if (!preg_match('/^[0-9]{9}[0-9X]$/', $isbn)) return false;
            $sum = 0;
            for ($i = 0; $i < 9; $i++) {
                $sum += ((int)$isbn[$i]) * (10 - $i);
            }
            $check = ($isbn[9] === 'X') ? 10 : (int)$isbn[9];
            $sum += $check;
            return $sum % 11 === 0;
        }
        if (strlen($isbn) === 13) {
            if (!preg_match('/^[0-9]{13}$/', $isbn)) return false;
            $sum = 0;
            for ($i = 0; $i < 12; $i++) {
                $digit = (int)$isbn[$i];
                $sum += ($i % 2 === 0) ? $digit : ($digit * 3);
            }
            $check = (10 - ($sum % 10)) % 10;
            return $check === (int)$isbn[12];
        }
        return false;
    }
}
