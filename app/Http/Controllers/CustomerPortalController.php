<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\UserNotification;
use App\Support\Audit;
use App\Support\Cities;
use App\Support\Notify;
use App\Support\Pricing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerPortalController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $base = fn () => Shipment::visibleTo($user);

        $stats = [
            'total' => $base()->count(),
            'in_transit' => $base()->where('status', 'in_transit')->count(),
            'delivered' => $base()->where('status', 'delivered')->count(),
            'pending' => $base()->where('status', 'pending')->count(),
            'open_exceptions' => ShipmentException::where('status', 'open')
                ->whereHas('shipment', fn ($q) => $q->where('customer_id', $user->id))
                ->count(),
        ];

        $recent = $base()->with(['carrier', 'courier'])->orderByDesc('id')->take(6)->get();
        $updates = UserNotification::where('user_id', $user->id)->latest('id')->take(5)->get();

        return view('portal.customer-dashboard', compact('user', 'stats', 'recent', 'updates'));
    }

    public function index(Request $request)
    {
        $filters = $request->only(['q', 'status']);

        $shipments = Shipment::visibleTo($request->user())
            ->with(['carrier', 'courier'])
            ->filter($filters)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('customer.shipments.index', compact('shipments', 'filters'));
    }

    public function create()
    {
        return view('customer.shipments.create', [
            'carriers' => Carrier::where('is_active', true)->orderBy('name')->get(),
            'cities' => Cities::names(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'carrier_id' => ['required', 'exists:carriers,id'],
            'origin' => ['required', Rule::in(Cities::names())],
            'destination' => ['required', Rule::in(Cities::names()), 'different:origin'],
            'transport_mode' => ['required', Rule::in(array_keys(Pricing::MODES))],
            'weight_kg' => ['required', 'numeric', 'min:0.1', 'max:100000'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        [$data['origin_lat'], $data['origin_lng']] = Cities::coords($data['origin']);
        [$data['dest_lat'], $data['dest_lng']] = Cities::coords($data['destination']);

        $estimate = Pricing::estimate(
            $data['transport_mode'],
            (float) $data['weight_kg'],
            $data['origin_lat'], $data['origin_lng'], $data['dest_lat'], $data['dest_lng']
        );

        $shipment = Shipment::create($data + [
            'shipment_no' => Shipment::generateNumber(),
            'customer' => $user->name,
            'customer_id' => $user->id,
            'shipping_cost' => $estimate['cost'],
            'shipped_at' => now()->toDateString(),
            'eta' => now()->addDays($estimate['days'])->toDateString(),
            'status' => 'pending',
        ]);

        $shipment->trackingEvents()->create([
            'status' => 'pending',
            'location' => $shipment->origin,
            'description' => 'Permintaan pengiriman dibuat oleh pelanggan dan menunggu penjemputan.',
            'event_time' => now(),
        ]);

        Audit::log('create', 'Permintaan pengiriman '.$shipment->shipment_no.' dibuat oleh pelanggan.', $shipment->shipment_no);
        Notify::admins(
            'Permintaan pengiriman baru',
            $user->name.' membuat pengiriman '.$shipment->shipment_no.' ('.$shipment->origin.' → '.$shipment->destination.', moda '.$shipment->mode_info['label'].').',
            route('shipments.edit', $shipment),
            'info'
        );

        return redirect()
            ->route('tracking.show', $shipment)
            ->with('success', 'Permintaan pengiriman '.$shipment->shipment_no.' berhasil dibuat. Admin akan menugaskan kurir.');
    }
}
