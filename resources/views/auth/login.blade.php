@extends('layouts.app')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <h3 class="text-center fw-bold mb-4">Login Galeri</h3>
        <div class="card shadow-sm p-4">
            <form action="/login" method="POST">
                @csrf
                <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>
            <p class="mt-3 text-center small">Belum punya akun? <a href="/register">Daftar di sini</a></p>
        </div>
    </div>
</div>
@endsection