<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Product;
use App\Models\Shipment;
use App\Support\Audit;
use App\Support\Cities;
use App\Support\Notify;
use App\Support\Pricing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomerShopController extends Controller
{
    public function catalog(Request $request)
    {
        $filters = $request->only(['q', 'category']);

        $products = Product::where('is_active', true)
            ->when($filters['category'] ?? null, fn ($q, $v) => $q->where('category', $v))
            ->when($filters['q'] ?? null, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('customer.catalog', [
            'products' => $products,
            'filters' => $filters,
            'categories' => Product::CATEGORIES,
            'cart' => $this->getCart(),
        ]);
    }

    public function cart()
    {
        [$lines, $totals] = $this->buildLines();

        return view('customer.cart', compact('lines', 'totals'));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', Rule::exists('products', 'id')->where('is_active', true)],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $cart = $this->getCart();
        $qty = ($cart[$product->id] ?? 0) + (int) $data['quantity'];

        if ($qty > $product->stock) {
            return back()->with('error', 'Stok '.$product->name.' hanya tersisa '.$product->stock.'.');
        }

        $cart[$product->id] = $qty;
        session(['cart' => $cart]);

        return back()->with('success', $product->name.' ditambahkan ke keranjang.');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = $this->getCart();
        $product = Product::find($data['product_id']);

        if (! $product || ! isset($cart[$product->id])) {
            return back();
        }

        if ((int) $data['quantity'] === 0) {
            unset($cart[$product->id]);
        } elseif ((int) $data['quantity'] > $product->stock) {
            return back()->with('error', 'Stok '.$product->name.' hanya tersisa '.$product->stock.'.');
        } else {
            $cart[$product->id] = (int) $data['quantity'];
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Request $request): RedirectResponse
    {
        $data = $request->validate(['product_id' => ['required', 'integer']]);

        $cart = $this->getCart();
        unset($cart[(int) $data['product_id']]);
        session(['cart' => $cart]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout()
    {
        [$lines, $totals] = $this->buildLines();

        if (empty($lines)) {
            return redirect()->route('customer.catalog')->with('error', 'Keranjang masih kosong. Pilih produk terlebih dahulu.');
        }

        return view('customer.checkout', [
            'lines' => $lines,
            'totals' => $totals,
            'cities' => Cities::names(),
            'carriers' => Carrier::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function checkoutStore(Request $request): RedirectResponse
    {
        $user = $request->user();
        [$lines, $totals] = $this->buildLines();

        if (empty($lines)) {
            return redirect()->route('customer.catalog')->with('error', 'Keranjang masih kosong.');
        }

        $data = $request->validate([
            'carrier_id' => ['required', Rule::exists('carriers', 'id')->where('is_active', true)],
            'origin' => ['required', Rule::in(Cities::names())],
            'destination' => ['required', Rule::in(Cities::names()), 'different:origin'],
            'transport_mode' => ['required', Rule::in(array_keys(Pricing::MODES))],
        ]);

        foreach ($lines as $line) {
            if ($line['qty'] > $line['product']->stock) {
                return redirect()->route('customer.cart')
                    ->with('error', 'Stok '.$line['product']->name.' tidak mencukupi. Perbarui jumlahnya.');
            }
        }

        [$oLat, $oLng] = Cities::coords($data['origin']);
        [$dLat, $dLng] = Cities::coords($data['destination']);
        $weight = max(0.1, round($totals['weight'], 2));
        $estimate = Pricing::estimate($data['transport_mode'], $weight, $oLat, $oLng, $dLat, $dLng);

        $description = Str::limit(
            collect($lines)->map(fn ($l) => $l['product']->name.' ×'.$l['qty'])->implode(', '),
            250
        );

        $shipment = DB::transaction(function () use ($data, $user, $lines, $totals, $weight, $estimate, $description, $oLat, $oLng, $dLat, $dLng) {
            $shipment = Shipment::create($data + [
                'shipment_no' => Shipment::generateNumber(),
                'customer' => $user->name,
                'customer_id' => $user->id,
                'origin_lat' => $oLat,
                'origin_lng' => $oLng,
                'dest_lat' => $dLat,
                'dest_lng' => $dLng,
                'weight_kg' => $weight,
                'description' => $description,
                'shipping_cost' => $estimate['cost'],
                'items_total' => $totals['items'],
                'shipped_at' => now()->toDateString(),
                'eta' => now()->addDays($estimate['days'])->toDateString(),
                'status' => 'pending',
            ]);

            foreach ($lines as $line) {
                $shipment->items()->create([
                    'product_id' => $line['product']->id,
                    'name' => $line['product']->name,
                    'price' => $line['product']->price,
                    'quantity' => $line['qty'],
                    'weight_kg' => $line['product']->weight_kg,
                ]);

                $line['product']->decrement('stock', $line['qty']);
            }

            $shipment->trackingEvents()->create([
                'status' => 'pending',
                'location' => $shipment->origin,
                'description' => 'Pesanan dibuat oleh pelanggan dan menunggu penjemputan.',
                'event_time' => now(),
            ]);

            return $shipment;
        });

        session()->forget('cart');

        Audit::log('create', 'Pesanan pengiriman '.$shipment->shipment_no.' dibuat dari keranjang.', $shipment->shipment_no);
        Notify::admins(
            'Pesanan pengiriman baru',
            $user->name.' memesan '.$shipment->shipment_no.' ('.$shipment->origin.' → '.$shipment->destination.', moda '.$shipment->mode_info['label'].').',
            route('shipments.edit', $shipment),
            'info'
        );

        return redirect()
            ->route('tracking.show', $shipment)
            ->with('success', 'Pesanan '.$shipment->shipment_no.' berhasil dibuat. Admin akan menugaskan kurir.');
    }

    private function getCart(): array
    {
        $cart = [];
        foreach ((array) session('cart', []) as $id => $qty) {
            $cart[(int) $id] = (int) $qty;
        }

        return $cart;
    }

    /** @return array{0: array, 1: array{items: float, weight: float, count: int}} */
    private function buildLines(): array
    {
        $cart = $this->getCart();
        $products = Product::whereIn('id', array_keys($cart))->where('is_active', true)->get()->keyBy('id');

        $lines = [];
        $clean = [];
        $items = 0.0;
        $weight = 0.0;
        $count = 0;

        foreach ($cart as $id => $qty) {
            $product = $products->get($id);
            if (! $product || $qty < 1) {
                continue;
            }

            $clean[$id] = $qty;
            $lines[] = [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $product->price * $qty,
            ];
            $items += $product->price * $qty;
            $weight += $product->weight_kg * $qty;
            $count += $qty;
        }

        if ($clean !== $cart) {
            session(['cart' => $clean]);
        }

        return [$lines, ['items' => $items, 'weight' => $weight, 'count' => $count]];
    }
}
