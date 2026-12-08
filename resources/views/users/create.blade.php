@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Pengguna Baru</h3>
            <p>Buat akun admin, pelanggan, atau kurir.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        @include('users._form')
        <div class="form-actions">
            <a href="{{ route('users.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
        </div>
    </form>
</div>
@endsection
