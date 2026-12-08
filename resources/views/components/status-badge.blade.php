@props(['status'])
@php
    $labels = \App\Models\Shipment::STATUSES;
    $classes = [
        'pending' => 'badge-gray',
        'in_transit' => 'badge-blue',
        'delivered' => 'badge-green',
        'delayed' => 'badge-red',
    ];
@endphp
<span class="badge {{ $classes[$status] ?? 'badge-gray' }}">{{ strtoupper($labels[$status] ?? $status) }}</span>
