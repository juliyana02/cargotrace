@extends('layouts.app')

@section('title', 'Tugas Pengiriman')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Tugas Pengiriman Aktif</h3>
            <p>Daftar pengiriman yang ditugaskan kepada Anda</p>
        </div>
    </div>

    <form method="GET" action="{{ route('courier.tasks.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari no. pengiriman, pelanggan, kota...">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (['pending', 'in_transit', 'delayed'] as $value)
                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ \App\Models\Shipment::STATUSES[$value] }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <a href="{{ route('courier.tasks.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pengiriman</th>
                    <th>Pelanggan</th>
                    <th>Rute</th>
                    <th>Berat</th>
                    <th>ETA</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $s)
                    <tr>
                        <td><span class="mono">{{ $s->shipment_no }}</span></td>
                        <td>{{ $s->customer }}</td>
                        <td>{{ $s->origin }} &rarr; {{ $s->destination }}</td>
                        <td>{{ number_format($s->weight_kg, 1, ',', '.') }} kg</td>
                        <td>{{ $s->eta?->translatedFormat('d M Y') }}</td>
                        <td><x-status-badge :status="$s->status" /></td>
                        <td class="text-right"><a href="{{ route('tracking.show', $s) }}" class="btn btn-primary btn-sm">Update Status</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Tidak ada tugas aktif yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $tasks->links() }}
</div>
@endsection
