<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Support\Csv;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $filters = $request->only(['status', 'carrier_id', 'from', 'to']);

        $shipments = Shipment::with('carrier')
            ->filter($filters)
            ->orderByDesc('shipped_at')
            ->orderByDesc('id')
            ->get();

        $total = $shipments->count();
        $delivered = $shipments->where('status', 'delivered')->count();
        $delayed = $shipments->where('status', 'delayed')->count();

        $summary = [
            'total' => $total,
            'delivered' => $delivered,
            'in_transit' => $shipments->where('status', 'in_transit')->count(),
            'delayed' => $delayed,
            'pending' => $shipments->where('status', 'pending')->count(),
            'weight' => $shipments->sum('weight_kg'),
            'success_rate' => $total > 0 ? round($delivered / $total * 100, 1) : 0,
            'delay_rate' => $total > 0 ? round($delayed / $total * 100, 1) : 0,
        ];

        $perCarrier = $shipments->groupBy('carrier_id')->map(function ($group) {
            $count = $group->count();
            $late = $group->where('status', 'delayed')->count();

            return [
                'name' => $group->first()->carrier?->name ?? '-',
                'total' => $count,
                'delivered' => $group->where('status', 'delivered')->count(),
                'delayed' => $late,
                'delay_rate' => $count > 0 ? round($late / $count * 100, 1) : 0,
            ];
        })->sortByDesc('total')->values();

        $carriers = Carrier::orderBy('name')->get();

        return view('reports.index', compact('shipments', 'summary', 'perCarrier', 'carriers', 'filters'));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $request->only(['status', 'carrier_id', 'from', 'to']);

        $rows = Shipment::with('carrier')
            ->filter($filters)
            ->orderByDesc('shipped_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($s) => $s->csvRow());

        return Csv::download(
            'laporan-pengiriman-'.now()->format('Ymd-His').'.csv',
            Shipment::CSV_HEADINGS,
            $rows
        );
    }
}
