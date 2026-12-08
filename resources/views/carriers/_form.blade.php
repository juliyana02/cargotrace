<div class="form-grid">
    <div class="field">
        <label for="name">Nama Ekspedisi</label>
        <input id="name" type="text" name="name" value="{{ old('name', $carrier->name) }}" placeholder="Contoh: Samudra Express" required>
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="code">Kode</label>
        <input id="code" type="text" name="code" value="{{ old('code', $carrier->code) }}" maxlength="10" placeholder="Contoh: SMX" required>
        @error('code')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="contact_person">Narahubung</label>
        <input id="contact_person" type="text" name="contact_person" value="{{ old('contact_person', $carrier->contact_person) }}">
        @error('contact_person')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="phone">Telepon</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $carrier->phone) }}">
        @error('phone')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $carrier->email) }}">
        @error('email')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="address">Alamat</label>
        <input id="address" type="text" name="address" value="{{ old('address', $carrier->address) }}">
        @error('address')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field full">
        <label class="check">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $carrier->is_active ?? true))>
            Ekspedisi aktif
        </label>
    </div>
</div>
