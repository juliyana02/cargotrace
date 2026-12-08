@php
    $modes = \App\Support\Pricing::MODES;
    $selectedMode = old('transport_mode', 'land');
@endphp

<div class="form-grid">
    <div class="field">
        <label for="origin">Kota Asal</label>
        <select id="origin" name="origin" required>
            <option value="">— Pilih kota asal —</option>
            @foreach ($cities as $city)
                <option value="{{ $city }}" @selected(old('origin') === $city)>{{ $city }}</option>
            @endforeach
        </select>
        @error('origin')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="destination">Kota Tujuan</label>
        <select id="destination" name="destination" required>
            <option value="">— Pilih kota tujuan —</option>
            @foreach ($cities as $city)
                <option value="{{ $city }}" @selected(old('destination') === $city)>{{ $city }}</option>
            @endforeach
        </select>
        @error('destination')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="carrier_id">Ekspedisi</label>
        <select id="carrier_id" name="carrier_id" required>
            <option value="">— Pilih ekspedisi —</option>
            @foreach ($carriers as $carrier)
                <option value="{{ $carrier->id }}" @selected((string) old('carrier_id') === (string) $carrier->id)>{{ $carrier->name }}</option>
            @endforeach
        </select>
        @error('carrier_id')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    @if ($fixedWeight === null)
        <div class="field">
            <label for="weight_kg">Perkiraan Berat (kg)</label>
            <input id="weight_kg" type="number" step="0.01" min="0.1" name="weight_kg" value="{{ old('weight_kg') }}" required>
            @error('weight_kg')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field full">
            <label for="description">Isi Paket</label>
            <input id="description" type="text" name="description" value="{{ old('description') }}" placeholder="Contoh: Produk kosmetik dan skincare">
            @error('description')<small class="field-error">{{ $message }}</small>@enderror
        </div>
    @else
        <div class="field">
            <label>Total Berat (dari keranjang)</label>
            <input type="text" value="{{ number_format($fixedWeight, 2, ',', '.') }} kg" disabled>
        </div>
    @endif
</div>

<div class="field" style="margin-top:18px">
    <label>Moda Pengiriman</label>
    <div class="mode-grid">
        @foreach ($modes as $key => $m)
            <label class="mode-card">
                <input type="radio" name="transport_mode" value="{{ $key }}" @checked($selectedMode === $key)>
                <span class="mode-body">
                    <x-icon :name="$m['icon']" :size="26" />
                    <strong>{{ $m['label'] }} <small>({{ $m['vehicle'] }})</small></strong>
                    <span>{{ $m['note'] }}</span>
                </span>
            </label>
        @endforeach
    </div>
    @error('transport_mode')<small class="field-error">{{ $message }}</small>@enderror
</div>

<div class="estimate" id="estimate">
    <div class="estimate-title">Estimasi Ongkos Kirim dan Waktu Tiba</div>
    <div id="estimateBody" class="muted small">Pilih kota asal dan tujuan untuk melihat estimasi.</div>
</div>

@push('scripts')
<script>
    (function () {
        var cities = @json(\App\Support\Cities::all());
        var modes = @json(\App\Support\Pricing::config());
        var fixedWeight = @json($fixedWeight);

        var originEl = document.getElementById('origin');
        var destEl = document.getElementById('destination');
        var weightEl = document.getElementById('weight_kg');
        var body = document.getElementById('estimateBody');

        function distance(a, b) {
            var rad = Math.PI / 180;
            var dLat = (b[0] - a[0]) * rad;
            var dLng = (b[1] - a[1]) * rad;
            var x = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(a[0] * rad) * Math.cos(b[0] * rad) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
            return 2 * 6371 * Math.asin(Math.sqrt(x));
        }

        function rupiah(n) {
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        }

        function render() {
            var o = cities[originEl.value];
            var d = cities[destEl.value];
            if (!o || !d || originEl.value === destEl.value) {
                body.className = 'muted small';
                body.textContent = 'Pilih kota asal dan tujuan yang berbeda untuk melihat estimasi.';
                return;
            }

            var weight = fixedWeight !== null ? fixedWeight : (parseFloat(weightEl ? weightEl.value : '') || 1);
            weight = Math.max(weight, 1);
            var km = distance(o, d);
            var selected = document.querySelector('input[name="transport_mode"]:checked');
            var html = '<div class="est-head">Jarak sekitar <strong>' + Math.round(km).toLocaleString('id-ID') + ' km</strong></div>';

            Object.keys(modes).forEach(function (key) {
                var m = modes[key];
                var cost = Math.ceil((m.base + weight * m.per_kg_100km * (km / 100)) / 500) * 500;
                var days = Math.max(1, Math.ceil(km / m.km_per_day) + m.handling_days);
                var active = selected && selected.value === key ? ' active' : '';
                html += '<div class="est-row' + active + '"><span>' + m.label + ' <small>(' + m.vehicle + ')</small></span>' +
                    '<span>' + days + ' hari</span><strong>' + rupiah(cost) + '</strong></div>';
            });

            body.className = '';
            body.innerHTML = html;
        }

        [originEl, destEl, weightEl].forEach(function (el) {
            if (el) { el.addEventListener('input', render); el.addEventListener('change', render); }
        });
        document.querySelectorAll('input[name="transport_mode"]').forEach(function (r) {
            r.addEventListener('change', render);
        });
        render();
    })();
</script>
@endpush
