<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foto;
use App\Models\Album;
use App\Models\LikeFoto;
use App\Models\KomentarFoto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{

    public function index()
    {
        $fotos = Foto::with(['user', 'likes', 'komentars.user'])->latest()->get();
        $albums = Album::where('user_id', Auth::id())->get();
        $judul_halaman = "Beranda Galeri";
        return view('gallery.index', compact('fotos', 'albums', 'judul_halaman'));
    }
    public function fotoDisukai()
    {
        $likedFotoIds = LikeFoto::where('user_id', Auth::id())->pluck('foto_id');

        $fotos = Foto::whereIn('id', $likedFotoIds)->with(['user', 'likes', 'komentars.user'])->latest()->get();
        $albums = Album::where('user_id', Auth::id())->get();
        $judul_halaman = "Foto yang disukai!    ";

        return view('gallery.index', compact('fotos', 'albums', 'judul_halaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'required|image',
            'judul_foto' => 'required',
            'deskripsi_foto' => 'required'
        ]);

        $path = $request->file('foto')->store('fotos', 'public');

        Foto::create([
            'judul_foto' => $request->judul_foto,
            'deskripsi_foto' => $request->deskripsi_foto,
            'tanggal_unggah' => now(),
            'lokasi_file' => $path,
            'album_id' => $request->album_id,
            'user_id' => Auth::id()
        ]);
        return back()->with('success', 'Foto berhasil diunggah!');
    }

    public function destroyFoto($id)
    {
        $foto = Foto::findOrFail($id);
        if ($foto->user_id == Auth::id() || Auth::user()->role === 'admin') {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($foto->lokasi_file);
            $foto->delete();
            return back()->with('success', 'Foto berhasil dihapus.');
        }

        return back()->with('error', 'Akses ditolak!');
    }
    public function destroyKomentar($id)
    {
        $komentar = KomentarFoto::with('foto')->findOrFail($id);

        // Logika 3 Lapis: Admin, ATAU Penulis Komentar, ATAU Pemilik Foto
        if (Auth::user()->role === 'admin' || Auth::id() === $komentar->user_id || Auth::id() === $komentar->foto->user_id) {
            $komentar->delete();
            return back()->with('success', 'Komentar berhasil dihapus.');
        }

        return back()->with('error', 'Akses ditolak! Anda tidak berhak menghapus komentar ini.');
    }
    public function tambahKeAlbum(Request $request, $id)
    {
        $foto = Foto::findOrFail($id);
        $request->validate([
            'album_id' => 'required'
        ], [
            'album_id.required' => 'Silakan pilih album terlebih dahulu!'
        ]);
        $foto->update([
            'album_id' => $request->album_id
        ]);

        return back()->with('success', 'Foto berhasil dipindahkan ke album pilihan!');
    }

    public function like($id)
    {
        $cekLike = LikeFoto::where('foto_id', $id)->where('user_id', Auth::id())->first();
        if ($cekLike) {
            $cekLike->delete();
        } else {
            LikeFoto::create(['foto_id' => $id, 'user_id' => Auth::id(), 'tanggal_like' => now()]);
        }
        return back();
    }

    public function komentar(Request $request, $id)
    {
        KomentarFoto::create([
            'foto_id' => $id,
            'user_id' => Auth::id(),
            'isi_komentar' => $request->isi_komentar,
            'tanggal_komentar' => now()
        ]);
        return back();
    }
    public function albumku()
    {
        $albums = Album::with('fotos')->where('user_id', Auth::id())->get();
        return view('gallery.album', compact('albums'));
    }
    public function storeAlbum(Request $request)
    {
        $request->validate(['nama_album' => 'required', 'deskripsi' => 'required']);
        Album::create([
            'nama_album' => $request->nama_album,
            'deskripsi' => $request->deskripsi,
            'tanggal_dibuat' => now(),
            'user_id' => Auth::id()
        ]);
        return back()->with('success', 'Album baru berhasil dibuat!');
    }

    public function showAlbum($id)
    {
        $album_aktif = Album::findOrFail($id);
        $fotos = Foto::where('album_id', $id)->with(['user', 'likes', 'komentars.user'])->latest()->get();
        $albums = Album::where('user_id', Auth::id())->get();
        $judul_halaman = "Album: " . $album_aktif->nama_album;

        return view('gallery.index', compact('fotos', 'albums', 'judul_halaman'));
    }
}
