@extends('layouts.app')

@section('title', 'Carriers')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Perusahaan Ekspedisi</h3>
            <p>Kelola data mitra ekspedisi pengiriman</p>
        </div>
        <div class="actions">
            <a href="{{ route('carriers.create') }}" class="btn btn-primary"><x-icon name="plus" :size="16" /> Tambah Ekspedisi</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Ekspedisi</th>
                    <th>Kontak</th>
                    <th>Pengiriman</th>
                    <th>Tingkat Keterlambatan</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($carriers as $c)
                    @php
                        $rate = $c->shipments_count > 0 ? round($c->delayed_count / $c->shipments_count * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td><span class="mono">{{ $c->code }}</span></td>
                        <td>
                            <strong>{{ $c->name }}</strong>
                            <div class="muted small">{{ $c->address }}</div>
                        </td>
                        <td>
                            {{ $c->contact_person ?: '-' }}
                            <div class="muted small">{{ $c->phone }} {{ $c->email ? '· '.$c->email : '' }}</div>
                        </td>
                        <td>{{ $c->shipments_count }}</td>
                        <td>
                            <div class="meter"><span style="width: {{ min($rate, 100) }}%"></span></div>
                            <small class="muted">{{ $rate }}%</small>
                        </td>
                        <td>
                            @if ($c->is_active)
                                <span class="badge badge-green">AKTIF</span>
                            @else
                                <span class="badge badge-gray">NONAKTIF</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="row-actions">
                                <a href="{{ route('carriers.edit', $c) }}" class="icon-btn" title="Edit"><x-icon name="edit" :size="16" /></a>
                                <form method="POST" action="{{ route('carriers.destroy', $c) }}" onsubmit="return confirm('Hapus ekspedisi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" :size="16" /></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Belum ada data ekspedisi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
