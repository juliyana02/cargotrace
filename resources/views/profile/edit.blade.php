@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="grid-2">
    <div class="card">
        <div class="profile-head">
            <span class="avatar lg">{{ $user->initials }}</span>
            <div>
                <h3>{{ $user->name }}</h3>
                <span class="role-pill role-{{ $user->role }}">{{ $user->role_label }}</span>
                <div class="muted small" style="margin-top:6px">Bergabung {{ $user->created_at->translatedFormat('d F Y') }}</div>
            </div>
        </div>
    </div>
    <div></div>
</div>

<form method="POST" action="{{ route('profile.update') }}" class="grid-2">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Informasi Akun</h3>
                <p>Perbarui nama, email, dan nomor telepon</p>
            </div>
        </div>
        <div class="form-grid one">
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="phone">Telepon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}">
                @error('phone')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Ubah Kata Sandi</h3>
                <p>Kosongkan jika tidak ingin mengganti kata sandi</p>
            </div>
        </div>
        <div class="form-grid one">
            <div class="field">
                <label for="current_password">Kata sandi saat ini</label>
                <input id="current_password" type="password" name="current_password" autocomplete="current-password">
                @error('current_password')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="password">Kata sandi baru</label>
                <input id="password" type="password" name="password" autocomplete="new-password">
                @error('password')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
            </div>
        </div>
    </div>

    <div class="form-actions" style="grid-column: 1 / -1">
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
@endsection
