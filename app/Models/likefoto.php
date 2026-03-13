<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LikeFoto extends Model
{
    protected $fillable = ['foto_id', 'user_id', 'tanggal_like'];
}
