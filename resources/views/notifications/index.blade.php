@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="card">
    <div class="card-head">
        <div>
            <h3>Notifikasi</h3>
            <p>{{ $unread }} belum dibaca</p>
        </div>
        @if ($unread > 0)
            <form method="POST" action="{{ route('notifications.readAll') }}">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm"><x-icon name="check" :size="14" /> Tandai semua dibaca</button>
            </form>
        @endif
    </div>

    <ul class="notif-list">
        @forelse ($notifications as $n)
            <li class="{{ $n->read_at ? '' : 'unread' }}">
                <a href="{{ route('notifications.open', $n) }}">
                    <span class="notif-icon type-{{ $n->type }}">
                        @switch($n->type)
                            @case('warning') <x-icon name="alert" :size="18" /> @break
                            @case('task') <x-icon name="clipboard" :size="18" /> @break
                            @case('status') <x-icon name="truck" :size="18" /> @break
                            @case('success') <x-icon name="check" :size="18" /> @break
                            @default <x-icon name="bell" :size="18" />
                        @endswitch
                    </span>
                    <div class="notif-body">
                        <div class="notif-title">{{ $n->title }}</div>
                        <div class="notif-msg">{{ $n->message }}</div>
                        <small class="muted">{{ $n->created_at->diffForHumans() }}</small>
                    </div>
                    @unless ($n->read_at)<span class="unread-dot"></span>@endunless
                </a>
            </li>
        @empty
            <li class="empty">Belum ada notifikasi.</li>
        @endforelse
    </ul>

    {{ $notifications->links() }}
</div>
@endsection
