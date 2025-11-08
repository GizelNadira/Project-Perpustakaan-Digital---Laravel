<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';
    protected $primaryKey = 'id_buku';
    protected $fillable = ['kode_buku','isbn','judul_buku','penulis','penerbit','tahun_terbit','sinopsis','cover','stok'];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'id_buku');
    }

    public function laporanPeminjaman()
    {
        return $this->hasMany(LaporanPeminjaman::class, 'id_buku');
    }
}
