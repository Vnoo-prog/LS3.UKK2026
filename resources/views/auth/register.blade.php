@extends('layouts.app')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <h3 class="text-center fw-bold mb-4">Registrasi Akun</h3>
        <div class="card shadow-sm p-4">
            <form action="/register" method="POST">
                @csrf
                <input type="text" name="nama_lengkap" class="form-control mb-2" placeholder="Nama Lengkap" required>
                <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                <textarea name="alamat" class="form-control mb-3" placeholder="Alamat" required></textarea>
                <button type="submit" class="btn btn-success w-100">Daftar Sekarang</button>
            </form>
        </div>
    </div>
</div>
@endsection