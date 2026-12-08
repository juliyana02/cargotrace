@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="welcome">
    <div>
        <span class="welcome-tag">Portal Pelanggan</span>
        <h2>Halo, {{ $user->name }}</h2>
        <p>Kirim paket baru dan pantau seluruh pengiriman Anda dalam satu tempat.</p>
    </div>
    <div class="actions">
        <a href="{{ route('customer.catalog') }}" class="btn btn-light"><x-icon name="tag" :size="16" /> Katalog Produk</a>
        <a href="{{ route('customer.shipments.create') }}" class="btn btn-ghost"><x-icon name="send" :size="16" /> Kirim Barang</a>
        <a href="{{ route('tracking.index') }}" class="btn btn-ghost"><x-icon name="pin" :size="16" /> Lacak Paket</a>
    </div>
</section>

<section class="stats stats-4">
    <div class="card stat">
        <span class="stat-icon is-blue"><x-icon name="box" :size="26" /></span>
        <div><div class="stat-label">Total Pengiriman</div><div class="stat-value">{{ $stats['total'] }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-sky"><x-icon name="truck" :size="26" /></span>
        <div><div class="stat-label">Dalam Perjalanan</div><div class="stat-value">{{ $stats['in_transit'] }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-green"><x-icon name="check" :size="26" /></span>
        <div><div class="stat-label">Terkirim</div><div class="stat-value">{{ $stats['delivered'] }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-orange"><x-icon name="clock" :size="26" /></span>
        <div><div class="stat-label">Menunggu Diproses</div><div class="stat-value">{{ $stats['pending'] }}</div></div>
    </div>
</section>

@if ($stats['open_exceptions'] > 0)
    <div class="alert alert-warn" style="margin-top:0">
        Ada <strong>{{ $stats['open_exceptions'] }}</strong> kendala yang sedang ditangani pada pengiriman Anda.
    </div>
@endif

<section class="grid-2">
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Pengiriman Terbaru</h3>
                <p>Klik nomor pengiriman untuk melihat pelacakan</p>
            </div>
            <a href="{{ route('customer.shipments.index') }}" class="btn btn-outline btn-sm">Lihat semua</a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>No. Pengiriman</th><th>Rute</th><th>ETA</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recent as $s)
                        <tr>
                            <td><a href="{{ route('tracking.show', $s) }}" class="mono">{{ $s->shipment_no }}</a></td>
                            <td>{{ $s->origin }} &rarr; {{ $s->destination }}</td>
                            <td>{{ $s->eta?->translatedFormat('d M Y') }}</td>
                            <td><x-status-badge :status="$s->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Belum ada pengiriman. Buat pengiriman pertama Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Pembaruan Terakhir</h3>
                <p>Notifikasi status pengiriman Anda</p>
            </div>
            <a href="{{ route('notifications.index') }}" class="btn btn-outline btn-sm">Semua</a>
        </div>
        <ul class="activity">
            @forelse ($updates as $n)
                <li>
                    <span class="act-dot {{ $n->read_at ? '' : 'act-unread' }}"></span>
                    <div>
                        <div><strong>{{ $n->title }}</strong></div>
                        <div class="muted small">{{ $n->message }}</div>
                        <small class="muted">{{ $n->created_at->diffForHumans() }}</small>
                    </div>
                </li>
            @empty
                <li class="empty">Belum ada notifikasi.</li>
            @endforelse
        </ul>
    </div>
</section>
@endsection
