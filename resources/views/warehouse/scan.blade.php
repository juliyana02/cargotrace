@extends('layouts.app')

@section('title', 'Catat Paket')

@section('content')
<div class="scan-layout">
    <div class="card">
        <div class="card-head">
            <div>
                <h3>Catat Pergerakan Paket</h3>
                <p>Masukkan nomor resi, pilih lokasi dan aksi. Pelanggan akan menerima notifikasi otomatis.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('warehouse.scan.store') }}">
            @csrf
            <div class="form-grid one">
                <div class="field">
                    <label for="shipment_no">Nomor Resi</label>
                    <input id="shipment_no" type="text" name="shipment_no" value="{{ old('shipment_no', request('resi')) }}" placeholder="Contoh: SHP-2026-000001" autocomplete="off" required>
                    @error('shipment_no')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field">
                    <label for="location_id">Lokasi Pencatatan</label>
                    <select id="location_id" name="location_id" required>
                        <option value="">— Pilih lokasi gudang / hub —</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc->id }}" @selected((string) old('location_id') === (string) $loc->id)>{{ $loc->name }} ({{ $loc->type_label }}, {{ $loc->city }})</option>
                        @endforeach
                    </select>
                    @error('location_id')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field">
                    <label for="action">Aksi</label>
                    <select id="action" name="action" required>
                        <option value="">— Pilih aksi —</option>
                        @foreach ($actions as $key => $a)
                            <option value="{{ $key }}" @selected(old('action') === $key)>{{ $a['label'] }}</option>
                        @endforeach
                    </select>
                    @error('action')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field">
                    <label for="note">Catatan (opsional)</label>
                    <input id="note" type="text" name="note" value="{{ old('note') }}" placeholder="Contoh: kemasan dalam kondisi baik">
                    @error('note')<small class="field-error">{{ $message }}</small>@enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('warehouse.dashboard') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary"><x-icon name="check" :size="16" /> Simpan Pencatatan</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Panduan Aksi</h3>
                <p>Pilih aksi yang sesuai kondisi paket</p>
            </div>
        </div>
        <ul class="guide">
            <li><strong>Terima paket di gudang asal</strong><span>Untuk paket baru yang diserahkan pelanggan. Status tetap Diproses.</span></li>
            <li><strong>Paket tiba di hub transit</strong><span>Untuk paket yang singgah di hub atau pelabuhan perantara.</span></li>
            <li><strong>Keluarkan paket dari gudang</strong><span>Paket siap diantar kurir. Status menjadi Dalam Perjalanan.</span></li>
            <li><strong>Tahan paket</strong><span>Jika ada kendala di gudang. Status menjadi Terlambat dan admin diberi tahu.</span></li>
        </ul>
    </div>
</div>
@endsection
