<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = ['id_user','nisn','kelas','jurusan'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
