@extends('layouts.app')

@section('title', 'Kirim Barang Sendiri')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Permintaan Pengiriman Baru</h3>
            <p>Isi detail paket dan pilih moda. Ingin memilih produk dari katalog? <a href="{{ route('customer.catalog') }}">Buka Katalog Produk</a></p>
        </div>
    </div>

    <form method="POST" action="{{ route('customer.shipments.store') }}">
        @csrf
        @include('customer.shipments._shipping', ['fixedWeight' => null])

        <div class="form-actions">
            <a href="{{ route('customer.dashboard') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="send" :size="16" /> Kirim Permintaan</button>
        </div>
    </form>
</div>
@endsection
