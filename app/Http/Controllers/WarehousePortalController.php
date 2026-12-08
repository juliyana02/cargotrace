<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WarehousePortalController extends Controller
{
    public const ACTIONS = [
        'receive' => [
            'label' => 'Terima paket di gudang asal',
            'status' => 'pending',
            'text' => 'Paket diterima di gudang',
        ],
        'arrive' => [
            'label' => 'Paket tiba di hub transit',
            'status' => 'in_transit',
            'text' => 'Paket tiba di hub transit',
        ],
        'dispatch' => [
            'label' => 'Keluarkan paket dari gudang (siap diantar)',
            'status' => 'in_transit',
            'text' => 'Paket keluar dari gudang menuju tujuan',
        ],
        'hold' => [
            'label' => 'Tahan paket (ada kendala di gudang)',
            'status' => 'delayed',
            'text' => 'Paket tertahan di gudang',
        ],
    ];

    public function dashboard(Request $request)
    {
        $user = $request->user();

        $stats = [
            'waiting' => Shipment::where('status', 'pending')->count(),
            'in_transit' => Shipment::where('status', 'in_transit')->count(),
            'delayed' => Shipment::where('status', 'delayed')->count(),
            'recorded_today' => AuditLog::where('user_id', $user->id)
                ->where('action', 'status')
                ->whereDate('created_at', now()->toDateString())
                ->count(),
        ];

        $waiting = Shipment::with('carrier')
            ->where('status', 'pending')
            ->orderBy('shipped_at')
            ->orderBy('id')
            ->take(8)
            ->get();

        $recent = TrackingEvent::with('shipment')->orderByDesc('id')->take(6)->get();

        return view('portal.warehouse-dashboard', compact('user', 'stats', 'waiting', 'recent'));
    }

    public function packages(Request $request)
    {
        $filters = $request->only(['q', 'status']);

        $packages = Shipment::with('carrier')
            ->whereIn('status', ['pending', 'in_transit', 'delayed'])
            ->filter($filters)
            ->orderByRaw("case status when 'pending' then 0 when 'delayed' then 1 else 2 end")
            ->orderBy('eta')
            ->paginate(10)
            ->withQueryString();

        return view('warehouse.packages', compact('packages', 'filters'));
    }

    public function scan()
    {
        return view('warehouse.scan', [
            'locations' => Location::where('is_active', true)->orderBy('type')->orderBy('name')->get(),
            'actions' => self::ACTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipment_no' => ['required', 'string', 'max:50'],
            'location_id' => ['required', Rule::exists('locations', 'id')->where('is_active', true)],
            'action' => ['required', Rule::in(array_keys(self::ACTIONS))],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $shipment = Shipment::where('shipment_no', strtoupper(trim($data['shipment_no'])))->first();

        if (! $shipment) {
            return back()->withInput()->withErrors(['shipment_no' => 'Nomor pengiriman tidak ditemukan.']);
        }

        if ($shipment->status === 'delivered') {
            return back()->withInput()->withErrors(['shipment_no' => 'Paket ini sudah berstatus terkirim dan tidak dapat dicatat lagi.']);
        }

        if ($data['action'] === 'receive' && $shipment->status !== 'pending') {
            return back()->withInput()->withErrors([
                'action' => 'Paket ini sudah dalam proses pengiriman. Gunakan aksi "Paket tiba di hub transit".',
            ]);
        }

        $location = Location::findOrFail($data['location_id']);
        $action = self::ACTIONS[$data['action']];
        $description = $action['text'].(! empty($data['note']) ? ' — '.$data['note'] : '');

        $shipment->recordEvent($action['status'], $location->name, $description, now(), $request->user());

        return redirect()
            ->route('warehouse.scan')
            ->with('success', $shipment->shipment_no.' berhasil dicatat di '.$location->name.'.');
    }
}
