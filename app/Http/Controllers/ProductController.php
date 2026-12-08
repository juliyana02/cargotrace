<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'category']);

        $products = Product::query()
            ->when($filters['category'] ?? null, fn ($q, $v) => $q->where('category', $v))
            ->when($filters['q'] ?? null, function ($q, $term) {
                $q->where(function ($w) use ($term) {
                    $w->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%");
                });
            })
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products', 'filters'));
    }

    public function create()
    {
        return view('products.create', ['product' => new Product(['is_active' => true, 'weight_kg' => 0.5, 'stock' => 10])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['is_active'] = $request->boolean('is_active');
        $data['image_path'] = $this->storeImage($request);
        unset($data['image']);

        $product = Product::create($data);

        Audit::log('create', 'Produk '.$product->name.' ditambahkan.', $product->sku);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate($this->rules($product));
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']);

        if ($request->hasFile('image')) {
            $this->deleteImage($product->image_path);
            $data['image_path'] = $this->storeImage($request);
        }

        $product->update($data);

        Audit::log('update', 'Produk '.$product->name.' diperbarui.', $product->sku);

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Audit::log('delete', 'Produk '.$product->name.' dihapus.', $product->sku);

        $this->deleteImage($product->image_path);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function rules(?Product $product = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'sku' => ['required', 'string', 'max:30', Rule::unique('products', 'sku')->ignore($product?->id)],
            'category' => ['required', Rule::in(Product::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:0', 'max:1000000000'],
            'weight_kg' => ['required', 'numeric', 'min:0.01', 'max:10000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /** Simpan gambar langsung ke public/uploads/products (tanpa perlu storage:link). */
    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $name = Str::random(20).'.'.($file->guessExtension() ?: 'jpg');
        $file->move(public_path('uploads/products'), $name);

        return 'uploads/products/'.$name;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
