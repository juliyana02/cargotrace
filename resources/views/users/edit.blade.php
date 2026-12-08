@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Edit {{ $user->name }}</h3>
            <p>Perbarui data dan hak akses pengguna.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')
        @include('users._form')
        <div class="form-actions">
            <a href="{{ route('users.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
