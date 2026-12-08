@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Katalog Produk</h3>
            <p>Pilih produk yang akan dikirim, masukkan ke keranjang, lalu lanjutkan ke pengiriman</p>
        </div>
        <div class="actions">
            <a href="{{ route('customer.cart') }}" class="btn btn-primary"><x-icon name="cart" :size="16" /> Keranjang ({{ array_sum($cart) }})</a>
        </div>
    </div>

    <form method="GET" action="{{ route('customer.catalog') }}" class="filter-bar">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari produk...">
        <select name="category">
            <option value="">Semua kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(($filters['category'] ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <a href="{{ route('customer.catalog') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="product-grid">
        @forelse ($products as $p)
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ $p->image_url }}" alt="{{ $p->name }}" loading="lazy">
                    @if ($p->stock < 1)
                        <span class="product-flag">Habis</span>
                    @elseif ($p->stock <= 5)
                        <span class="product-flag warn">Sisa {{ $p->stock }}</span>
                    @endif
                </div>
                <div class="product-body">
                    <span class="product-cat">{{ $p->category }}</span>
                    <h4>{{ $p->name }}</h4>
                    @if ($p->description)
                        <p class="product-desc">{{ $p->description }}</p>
                    @endif
                    <div class="product-price">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                    <div class="product-meta">Stok {{ $p->stock }} &middot; {{ number_format($p->weight_kg, 2, ',', '.') }} kg</div>

                    <form method="POST" action="{{ route('customer.cart.add') }}" class="add-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $p->id }}">
                        <input type="number" name="quantity" value="1" min="1" max="{{ max($p->stock, 1) }}" aria-label="Jumlah">
                        <button type="submit" class="btn btn-primary btn-sm" @disabled($p->stock < 1)>
                            <x-icon name="cart" :size="15" /> {{ isset($cart[$p->id]) ? 'Tambah ('.$cart[$p->id].')' : 'Tambah' }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty" style="grid-column:1/-1">Produk tidak ditemukan.</div>
        @endforelse
    </div>

    {{ $products->links() }}
</div>
@endsection
