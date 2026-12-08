@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="welcome">
    <div>
        <span class="welcome-tag">Portal Staf Gudang</span>
        <h2>Halo, {{ $user->name }}</h2>
        <p>Catat setiap paket yang masuk, transit, dan keluar dari gudang atau hub agar pelacakan selalu akurat.</p>
    </div>
    <div class="actions">
        <a href="{{ route('warehouse.scan') }}" class="btn btn-light"><x-icon name="clipboard" :size="16" /> Catat Paket</a>
        <a href="{{ route('warehouse.packages') }}" class="btn btn-ghost"><x-icon name="box" :size="16" /> Paket di Gudang</a>
    </div>
</section>

<section class="stats stats-4">
    <div class="card stat">
        <span class="stat-icon is-blue"><x-icon name="box" :size="26" /></span>
        <div><div class="stat-label">Menunggu Diterima</div><div class="stat-value">{{ $stats['waiting'] }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-sky"><x-icon name="truck" :size="26" /></span>
        <div><div class="stat-label">Dalam Perjalanan</div><div class="stat-value">{{ $stats['in_transit'] }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-orange"><x-icon name="clock" :size="26" /></span>
        <div><div class="stat-label">Tertahan</div><div class="stat-value">{{ $stats['delayed'] }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-green"><x-icon name="check" :size="26" /></span>
        <div><div class="stat-label">Dicatat Hari Ini</div><div class="stat-value">{{ $stats['recorded_today'] }}</div></div>
    </div>
</section>

<section class="grid-2">
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Antrean Paket Baru</h3>
                <p>Paket yang menunggu diterima di gudang</p>
            </div>
            <a href="{{ route('warehouse.packages') }}" class="btn btn-outline btn-sm">Lihat semua</a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>No. Pengiriman</th><th>Asal</th><th>Berat</th><th></th></tr></thead>
                <tbody>
                    @forelse ($waiting as $s)
                        <tr>
                            <td><span class="mono">{{ $s->shipment_no }}</span></td>
                            <td>{{ $s->origin }}</td>
                            <td>{{ number_format($s->weight_kg, 1, ',', '.') }} kg</td>
                            <td class="text-right"><a href="{{ route('warehouse.scan', ['resi' => $s->shipment_no]) }}" class="btn btn-primary btn-sm">Catat</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Tidak ada paket yang menunggu. Antrean bersih.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Aktivitas Pelacakan Terbaru</h3>
                <p>Pencatatan terakhir di seluruh sistem</p>
            </div>
        </div>
        <ul class="activity">
            @forelse ($recent as $e)
                <li>
                    <span class="act-dot act-status"></span>
                    <div>
                        <div><strong class="mono">{{ $e->shipment?->shipment_no }}</strong> &middot; {{ $e->description }}</div>
                        <small class="muted">{{ $e->location }} &middot; {{ $e->event_time->diffForHumans() }}</small>
                    </div>
                </li>
            @empty
                <li class="empty">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </div>
</section>
@endsection
