@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Tambah Konflik Driver</h1>
      <p class="ax-page-head__subtitle">Input data konflik / masalah driver baru</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('driver-conflicts.index') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l14 0"/><path d="M12 5l-7 7l7 7"/></svg>
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <section class="ax-card ax-col--12" role="region" aria-label="Form konflik driver">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Form Konflik Driver</h2>
        <p class="ax-card__subtitle">Lengkapi data konflik driver</p>
      </div>
    </div>
    <div class="ax-card__body">
      <form action="{{ route('driver-conflicts.store') }}" method="POST">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

          <div style="grid-column:1/-1;">
            <label class="ax-label" for="driver_id">Driver <span style="color:var(--ax-danger-500);">*</span></label>
            <select name="driver_id" id="driver_id" class="ax-select @error('driver_id') ax-select--invalid @enderror" required>
              <option value="">-- Pilih Driver --</option>
              @foreach($drivers as $driver)
                <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                  {{ $driver->nama }} — {{ $driver->no_sim }}
                </option>
              @endforeach
            </select>
            @error('driver_id')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          <div>
            <label class="ax-label" for="conflict_type">Tipe Konflik <span style="color:var(--ax-danger-500);">*</span></label>
            <select name="conflict_type" id="conflict_type" class="ax-select @error('conflict_type') ax-select--invalid @enderror" required>
              <option value="">-- Pilih Tipe --</option>
              <option value="double_booking" {{ old('conflict_type') == 'double_booking' ? 'selected' : '' }}>Double Booking</option>
              <option value="license_expired" {{ old('conflict_type') == 'license_expired' ? 'selected' : '' }}>SIM Expired</option>
              <option value="blacklisted" {{ old('conflict_type') == 'blacklisted' ? 'selected' : '' }}>Blacklisted</option>
              <option value="unavailable" {{ old('conflict_type') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
            </select>
            @error('conflict_type')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          <div>
            <label class="ax-label" for="resolved">Status</label>
            <select name="resolved" id="resolved" class="ax-select">
              <option value="0" selected>Pending</option>
              <option value="1">Resolved</option>
            </select>
          </div>

          <div style="grid-column:1/-1;">
            <label class="ax-label" for="description">Deskripsi <span style="color:var(--ax-danger-500);">*</span></label>
            <textarea name="description" id="description" rows="4" class="ax-input @error('description') ax-input--invalid @enderror" required placeholder="Jelaskan detail konflik...">{{ old('description') }}</textarea>
            @error('description')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

        </div>

        <div style="margin-top:var(--ax-space-5);display:flex;gap:var(--ax-space-3);justify-content:flex-end;">
          <a href="{{ route('driver-conflicts.index') }}" class="ax-btn ax-btn--secondary">Batal</a>
          <button type="submit" class="ax-btn ax-btn--primary">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
            <span class="ax-btn__label">Simpan</span>
          </button>
        </div>
      </form>
    </div>
  </section>
</div>
@endsection