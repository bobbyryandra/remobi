@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Inspeksi</h1>
      <p class="ax-page-head__subtitle">Ubah data inspeksi.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('inspections.update', $inspection) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="booking_id">Booking <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="booking_id" id="booking_id" class="ax-input @error('booking_id') ax-input--invalid @enderror" required>
            @foreach($bookings as $b)
              <option value="{{ $b->id }}" {{ old('booking_id', $inspection->booking_id) == $b->id ? 'selected' : '' }}>{{ $b->no_booking }} - {{ $b->customer->nama ?? '' }}</option>
            @endforeach
          </select>
          @error('booking_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tipe">Tipe Inspeksi <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror" required>
            <option value="awal" {{ old('tipe', $inspection->tipe) == 'awal' ? 'selected' : '' }}>Awal (Serah Terima)</option>
            <option value="akhir" {{ old('tipe', $inspection->tipe) == 'akhir' ? 'selected' : '' }}>Akhir (Pengembalian)</option>
          </select>
          @error('tipe')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="km">KM <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="km" id="km" class="ax-input @error('km') ax-input--invalid @enderror" value="{{ old('km', $inspection->km) }}" required min="0" x-format-number>
          @error('km')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="bbm_liter">BBM (Liter)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="bbm_liter" id="bbm_liter" class="ax-input @error('bbm_liter') ax-input--invalid @enderror" value="{{ old('bbm_liter', $inspection->bbm_liter) }}" min="0" x-format-number>
          @error('bbm_liter')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="fuel_policy">Fuel Policy <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="fuel_policy" id="fuel_policy" class="ax-input @error('fuel_policy') ax-input--invalid @enderror" required>
            <option value="full_to_full" {{ old('fuel_policy', $inspection->fuel_policy) == 'full_to_full' ? 'selected' : '' }}>Full to Full</option>
            <option value="bayar_pemakaian" {{ old('fuel_policy', $inspection->fuel_policy) == 'bayar_pemakaian' ? 'selected' : '' }}>Bayar Pemakaian</option>
          </select>
          @error('fuel_policy')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="fuel_denda">Denda BBM</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="fuel_denda" id="fuel_denda" class="ax-input @error('fuel_denda') ax-input--invalid @enderror" value="{{ old('fuel_denda', $inspection->fuel_denda) }}" min="0" x-format-number>
          @error('fuel_denda')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="kondisi_notes">Catatan Kondisi</label>
          <textarea name="kondisi_notes" id="kondisi_notes" class="ax-input @error('kondisi_notes') ax-input--invalid @enderror" rows="4">{{ old('kondisi_notes', $inspection->kondisi_notes) }}</textarea>
          @error('kondisi_notes')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('inspections.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
