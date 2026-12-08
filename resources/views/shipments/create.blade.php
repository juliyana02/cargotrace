@extends('layouts.app')

@section('title', 'Tambah Pengiriman')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Data Pengiriman Baru</h3>
            <p>Nomor pengiriman dibuat otomatis oleh sistem.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('shipments.store') }}">
        @csrf
        @include('shipments._form')
        <div class="form-actions">
            <a href="{{ route('shipments.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Pengiriman</button>
        </div>
    </form>
</div>
@endsection
