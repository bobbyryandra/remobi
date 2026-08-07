@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Unit</h1>
      <p class="ax-page-head__subtitle">{{ $unit->plat_nomor }} — {{ $unit->merk }} {{ $unit->model }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('units.update', $unit) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div>
          <label class="ax-label" for="plat_nomor">Plat Nomor <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="plat_nomor" id="plat_nomor" class="ax-input @error('plat_nomor') ax-input--invalid @enderror"
            value="{{ old('plat_nomor', $unit->plat_nomor) }}" required>
          @error('plat_nomor')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="merk">Merk</label>
          <input type="text" name="merk" id="merk" class="ax-input @error('merk') ax-input--invalid @enderror"
            value="{{ old('merk', $unit->merk) }}">
          @error('merk')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="model">Model</label>
          <input type="text" name="model" id="model" class="ax-input @error('model') ax-input--invalid @enderror"
            value="{{ old('model', $unit->model) }}">
          @error('model')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tahun">Tahun</label>
          <input type="text" name="tahun" id="tahun" class="ax-input @error('tahun') ax-input--invalid @enderror"
            value="{{ old('tahun', $unit->tahun) }}">
          @error('tahun')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="warna">Warna</label>
          <input type="text" name="warna" id="warna" class="ax-input @error('warna') ax-input--invalid @enderror"
            value="{{ old('warna', $unit->warna) }}">
          @error('warna')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="harga_perolehan">Harga Perolehan</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="harga_perolehan" id="harga_perolehan"
            class="ax-input @error('harga_perolehan') ax-input--invalid @enderror"
            value="{{ old('harga_perolehan', $unit->harga_perolehan) }}" x-format-number>
          @error('harga_perolehan')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="metode_beli">Metode Beli</label>
          <select name="metode_beli" id="metode_beli" class="ax-input @error('metode_beli') ax-input--invalid @enderror">
            <option value="">-- Pilih Metode Beli --</option>
            <option value="cash" {{ old('metode_beli', $unit->metode_beli) == 'cash' ? 'selected' : '' }}>Cash</option>
            <option value="kredit" {{ old('metode_beli', $unit->metode_beli) == 'kredit' ? 'selected' : '' }}>Kredit</option>
          </select>
          @error('metode_beli')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="ownership_type">Kepemilikan</label>
          <select name="ownership_type" id="ownership_type" class="ax-input @error('ownership_type') ax-input--invalid @enderror">
            <option value="">-- Pilih Kepemilikan --</option>
            <option value="owned" {{ old('ownership_type', $unit->ownership_type) == 'owned' ? 'selected' : '' }}>Milik Sendiri</option>
            <option value="vendor" {{ old('ownership_type', $unit->ownership_type) == 'vendor' ? 'selected' : '' }}>Vendor</option>
          </select>
          @error('ownership_type')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="status">Status</label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror">
            <option value="">-- Pilih Status --</option>
            <option value="available" {{ old('status', $unit->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
            <option value="rented" {{ old('status', $unit->status) == 'rented' ? 'selected' : '' }}>Disewa</option>
            <option value="maintenance" {{ old('status', $unit->status) == 'maintenance' ? 'selected' : '' }}>Perbaikan</option>
            <option value="retired" {{ old('status', $unit->status) == 'retired' ? 'selected' : '' }}>Pensiun</option>
            <option value="sold" {{ old('status', $unit->status) == 'sold' ? 'selected' : '' }}>Terjual</option>
          </select>
          @error('status')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="km_sekarang">KM Saat Ini</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="1" min="0" name="km_sekarang" id="km_sekarang"
            class="ax-input @error('km_sekarang') ax-input--invalid @enderror"
            value="{{ old('km_sekarang', $unit->km_sekarang) }}" x-format-number>
          @error('km_sekarang')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="stnk_expired_date">STNK Berakhir</label>
          <input type="date" name="stnk_expired_date" id="stnk_expired_date"
            class="ax-input @error('stnk_expired_date') ax-input--invalid @enderror"
            value="{{ old('stnk_expired_date', $unit->stnk_expired_date) }}">
          @error('stnk_expired_date')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="kir_expired_date">KIR Berakhir</label>
          <input type="date" name="kir_expired_date" id="kir_expired_date"
            class="ax-input @error('kir_expired_date') ax-input--invalid @enderror"
            value="{{ old('kir_expired_date', $unit->kir_expired_date) }}">
          @error('kir_expired_date')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Update</span>
        </button>
        <a href="{{ route('units.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
