@extends('layouts.app')

@section('title', 'Peta Pengiriman')

@section('content')
<div class="map-layout">
    <div class="card map-side">
        <div class="card-head">
            <div>
                <h3>Pengiriman Aktif</h3>
                <p>{{ count($routes) }} rute ditampilkan. Klik untuk memfokuskan peta.</p>
            </div>
        </div>
        <ul class="route-list" id="routeList">
            @forelse ($routes as $r)
                <li data-id="{{ $r['id'] }}">
                    <div class="route-list-top">
                        <span class="mono">{{ $r['no'] }}</span>
                        <x-status-badge :status="$r['status']" />
                    </div>
                    <div class="route-list-main">{{ $r['origin'] }} &rarr; {{ $r['destination'] }}</div>
                    <small class="muted">{{ $r['customer'] }}</small>
                </li>
            @empty
                <li class="empty">Tidak ada pengiriman aktif.</li>
            @endforelse
        </ul>
    </div>

    <div class="card map-main">
        <div id="live-map" class="map-box huge"></div>
        <div class="map-legend">
            <span><i style="background:#2a7fb5"></i> Dalam perjalanan</span>
            <span><i style="background:#f0922b"></i> Terlambat</span>
            <span><i style="background:#9aa5b4"></i> Diproses</span>
            <span><i class="sq" style="background:#8e6bbf"></i> Lokasi / pelabuhan</span>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var routes = @json($routes);
    var locations = @json($locations);
    var box = document.getElementById('live-map');

    if (window.L) {
        var map = L.map('live-map', { scrollWheelZoom: true });
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '&copy; OpenStreetMap' }).addTo(map);

        var colors = { in_transit: '#2a7fb5', delayed: '#f0922b', pending: '#9aa5b4' };
        var lines = {};
        var bounds = [];

        locations.forEach(function (l) {
            L.circleMarker([l.lat, l.lng], { radius: 6, color: '#ffffff', weight: 2, fillColor: '#8e6bbf', fillOpacity: 0.95 })
                .addTo(map).bindTooltip(l.name + ' (' + l.type + ')');
        });

        routes.forEach(function (r) {
            var color = colors[r.status] || '#2a7fb5';
            var from = [r.o_lat, r.o_lng];
            var to = [r.d_lat, r.d_lng];
            var line = L.polyline([from, to], { color: color, weight: 3, opacity: 0.85, dashArray: r.status === 'delayed' ? '6 6' : null })
                .addTo(map)
                .bindPopup('<strong>' + r.no + '</strong><br>' + r.origin + ' &rarr; ' + r.destination + '<br>' + r.customer + ' &middot; ' + r.mode + '<br><a href="' + r.url + '">Lihat pelacakan</a>');
            L.circleMarker(from, { radius: 4, color: '#ffffff', weight: 2, fillColor: color, fillOpacity: 1 }).addTo(map);
            L.circleMarker(to, { radius: 4, color: '#ffffff', weight: 2, fillColor: '#0e2546', fillOpacity: 1 }).addTo(map);
            lines[r.id] = line;
            bounds.push(from, to);
        });

        if (bounds.length) { map.fitBounds(bounds, { padding: [30, 30] }); } else { map.setView([-2.5, 118], 5); }

        document.querySelectorAll('#routeList li[data-id]').forEach(function (li) {
            li.addEventListener('click', function () {
                var line = lines[li.getAttribute('data-id')];
                if (line) { map.fitBounds(line.getBounds(), { padding: [60, 60] }); line.openPopup(); }
                document.querySelectorAll('#routeList li').forEach(function (x) { x.classList.remove('active'); });
                li.classList.add('active');
            });
        });
    } else {
        box.innerHTML = '<div class="empty">Peta membutuhkan koneksi internet.</div>';
    }
</script>
@endpush
