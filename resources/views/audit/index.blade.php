@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Audit Log Aktivitas</h3>
            <p>Rekam jejak seluruh aktivitas penting pengguna di dalam sistem</p>
        </div>
    </div>

    <form method="GET" action="{{ route('audit.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari aktivitas, pengguna, atau referensi...">
        <select name="action">
            <option value="">Semua aksi</option>
            @foreach ($actions as $action)
                <option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>{{ ucfirst($action) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <a href="{{ route('audit.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Deskripsi</th><th>IP</th></tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="nowrap">{{ $log->created_at->translatedFormat('d M Y, H:i') }}</td>
                        <td>
                            <strong>{{ $log->user?->name ?? 'Sistem' }}</strong>
                            @if ($log->user)<div class="muted small">{{ $log->user->role_label }}</div>@endif
                        </td>
                        <td><span class="act-pill act-{{ $log->action }}">{{ strtoupper($log->action) }}</span></td>
                        <td class="wrap">{{ $log->description }}@if ($log->subject) <span class="muted">· {{ $log->subject }}</span>@endif</td>
                        <td class="mono">{{ $log->ip ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $logs->links() }}
</div>
@endsection
