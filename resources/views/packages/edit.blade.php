@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Paket</h1>
      <p class="ax-page-head__subtitle">{{ $package->nama }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('packages.update', $package) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div>
          <label class="ax-label" for="nama">Nama Paket <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="nama" id="nama" class="ax-input @error('nama') ax-input--invalid @enderror"
            value="{{ old('nama', $package->nama) }}" required>
          @error('nama')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tipe">Tipe</label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror">
            <option value="">-- Pilih Tipe --</option>
            <option value="harian" {{ old('tipe', $package->tipe) == 'harian' ? 'selected' : '' }}>Harian</option>
            <option value="mingguan" {{ old('tipe', $package->tipe) == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
            <option value="bulanan" {{ old('tipe', $package->tipe) == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
            <option value="tahunan" {{ old('tipe', $package->tipe) == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
          </select>
          @error('tipe')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="jenis">Jenis</label>
          <select name="jenis" id="jenis" class="ax-input @error('jenis') ax-input--invalid @enderror">
            <option value="">-- Pilih Jenis --</option>
            <option value="lepas_kunci" {{ old('jenis', $package->jenis) == 'lepas_kunci' ? 'selected' : '' }}>Lepas Kunci</option>
            <option value="dengan_supir" {{ old('jenis', $package->jenis) == 'dengan_supir' ? 'selected' : '' }}>Dengan Supir</option>
          </select>
          @error('jenis')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tarif">Tarif <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="tarif" id="tarif"
            class="ax-input @error('tarif') ax-input--invalid @enderror"
            value="{{ old('tarif', $package->tarif) }}" x-format-numberrequired>
          @error('tarif')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="min_hari">Min. Hari</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="1" min="0" name="min_hari" id="min_hari"
            class="ax-input @error('min_hari') ax-input--invalid @enderror"
            value="{{ old('min_hari', $package->min_hari) }}" x-format-number>
          @error('min_hari')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="max_km">Max KM</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="1" min="0" name="max_km" id="max_km"
            class="ax-input @error('max_km') ax-input--invalid @enderror"
            value="{{ old('max_km', $package->max_km) }}" x-format-number>
          @error('max_km')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="denda_km_lebih">Denda KM Lebih</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="denda_km_lebih" id="denda_km_lebih"
            class="ax-input @error('denda_km_lebih') ax-input--invalid @enderror"
            value="{{ old('denda_km_lebih', $package->denda_km_lebih) }}" x-format-number>
          @error('denda_km_lebih')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <div style="margin-top:24px;">
            <label class="ax-cluster" style="gap:8px;cursor:pointer;">
              <input type="checkbox" name="is_active" value="1" {{ old('is_active', $package->is_active) ? 'checked' : '' }}>
              <span style="font-size:var(--ax-text-sm);">Aktif</span>
            </label>
          </div>
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="keterangan">Keterangan</label>
          <textarea name="keterangan" id="keterangan" class="ax-input @error('keterangan') ax-input--invalid @enderror"
            rows="3">{{ old('keterangan', $package->keterangan) }}</textarea>
          @error('keterangan')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Update</span>
        </button>
        <a href="{{ route('packages.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
