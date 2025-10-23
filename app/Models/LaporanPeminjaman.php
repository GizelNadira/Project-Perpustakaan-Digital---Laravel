<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaporanPeminjaman extends Model
{
    use HasFactory;

    protected $table = 'laporan_peminjaman';
    protected $primaryKey = 'id_laporan';
    protected $fillable = ['id_user','id_buku','id_peminjaman','tanggal_pinjam','tanggal_kembali','status','denda'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman');
    }

    public function laporanDenda()
    {
        return $this->hasOne(LaporanDenda::class, 'id_laporan_peminjaman');
    }
}
