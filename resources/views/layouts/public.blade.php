<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cek Resi') · {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/extra.css') }}">
</head>
<body class="public-body">
    <header class="public-top">
        <a href="{{ route('public.track') }}" class="public-brand">
            <span class="brand-logo"><x-icon name="ship" :size="22" /></span>
            CargoTrace
        </a>
        <nav class="public-nav">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">Ke Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-light btn-sm">Daftar</a>
            @endauth
        </nav>
    </header>

    @yield('content')

    <footer class="public-footer">
        &copy; {{ date('Y') }} CargoTrace &middot; Sistem Informasi Manajemen dan Pelacakan Pengiriman Barang
    </footer>
</body>
</html>
