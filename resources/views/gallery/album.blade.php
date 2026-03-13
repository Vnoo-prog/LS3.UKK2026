@extends('layouts.app')
@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row mb-4">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white fw-bold">
                📁 Buat Album Baru
            </div>
            <div class="card-body">
                <form action="{{ route('album.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="small fw-bold">Nama Album</label>
                        <input type="text" name="nama_album" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">+ Simpan Album</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <h4 class="fw-bold mb-3">Daftar Album Saya</h4>
        <div class="row">
            @forelse($albums as $a)
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold text-dark">{{ $a->nama_album }}</h5>
                        <p class="text-muted small mb-3">{{ $a->deskripsi }}</p>
                        <span class="badge bg-secondary mb-3">{{ $a->fotos->count() }} Foto</span>
                        <br>
                        <a href="{{ route('album.show', $a->id) }}" class="btn btn-sm btn-outline-primary fw-bold w-100">Buka Album</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <h5 class="text-muted">Anda belum memiliki album.</h5>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection