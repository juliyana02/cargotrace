@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Katalog Produk</h3>
            <p>Produk yang dapat dipilih pelanggan sebagai isi paket pengiriman</p>
        </div>
        <div class="actions">
            <a href="{{ route('products.create') }}" class="btn btn-primary"><x-icon name="plus" :size="16" /> Tambah Produk</a>
        </div>
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama atau SKU...">
        <select name="category">
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Product::CATEGORIES as $cat)
                <option value="{{ $cat }}" @selected(($filters['category'] ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <a href="{{ route('products.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Berat</th><th>Stok</th><th>Status</th><th class="text-right">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                    <tr>
                        <td>
                            <div class="cell-user">
                                <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="thumb">
                                <div><strong>{{ $p->name }}</strong><div class="muted small mono">{{ $p->sku }}</div></div>
                            </div>
                        </td>
                        <td>{{ $p->category }}</td>
                        <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        <td>{{ number_format($p->weight_kg, 2, ',', '.') }} kg</td>
                        <td>
                            @if ($p->stock < 1)
                                <span class="badge badge-red">HABIS</span>
                            @elseif ($p->stock <= 5)
                                <span class="badge badge-orange">{{ $p->stock }}</span>
                            @else
                                {{ $p->stock }}
                            @endif
                        </td>
                        <td>
                            @if ($p->is_active)
                                <span class="badge badge-green">AKTIF</span>
                            @else
                                <span class="badge badge-gray">NONAKTIF</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="row-actions">
                                <a href="{{ route('products.edit', $p) }}" class="icon-btn" title="Edit"><x-icon name="edit" :size="16" /></a>
                                <form method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" :size="16" /></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $products->links() }}
</div>
@endsection
