@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<section class="stats stats-4">
    <div class="card stat">
        <span class="stat-icon is-red"><x-icon name="user" :size="26" /></span>
        <div><div class="stat-label">Administrator</div><div class="stat-value">{{ $roleCounts['admin'] ?? 0 }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-blue"><x-icon name="box" :size="26" /></span>
        <div><div class="stat-label">Pelanggan</div><div class="stat-value">{{ $roleCounts['customer'] ?? 0 }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-sky"><x-icon name="building" :size="26" /></span>
        <div><div class="stat-label">Staf Gudang</div><div class="stat-value">{{ $roleCounts['warehouse'] ?? 0 }}</div></div>
    </div>
    <div class="card stat">
        <span class="stat-icon is-green"><x-icon name="truck" :size="26" /></span>
        <div><div class="stat-label">Kurir</div><div class="stat-value">{{ $roleCounts['courier'] ?? 0 }}</div></div>
    </div>
</section>

<div class="card">
    <div class="card-head">
        <div>
            <h3>Daftar Pengguna</h3>
            <p>Kelola akun dan hak akses setiap peran</p>
        </div>
        <div class="actions">
            <a href="{{ route('users.create') }}" class="btn btn-primary"><x-icon name="plus" :size="16" /> Tambah Pengguna</a>
        </div>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama atau email...">
        <select name="role">
            <option value="">Semua peran</option>
            @foreach (\App\Models\User::ROLES as $value => $label)
                <option value="{{ $value }}" @selected(($filters['role'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <a href="{{ route('users.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Pengguna</th><th>Peran</th><th>Telepon</th><th>Status</th><th>Bergabung</th><th class="text-right">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>
                            <div class="cell-user">
                                <span class="avatar sm">{{ $u->initials }}</span>
                                <div><strong>{{ $u->name }}</strong><div class="muted small">{{ $u->email }}</div></div>
                            </div>
                        </td>
                        <td><span class="role-pill role-{{ $u->role }}">{{ $u->role_label }}</span></td>
                        <td>{{ $u->phone ?: '-' }}</td>
                        <td>
                            @if ($u->is_active)
                                <span class="badge badge-green">AKTIF</span>
                            @else
                                <span class="badge badge-gray">NONAKTIF</span>
                            @endif
                        </td>
                        <td>{{ $u->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-right">
                            <div class="row-actions">
                                <a href="{{ route('users.edit', $u) }}" class="icon-btn" title="Edit"><x-icon name="edit" :size="16" /></a>
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" :size="16" /></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</div>
@endsection
