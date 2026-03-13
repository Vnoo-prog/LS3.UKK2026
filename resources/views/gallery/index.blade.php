@extends('layouts.app')
@section('content')

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h3 class="fw-bold mb-4">{{ $judul_halaman }}</h3>

    @if (!request()->is('gallery/disukai'))
        <div class="card shadow-sm mb-4 p-3 border-0 bg-white rounded-3">
            <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data"
                class="row align-items-center">
                @csrf
                <div class="col-md-2 mb-2"><input type="file" name="foto" class="form-control" required></div>
                <div class="col-md-2 mb-2"><input type="text" name="judul_foto" class="form-control"
                        placeholder="Judul Foto" required></div>
                <div class="col-md-3 mb-2"><input type="text" name="deskripsi_foto" class="form-control"
                        placeholder="Deskripsi Foto" required></div>
                <div class="col-md-3 mb-2">
                    <select name="album_id" class="form-control">
                        <option value="">-- Tanpa Album --</option>
                        @foreach ($albums as $a)
                            <option value="{{ $a->id }}">{{ $a->nama_album }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-2"><button type="submit" class="btn btn-primary w-100 fw-bold">+ Unggah</button>
                </div>
            </form>
        </div>
    @endif

    <div class="row">
        @forelse($fotos as $f)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100 border-0 rounded-3 overflow-hidden">
                    <div class="card-header bg-white fw-bold py-2 d-flex justify-content-between align-items-center">
                        <span>👤 {{ $f->user->username }}</span>

                        @if (Auth::id() == $f->user_id || Auth::user()->role === 'admin')
                            <form action="{{ route('gallery.destroy', $f->id) }}" method="POST"
                                onsubmit="return confirm('Yakin?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0">Hapus</button>
                            </form>
                        @endif
                    </div>

                    <img src="{{ asset('storage/' . $f->lokasi_file) }}" class="card-img-top"
                        style="height: 250px; object-fit: cover;">

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0">{{ $f->judul_foto }}</h5>
                            <form action="{{ route('gallery.like', $f->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0 fw-bold">
                                    {{ $f->likes->where('user_id', Auth::id())->count() > 0 ? '❤️' : '🤍' }}
                                    {{ $f->likes->count() }}
                                </button>
                            </form>
                        </div>
                        <p class="text-muted small mb-3">{{ $f->deskripsi_foto }}</p>
                        <form action="{{ route('gallery.tambah_album', $f->id) }}" method="POST" class="mb-3">
                            @csrf
                            <div class="input-group input-group-sm">
                                <select name="album_id" class="form-select bg-light text-dark border-secondary" required>
                                    <option value="">-- Pilih Album Anda --</option>
                                    @foreach ($albums as $a)
                                        <option value="{{ $a->id }}"
                                            {{ $f->album_id == $a->id && $f->user_id == Auth::id() ? 'selected' : '' }}>
                                            📁 {{ $a->nama_album }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-outline-primary fw-bold">
                                    {{ Auth::id() == $f->user_id ? 'Simpan' : 'Simpan' }}
                                </button>
                            </div>
                        </form>
                        <hr>

                        <div style="max-height: 100px; overflow-y: auto;" class="mb-3 small pe-2">
                            @forelse($f->komentars as $k)
                                <div class="d-flex justify-content-between align-items-start mb-2 border-bottom pb-1">
                                    <p class="mb-0 text-break">
                                        <strong>{{ $k->user->username }}:</strong> {{ $k->isi_komentar }}
                                    </p>

                                    @if (Auth::user()->role === 'admin' || Auth::id() == $k->user_id || Auth::id() == $f->user_id)
                                        <form action="{{ route('komentar.destroy', $k->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus komentar ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm text-danger p-0 border-0 bg-transparent ms-2"
                                                title="Hapus Komentar">✖</button>
                                        </form>
                                    @endif
                                </div>
                            @empty
                                <p class="text-muted small">Belum ada komentar.</p>
                            @endforelse
                        </div>

                        <form action="{{ route('gallery.komentar', $f->id) }}" method="POST">
                            @csrf
                            <div class="input-group input-group-sm">
                                <input type="text" name="isi_komentar" class="form-control"
                                    placeholder="Tulis komentar..." required>
                                <button type="submit" class="btn btn-secondary fw-bold">Kirim</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">Tidak ada foto untuk ditampilkan.</h4>
            </div>
        @endforelse
    </div>
@endsection
