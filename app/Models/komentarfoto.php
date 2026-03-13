<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarFoto extends Model
{
    protected $fillable = ['foto_id', 'user_id', 'isi_komentar', 'tanggal_komentar'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function foto()
    {
        return $this->belongsTo(Foto::class);
    }
}
