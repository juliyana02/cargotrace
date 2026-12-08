<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return match (auth()->user()->role) {
            'customer' => redirect()->route('customer.dashboard'),
            'courier' => redirect()->route('courier.dashboard'),
            'warehouse' => redirect()->route('warehouse.dashboard'),
            default => $this->admin(),
        };
    }

    private function admin()
    {
        $total = Shipment::count();
        $counts = Shipment::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total' => $total,
            'in_transit' => (int) ($counts['in_transit'] ?? 0),
            'delivered' => (int) ($counts['delivered'] ?? 0),
            'delayed' => (int) ($counts['delayed'] ?? 0),
            'open_exceptions' => ShipmentException::where('status', 'open')->count(),
        ];

        $statusChart = [
            'labels' => ['Dalam Perjalanan', 'Terkirim', 'Terlambat', 'Kendala Terbuka'],
            'values' => [
                $stats['in_transit'],
                $stats['delivered'],
                $stats['delayed'],
                $stats['open_exceptions'],
            ],
        ];

        $carriers = Carrier::withCount([
            'shipments',
            'shipments as delayed_count' => function ($q) {
                $q->where('status', 'delayed');
            },
        ])->orderBy('name')->get();

        $palette = ['#2a7fb5', '#f0922b', '#9aa5b4', '#1fa971', '#8e6bbf', '#d64545'];
        $totalDelayed = (int) $carriers->sum('delayed_count');

        $delayLegend = [];
        foreach ($carriers->values() as $i => $carrier) {
            $delayLegend[] = [
                'name' => $carrier->name,
                'color' => $palette[$i % count($palette)],
                'count' => (int) $carrier->delayed_count,
                'percent' => $totalDelayed > 0 ? round($carrier->delayed_count / $totalDelayed * 100) : 0,
            ];
        }

        $delayChart = [
            'labels' => array_column($delayLegend, 'name'),
            'values' => array_column($delayLegend, 'count'),
            'colors' => array_column($delayLegend, 'color'),
        ];

        $delayRate = $total > 0 ? round($stats['delayed'] / $total * 100, 1) : 0;

        $trendLabels = [];
        $trendValues = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $trendLabels[] = $day->translatedFormat('d M');
            $trendValues[] = Shipment::whereDate('shipped_at', $day->toDateString())->count();
        }
        $trendChart = ['labels' => $trendLabels, 'values' => $trendValues];

        $mapRoutes = Shipment::whereIn('status', ['in_transit', 'delayed'])
            ->whereNotNull('origin_lat')
            ->whereNotNull('dest_lat')
            ->orderByDesc('id')
            ->take(8)
            ->get()
            ->map(fn ($s) => [
                'no' => $s->shipment_no,
                'status' => $s->status,
                'origin' => $s->origin,
                'destination' => $s->destination,
                'o_lat' => $s->origin_lat,
                'o_lng' => $s->origin_lng,
                'd_lat' => $s->dest_lat,
                'd_lng' => $s->dest_lng,
            ])
            ->values();

        $recent = Shipment::with('carrier')
            ->orderByDesc('shipped_at')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $activity = AuditLog::with('user')->latest('id')->take(6)->get();

        return view('dashboard', compact(
            'stats', 'statusChart', 'delayChart', 'delayLegend', 'delayRate',
            'trendChart', 'mapRoutes', 'recent', 'activity'
        ));
    }
}
