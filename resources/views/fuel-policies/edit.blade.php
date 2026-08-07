@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Fuel Policy</h1>
      <p class="ax-page-head__subtitle">{{ $policy->booking->no_booking ?? '-' }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('fuel-policies.update', $policy) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="booking_id">Booking <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="booking_id" id="booking_id" class="ax-input @error('booking_id') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Booking --</option>
            @foreach($bookings as $booking)
              <option value="{{ $booking->id }}" {{ old('booking_id', $policy->booking_id) == $booking->id ? 'selected' : '' }}>
                {{ $booking->no_booking }} — {{ $booking->unit->plat_nomor ?? '-' }}
              </option>
            @endforeach
          </select>
          @error('booking_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="fuel_level_start">Fuel Level Start <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="fuel_level_start" id="fuel_level_start" class="ax-input @error('fuel_level_start') ax-input--invalid @enderror" required>
            <option value="">-- Pilih --</option>
            <option value="full" {{ old('fuel_level_start', $policy->fuel_level_start) == 'full' ? 'selected' : '' }}>Full</option>
            <option value="3/4" {{ old('fuel_level_start', $policy->fuel_level_start) == '3/4' ? 'selected' : '' }}>3/4</option>
            <option value="1/2" {{ old('fuel_level_start', $policy->fuel_level_start) == '1/2' ? 'selected' : '' }}>1/2</option>
            <option value="1/4" {{ old('fuel_level_start', $policy->fuel_level_start) == '1/4' ? 'selected' : '' }}>1/4</option>
            <option value="empty" {{ old('fuel_level_start', $policy->fuel_level_start) == 'empty' ? 'selected' : '' }}>Empty</option>
          </select>
          @error('fuel_level_start')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="fuel_level_end">Fuel Level End <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="fuel_level_end" id="fuel_level_end" class="ax-input @error('fuel_level_end') ax-input--invalid @enderror" required>
            <option value="">-- Pilih --</option>
            <option value="full" {{ old('fuel_level_end', $policy->fuel_level_end) == 'full' ? 'selected' : '' }}>Full</option>
            <option value="3/4" {{ old('fuel_level_end', $policy->fuel_level_end) == '3/4' ? 'selected' : '' }}>3/4</option>
            <option value="1/2" {{ old('fuel_level_end', $policy->fuel_level_end) == '1/2' ? 'selected' : '' }}>1/2</option>
            <option value="1/4" {{ old('fuel_level_end', $policy->fuel_level_end) == '1/4' ? 'selected' : '' }}>1/4</option>
            <option value="empty" {{ old('fuel_level_end', $policy->fuel_level_end) == 'empty' ? 'selected' : '' }}>Empty</option>
          </select>
          @error('fuel_level_end')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="fuel_charge">Fuel Charge (Rp)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="fuel_charge" id="fuel_charge" class="ax-input @error('fuel_charge') ax-input--invalid @enderror"
            value="{{ old('fuel_charge', $policy->fuel_charge) }}" x-format-number>
          @error('fuel_charge')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="fuel_price_per_liter">Harga per Liter (Rp)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="fuel_price_per_liter" id="fuel_price_per_liter" class="ax-input @error('fuel_price_per_liter') ax-input--invalid @enderror"
            value="{{ old('fuel_price_per_liter', $policy->fuel_price_per_liter) }}" x-format-number>
          @error('fuel_price_per_liter')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="notes">Catatan</label>
          <textarea name="notes" id="notes" class="ax-input @error('notes') ax-input--invalid @enderror"
            rows="3">{{ old('notes', $policy->notes) }}</textarea>
          @error('notes')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Update</span>
        </button>
        <a href="{{ route('fuel-policies.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
