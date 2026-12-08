<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourierPortalController extends Controller
{
    private const ACTIVE = ['pending', 'in_transit', 'delayed'];

    public function dashboard()
    {
        $user = auth()->user();
        $base = fn () => Shipment::where('courier_id', $user->id);

        $stats = [
            'active' => $base()->whereIn('status', self::ACTIVE)->count(),
            'in_transit' => $base()->where('status', 'in_transit')->count(),
            'delivered_today' => $base()->where('status', 'delivered')->whereDate('delivered_at', now()->toDateString())->count(),
            'delayed' => $base()->where('status', 'delayed')->count(),
            'delivered_total' => $base()->where('status', 'delivered')->count(),
        ];

        $tasks = $base()->with('carrier')->whereIn('status', self::ACTIVE)->orderBy('eta')->take(6)->get();

        $mapRoutes = $base()->whereIn('status', ['in_transit', 'delayed'])
            ->whereNotNull('origin_lat')->whereNotNull('dest_lat')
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
            ])->values();

        $updates = UserNotification::where('user_id', $user->id)->latest('id')->take(4)->get();

        return view('portal.courier-dashboard', compact('user', 'stats', 'tasks', 'mapRoutes', 'updates'));
    }

    public function tasks(Request $request)
    {
        $filters = $request->only(['q', 'status']);

        $tasks = Shipment::where('courier_id', $request->user()->id)
            ->with('carrier')
            ->whereIn('status', self::ACTIVE)
            ->filter($filters)
            ->orderBy('eta')
            ->paginate(10)
            ->withQueryString();

        return view('courier.tasks.index', compact('tasks', 'filters'));
    }

    public function history(Request $request)
    {
        $history = Shipment::where('courier_id', $request->user()->id)
            ->with('carrier')
            ->where('status', 'delivered')
            ->orderByDesc('delivered_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('courier.history', compact('history'));
    }

    public function update(Request $request, Shipment $shipment): RedirectResponse
    {
        abort_unless($shipment->courier_id === $request->user()->id, 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['in_transit', 'delayed', 'delivered'])],
            'location' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:255'],
            'event_time' => ['required', 'date'],
        ]);

        $shipment->recordEvent(
            $data['status'],
            $data['location'],
            $data['description'],
            $data['event_time'],
            $request->user()
        );

        return back()->with('success', 'Status tugas berhasil diperbarui.');
    }
}
