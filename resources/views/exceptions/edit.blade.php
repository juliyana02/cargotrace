@extends('layouts.app')

@section('title', 'Edit Kendala')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Edit Kendala Pengiriman</h3>
            <p>Perbarui informasi dan status penyelesaian kendala.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('exceptions.update', $exception) }}">
        @csrf
        @method('PUT')
        @include('exceptions._form')
        <div class="form-actions">
            <a href="{{ route('exceptions.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
