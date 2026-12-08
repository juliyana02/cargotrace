@extends('layouts.app')

@section('title', 'Tracking')

@section('content')
@php
    $user = auth()->user();
    $steps = ['Diproses', 'Dalam Perjalanan', 'Terkirim'];
    $current = match ($shipment->status) {
        'pending' => 0,
        'in_transit', 'delayed' => 1,
        default => 2,
    };
    $canUpdate = $user->isAdmin() || ($user->isCourier() && $shipment->courier_id === $user->id);
    $updateRoute = $user->isAdmin()
        ? route('tracking.events.store', $shipment)
        : route('courier.tasks.update', $shipment);
    $allowedStatuses = $user->isAdmin()
        ? \App\Models\Shipment::STATUSES
        : array_intersect_key(\App\Models\Shipment::STATUSES, array_flip(['in_transit', 'delayed', 'delivered']));
@endphp

<div class="card">
    <div class="card-head">
        <div>
            <h3 class="mono">{{ $shipment->shipment_no }}</h3>
            <p>{{ $shipment->customer }} &middot; {{ $shipment->carrier?->name }}</p>
        </div>
        <div class="actions">
            <x-status-badge :status="$shipment->status" />
            <a href="{{ route('tracking.index') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" :size="14" /> Kembali</a>
        </div>
    </div>

    <div class="route-line">
        <div><span class="muted">Asal</span><strong>{{ $shipment->origin }}</strong></div>
        <div class="route-arrow">&rarr;</div>
        <div><span class="muted">Tujuan</span><strong>{{ $shipment->destination }}</strong></div>
        <div><span class="muted">ETA</span><strong>{{ $shipment->eta?->translatedFormat('d M Y') }}</strong></div>
        <div><span class="muted">Berat</span><strong>{{ number_format($shipment->weight_kg, 1, ',', '.') }} kg</strong></div>
        <div><span class="muted">Kurir</span><strong>{{ $shipment->courier?->name ?? 'Belum ditugaskan' }}</strong></div>
        <div>
            <span class="muted">Moda</span>
            <strong class="mode-inline"><x-icon :name="$shipment->mode_info['icon']" :size="16" /> {{ $shipment->mode_info['label'] }}</strong>
        </div>
        <div><span class="muted">Ongkos kirim</span><strong>Rp {{ number_format($shipment->shipping_cost, 0, ',', '.') }}</strong></div>
    </div>

    <ol class="steps">
        @foreach ($steps as $i => $label)
            <li class="{{ $i < $current ? 'done' : ($i === $current ? 'current' : '') }}">
                <span class="step-dot">{{ $i < $current || ($i === $current && $shipment->status === 'delivered') ? '✓' : $i + 1 }}</span>
                <span class="step-label">{{ $label }}</span>
            </li>
        @endforeach
    </ol>

    @if ($shipment->status === 'delayed')
        <div class="alert alert-warn">Pengiriman ini berstatus <strong>terlambat</strong> dan melewati estimasi tiba.</div>
    @endif
</div>

@if ($shipment->items->isNotEmpty())
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Isi Paket</h3>
                <p>Produk dalam pengiriman ini</p>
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
    </div>
@endif

<div class="grid-2">
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Peta Rute</h3>
                <p>{{ $shipment->origin }} &rarr; {{ $shipment->destination }}</p>
            </div>
        </div>
        <div id="route-map" class="map-box tall"></div>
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

