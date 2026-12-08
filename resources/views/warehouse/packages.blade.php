@extends('layouts.app')

@section('title', 'Paket di Gudang')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Paket di Gudang</h3>
            <p>Paket yang masih diproses, dalam perjalanan, atau tertahan</p>
        </div>
        <div class="actions">
            <a href="{{ route('warehouse.scan') }}" class="btn btn-primary"><x-icon name="clipboard" :size="16" /> Catat Paket</a>
        </div>
    </div>

    <form method="GET" action="{{ route('warehouse.packages') }}" class="filter-bar">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari no. pengiriman, pelanggan, kota...">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (['pending', 'in_transit', 'delayed'] as $value)
                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ \App\Models\Shipment::STATUSES[$value] }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <a href="{{ route('warehouse.packages') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pengiriman</th>
                    <th>Pelanggan</th>
                    <th>Moda</th>
                    <th>Rute</th>
                    <th>Berat</th>
                    <th>ETA</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($packages as $s)
                    <tr>
                        <td><a href="{{ route('tracking.show', $s) }}" class="mono">{{ $s->shipment_no }}</a></td>
                        <td>{{ $s->customer }}</td>
                        <td><span class="mode-pill"><x-icon :name="$s->mode_info['icon']" :size="15" /> {{ $s->mode_info['label'] }}</span></td>
                        <td>{{ $s->origin }} &rarr; {{ $s->destination }}</td>
                        <td>{{ number_format($s->weight_kg, 1, ',', '.') }} kg</td>
                        <td>{{ $s->eta?->translatedFormat('d M Y') }}</td>
                        <td><x-status-badge :status="$s->status" /></td>
                        <td class="text-right"><a href="{{ route('warehouse.scan', ['resi' => $s->shipment_no]) }}" class="btn btn-primary btn-sm">Catat</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">Tidak ada paket yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $packages->links() }}
</div>
@endsection
