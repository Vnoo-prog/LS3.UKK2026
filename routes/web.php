<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GalleryController;
use App\Http\Middleware\PreventBackHistory;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth', PreventBackHistory::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::post('/gallery/upload', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroyFoto'])->name('gallery.destroy');
    Route::post('/gallery/{id}/like', [GalleryController::class, 'like'])->name('gallery.like');
    Route::post('/gallery/{id}/komentar', [GalleryController::class, 'komentar'])->name('gallery.komentar');
    Route::get('/gallery/disukai', [GalleryController::class, 'fotoDisukai'])->name('gallery.disukai');
    Route::get('/album', [GalleryController::class, 'albumku'])->name('album.index');
    Route::post('/album', [GalleryController::class, 'storeAlbum'])->name('album.store');
    Route::get('/album/{id}', [GalleryController::class, 'showAlbum'])->name('album.show');
    Route::post('/gallery/{id}/tambah-album', [GalleryController::class, 'tambahKeAlbum'])->name('gallery.tambah_album');
    Route::delete('/komentar/{id}', [GalleryController::class, 'destroyKomentar'])->name('komentar.destroy');
});