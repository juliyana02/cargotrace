@extends('layouts.public')

@section('title', 'Cek Resi')

@section('content')
<section class="public-hero">
    <h1>Lacak paket Anda <span>tanpa perlu login</span></h1>
    <p>Masukkan nomor resi untuk melihat posisi dan riwayat perjalanan paket secara langsung.</p>

    <form method="GET" action="{{ route('public.track') }}" class="public-search">
        <input type="text" name="resi" value="{{ $number }}" placeholder="Contoh: SHP-2026-000001" autocomplete="off" required>
        <button type="submit" class="btn btn-primary"><x-icon name="search" :size="16" /> Lacak</button>
    </form>
    <div class="public-hint">Nomor resi diawali SHP- dan tertera pada bukti pengiriman.</div>
</section>

<main class="public-main">
    @if ($searched && $shipment)
        @php
            $steps = ['Diproses', 'Dalam Perjalanan', 'Terkirim'];
            $current = match ($shipment->status) {
                'pending' => 0,
                'in_transit', 'delayed' => 1,
                default => 2,
            };
        @endphp

        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="mono">{{ $shipment->shipment_no }}</h3>
                    <p>Pengirim: {{ $maskedCustomer }} &middot; {{ $shipment->carrier?->name }}</p>
                </div>
                <x-status-badge :status="$shipment->status" />
            </div>

            <div class="route-line">
                <div><span class="muted">Asal</span><strong>{{ $shipment->origin }}</strong></div>
                <div class="route-arrow">&rarr;</div>
                <div><span class="muted">Tujuan</span><strong>{{ $shipment->destination }}</strong></div>
                <div><span class="muted">Estimasi tiba</span><strong>{{ $shipment->eta?->translatedFormat('d M Y') }}</strong></div>
                <div>
                    <span class="muted">Moda</span>
                    <strong class="mode-inline"><x-icon :name="$shipment->mode_info['icon']" :size="16" /> {{ $shipment->mode_info['label'] }}</strong>
                </div>
                <div><span class="muted">Berat</span><strong>{{ number_format($shipment->weight_kg, 1, ',', '.') }} kg</strong></div>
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
                <div class="alert alert-warn">Pengiriman ini mengalami <strong>keterlambatan</strong>. Tim kami sedang menanganinya.</div>
            @endif
            @if ($shipment->status === 'delivered')
                <div class="alert alert-success" style="margin-top:16px">Paket telah diterima pada {{ $shipment->delivered_at?->translatedFormat('d F Y') }}.</div>
            @endif
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <h3>Riwayat Perjalanan</h3>
                    <p>Aktivitas terbaru di bagian atas</p>
                </div>
            </div>
            @include('partials.timeline', ['events' => $shipment->trackingEvents])
        </div>
    @elseif ($searched)
        <div class="card public-empty">
            <div class="big"><x-icon name="search" :size="28" /></div>
            <h3>Nomor resi tidak ditemukan</h3>
            <p>Periksa kembali nomor resi <strong class="mono">{{ $number }}</strong>. Pastikan penulisannya sesuai bukti pengiriman.</p>
        </div>
    @else
        <div class="public-info">
            <div class="card">
                <x-icon name="search" :size="26" />
                <strong>Masukkan nomor resi</strong>
                <span>Ketik nomor resi pada kolom di atas</span>
            </div>
            <div class="card">
                <x-icon name="pin" :size="26" />
                <strong>Lihat posisi paket</strong>
                <span>Status dan lokasi terakhir tampil langsung</span>
            </div>
            <div class="card">
                <x-icon name="clock" :size="26" />
                <strong>Pantau estimasi tiba</strong>
                <span>Riwayat perjalanan lengkap dengan waktunya</span>
            </div>
        </div>
    @endif
</main>
@endsection
