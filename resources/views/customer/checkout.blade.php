@extends('layouts.app')

@section('title', 'Checkout Pengiriman')

@section('content')
<div class="scan-layout">
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Detail Pengiriman</h3>
                <p>Pilih rute, ekspedisi, dan moda. Estimasi ongkir tampil otomatis.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('customer.checkout.store') }}">
            @csrf
            @include('customer.shipments._shipping', ['fixedWeight' => max(0.1, round($totals['weight'], 2))])

            <div class="form-actions">
                <a href="{{ route('customer.cart') }}" class="btn btn-outline">Kembali ke Keranjang</a>
                <button type="submit" class="btn btn-primary"><x-icon name="send" :size="16" /> Buat Pengiriman</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Isi Paket</h3>
                <p>{{ $totals['count'] }} produk &middot; {{ number_format($totals['weight'], 2, ',', '.') }} kg</p>
            </div>
        </div>
        <ul class="item-list">
            @foreach ($lines as $line)
                <li>
                    <img src="{{ $line['product']->image_url }}" alt="{{ $line['product']->name }}" class="thumb">
                    <div class="item-info">
                        <strong>{{ $line['product']->name }}</strong>
                        <span class="muted small">{{ $line['qty'] }} &times; Rp {{ number_format($line['product']->price, 0, ',', '.') }}</span>
                    </div>
                    <strong>Rp {{ number_format($line['subtotal'], 0, ',', '.') }}</strong>
                </li>
            @endforeach
        </ul>
        <dl class="summary">
            <div class="total"><dt>Nilai barang</dt><dd>Rp {{ number_format($totals['items'], 0, ',', '.') }}</dd></div>
        </dl>
    </div>
</div>
@endsection
