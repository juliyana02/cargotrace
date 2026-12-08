@extends('layouts.app')

@section('title', 'Edit Lokasi')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Edit {{ $location->name }}</h3>
            <p>Perbarui data lokasi.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('locations.update', $location) }}">
        @csrf
        @method('PUT')
        @include('locations._form')
        <div class="form-actions">
            <a href="{{ route('locations.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
