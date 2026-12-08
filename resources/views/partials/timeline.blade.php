@php
    $dotClass = [
        'pending' => 'is-gray',
        'in_transit' => 'is-blue',
        'delivered' => 'is-green',
        'delayed' => 'is-red',
    ];
@endphp
<ul class="timeline">
    @forelse ($events as $event)
        <li>
            <span class="timeline-dot {{ $dotClass[$event->status] ?? 'is-gray' }}"></span>
            <div class="timeline-body">
                <div class="timeline-top">
                    <strong>{{ $event->description }}</strong>
                    <x-status-badge :status="$event->status" />
                </div>
                <div class="timeline-meta">
                    <x-icon name="pin" :size="14" /> {{ $event->location }}
                    &middot; {{ $event->event_time->translatedFormat('d M Y, H:i') }}
                </div>
            </div>
        </li>
    @empty
        <li class="empty">Belum ada riwayat pelacakan.</li>
    @endforelse
</ul>
