@extends('layouts.app')

@section('title', 'Tracking')

@section('content')
<div class="card track-search">
    <div class="card-head">
        <div>
            <h3>Lacak Pengiriman</h3>
            <p>Masukkan nomor pengiriman untuk melihat posisi dan riwayatnya</p>
        </div>
    </div>
    <form method="GET" action="{{ route('tracking.index') }}" class="track-form">
        <input type="text" name="shipment_no" value="{{ old('shipment_no') }}" placeholder="Contoh: SHP-2026-000001" required>
        <button type="submit" class="btn btn-primary"><x-icon name="search" :size="16" /> Lacak</button>
    </form>
    @error('shipment_no')<small class="field-error">{{ $message }}</small>@enderror
</div>

<div class="card">
    <div class="card-head">
        <div>
            <h3>Pengiriman Aktif</h3>
            <p>Pengiriman yang masih diproses atau dalam perjalanan</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pengiriman</th>
                    <th>Pelanggan</th>
                    <th>Rute</th>
                    <th>ETA</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($active as $s)
                    <tr>
                        <td><a href="{{ route('tracking.show', $s) }}" class="mono">{{ $s->shipment_no }}</a></td>
                        <td>{{ $s->customer }}</td>
                        <td>{{ $s->origin }} &rarr; {{ $s->destination }}</td>
                        <td>{{ $s->eta?->translatedFormat('d M Y') }}</td>
                        <td><x-status-badge :status="$s->status" /></td>
                        <td class="text-right"><a href="{{ route('tracking.show', $s) }}" class="btn btn-outline btn-sm">Lacak</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Tidak ada pengiriman aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $active->links() }}
</div>
@endsection
