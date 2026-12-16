<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kebun Kita') - Data Tanaman Kebun</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --lumut: #2f4a36; --daun: #6e9b3f; --tanah: #6b4f3a;
            --kertas: #f5f4ec; --tinta: #1e2a22;
        }
        body { font-family: 'Source Sans 3', sans-serif; background: var(--kertas); color: var(--tinta); }
        h1, h2, h3, h4, .navbar-brand { font-family: 'Bricolage Grotesque', sans-serif; }
        .navbar { background: var(--lumut); }
        .btn-daun { background: var(--daun); border-color: var(--daun); color: #fff; }
        .btn-daun:hover { background: #5d8433; border-color: #5d8433; color: #fff; }
        .hero { background: var(--lumut); color: #fff; padding: 4.5rem 0 3.5rem; border-bottom: 6px solid var(--tanah); }
        .hero h1 { font-size: clamp(2.2rem, 5vw, 3.6rem); max-width: 14ch; line-height: 1.05; }
        .hero p { max-width: 52ch; color: #d6e2d2; }
        .kartu { border: 1px solid #dcdacb; border-radius: 6px; background: #fff; overflow: hidden; height: 100%; }
        .kartu img, .kartu .tanpa-gambar { width: 100%; height: 190px; object-fit: cover; background: #e6e8da; }
        .tanpa-gambar { display: flex; align-items: center; justify-content: center; color: #9aa58f; font-size: 2.5rem; }
        .meta dt { font-weight: 600; color: var(--tanah); font-size: .85rem; }
        .meta dd { margin-bottom: .4rem; }
        .thumb { width: 56px; height: 56px; object-fit: cover; border-radius: 4px; }
        footer { color: #6b756c; }
        .kartu-klik { cursor: pointer; transition: border-color .15s; }
.kartu-klik:hover { border-color: var(--daun); }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-flower2"></i> Kebun Kita</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('tanaman.index') }}">Kelola Tanaman</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">@csrf
                            <button class="btn btn-sm btn-outline-light">Keluar ({{ auth()->user()->username }})</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="btn btn-sm btn-daun" href="{{ route('login') }}">Masuk</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@yield('content')

<footer class="container py-4 mt-5 small">Gusti Rachmadhani Putra &middot; Data Tanaman Kebun</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>
