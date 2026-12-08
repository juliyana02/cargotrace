<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\User;
use App\Support\Audit;
use App\Support\Cities;
use App\Support\Csv;
use App\Support\Notify;
use App\Support\Pricing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'status', 'carrier_id']);

        $shipments = Shipment::with(['carrier', 'courier'])
            ->filter($filters)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $carriers = Carrier::orderBy('name')->get();

        return view('shipments.index', compact('shipments', 'carriers', 'filters'));
    }

    public function create()
    {
        return view('shipments.create', $this->formData(new Shipment(['status' => 'pending']), true));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->withCoordinates($request->validate($this->rules()));

        $data['customer'] = User::findOrFail($data['customer_id'])->name;
        $data['shipment_no'] = Shipment::generateNumber();
        $data['shipped_at'] = now()->toDateString();
        $data['delivered_at'] = $data['status'] === 'delivered' ? now()->toDateString() : null;

        $shipment = Shipment::create($data);

        $shipment->trackingEvents()->create([
            'status' => $shipment->status,
            'location' => $shipment->origin,
            'description' => 'Pengiriman terdaftar di sistem dan diterima di gudang asal.',
            'event_time' => now(),
        ]);

        Audit::log('create', 'Pengiriman '.$shipment->shipment_no.' ditambahkan untuk '.$shipment->customer.'.', $shipment->shipment_no);

        Notify::user(
            $shipment->customer_id,
            'Pengiriman baru dibuat',
            'Pengiriman '.$shipment->shipment_no.' ('.$shipment->origin.' → '.$shipment->destination.') telah terdaftar.',
            route('tracking.show', $shipment)
        );

        if ($shipment->courier_id) {
            Notify::user(
                $shipment->courier_id,
                'Tugas pengiriman baru',
                'Anda ditugaskan mengantar '.$shipment->shipment_no.' ke '.$shipment->destination.'.',
                route('tracking.show', $shipment),
                'task'
            );
        }

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Pengiriman '.$shipment->shipment_no.' berhasil ditambahkan.');
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['carrier', 'customerUser', 'courier', 'trackingEvents', 'exceptions', 'items.product']);

        return view('shipments.show', compact('shipment'));
    }

    public function edit(Shipment $shipment)
    {
        return view('shipments.edit', $this->formData($shipment, false));
    }

    public function update(Request $request, Shipment $shipment): RedirectResponse
    {
        $data = $this->withCoordinates($request->validate($this->rules()));

        $data['customer'] = User::findOrFail($data['customer_id'])->name;

        $oldStatus = $shipment->status;
        $oldCourier = $shipment->courier_id;

        if ($data['status'] === 'delivered') {
            $data['delivered_at'] = $shipment->delivered_at?->toDateString() ?? now()->toDateString();
        } else {
            $data['delivered_at'] = null;
        }

        $shipment->update($data);

        if ($shipment->courier_id && $shipment->courier_id !== $oldCourier) {
            Notify::user(
                $shipment->courier_id,
                'Tugas pengiriman baru',
                'Anda ditugaskan mengantar '.$shipment->shipment_no.' ke '.$shipment->destination.'.',
                route('tracking.show', $shipment),
                'task'
            );
        }

        if ($shipment->status !== $oldStatus) {
            $shipment->recordEvent(
                $shipment->status,
                $shipment->origin,
                'Status diperbarui oleh admin.',
                now(),
                $request->user()
            );
        }

        Audit::log('update', 'Data pengiriman '.$shipment->shipment_no.' diperbarui.', $shipment->shipment_no);

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Data pengiriman berhasil diperbarui.');
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        $number = $shipment->shipment_no;
        $shipment->delete();

        Audit::log('delete', 'Pengiriman '.$number.' dihapus.', $number);

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Pengiriman '.$number.' berhasil dihapus.');
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $request->only(['q', 'status', 'carrier_id', 'from', 'to']);

        $rows = Shipment::with('carrier')
            ->filter($filters)
            ->orderByDesc('id')
            ->get()
            ->map(fn ($s) => $s->csvRow());

        Audit::log('export', 'Data pengiriman diekspor ke CSV.');

        return Csv::download(
            'data-pengiriman-'.now()->format('Ymd-His').'.csv',
            Shipment::CSV_HEADINGS,
            $rows
        );
    }

    private function formData(Shipment $shipment, bool $onlyActiveCarriers): array
    {
        $carriers = Carrier::orderBy('name');
        if ($onlyActiveCarriers) {
            $carriers->where('is_active', true);
        }

        return [
            'shipment' => $shipment,
            'carriers' => $carriers->get(),
            'cities' => Cities::names(),
            'customers' => User::where('role', 'customer')->where('is_active', true)->orderBy('name')->get(),
            'couriers' => User::where('role', 'courier')->where('is_active', true)->orderBy('name')->get(),
        ];
    }

    private function rules(): array
    {
        return [
            'customer_id' => ['required', Rule::exists('users', 'id')->where('role', 'customer')],
            'courier_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'courier')],
            'carrier_id' => ['required', 'exists:carriers,id'],
            'origin' => ['required', Rule::in(Cities::names())],
            'destination' => ['required', Rule::in(Cities::names()), 'different:origin'],
            'weight_kg' => ['required', 'numeric', 'min:0.1', 'max:100000'],
            'description' => ['nullable', 'string', 'max:255'],
            'eta' => ['required', 'date'],
            'status' => ['required', Rule::in(array_keys(Shipment::STATUSES))],
            'transport_mode' => ['required', Rule::in(array_keys(Pricing::MODES))],
        ];
    }

    private function withCoordinates(array $data): array
    {
        [$data['origin_lat'], $data['origin_lng']] = Cities::coords($data['origin']);
        [$data['dest_lat'], $data['dest_lng']] = Cities::coords($data['destination']);

        $data['shipping_cost'] = Pricing::estimate(
            $data['transport_mode'],
            (float) $data['weight_kg'],
            $data['origin_lat'], $data['origin_lng'], $data['dest_lat'], $data['dest_lng']
        )['cost'];

        return $data;
    }
}
