<div class="form-grid">
    <div class="field">
        <label for="name">Nama Produk</label>
        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" placeholder="Contoh: Serum Vitamin C 30ml" required>
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="sku">SKU</label>
        <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" maxlength="30" placeholder="Contoh: KCT-001" required>
        @error('sku')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="category">Kategori</label>
        <select id="category" name="category" required>
            <option value="">— Pilih kategori —</option>
            @foreach (\App\Models\Product::CATEGORIES as $cat)
                <option value="{{ $cat }}" @selected(old('category', $product->category) === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="price">Harga (Rp)</label>
        <input id="price" type="number" step="1" min="0" name="price" value="{{ old('price', $product->price) }}" required>
        @error('price')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="weight_kg">Berat per unit (kg)</label>
        <input id="weight_kg" type="number" step="0.01" min="0.01" name="weight_kg" value="{{ old('weight_kg', $product->weight_kg) }}" required>
        @error('weight_kg')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="stock">Stok</label>
        <input id="stock" type="number" step="1" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required>
        @error('stock')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field full">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" placeholder="Deskripsi singkat produk">{{ old('description', $product->description) }}</textarea>
        @error('description')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field full">
        <label for="image">Gambar Produk (JPG, PNG, atau WEBP, maks. 2 MB)</label>
        @if ($product->exists)
            <div class="image-current">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                <span class="muted small">Gambar saat ini. Pilih file baru untuk menggantinya.</span>
            </div>
        @endif
        <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp">
        @error('image')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field full">
        <label class="check">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
            Produk aktif (tampil di katalog pelanggan)
        </label>
    </div>
</div>
