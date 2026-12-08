@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="card no-print">
    <div class="card-head">
        <div>
            <h3>Laporan Pengiriman</h3>
            <p>Filter data berdasarkan periode, status, dan ekspedisi</p>
        </div>
        <div class="actions">
            <a href="{{ route('reports.export', $filters) }}" class="btn btn-outline"><x-icon name="download" :size="16" /> Export CSV</a>
            <button type="button" class="btn btn-primary" onclick="window.print()"><x-icon name="printer" :size="16" /> Cetak</button>
        </div>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="filter-bar">
        <label class="inline-field">Dari
            <input type="date" name="from" value="{{ $filters['from'] ?? '' }}">
        </label>
        <label class="inline-field">Sampai
            <input type="date" name="to" value="{{ $filters['to'] ?? '' }}">
        </label>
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
        <button type="submit" class="btn btn-primary">Tampilkan</button>
        <a href="{{ route('reports.index') }}" class="btn btn-outline">Reset</a>
    </form>
    @error('from')<small class="field-error">{{ $message }}</small>@enderror
    @error('to')<small class="field-error">{{ $message }}</small>@enderror
</div>

<div class="print-only print-header">
    <h2>Laporan Pengiriman CargoTrace</h2>
    <p>Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }}</p>
</div>

<section class="stats stats-4">
    <div class="card stat">
        <span class="stat-icon is-blue"><x-icon name="box" :size="26" /></span>
        <div><div class="stat-label">Total Pengiriman</div><div class="stat-value">{{ number_format($summary['total']) }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-green"><x-icon name="check" :size="26" /></span>
        <div><div class="stat-label">Terkirim ({{ $summary['success_rate'] }}%)</div><div class="stat-value">{{ number_format($summary['delivered']) }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-orange"><x-icon name="clock" :size="26" /></span>
        <div><div class="stat-label">Terlambat ({{ $summary['delay_rate'] }}%)</div><div class="stat-value">{{ number_format($summary['delayed']) }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-sky"><x-icon name="truck" :size="26" /></span>
        <div><div class="stat-label">Total Berat</div><div class="stat-value">{{ number_format($summary['weight'], 0, ',', '.') }} <small>kg</small></div></div>
    </div>
</section>

<div class="card">
    <div class="card-head">
        <div>
            <h3>Rekap per Ekspedisi</h3>
            <p>Performa pengiriman setiap ekspedisi pada periode terpilih</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Ekspedisi</th><th>Total</th><th>Terkirim</th><th>Terlambat</th><th>Tingkat Keterlambatan</th></tr>
            </thead>
            <tbody>
                @forelse ($perCarrier as $row)
                    <tr>
                        <td><strong>{{ $row['name'] }}</strong></td>
                        <td>{{ $row['total'] }}</td>
                        <td>{{ $row['delivered'] }}</td>
                        <td>{{ $row['delayed'] }}</td>
                        <td>{{ $row['delay_rate'] }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Tidak ada data pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <div>
            <h3>Rincian Pengiriman</h3>
            <p>{{ $summary['total'] }} data ditemukan</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pengiriman</th>
                    <th>Pelanggan</th>
                    <th>Ekspedisi</th>
                    <th>Rute</th>
                    <th>Tgl Kirim</th>
                    <th>ETA</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($shipments as $s)
                    <tr>
                        <td><span class="mono">{{ $s->shipment_no }}</span></td>
                        <td>{{ $s->customer }}</td>
                        <td>{{ $s->carrier?->name }}</td>
                        <td>{{ $s->origin }} &rarr; {{ $s->destination }}</td>
                        <td>{{ $s->shipped_at?->translatedFormat('d M Y') }}</td>
                        <td>{{ $s->eta?->translatedFormat('d M Y') }}</td>
                        <td><x-status-badge :status="$s->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Tidak ada data pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