<div class="grid-2">
    @if ($canUpdate)
        <div class="card">
            <div class="card-head">
                <div>
                    <h3>Perbarui Status</h3>
                    <p>Tambahkan aktivitas baru pada riwayat pelacakan</p>
                </div>
            </div>

            <form method="POST" action="{{ $updateRoute }}">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            @foreach ($allowedStatuses as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $shipment->status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="location">Lokasi</label>
                        <input id="location" list="city-list" type="text" name="location" value="{{ old('location') }}" placeholder="Contoh: Hub Jakarta" required>
                        <datalist id="city-list">
                            @foreach ($cities as $city)
                                <option value="{{ $city }}"></option>
                            @endforeach
                        </datalist>
                        @error('location')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field full">
                        <label for="description">Keterangan</label>
                        <input id="description" type="text" name="description" value="{{ old('description') }}" placeholder="Contoh: Paket tiba di hub transit" required>
                        @error('description')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="event_time">Waktu Kejadian</label>
                        <input id="event_time" type="datetime-local" name="event_time" value="{{ old('event_time', now()->format('Y-m-d\TH:i')) }}" required>
                        @error('event_time')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="form-actions">
                    <a href="{{ route('exceptions.create', ['shipment_id' => $shipment->id]) }}" class="btn btn-outline"><x-icon name="alert" :size="16" /> Laporkan Kendala</a>
                    <button type="submit" class="btn btn-primary">Simpan Status</button>
                </div>
            </form>
        </div>
    @else
        <div class="card">
            <div class="card-head">
                <div>
                    <h3>Informasi Pengiriman</h3>
                    <p>Ringkasan data paket Anda</p>
                </div>
            </div>
            <dl class="detail">
                <div><dt>Ekspedisi</dt><dd>{{ $shipment->carrier?->name }}</dd></div>
                <div><dt>Kurir</dt><dd>{{ $shipment->courier?->name ?? 'Belum ditugaskan' }}</dd></div>
                <div><dt>Isi Paket</dt><dd>{{ $shipment->description ?: '-' }}</dd></div>
                <div><dt>Tanggal Kirim</dt><dd>{{ $shipment->shipped_at?->translatedFormat('d M Y') ?? '-' }}</dd></div>
                <div><dt>Estimasi Tiba</dt><dd>{{ $shipment->eta?->translatedFormat('d M Y') ?? '-' }}</dd></div>
                <div><dt>Tanggal Diterima</dt><dd>{{ $shipment->delivered_at?->translatedFormat('d M Y') ?? '-' }}</dd></div>
            </dl>
            <div class="form-actions">
                <a href="{{ route('exceptions.create', ['shipment_id' => $shipment->id]) }}" class="btn btn-outline"><x-icon name="alert" :size="16" /> Laporkan Kendala</a>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Kendala Pengiriman</h3>
                <p>Catatan kendala pada pengiriman ini</p>
            </div>
        </div>
        @forelse ($shipment->exceptions as $ex)
            <div class="note">
                <div class="note-top">
                    <strong>{{ $ex->type_label }}</strong>
                    @if ($ex->status === 'open')
                        <span class="badge badge-red">TERBUKA</span>
                    @else
                        <span class="badge badge-green">SELESAI</span>
                    @endif
                </div>
                <p>{{ $ex->description }}</p>
                <small class="muted">{{ $ex->reported_at->translatedFormat('d M Y, H:i') }}</small>
            </div>
        @empty
            <div class="empty">Tidak ada kendala untuk pengiriman ini.</div>
        @endforelse
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var el = document.getElementById('route-map');
    var from = [{{ $shipment->origin_lat ?? 'null' }}, {{ $shipment->origin_lng ?? 'null' }}];
    var to = [{{ $shipment->dest_lat ?? 'null' }}, {{ $shipment->dest_lng ?? 'null' }}];

    if (window.L && from[0] !== null && to[0] !== null) {
        var map = L.map('route-map', { scrollWheelZoom: false });
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        var late = @json($shipment->status === 'delayed');
        var color = late ? '#f0922b' : '#2a7fb5';
        L.polyline([from, to], { color: color, weight: 4, opacity: 0.9, dashArray: late ? '8 8' : null }).addTo(map);
        L.circleMarker(from, { radius: 7, color: '#ffffff', weight: 2, fillColor: color, fillOpacity: 1 })
            .addTo(map).bindTooltip(@json($shipment->origin), { permanent: true, direction: 'top' });
        L.circleMarker(to, { radius: 7, color: '#ffffff', weight: 2, fillColor: '#0e2546', fillOpacity: 1 })
            .addTo(map).bindTooltip(@json($shipment->destination), { permanent: true, direction: 'top' });
        map.fitBounds([from, to], { padding: [40, 40] });
    } else {
        el.innerHTML = '<div class="empty">Peta membutuhkan koneksi internet.</div>';
    }
</script>
@endpush
