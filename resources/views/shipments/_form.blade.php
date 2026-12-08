<div class="form-grid">
    <div class="field">
        <label for="customer_id">Pelanggan</label>
        <select id="customer_id" name="customer_id" required>
            <option value="">— Pilih akun pelanggan —</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" @selected((string) old('customer_id', $shipment->customer_id) === (string) $customer->id)>{{ $customer->name }} ({{ $customer->email }})</option>
            @endforeach
        </select>
        @error('customer_id')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="courier_id">Kurir Penanggung Jawab</label>
        <select id="courier_id" name="courier_id">
            <option value="">— Belum ditugaskan —</option>
            @foreach ($couriers as $courier)
                <option value="{{ $courier->id }}" @selected((string) old('courier_id', $shipment->courier_id) === (string) $courier->id)>{{ $courier->name }}</option>
            @endforeach
        </select>
        @error('courier_id')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="carrier_id">Ekspedisi</label>
        <select id="carrier_id" name="carrier_id" required>
            <option value="">— Pilih ekspedisi —</option>
            @foreach ($carriers as $carrier)
                <option value="{{ $carrier->id }}" @selected((string) old('carrier_id', $shipment->carrier_id) === (string) $carrier->id)>{{ $carrier->name }}</option>
            @endforeach
        </select>
        @error('carrier_id')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            @foreach (\App\Models\Shipment::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $shipment->status ?? 'pending') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="origin">Kota Asal</label>
        <select id="origin" name="origin" required>
            <option value="">— Pilih kota asal —</option>
            @foreach ($cities as $city)
                <option value="{{ $city }}" @selected(old('origin', $shipment->origin) === $city)>{{ $city }}</option>
            @endforeach
        </select>
        @error('origin')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="destination">Kota Tujuan</label>
        <select id="destination" name="destination" required>
            <option value="">— Pilih kota tujuan —</option>
            @foreach ($cities as $city)
                <option value="{{ $city }}" @selected(old('destination', $shipment->destination) === $city)>{{ $city }}</option>
            @endforeach
        </select>
        @error('destination')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="weight_kg">Berat (kg)</label>
        <input id="weight_kg" type="number" step="0.01" min="0.1" name="weight_kg" value="{{ old('weight_kg', $shipment->weight_kg) }}" required>
        @error('weight_kg')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="eta">Estimasi Tiba (ETA)</label>
        <input id="eta" type="date" name="eta" value="{{ old('eta', $shipment->eta?->format('Y-m-d')) }}" required>
        @error('eta')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="transport_mode">Moda Pengiriman</label>
        <select id="transport_mode" name="transport_mode" required>
            @foreach (\App\Support\Pricing::MODES as $key => $m)
                <option value="{{ $key }}" @selected(old('transport_mode', $shipment->transport_mode ?? 'land') === $key)>{{ $m['label'] }} ({{ $m['vehicle'] }})</option>
            @endforeach
        </select>
        @error('transport_mode')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field full">
        <label for="description">Deskripsi Barang</label>
        <input id="description" type="text" name="description" value="{{ old('description', $shipment->description) }}" placeholder="Contoh: Paket elektronik">
        @error('description')<small class="field-error">{{ $message }}</small>@enderror
    </div>
</div>
