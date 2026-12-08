<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarrierController extends Controller
{
    public function index()
    {
        $carriers = Carrier::withCount([
            'shipments',
            'shipments as delayed_count' => function ($q) {
                $q->where('status', 'delayed');
            },
        ])->orderBy('name')->get();

        return view('carriers.index', compact('carriers'));
    }

    public function create()
    {
        return view('carriers.create', ['carrier' => new Carrier(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['is_active'] = $request->boolean('is_active');

        $carrier = Carrier::create($data);

        Audit::log('create', 'Ekspedisi '.$carrier->name.' ditambahkan.', $carrier->code);

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Ekspedisi berhasil ditambahkan.');
    }

    public function edit(Carrier $carrier)
    {
        return view('carriers.edit', compact('carrier'));
    }

    public function update(Request $request, Carrier $carrier): RedirectResponse
    {
        $data = $request->validate($this->rules($carrier));
        $data['is_active'] = $request->boolean('is_active');

        $carrier->update($data);

        Audit::log('update', 'Ekspedisi '.$carrier->name.' diperbarui.', $carrier->code);

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Data ekspedisi berhasil diperbarui.');
    }

    public function destroy(Carrier $carrier): RedirectResponse
    {
        if ($carrier->shipments()->exists()) {
            return back()->with('error', 'Ekspedisi tidak dapat dihapus karena masih memiliki data pengiriman. Nonaktifkan saja.');
        }

        Audit::log('delete', 'Ekspedisi '.$carrier->name.' dihapus.', $carrier->code);

        $carrier->delete();

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Ekspedisi berhasil dihapus.');
    }

    private function rules(?Carrier $carrier = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('carriers', 'name')->ignore($carrier?->id)],
            'code' => ['required', 'string', 'max:10', Rule::unique('carriers', 'code')->ignore($carrier?->id)],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
        ];
    }
}
