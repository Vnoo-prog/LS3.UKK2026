<!DOCTYPE html>
<html lang="id">

<head>
    <title>Galeri Foto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    @auth
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
            <div class="container">
                <a class="navbar-brand fw-bold" href="/gallery">Louvre</a>

                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/gallery">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/album">Albums</a></li>
                    <li class="nav-item"><a class="nav-link" href="/gallery/disukai">Liked</a></li>
                </ul>

                <div class="d-flex align-items-center">
                    <span class="navbar-text me-3 text-white">Halo, <strong>{{ Auth::user()->nama_lengkap }}</strong></span>
                    <form action="/logout" method="POST">@csrf <button
                            class="btn btn-sm btn-danger fw-bold">Logout</button></form>
                </div>
            </div>
        </nav>
    @endauth

    <div class="container mt-4">
        @yield('content')
    </div>
</body>

</html>
