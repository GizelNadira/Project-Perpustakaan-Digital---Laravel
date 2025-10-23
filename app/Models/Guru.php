<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guru extends Model
{
    use HasFactory;

    protected $fillable = ['id_user','kode_guru'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
