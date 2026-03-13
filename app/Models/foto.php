<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model {
    protected $fillable = ['judul_foto', 'deskripsi_foto', 'tanggal_unggah', 'lokasi_file', 'album_id', 'user_id'];
    public function user() { return $this->belongsTo(User::class); }
    public function komentars() { return $this->hasMany(komentarFoto::class); }
    public function likes() { return $this->hasMany(LikeFoto::class); }
}