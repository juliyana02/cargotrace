@extends('layouts.app')

@section('title', 'Tambah Ekspedisi')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Ekspedisi Baru</h3>
            <p>Tambahkan perusahaan ekspedisi mitra.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('carriers.store') }}">
        @csrf
        @include('carriers._form')
        <div class="form-actions">
            <a href="{{ route('carriers.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Ekspedisi</button>
        </div>
    </form>
</div>
@endsection
