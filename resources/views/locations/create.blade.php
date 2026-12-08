@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Lokasi Baru</h3>
            <p>Tambahkan pelabuhan, bandara, hub, atau gudang.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('locations.store') }}">
        @csrf
        @include('locations._form')
        <div class="form-actions">
            <a href="{{ route('locations.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Lokasi</button>
        </div>
    </form>
</div>
@endsection
