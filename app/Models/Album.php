<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $fillable = ['nama_album', 'deskripsi', 'tanggal_dibuat', 'user_id'];
    public function fotos()
    {
        return $this->hasMany(foto::class);
    }
}
