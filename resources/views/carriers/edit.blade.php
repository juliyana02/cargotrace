@extends('layouts.app')

@section('title', 'Edit Ekspedisi')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Edit {{ $carrier->name }}</h3>
            <p>Perbarui data perusahaan ekspedisi.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('carriers.update', $carrier) }}">
        @csrf
        @method('PUT')
        @include('carriers._form')
        <div class="form-actions">
            <a href="{{ route('carriers.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
