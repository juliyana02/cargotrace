<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Support\Cities;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($request->filled('shipment_no')) {
            $number = strtoupper(trim((string) $request->input('shipment_no')));
            $shipment = Shipment::visibleTo($user)->where('shipment_no', $number)->first();

            if ($shipment) {
                return redirect()->route('tracking.show', $shipment);
            }

            return redirect()
                ->route('tracking.index')
                ->withInput($request->only('shipment_no'))
                ->withErrors(['shipment_no' => 'Nomor pengiriman tidak ditemukan.']);
        }

        $active = Shipment::visibleTo($user)
            ->with('carrier')
            ->whereIn('status', ['pending', 'in_transit', 'delayed'])
            ->orderByDesc('id')
            ->paginate(8);

        return view('tracking.index', compact('active'));
    }

    public function show(Request $request, Shipment $shipment)
    {
        abort_unless(
            Shipment::visibleTo($request->user())->whereKey($shipment->id)->exists(),
            403,
            'Anda tidak memiliki akses ke pengiriman ini.'
        );

        $shipment->load(['carrier', 'customerUser', 'courier', 'trackingEvents', 'exceptions', 'items.product']);

        return view('tracking.show', [
            'shipment' => $shipment,
            'cities' => Cities::names(),
        ]);
    }

    public function storeEvent(Request $request, Shipment $shipment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Shipment::STATUSES))],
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

        return back()->with('success', 'Status pelacakan berhasil diperbarui.');
    }
}
