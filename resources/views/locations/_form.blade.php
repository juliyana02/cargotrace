<div class="form-grid">
    <div class="field">
        <label for="name">Nama Lokasi</label>
        <input id="name" type="text" name="name" value="{{ old('name', $location->name) }}" placeholder="Contoh: Pelabuhan Belawan" required>
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="type">Jenis</label>
        <select id="type" name="type" required>
            <option value="">— Pilih jenis —</option>
            @foreach (\App\Models\Location::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $location->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="city">Kota</label>
        <input id="city" type="text" name="city" value="{{ old('city', $location->city) }}" required>
        @error('city')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="country">Negara</label>
        <input id="country" type="text" name="country" value="{{ old('country', $location->country) }}" required>
        @error('country')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="latitude">Latitude</label>
        <input id="latitude" type="number" step="any" name="latitude" value="{{ old('latitude', $location->latitude) }}" placeholder="Contoh: 3.5952" required>
        @error('latitude')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="longitude">Longitude</label>
        <input id="longitude" type="number" step="any" name="longitude" value="{{ old('longitude', $location->longitude) }}" placeholder="Contoh: 98.6722" required>
        @error('longitude')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field full">
        <label for="address">Alamat</label>
        <input id="address" type="text" name="address" value="{{ old('address', $location->address) }}">
        @error('address')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field full">
        <label class="check">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $location->is_active ?? true))>
            Lokasi aktif (ditampilkan di peta dan monitoring cuaca)
        </label>
    </div>
</div>
