@extends('layouts.app')

@section('title', 'Monitoring Cuaca')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Monitoring Cuaca Lokasi Operasional</h3>
            <p>Kondisi cuaca terkini di pelabuhan, bandara, dan hub untuk antisipasi keterlambatan. Sumber: Open-Meteo.</p>
        </div>
        <a href="{{ route('intel.weather') }}" class="btn btn-outline btn-sm"><x-icon name="refresh" :size="14" /> Muat ulang</a>
    </div>

    @if ($error)
        <div class="alert alert-warn" style="margin-top:0">{{ $error }}</div>
    @endif

    <div class="weather-grid">
        @forelse ($items as $w)
            <div class="weather-card level-{{ $w['level'] }}">
                <div class="weather-top">
                    <div>
                        <strong>{{ $w['name'] }}</strong>
                        <div class="muted small">{{ $w['city'] }} &middot; {{ $w['type'] }}</div>
                    </div>
                    @if ($w['level'] === 'bad')
                        <span class="badge badge-red">WASPADA</span>
                    @elseif ($w['level'] === 'warn')
                        <span class="badge badge-orange">PERHATIAN</span>
                    @else
                        <span class="badge badge-green">AMAN</span>
                    @endif
                </div>
                <div class="weather-temp">{{ $w['temp'] }}&deg;C</div>
                <div class="weather-cond">{{ $w['condition'] }}</div>
                <div class="weather-meta">
                    <span>Kelembapan <strong>{{ $w['humidity'] }}%</strong></span>
                    <span>Angin <strong>{{ $w['wind'] }} km/j</strong></span>
                </div>
            </div>
        @empty
            @unless ($error)
                <div class="empty" style="grid-column:1/-1">Belum ada lokasi aktif. Tambahkan lokasi di menu Lokasi & Pelabuhan.</div>
            @endunless
        @endforelse
    </div>
</div>
@endsection
