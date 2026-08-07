@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Tambah Utilization Report</h1>
      <p class="ax-page-head__subtitle">Input laporan utilisasi unit</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('utilization-reports.store') }}" method="POST">
      @csrf

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div>
          <label class="ax-label" for="unit_id">Unit <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="unit_id" id="unit_id" class="ax-input @error('unit_id') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Unit --</option>
            @foreach($units as $unit)
              <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                {{ $unit->plat_nomor }} — {{ $unit->merk }} {{ $unit->model }}
              </option>
            @endforeach
          </select>
          @error('unit_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="period">Periode <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="period" id="period" class="ax-input @error('period') ax-input--invalid @enderror"
            value="{{ old('period') }}" placeholder="Contoh: Januari 2025, Q1 2025" required>
          @error('period')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="total_days">Total Days <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" min="1" name="total_days" id="total_days" class="ax-input @error('total_days') ax-input--invalid @enderror"
            value="{{ old('total_days') }}" placeholder="0" required x-format-number>
          @error('total_days')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="booked_days">Booked Days <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" min="0" name="booked_days" id="booked_days" class="ax-input @error('booked_days') ax-input--invalid @enderror"
            value="{{ old('booked_days') }}" placeholder="0" required x-format-number>
          @error('booked_days')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="revenue_total">Revenue Total (Rp) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="revenue_total" id="revenue_total" class="ax-input @error('revenue_total') ax-input--invalid @enderror"
            value="{{ old('revenue_total') }}" placeholder="0" required x-format-number>
          @error('revenue_total')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="maintenance_days">Maintenance Days</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" min="0" name="maintenance_days" id="maintenance_days" class="ax-input @error('maintenance_days') ax-input--invalid @enderror"
            value="{{ old('maintenance_days') }}" placeholder="0" x-format-number>
          @error('maintenance_days')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="notes">Catatan</label>
          <textarea name="notes" id="notes" class="ax-input @error('notes') ax-input--invalid @enderror"
            rows="3" placeholder="Catatan tambahan">{{ old('notes') }}</textarea>
          @error('notes')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Simpan</span>
        </button>
        <a href="{{ route('utilization-reports.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
