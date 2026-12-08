<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/extra.css') }}">
    @stack('styles')
</head>
<body>
@php
    $authUser = auth()->user();
    $isAdmin = $authUser->isAdmin();
@endphp
<div class="app" id="app">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-logo"><x-icon name="ship" :size="22" /></span>
            <span class="brand-text">
                <span class="brand-name">CargoTrace</span>
                <span class="brand-tag">Global Visibility</span>
            </span>
        </a>

        <div class="role-chip">
            <span>Akses Portal</span>
            <strong class="role-{{ $authUser->role }}">{{ $authUser->role_label }}</strong>
        </div>

        <nav class="nav">
            @foreach (\App\Support\Menu::for($authUser) as $section)
                @if ($section['title'])
                    <div class="nav-section">{{ $section['title'] }}</div>
                @endif
                @foreach ($section['items'] as $item)
                    <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs(...$item['match']) ? 'active' : '' }}">
                        <x-icon :name="$item['icon']" />
                        <span class="nav-label">{{ $item['label'] }}</span>
                        @if ($item['badge'] === 'exceptions' && $openExceptionCount > 0)
                            <span class="nav-badge">{{ $openExceptionCount }}</span>
                        @endif
                        @if ($item['badge'] === 'notifications' && $unreadCount > 0)
                            <span class="nav-badge">{{ $unreadCount }}</span>
                        @endif
                        @if ($item['badge'] === 'cart' && $cartCount > 0)
                            <span class="nav-badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                @endforeach
            @endforeach
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="nav-link logout">
                <x-icon name="logout" />
                <span>Keluar dari Sesi</span>
            </button>
        </form>
    </aside>
    <div class="sidebar-backdrop" id="backdrop"></div>

    <div class="main">
        <header class="topbar">
            <button class="menu-btn" id="menuBtn" type="button" aria-label="Buka menu"><x-icon name="menu" /></button>
            <h1 class="page-title">@yield('title', 'Dashboard')</h1>

            <div class="topbar-right">
                @if ($isAdmin)
                    <form action="{{ route('shipments.index') }}" method="GET" class="search">
                        <x-icon name="search" :size="18" />
                        <input type="text" name="q" placeholder="Cari no. resi, pelanggan, kota..." value="{{ request('q') }}">
                    </form>
                @else
                    <form action="{{ route('tracking.index') }}" method="GET" class="search">
                        <x-icon name="search" :size="18" />
                        <input type="text" name="shipment_no" placeholder="Lacak no. resi..." value="{{ request('shipment_no') }}">
                    </form>
                @endif

                <a href="{{ route('notifications.index') }}" class="bell" title="Notifikasi">
                    <x-icon name="bell" :size="22" />
                    @if ($unreadCount > 0)
                        <span class="bell-badge">{{ $unreadCount }}</span>
                    @endif
                </a>

                <a href="{{ route('profile.edit') }}" class="user">
                    <span class="avatar">{{ $authUser->initials }}</span>
                    <span class="user-meta">
                        <span class="user-name">{{ $authUser->name }}</span>
                        <span class="user-role">{{ $authUser->role_label }}</span>
                    </span>
                </a>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>

        <footer class="footer">
            &copy; {{ date('Y') }} CargoTrace &middot; Sistem Informasi Manajemen dan Pelacakan Pengiriman Barang
        </footer>
    </div>
</div>

<script>
    (function () {
        var app = document.getElementById('app');
        document.getElementById('menuBtn').addEventListener('click', function () { app.classList.toggle('nav-open'); });
        document.getElementById('backdrop').addEventListener('click', function () { app.classList.remove('nav-open'); });
    })();
</script>
@stack('scripts')
</body>
</html>
