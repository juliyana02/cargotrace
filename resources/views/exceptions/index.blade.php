@extends('layouts.app')

@section('title', 'Exceptions')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Kendala Pengiriman</h3>
            <p>Pantau dan selesaikan kendala yang terjadi selama pengiriman</p>
        </div>
        <div class="actions">
            <a href="{{ route('exceptions.create') }}" class="btn btn-primary"><x-icon name="plus" :size="16" /> Laporkan Kendala</a>
        </div>
    </div>

    <form method="GET" action="{{ route('exceptions.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari no. pengiriman, pelanggan, deskripsi...">
        <select name="status">
            <option value="">Semua status</option>
            <option value="open" @selected(($filters['status'] ?? '') === 'open')>Terbuka</option>
            <option value="resolved" @selected(($filters['status'] ?? '') === 'resolved')>Selesai</option>
        </select>
        <select name="type">
            <option value="">Semua jenis</option>
            @foreach (\App\Models\ShipmentException::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <a href="{{ route('exceptions.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Pengiriman</th>
                    <th>Jenis</th>
                    <th>Deskripsi</th>
                    <th>Dilaporkan</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($exceptions as $ex)
                    <tr>
                        <td>
                            <a href="{{ route('tracking.show', $ex->shipment) }}" class="mono">{{ $ex->shipment->shipment_no }}</a>
                            <div class="muted small">{{ $ex->shipment->customer }}</div>
                        </td>
                        <td>{{ $ex->type_label }}</td>
                        <td class="wrap">{{ $ex->description }}</td>
                        <td>{{ $ex->reported_at->translatedFormat('d M Y, H:i') }}<div class="muted small">oleh {{ $ex->reporter?->name ?? 'Sistem' }}</div></td>
                        <td>
                            @if ($ex->status === 'open')
                                <span class="badge badge-red">TERBUKA</span>
                            @else
                                <span class="badge badge-green">SELESAI</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="row-actions">
                                @if ($ex->status === 'open')
                                    <form method="POST" action="{{ route('exceptions.resolve', $ex) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="icon-btn success" title="Tandai selesai"><x-icon name="check" :size="16" /></button>
                                    </form>
                                @endif
                                <a href="{{ route('exceptions.edit', $ex) }}" class="icon-btn" title="Edit"><x-icon name="edit" :size="16" /></a>
                                <form method="POST" action="{{ route('exceptions.destroy', $ex) }}" onsubmit="return confirm('Hapus data kendala ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" :size="16" /></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Tidak ada data kendala.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $exceptions->links() }}
</div>
@endsection
