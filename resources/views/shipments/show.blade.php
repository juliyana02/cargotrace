@extends('layouts.app')

@section('title', 'Detail Pengiriman')

@section('content')
<div class="grid-2">
    <div class="card">
        <div class="card-head">
            <div>
                <h3 class="mono">{{ $shipment->shipment_no }}</h3>
                <p>Detail data pengiriman</p>
            </div>
            <x-status-badge :status="$shipment->status" />
        </div>

        <dl class="detail">
            <div><dt>Pelanggan</dt><dd>{{ $shipment->customer }}</dd></div>
            <div><dt>Akun Pelanggan</dt><dd>{{ $shipment->customerUser?->email ?? '-' }}</dd></div>
            <div><dt>Ekspedisi</dt><dd>{{ $shipment->carrier?->name }}</dd></div>
            <div><dt>Kurir</dt><dd>{{ $shipment->courier?->name ?? 'Belum ditugaskan' }}</dd></div>
            <div><dt>Kota Asal</dt><dd>{{ $shipment->origin }}</dd></div>
            <div><dt>Kota Tujuan</dt><dd>{{ $shipment->destination }}</dd></div>
            <div><dt>Moda Pengiriman</dt><dd><span class="mode-pill"><x-icon :name="$shipment->mode_info['icon']" :size="15" /> {{ $shipment->mode_info['label'] }} ({{ $shipment->mode_info['vehicle'] }})</span></dd></div>
            <div><dt>Ongkos Kirim</dt><dd>Rp {{ number_format($shipment->shipping_cost, 0, ',', '.') }}</dd></div>
            <div><dt>Berat</dt><dd>{{ number_format($shipment->weight_kg, 1, ',', '.') }} kg</dd></div>
            <div><dt>Deskripsi</dt><dd>{{ $shipment->description ?: '-' }}</dd></div>
            <div><dt>Tanggal Kirim</dt><dd>{{ $shipment->shipped_at?->translatedFormat('d M Y') ?? '-' }}</dd></div>
            <div><dt>Estimasi Tiba</dt><dd>{{ $shipment->eta?->translatedFormat('d M Y') ?? '-' }}</dd></div>
            <div><dt>Tanggal Diterima</dt><dd>{{ $shipment->delivered_at?->translatedFormat('d M Y') ?? '-' }}</dd></div>
        </dl>

        <div class="form-actions">
            <a href="{{ route('shipments.index') }}" class="btn btn-outline"><x-icon name="arrow-left" :size="16" /> Kembali</a>
            <a href="{{ route('tracking.show', $shipment) }}" class="btn btn-outline"><x-icon name="pin" :size="16" /> Lacak</a>
            <a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-primary"><x-icon name="edit" :size="16" /> Edit</a>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Riwayat Pelacakan</h3>
                <p>Aktivitas terbaru di bagian atas</p>
            </div>
        </div>
        @include('partials.timeline', ['events' => $shipment->trackingEvents])
    </div>
</div>

@if ($shipment->items->isNotEmpty())
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Isi Paket</h3>
                <p>Produk yang dikirim dalam pesanan ini</p>
            </div>
        </div>
        <ul class="item-list">
            @foreach ($shipment->items as $item)
                <li>
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="thumb">
                    <div class="item-info">
                        <strong>{{ $item->name }}</strong>
                        <span class="muted small">{{ $item->quantity }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    </div>
                    <strong>Rp {{ number_format($item->line_total, 0, ',', '.') }}</strong>
                </li>
            @endforeach
        </ul>
        <dl class="summary">
            <div class="total"><dt>Nilai barang</dt><dd>Rp {{ number_format($shipment->items_total, 0, ',', '.') }}</dd></div>
        </dl>
    </div>
@endif

@if ($shipment->exceptions->isNotEmpty())
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Kendala Pengiriman</h3>
                <p>Catatan kendala pada pengiriman ini</p>
            </div>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Jenis</th><th>Deskripsi</th><th>Dilaporkan</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($shipment->exceptions as $ex)
                        <tr>
                            <td>{{ $ex->type_label }}</td>
                            <td>{{ $ex->description }}</td>
                            <td>{{ $ex->reported_at->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                @if ($ex->status === 'open')
                                    <span class="badge badge-red">TERBUKA</span>
                                @else
                                    <span class="badge badge-green">SELESAI</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
