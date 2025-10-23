<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaporanDenda extends Model
{
    use HasFactory;

    protected $table = 'laporan_denda';
    protected $primaryKey = 'id_laporan';
    protected $fillable = ['id_user','id_laporan_peminjaman','total_denda','tanggal_laporan'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function laporanPeminjaman()
    {
        return $this->belongsTo(LaporanPeminjaman::class, 'id_laporan_peminjaman');
    }
}
