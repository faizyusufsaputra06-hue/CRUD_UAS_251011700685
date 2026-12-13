<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jalur MRT') · Jalur</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="@yield('body-class')">
    <nav class="navbar navbar-expand-lg nav-main">
        <div class="container-xl">
            <a class="navbar-brand brand-mark" href="{{ route('home') }}"><span
                    class="brand-icon"><i></i><i></i><i></i></span><span>JALUR<span
                        class="brand-dot">.</span><small>JADWAL MRT</small></span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false"
                aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-4">
                    <a class="nav-link" href="{{ route('home') }}#jadwal">Jadwal</a>
                    <a class="nav-link" href="{{ route('home') }}#tarif">Cek Tarif</a>
                    <a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a>
                    @auth
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Panel admin</a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf<button class="btn btn-outline-light btn-sm rounded-pill px-3"
                                type="submit">Keluar</button></form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    @if (session('success'))
        <div class="container-xl mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="status">
                {{ session('success') }}<button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Tutup"></button></div>
        </div>
    @endif
    @if ($errors->any())
        <div class="container-xl mt-3">
            <div class="alert alert-danger" role="alert"><strong>Periksa kembali data
                    Anda.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    <main>@yield('content')</main>
    <footer class="site-footer">
        <div class="container-xl d-flex flex-column flex-md-row justify-content-between gap-2">
            <span><strong>JALUR.</strong> Jadwal perjalanan, dalam satu pandangan.</span>
            <span class="footer-note">Proyek akademik Faiz Yusuf Saputra · Data simulasi, bukan
                informasi operasional MRT real-time.</span>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>

</html>
