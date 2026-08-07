@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Booking Pricing</h1>
      <p class="ax-page-head__subtitle">Ubah pricing calculation.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('booking-pricing.update', $pricing) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="booking_id">Booking <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="booking_id" id="booking_id" class="ax-input @error('booking_id') ax-input--invalid @enderror" required>
            @foreach($bookings ?? [] as $booking)
              <option value="{{ $booking->id }}" {{ old('booking_id', $pricing->booking_id) == $booking->id ? 'selected' : '' }}>{{ $booking->no_booking }}</option>
            @endforeach
          </select>
          @error('booking_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="base_rate">Base Rate (Rp) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="base_rate" id="base_rate" class="ax-input @error('base_rate') ax-input--invalid @enderror" value="{{ old('base_rate', $pricing->base_rate) }}" required x-format-number>
          @error('base_rate')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="seasonal_multiplier">Seasonal Multiplier <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="seasonal_multiplier" id="seasonal_multiplier" class="ax-input @error('seasonal_multiplier') ax-input--invalid @enderror" value="{{ old('seasonal_multiplier', $pricing->seasonal_multiplier) }}" required x-format-number>
          @error('seasonal_multiplier')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="promo_discount">Promo Discount (Rp)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="promo_discount" id="promo_discount" class="ax-input @error('promo_discount') ax-input--invalid @enderror" value="{{ old('promo_discount', $pricing->promo_discount) }}" x-format-number>
          @error('promo_discount')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="corporate_rate">Corporate Rate (Rp)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="corporate_rate" id="corporate_rate" class="ax-input @error('corporate_rate') ax-input--invalid @enderror" value="{{ old('corporate_rate', $pricing->corporate_rate) }}" x-format-number>
          @error('corporate_rate')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="final_rate">Final Rate (Rp) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="final_rate" id="final_rate" class="ax-input @error('final_rate') ax-input--invalid @enderror" value="{{ old('final_rate', $pricing->final_rate) }}" required x-format-number>
          @error('final_rate')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="ppn">PPN (Rp) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="ppn" id="ppn" class="ax-input @error('ppn') ax-input--invalid @enderror" value="{{ old('ppn', $pricing->ppn) }}" required x-format-number>
          @error('ppn')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total">Total (Rp) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="total" id="total" class="ax-input @error('total') ax-input--invalid @enderror" value="{{ old('total', $pricing->total) }}" required x-format-number>
          @error('total')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('booking-pricing.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
