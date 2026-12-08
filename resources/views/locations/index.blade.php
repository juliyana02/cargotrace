@extends('layouts.app')

@section('title', 'Lokasi & Pelabuhan')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Direktori Lokasi & Pelabuhan</h3>
            <p>Pelabuhan, bandara, hub distribusi, dan gudang mitra</p>
        </div>
        <div class="actions">
            <a href="{{ route('locations.create') }}" class="btn btn-primary"><x-icon name="plus" :size="16" /> Tambah Lokasi</a>
        </div>
    </div>

    <form method="GET" action="{{ route('locations.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama lokasi atau kota...">
        <select name="type">
            <option value="">Semua jenis</option>
            @foreach (\App\Models\Location::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <a href="{{ route('locations.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Nama</th><th>Jenis</th><th>Kota</th><th>Koordinat</th><th>Status</th><th class="text-right">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($locations as $l)
                    <tr>
                        <td><strong>{{ $l->name }}</strong><div class="muted small">{{ $l->address }}</div></td>
                        <td><span class="badge badge-blue">{{ strtoupper($l->type_label) }}</span></td>
                        <td>{{ $l->city }}, {{ $l->country }}</td>
                        <td class="mono">{{ number_format($l->latitude, 4) }}, {{ number_format($l->longitude, 4) }}</td>
                        <td>
                            @if ($l->is_active)
                                <span class="badge badge-green">AKTIF</span>
                            @else
                                <span class="badge badge-gray">NONAKTIF</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="row-actions">
                                <a href="{{ route('locations.edit', $l) }}" class="icon-btn" title="Edit"><x-icon name="edit" :size="16" /></a>
                                <form method="POST" action="{{ route('locations.destroy', $l) }}" onsubmit="return confirm('Hapus lokasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" :size="16" /></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Belum ada data lokasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $locations->links() }}
</div>
@endsection
