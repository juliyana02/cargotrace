@extends('layouts.app')

@section('title', 'Kurs & Nilai Tukar')

@section('content')
<div class="grid-2">
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Kurs Terhadap Rupiah</h3>
                <p>Nilai tukar mata uang utama untuk pengiriman internasional. Sumber: ExchangeRate-API.</p>
            </div>
            <a href="{{ route('intel.currency') }}" class="btn btn-outline btn-sm"><x-icon name="refresh" :size="14" /> Muat ulang</a>
        </div>

        @if ($error)
            <div class="alert alert-warn" style="margin-top:0">{{ $error }}</div>
        @endif

        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Mata Uang</th><th>Kode</th><th class="text-right">1 unit = (IDR)</th></tr></thead>
                <tbody>
                    @forelse ($rates as $r)
                        <tr>
                            <td>{{ $r['name'] }}</td>
                            <td><span class="mono">{{ $r['code'] }}</span></td>
                            <td class="text-right"><strong>Rp {{ number_format($r['idr'], 2, ',', '.') }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="empty">Data kurs belum tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($updated)
            <p class="muted small" style="margin-top:12px">Pembaruan terakhir sumber data: {{ $updated }}</p>
        @endif
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Kalkulator Konversi</h3>
                <p>Hitung biaya pengiriman dalam mata uang asing</p>
            </div>
        </div>

        @if (count($rates) > 0)
            <div class="form-grid one">
                <div class="field">
                    <label for="amount">Jumlah</label>
                    <input id="amount" type="number" min="0" step="any" value="100">
                </div>
                <div class="field">
                    <label for="from">Dari mata uang</label>
                    <select id="from">
                        @foreach ($rates as $r)
                            <option value="{{ $r['idr'] }}">{{ $r['code'] }} — {{ $r['name'] }}</option>
                        @endforeach
                        <option value="1">IDR — Rupiah Indonesia</option>
                    </select>
                </div>
                <div class="field">
                    <label for="to">Ke mata uang</label>
                    <select id="to">
                        <option value="1">IDR — Rupiah Indonesia</option>
                        @foreach ($rates as $r)
                            <option value="{{ $r['idr'] }}">{{ $r['code'] }} — {{ $r['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="convert-result">
                <span class="muted">Hasil konversi</span>
                <strong id="result">-</strong>
            </div>
        @else
            <div class="empty">Kalkulator tersedia setelah data kurs berhasil dimuat.</div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var amount = document.getElementById('amount');
        if (!amount) { return; }
        var from = document.getElementById('from');
        var to = document.getElementById('to');
        var result = document.getElementById('result');

        function fmt(n) {
            return n.toLocaleString('id-ID', { maximumFractionDigits: 2 });
        }
        function calc() {
            var value = parseFloat(amount.value) || 0;
            var idr = value * parseFloat(from.value);
            var out = idr / parseFloat(to.value);
            var unit = to.options[to.selectedIndex].text.split(' ')[0];
            result.textContent = fmt(out) + ' ' + unit;
        }
        [amount, from, to].forEach(function (el) {
            el.addEventListener('input', calc);
            el.addEventListener('change', calc);
        });
        calc();
    })();
</script>
@endpush
