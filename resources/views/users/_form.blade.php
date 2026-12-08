<div class="form-grid">
    <div class="field">
        <label for="name">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
        @error('email')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="phone">Telepon</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}">
        @error('phone')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="role">Peran</label>
        <select id="role" name="role" required @disabled($user->exists && $user->id === auth()->id())>
            @foreach (\App\Models\User::ROLES as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @if ($user->exists && $user->id === auth()->id())
            <input type="hidden" name="role" value="{{ $user->role }}">
        @endif
        @error('role')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="password">Kata Sandi {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input id="password" type="password" name="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}>
        @error('password')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label>&nbsp;</label>
        <label class="check" style="height:42px">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) @disabled($user->exists && $user->id === auth()->id())>
            Akun aktif
        </label>
    </div>
</div>
