@extends('layouts.app')

@section('title', 'Pengiriman Saya')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Pengiriman Saya</h3>
            <p>Seluruh pengiriman yang Anda buat</p>
        </div>
        <div class="actions">
            <a href="{{ route('customer.shipments.create') }}" class="btn btn-primary"><x-icon name="send" :size="16" /> Buat Pengiriman</a>
        </div>
    </div>

    <form method="GET" action="{{ route('customer.shipments.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari no. pengiriman atau kota...">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (\App\Models\Shipment::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <a href="{{ route('customer.shipments.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pengiriman</th>
                    <th>Rute</th>
                    <th>Moda</th>
                    <th>Ekspedisi</th>
                    <th>Kurir</th>
                    <th>ETA</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($shipments as $s)
                    <tr>
                        <td><a href="{{ route('tracking.show', $s) }}" class="mono">{{ $s->shipment_no }}</a></td>
                        <td>{{ $s->origin }} &rarr; {{ $s->destination }}</td>
                        <td><span class="mode-pill"><x-icon :name="$s->mode_info['icon']" :size="15" /> {{ $s->mode_info['label'] }}</span></td>
                        <td>{{ $s->carrier?->name }}</td>
                        <td>{{ $s->courier?->name ?? 'Belum ditugaskan' }}</td>
                        <td>{{ $s->eta?->translatedFormat('d M Y') }}</td>
                        <td><x-status-badge :status="$s->status" /></td>
                        <td class="text-right"><a href="{{ route('tracking.show', $s) }}" class="btn btn-outline btn-sm">Lacak</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">Belum ada pengiriman yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $shipments->links() }}
</div>
@endsection
