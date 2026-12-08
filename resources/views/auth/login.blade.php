@extends('layouts.auth')

@section('title', 'Masuk')

@section('panel')
    <h1>Selamat datang kembali</h1>
    <p class="sub">Masuk ke akun Anda untuk mengelola dan memantau pengiriman.</p>

    @if ($errors->any())
        <div class="alert" role="alert">
            <x-icon name="alert" :size="18" />
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" data-loading novalidate>
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <div class="input">
                <x-icon name="mail" :size="18" class="lead" />
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama&#64;email.com" autocomplete="username" required autofocus class="{{ $errors->has('email') ? 'invalid' : '' }}">
            </div>
        </div>

        <div class="field">
            <label for="password">Kata Sandi</label>
            <div class="input">
                <x-icon name="lock" :size="18" class="lead" />
                <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                <button type="button" class="toggle" data-target="#password" aria-label="Tampilkan kata sandi"><x-icon name="eye" :size="19" /></button>
            </div>
        </div>

        <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>

        <button type="submit" class="btn"><span class="spinner"></span><span class="btn-text">Masuk ke Dashboard</span></button>
    </form>

    <div class="demo">
        <div class="demo-title">Akun demo (klik untuk mengisi)</div>
        <div class="demo-grid">
            <button type="button" data-email="admin@cargotrace.test">Admin</button>
            <button type="button" data-email="pelanggan@cargotrace.test">Pelanggan</button>
            <button type="button" data-email="gudang@cargotrace.test">Gudang</button>
            <button type="button" data-email="kurir@cargotrace.test">Kurir</button>
        </div>
        <small>Kata sandi semua akun demo: <strong>password</strong></small>
    </div>

    <p class="switch">Belum punya akun pelanggan? <a href="{{ route('register') }}">Daftar sekarang</a></p>
    <p class="switch" style="margin-top:10px"><a href="{{ route('public.track') }}">Cek status paket tanpa login &rarr;</a></p>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.demo-grid button').forEach(function (b) {
        b.addEventListener('click', function () {
            document.getElementById('email').value = b.getAttribute('data-email');
            document.getElementById('password').value = 'password';
            document.getElementById('email').classList.remove('invalid');
            document.getElementById('password').classList.remove('invalid');
        });
    });
</script>
@endpush
