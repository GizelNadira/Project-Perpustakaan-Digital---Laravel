<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','password','role'];

    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'id_user');
    }

    public function guru()
    {
        return $this->hasOne(Guru::class, 'id_user');
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'id_user');
    }

    public function laporanPeminjaman()
    {
        return $this->hasMany(LaporanPeminjaman::class, 'id_user');
    }

    public function laporanDenda()
    {
        return $this->hasMany(LaporanDenda::class, 'id_user');
    }
}
