@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
@if (empty($lines))
    <div class="card public-empty">
        <div class="big"><x-icon name="cart" :size="28" /></div>
        <h3>Keranjang masih kosong</h3>
        <p>Pilih produk dari katalog untuk dijadikan isi paket pengiriman.</p>
        <div class="actions" style="justify-content:center;margin-top:18px">
            <a href="{{ route('customer.catalog') }}" class="btn btn-primary"><x-icon name="tag" :size="16" /> Buka Katalog Produk</a>
        </div>
    </div>
@else
    <div class="scan-layout">
        <div class="card">
            <div class="card-head">
                <div>
                    <h3>Isi Keranjang</h3>
                    <p>{{ $totals['count'] }} produk akan dikirim</p>
                </div>
                <a href="{{ route('customer.catalog') }}" class="btn btn-outline btn-sm">Tambah produk lain</a>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-right">Subtotal</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($lines as $line)
                            <tr>
                                <td>
                                    <div class="cell-user">
                                        <img src="{{ $line['product']->image_url }}" alt="{{ $line['product']->name }}" class="thumb">
                                        <div><strong>{{ $line['product']->name }}</strong><div class="muted small">{{ number_format($line['product']->weight_kg, 2, ',', '.') }} kg / unit</div></div>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($line['product']->price, 0, ',', '.') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('customer.cart.update') }}" class="qty-form">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $line['product']->id }}">
                                        <input type="number" name="quantity" value="{{ $line['qty'] }}" min="0" max="{{ $line['product']->stock }}">
                                        <button type="submit" class="btn btn-outline btn-sm">Ubah</button>
                                    </form>
                                </td>
                                <td class="text-right"><strong>Rp {{ number_format($line['subtotal'], 0, ',', '.') }}</strong></td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('customer.cart.remove') }}" onsubmit="return confirm('Hapus produk dari keranjang?')">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $line['product']->id }}">
                                        <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" :size="16" /></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <h3>Ringkasan</h3>
                    <p>Ongkos kirim dihitung di langkah berikutnya</p>
                </div>
            </div>
            <dl class="summary">
                <div><dt>Jumlah produk</dt><dd>{{ $totals['count'] }}</dd></div>
                <div><dt>Total berat</dt><dd>{{ number_format($totals['weight'], 2, ',', '.') }} kg</dd></div>
                <div class="total"><dt>Nilai barang</dt><dd>Rp {{ number_format($totals['items'], 0, ',', '.') }}</dd></div>
            </dl>
            <a href="{{ route('customer.checkout') }}" class="btn btn-primary btn-block" style="margin-top:18px">Lanjut ke Pengiriman</a>
        </div>
    </div>
@endif
@endsection
