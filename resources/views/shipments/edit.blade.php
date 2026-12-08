@extends('layouts.app')

@section('title', 'Edit Pengiriman')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Edit {{ $shipment->shipment_no }}</h3>
            <p>Perbarui data pengiriman.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('shipments.update', $shipment) }}">
        @csrf
        @method('PUT')
        @include('shipments._form')
        <div class="form-actions">
            <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
