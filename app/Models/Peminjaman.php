<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $table = 'peminjaman';
    protected $fillable = [
        'id_user','id_buku','tgl_pinjam','jatuh_tempo','tgl_kembali_expected',
        'tgl_kembali','status','denda','saran_hari','catatan_saran'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }

    public function laporanPeminjaman()
    {
        return $this->hasOne(LaporanPeminjaman::class, 'id_peminjaman');
    }
}
