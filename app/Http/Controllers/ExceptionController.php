<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Support\Audit;
use App\Support\Notify;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExceptionController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'status', 'type']);

        $exceptions = ShipmentException::with(['shipment.carrier', 'reporter'])
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($filters['q'] ?? null, function ($q, $term) {
                $q->where(function ($w) use ($term) {
                    $w->where('description', 'like', "%{$term}%")
                        ->orWhereHas('shipment', function ($s) use ($term) {
                            $s->where('shipment_no', 'like', "%{$term}%")
                                ->orWhere('customer', 'like', "%{$term}%");
                        });
                });
            })
            ->orderByRaw("case when status = 'open' then 0 else 1 end")
            ->orderByDesc('reported_at')
            ->paginate(10)
            ->withQueryString();

        return view('exceptions.index', compact('exceptions', 'filters'));
    }

    /** Dapat diakses semua peran; daftar pengiriman dibatasi sesuai peran. */
    public function create(Request $request)
    {
        return view('exceptions.create', [
            'exception' => new ShipmentException(['status' => 'open']),
            'shipments' => Shipment::visibleTo($request->user())->orderByDesc('id')->get(['id', 'shipment_no', 'customer']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'shipment_id' => ['required', 'exists:shipments,id'],
            'type' => ['required', Rule::in(array_keys(ShipmentException::TYPES))],
            'description' => ['required', 'string', 'max:500'],
        ]);

        abort_unless(
            Shipment::visibleTo($user)->whereKey($data['shipment_id'])->exists(),
            403,
            'Anda tidak memiliki akses ke pengiriman ini.'
        );

        $data['status'] = 'open';
        $data['reported_at'] = now();
        $data['reported_by'] = $user->id;

        $exception = ShipmentException::create($data);
        $shipment = $exception->shipment;

        Audit::log('create', 'Kendala "'.$exception->type_label.'" dilaporkan pada '.$shipment->shipment_no.'.', $shipment->shipment_no);

        if (! $user->isAdmin()) {
            Notify::admins(
                'Kendala pengiriman baru',
                $user->name.' melaporkan kendala "'.$exception->type_label.'" pada '.$shipment->shipment_no.'.',
                route('exceptions.index', ['status' => 'open']),
                'warning'
            );
        }

        if ($shipment->customer_id && $shipment->customer_id !== $user->id) {
            Notify::user(
                $shipment->customer_id,
                'Kendala pada pengiriman Anda',
                'Terdapat kendala "'.$exception->type_label.'" pada '.$shipment->shipment_no.'. Tim kami sedang menanganinya.',
                route('tracking.show', $shipment),
                'warning'
            );
        }

        $target = $user->isAdmin() ? route('exceptions.index') : route('tracking.show', $shipment);

        return redirect($target)->with('success', 'Kendala pengiriman berhasil dilaporkan.');
    }

    public function edit(ShipmentException $exception)
    {
        return view('exceptions.edit', [
            'exception' => $exception,
            'shipments' => Shipment::orderByDesc('id')->get(['id', 'shipment_no', 'customer']),
        ]);
    }

    public function update(Request $request, ShipmentException $exception): RedirectResponse
    {
        $data = $request->validate([
            'shipment_id' => ['required', 'exists:shipments,id'],
            'type' => ['required', Rule::in(array_keys(ShipmentException::TYPES))],
            'description' => ['required', 'string', 'max:500'],
            'status' => ['required', Rule::in(['open', 'resolved'])],
            'resolution' => ['nullable', 'string', 'max:500'],
        ]);

        $data['resolved_at'] = $data['status'] === 'resolved'
            ? ($exception->resolved_at ?? now())
            : null;

        $exception->update($data);

        Audit::log('update', 'Data kendala #'.$exception->id.' diperbarui.', $exception->shipment?->shipment_no);

        return redirect()
            ->route('exceptions.index')
            ->with('success', 'Data kendala berhasil diperbarui.');
    }

    public function resolve(ShipmentException $exception): RedirectResponse
    {
        $exception->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        $shipment = $exception->shipment;

        Audit::log('update', 'Kendala "'.$exception->type_label.'" pada '.$shipment->shipment_no.' ditandai selesai.', $shipment->shipment_no);

        Notify::user(
            $shipment->customer_id,
            'Kendala telah diselesaikan',
            'Kendala "'.$exception->type_label.'" pada '.$shipment->shipment_no.' sudah diselesaikan.',
            route('tracking.show', $shipment),
            'success'
        );

        return back()->with('success', 'Kendala ditandai selesai.');
    }

    public function destroy(ShipmentException $exception): RedirectResponse
    {
        Audit::log('delete', 'Data kendala #'.$exception->id.' dihapus.', $exception->shipment?->shipment_no);

        $exception->delete();

        return back()->with('success', 'Data kendala berhasil dihapus.');
    }
}
