@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="welcome">
    <div>
        <span class="welcome-tag">Portal Kurir</span>
        <h2>Halo, {{ $user->name }}</h2>
        <p>Anda memiliki <strong>{{ $stats['active'] }}</strong> tugas pengiriman aktif. Perbarui status setiap tahap pengantaran.</p>
    </div>
    <div class="actions">
        <a href="{{ route('courier.tasks.index') }}" class="btn btn-light"><x-icon name="clipboard" :size="16" /> Lihat Tugas</a>
    </div>
</section>

<section class="stats stats-4">
    <div class="card stat">
        <span class="stat-icon is-blue"><x-icon name="clipboard" :size="26" /></span>
        <div><div class="stat-label">Tugas Aktif</div><div class="stat-value">{{ $stats['active'] }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-sky"><x-icon name="truck" :size="26" /></span>
        <div><div class="stat-label">Dalam Perjalanan</div><div class="stat-value">{{ $stats['in_transit'] }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-green"><x-icon name="check" :size="26" /></span>
        <div><div class="stat-label">Terkirim Hari Ini</div><div class="stat-value">{{ $stats['delivered_today'] }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-orange"><x-icon name="clock" :size="26" /></span>
        <div><div class="stat-label">Terlambat</div><div class="stat-value">{{ $stats['delayed'] }}</div></div>
    </div>
</section>

<section class="grid-2">
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Tugas Berikutnya</h3>
                <p>Diurutkan berdasarkan estimasi tiba (ETA)</p>
            </div>
            <a href="{{ route('courier.tasks.index') }}" class="btn btn-outline btn-sm">Semua tugas</a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>No. Pengiriman</th><th>Tujuan</th><th>ETA</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($tasks as $s)
                        <tr>
                            <td><span class="mono">{{ $s->shipment_no }}</span></td>
                            <td>{{ $s->destination }}</td>
                            <td>{{ $s->eta?->translatedFormat('d M Y') }}</td>
                            <td><x-status-badge :status="$s->status" /></td>
                            <td class="text-right"><a href="{{ route('tracking.show', $s) }}" class="btn btn-primary btn-sm">Update</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Tidak ada tugas aktif. Kerja bagus!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Peta Rute Tugas</h3>
                <p>Pengiriman yang sedang Anda antar</p>
            </div>
        </div>
        <div id="courier-map" class="map-box"></div>
    </div>
</section>

<section class="card">
    <div class="card-head">
        <div>
            <h3>Pemberitahuan Terbaru</h3>
            <p>Tugas baru dan perubahan dari admin</p>
        </div>
        <a href="{{ route('notifications.index') }}" class="btn btn-outline btn-sm">Semua</a>
    </div>
    <ul class="activity">
        @forelse ($updates as $n)
            <li>
                <span class="act-dot {{ $n->read_at ? '' : 'act-unread' }}"></span>
                <div>
                    <div><strong>{{ $n->title }}</strong> <span class="muted">&middot; {{ $n->created_at->diffForHumans() }}</span></div>
                    <div class="muted small">{{ $n->message }}</div>
                </div>
            </li>
        @empty
            <li class="empty">Belum ada pemberitahuan.</li>
        @endforelse
    </ul>
</section>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var routes = @json($mapRoutes);
    var box = document.getElementById('courier-map');

    if (window.L) {
        var map = L.map('courier-map', { scrollWheelZoom: false });
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '&copy; OpenStreetMap' }).addTo(map);
        var bounds = [];
        routes.forEach(function (r) {
            var late = r.status === 'delayed';
            var color = late ? '#f0922b' : '#2a7fb5';
            var from = [r.o_lat, r.o_lng];
            var to = [r.d_lat, r.d_lng];
            L.polyline([from, to], { color: color, weight: 3, opacity: 0.85, dashArray: late ? '6 6' : null })
                .addTo(map).bindPopup('<strong>' + r.no + '</strong><br>' + r.origin + ' &rarr; ' + r.destination);
            L.circleMarker(from, { radius: 5, color: '#ffffff', weight: 2, fillColor: color, fillOpacity: 1 }).addTo(map);
            L.circleMarker(to, { radius: 5, color: '#ffffff', weight: 2, fillColor: '#0e2546', fillOpacity: 1 }).addTo(map);
            bounds.push(from, to);
        });
        if (bounds.length) { map.fitBounds(bounds, { padding: [24, 24] }); } else { map.setView([-2.5, 118], 4); }
    } else {
        box.innerHTML = '<div class="empty">Peta membutuhkan koneksi internet.</div>';
    }
</script>
@endpush
