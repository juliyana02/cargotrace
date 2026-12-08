@extends('layouts.app')

@section('title', 'Laporkan Kendala')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Kendala Pengiriman Baru</h3>
            <p>Catat kendala yang terjadi pada pengiriman.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('exceptions.store') }}">
        @csrf
        @include('exceptions._form')
        <div class="form-actions">
            <a href="{{ auth()->user()->isAdmin() ? route('exceptions.index') : route('dashboard') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Kendala</button>
        </div>
    </form>
</div>
@endsection
