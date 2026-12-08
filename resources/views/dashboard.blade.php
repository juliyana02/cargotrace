@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="stats">
    <div class="card stat">
        <span class="stat-icon is-blue"><x-icon name="box" :size="26" /></span>
        <div>
            <div class="stat-label">Total Shipments</div>
            <div class="stat-value">{{ number_format($stats['total']) }}</div>
        </div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-sky"><x-icon name="truck" :size="26" /></span>
        <div>
            <div class="stat-label">In Transit</div>
            <div class="stat-value">{{ number_format($stats['in_transit']) }}</div>
        </div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-green"><x-icon name="check" :size="26" /></span>
        <div>
            <div class="stat-label">Delivered</div>
            <div class="stat-value">{{ number_format($stats['delivered']) }}</div>
        </div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-orange"><x-icon name="clock" :size="26" /></span>
        <div>
            <div class="stat-label">Delayed</div>
            <div class="stat-value">{{ number_format($stats['delayed']) }}</div>
        </div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-red"><x-icon name="alert" :size="26" /></span>
        <div>
            <div class="stat-label">Open Exceptions</div>
            <div class="stat-value">{{ number_format($stats['open_exceptions']) }}</div>
        </div>
    </div>
</section>

<section class="grid-3">
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Shipments by Status</h3>
                <p>Ringkasan pengiriman berdasarkan status</p>
            </div>
            <span class="pill">{{ $stats['total'] }} <small>Total</small></span>
        </div>
        <div class="chart-box"><canvas id="statusChart"></canvas></div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Delay Rate by Carrier</h3>
                <p>Distribusi keterlambatan per ekspedisi</p>
            </div>
        </div>
        <div class="donut-wrap">
            <div class="donut">
                <canvas id="delayChart"></canvas>
                <div class="donut-center">
                    <strong>{{ $delayRate }}%</strong>
                    <span>Rata-rata<br>Keterlambatan</span>
                </div>
            </div>
            <ul class="legend">
                @foreach ($delayLegend as $item)
                    <li>
                        <span class="dot" style="background: {{ $item['color'] }}"></span>
                        <span class="legend-name">{{ $item['name'] }}</span>
                        <span class="legend-val">{{ $item['percent'] }}%</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Shipment Map</h3>
                <p>Rute pengiriman yang sedang berjalan</p>
            </div>
        </div>
        <div id="shipment-map" class="map-box"></div>
    </div>
</section>

<section class="grid-2">
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Tren Pengiriman</h3>
                <p>Jumlah pengiriman baru dalam 14 hari terakhir</p>
            </div>
        </div>
        <div class="chart-box"><canvas id="trendChart"></canvas></div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Aktivitas Terbaru</h3>
                <p>Rekam jejak aktivitas pengguna sistem</p>
            </div>
            <a href="{{ route('audit.index') }}" class="btn btn-outline btn-sm">Lihat semua</a>
        </div>
        <ul class="activity">
            @forelse ($activity as $log)
                <li>
                    <span class="act-dot act-{{ $log->action }}"></span>
                    <div>
                        <div>{{ $log->description }}</div>
                        <small class="muted">{{ $log->user?->name ?? 'Sistem' }} &middot; {{ $log->created_at->diffForHumans() }}</small>
                    </div>
                </li>
            @empty
                <li class="empty">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </div>
</section>

<section class="card">
    <div class="card-head">
        <div>
            <h3>Recent Shipments</h3>
            <p>Ringkasan pengiriman terbaru</p>
        </div>
        <div class="actions">
            <a href="{{ route('shipments.index') }}" class="btn btn-outline"><x-icon name="filter" :size="16" /> Filter</a>
            <a href="{{ route('shipments.export') }}" class="btn btn-outline"><x-icon name="download" :size="16" /> Export</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Shipment No.</th>
                    <th>Customer</th>
                    <th>Carrier</th>
                    <th>Origin</th>
                    <th>Destination</th>
                    <th>ETA</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recent as $s)
                    <tr>
                        <td><a href="{{ route('shipments.show', $s) }}" class="mono">{{ $s->shipment_no }}</a></td>
                        <td>{{ $s->customer }}</td>
                        <td>{{ $s->carrier?->name }}</td>
                        <td>{{ $s->origin }}</td>
                        <td>{{ $s->destination }}</td>
                        <td>{{ $s->eta?->translatedFormat('d M Y') }}</td>
                        <td><x-status-badge :status="$s->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Belum ada data pengiriman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var statusData = @json($statusChart);
    var delayData = @json($delayChart);
    var routes = @json($mapRoutes);
    var trendData = @json($trendChart);

    if (window.Chart) {
        new Chart(document.getElementById('statusChart'), {
            type: 'bar',
            data: {
                labels: statusData.labels,
                datasets: [{
                    data: statusData.values,
                    backgroundColor: ['#2a7fb5', '#1fa971', '#f0922b', '#d64545'],
                    borderRadius: 6,
                    maxBarThickness: 48
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e8ecf2' } },
                    x: { grid: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('delayChart'), {
            type: 'doughnut',
            data: {
                labels: delayData.labels,
                datasets: [{ data: delayData.values, backgroundColor: delayData.colors, borderWidth: 2, borderColor: '#ffffff' }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: { legend: { display: false } }
            }
        });

        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: trendData.labels,
                datasets: [{
                    data: trendData.values,
                    borderColor: '#2a7fb5',
                    backgroundColor: 'rgba(42, 127, 181, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointBackgroundColor: '#2a7fb5'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e8ecf2' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    if (window.L) {
        var map = L.map('shipment-map', { scrollWheelZoom: false });
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        var bounds = [];
        routes.forEach(function (r) {
            var late = r.status === 'delayed';
            var color = late ? '#f0922b' : '#2a7fb5';
            var from = [r.o_lat, r.o_lng];
            var to = [r.d_lat, r.d_lng];
            L.polyline([from, to], { color: color, weight: 3, opacity: 0.85, dashArray: late ? '6 6' : null })
                .addTo(map)
                .bindPopup('<strong>' + r.no + '</strong><br>' + r.origin + ' &rarr; ' + r.destination);
            L.circleMarker(from, { radius: 5, color: '#ffffff', weight: 2, fillColor: color, fillOpacity: 1 }).addTo(map);
            L.circleMarker(to, { radius: 5, color: '#ffffff', weight: 2, fillColor: '#0e2546', fillOpacity: 1 }).addTo(map);
            bounds.push(from, to);
        });

        if (bounds.length) {
            map.fitBounds(bounds, { padding: [24, 24] });
        } else {
            map.setView([-2.5, 118], 4);
        }
    } else {
        document.getElementById('shipment-map').innerHTML = '<div class="empty">Peta membutuhkan koneksi internet.</div>';
    }
</script>
@endpush
