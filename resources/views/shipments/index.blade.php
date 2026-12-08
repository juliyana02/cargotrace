@extends('layouts.app')

@section('title', 'Shipments')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Data Pengiriman</h3>
            <p>Kelola seluruh data pengiriman barang</p>
        </div>
        <div class="actions">
            <a href="{{ route('shipments.export', $filters) }}" class="btn btn-outline"><x-icon name="download" :size="16" /> Export CSV</a>
            <a href="{{ route('shipments.create') }}" class="btn btn-primary"><x-icon name="plus" :size="16" /> Tambah Pengiriman</a>
        </div>
    </div>

    <form method="GET" action="{{ route('shipments.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari no. pengiriman, pelanggan, kota...">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (\App\Models\Shipment::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="carrier_id">
            <option value="">Semua ekspedisi</option>
            @foreach ($carriers as $carrier)
                <option value="{{ $carrier->id }}" @selected((string) ($filters['carrier_id'] ?? '') === (string) $carrier->id)>{{ $carrier->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <a href="{{ route('shipments.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pengiriman</th>
                    <th>Pelanggan</th>
                    <th>Ekspedisi</th>
                    <th>Kurir</th>
                    <th>Moda</th>
                    <th>Rute</th>
                    <th>Berat</th>
                    <th>ETA</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($shipments as $s)
                    <tr>
                        <td><a href="{{ route('shipments.show', $s) }}" class="mono">{{ $s->shipment_no }}</a></td>
                        <td>{{ $s->customer }}</td>
                        <td>{{ $s->carrier?->name }}</td>
                        <td>{{ $s->courier?->name ?? '-' }}</td>
                        <td><span class="mode-pill"><x-icon :name="$s->mode_info['icon']" :size="15" /> {{ $s->mode_info['label'] }}</span></td>
                        <td>{{ $s->origin }} &rarr; {{ $s->destination }}</td>
                        <td>{{ number_format($s->weight_kg, 1, ',', '.') }} kg</td>
                        <td>{{ $s->eta?->translatedFormat('d M Y') }}</td>
                        <td><x-status-badge :status="$s->status" /></td>
                        <td class="text-right">
                            <div class="row-actions">
                                <a href="{{ route('tracking.show', $s) }}" class="icon-btn" title="Lacak"><x-icon name="pin" :size="16" /></a>
                                <a href="{{ route('shipments.edit', $s) }}" class="icon-btn" title="Edit"><x-icon name="edit" :size="16" /></a>
                                <form method="POST" action="{{ route('shipments.destroy', $s) }}" onsubmit="return confirm('Hapus pengiriman ini beserta riwayatnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" :size="16" /></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="empty">Tidak ada data pengiriman yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $shipments->links() }}
</div>
@endsection
