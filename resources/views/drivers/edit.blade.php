@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Driver</h1>
      <p class="ax-page-head__subtitle">{{ $driver->nama }} — SIM: {{ $driver->no_sim }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('drivers.update', $driver) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div>
          <label class="ax-label" for="nama">Nama <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="nama" id="nama" class="ax-input @error('nama') ax-input--invalid @enderror"
            value="{{ old('nama', $driver->nama) }}" required>
          @error('nama')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="no_sim">No. SIM <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="no_sim" id="no_sim" class="ax-input @error('no_sim') ax-input--invalid @enderror"
            value="{{ old('no_sim', $driver->no_sim) }}" required>
          @error('no_sim')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="telp">Telp</label>
          <input type="text" name="telp" id="telp" class="ax-input @error('telp') ax-input--invalid @enderror"
            value="{{ old('telp', $driver->telp) }}">
          @error('telp')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="shift">Shift</label>
          <select name="shift" id="shift" class="ax-input @error('shift') ax-input--invalid @enderror">
            <option value="">-- Pilih Shift --</option>
            <option value="pagi" {{ old('shift', $driver->shift) == 'pagi' ? 'selected' : '' }}>Pagi</option>
            <option value="malam" {{ old('shift', $driver->shift) == 'malam' ? 'selected' : '' }}>Malam</option>
            <option value="flexible" {{ old('shift', $driver->shift) == 'flexible' ? 'selected' : '' }}>Flexible</option>
          </select>
          @error('shift')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tarif_harian">Tarif Harian</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="tarif_harian" id="tarif_harian"
            class="ax-input @error('tarif_harian') ax-input--invalid @enderror"
            value="{{ old('tarif_harian', $driver->tarif_harian) }}" x-format-number>
          @error('tarif_harian')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tarif_overtime">Tarif Overtime</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="tarif_overtime" id="tarif_overtime"
            class="ax-input @error('tarif_overtime') ax-input--invalid @enderror"
            value="{{ old('tarif_overtime', $driver->tarif_overtime) }}" x-format-number>
          @error('tarif_overtime')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="status">Status</label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror">
            <option value="">-- Pilih Status --</option>
            <option value="aktif" {{ old('status', $driver->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="cuti" {{ old('status', $driver->status) == 'cuti' ? 'selected' : '' }}>Cuti</option>
            <option value="nonaktif" {{ old('status', $driver->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
          </select>
          @error('status')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="alamat">Alamat</label>
          <textarea name="alamat" id="alamat" class="ax-input @error('alamat') ax-input--invalid @enderror"
            rows="3">{{ old('alamat', $driver->alamat) }}</textarea>
          @error('alamat')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Update</span>
        </button>
        <a href="{{ route('drivers.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
