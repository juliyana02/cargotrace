<div class="form-grid">
    <div class="field">
        <label for="shipment_id">Pengiriman</label>
        <select id="shipment_id" name="shipment_id" required>
            <option value="">— Pilih pengiriman —</option>
            @foreach ($shipments as $s)
                <option value="{{ $s->id }}" @selected((string) old('shipment_id', $exception->shipment_id ?? request('shipment_id')) === (string) $s->id)>{{ $s->shipment_no }} — {{ $s->customer }}</option>
            @endforeach
        </select>
        @error('shipment_id')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="type">Jenis Kendala</label>
        <select id="type" name="type" required>
            <option value="">— Pilih jenis kendala —</option>
            @foreach (\App\Models\ShipmentException::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $exception->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field full">
        <label for="description">Deskripsi Kendala</label>
        <textarea id="description" name="description" rows="3" required placeholder="Jelaskan kendala yang terjadi">{{ old('description', $exception->description) }}</textarea>
        @error('description')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    @if ($exception->exists)
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="open" @selected(old('status', $exception->status) === 'open')>Terbuka</option>
                <option value="resolved" @selected(old('status', $exception->status) === 'resolved')>Selesai</option>
            </select>
            @error('status')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="resolution">Penyelesaian</label>
            <input id="resolution" type="text" name="resolution" value="{{ old('resolution', $exception->resolution) }}" placeholder="Tindakan penyelesaian (opsional)">
            @error('resolution')<small class="field-error">{{ $message }}</small>@enderror
        </div>
    @endif
</div>
