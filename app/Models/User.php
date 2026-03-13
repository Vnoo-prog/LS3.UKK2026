<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['username', 'password', 'email', 'nama_lengkap', 'alamat', 'role'];
    public function fotos()
    {
        return $this->hasMany(foto::class);
    }
}
