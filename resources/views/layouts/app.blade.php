<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Opsional: Kustomisasi tambahan jika bg-dark bawaan kurang abu-abu */
        .bg-dark-gray {
            background-color: #343a40 !important; /* Warna abu-abu gelap */
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-gray shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Perpustakaan Digital</a>
            @auth
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/buku">Daftar Buku</a></li>

                    @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
                    <li class="nav-item"><a class="nav-link" href="/kategori">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="/users">Manajemen User</a></li>
                    <li class="nav-item"><a class="nav-link" href="/laporan">Laporan</a></li>
                    @endif

                    <li class="nav-item"><a class="nav-link" href="/peminjaman">Peminjaman</a></li>

                    @if(auth()->user()->role == 'peminjam')
                    <li class="nav-item"><a class="nav-link" href="/koleksi">Koleksi</a></li>
                    @endif
                </ul>
                <form action="{{ route('logout') }}" method="POST" class="d-flex">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
                </form>
            </div>
            @endauth
        </div>
    </nav>
    <div class="container mt-4 mb-5">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>