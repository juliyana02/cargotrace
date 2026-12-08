@extends('layouts.auth')

@section('title', 'Daftar Pelanggan')

@section('panel')
    <h1>Buat akun pelanggan</h1>
    <p class="sub">Daftar untuk mengirim paket dan melacak statusnya kapan saja.</p>

    @if ($errors->any())
        <div class="alert" role="alert">
            <x-icon name="alert" :size="18" />
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" data-loading novalidate>
        @csrf

        <div class="field">
            <label for="name">Nama lengkap / usaha</label>
            <div class="input">
                <x-icon name="user" :size="18" class="lead" />
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Toko Kosmetik Aulia" required autofocus class="{{ $errors->has('name') ? 'invalid' : '' }}">
            </div>
        </div>

        <div class="two">
            <div class="field">
                <label for="email">Email</label>
                <div class="input">
                    <x-icon name="mail" :size="18" class="lead" />
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama&#64;email.com" required class="{{ $errors->has('email') ? 'invalid' : '' }}">
                </div>
            </div>
            <div class="field">
                <label for="phone">No. telepon</label>
                <div class="input">
                    <x-icon name="phone" :size="18" class="lead" />
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="08xx-xxxx-xxxx">
                </div>
            </div>
        </div>

        <div class="field">
            <label for="password">Kata sandi (minimal 8 karakter)</label>
            <div class="input">
                <x-icon name="lock" :size="18" class="lead" />
                <input id="password" type="password" name="password" placeholder="Buat kata sandi" autocomplete="new-password" required class="{{ $errors->has('password') ? 'invalid' : '' }}">
                <button type="button" class="toggle" data-target="#password" aria-label="Tampilkan kata sandi"><x-icon name="eye" :size="19" /></button>
            </div>
        </div>

        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <div class="input">
                <x-icon name="lock" :size="18" class="lead" />
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ketik ulang kata sandi" autocomplete="new-password" required>
                <button type="button" class="toggle" data-target="#password_confirmation" aria-label="Tampilkan kata sandi"><x-icon name="eye" :size="19" /></button>
            </div>
        </div>

        <button type="submit" class="btn"><span class="spinner"></span><span class="btn-text">Daftar Sekarang</span></button>
    </form>

    <p class="switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
@endsection
