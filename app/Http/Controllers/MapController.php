<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Shipment;

class MapController extends Controller
{
    public function index()
    {
        $routes = Shipment::with('courier')
            ->whereIn('status', ['in_transit', 'delayed', 'pending'])
            ->whereNotNull('origin_lat')
            ->whereNotNull('dest_lat')
            ->orderByDesc('id')
            ->take(30)
            ->get()
            ->map(fn ($s) => [
                'id' => $s->id,
                'no' => $s->shipment_no,
                'status' => $s->status,
                'status_label' => $s->status_label,
                'customer' => $s->customer,
                'mode' => $s->mode_info['label'],
                'origin' => $s->origin,
                'destination' => $s->destination,
                'o_lat' => $s->origin_lat,
                'o_lng' => $s->origin_lng,
                'd_lat' => $s->dest_lat,
                'd_lng' => $s->dest_lng,
                'url' => route('tracking.show', $s),
            ])
            ->values();

        $locations = Location::where('is_active', true)
            ->get(['name', 'type', 'city', 'latitude', 'longitude'])
            ->map(fn ($l) => [
                'name' => $l->name,
                'type' => $l->type_label,
                'city' => $l->city,
                'lat' => $l->latitude,
                'lng' => $l->longitude,
            ])
            ->values();

        return view('map.index', compact('routes', 'locations'));
    }
}
