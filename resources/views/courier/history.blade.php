@extends('layouts.app')

@section('title', 'Riwayat Pengantaran')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Riwayat Pengantaran</h3>
            <p>Pengiriman yang sudah Anda selesaikan</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>No. Pengiriman</th><th>Pelanggan</th><th>Rute</th><th>Diterima</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($history as $s)
                    <tr>
                        <td><span class="mono">{{ $s->shipment_no }}</span></td>
                        <td>{{ $s->customer }}</td>
                        <td>{{ $s->origin }} &rarr; {{ $s->destination }}</td>
                        <td>{{ $s->delivered_at?->translatedFormat('d M Y') }}</td>
                        <td><x-status-badge :status="$s->status" /></td>
                        <td class="text-right"><a href="{{ route('tracking.show', $s) }}" class="btn btn-outline btn-sm">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Belum ada pengiriman yang selesai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $history->links() }}
</div>
@endsection
