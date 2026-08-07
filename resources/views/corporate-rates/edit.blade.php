@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Corporate Rate</h1>
      <p class="ax-page-head__subtitle">Ubah rate khusus customer.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('corporate-rates.update', $rate) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="customer_id">Customer <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="customer_id" id="customer_id" class="ax-input @error('customer_id') ax-input--invalid @enderror" required>
            @foreach($customers ?? [] as $customer)
              <option value="{{ $customer->id }}" {{ old('customer_id', $rate->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->nama }}</option>
            @endforeach
          </select>
          @error('customer_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="unit_type">Unit Type <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="unit_type" id="unit_type" class="ax-input @error('unit_type') ax-input--invalid @enderror" value="{{ old('unit_type', $rate->unit_type) }}" required>
          @error('unit_type')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="rate_khusus">Rate Khusus (Rp) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="rate_khusus" id="rate_khusus" class="ax-input @error('rate_khusus') ax-input--invalid @enderror" value="{{ old('rate_khusus', $rate->rate_khusus) }}" required x-format-number>
          @error('rate_khusus')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="min_booking_per_bulan">Min Booking/Bulan <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="min_booking_per_bulan" id="min_booking_per_bulan" class="ax-input @error('min_booking_per_bulan') ax-input--invalid @enderror" value="{{ old('min_booking_per_bulan', $rate->min_booking_per_bulan) }}" required x-format-number>
          @error('min_booking_per_bulan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="credit_term">Credit Term <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="credit_term" id="credit_term" class="ax-input @error('credit_term') ax-input--invalid @enderror" value="{{ old('credit_term', $rate->credit_term) }}" required>
          @error('credit_term')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="display:flex;align-items:center;gap:var(--ax-space-2);padding-top:var(--ax-space-6);">
          <input type="checkbox" name="is_active" id="is_active" class="ax-input" value="1" {{ old('is_active', $rate->is_active) ? 'checked' : '' }}>
          <label class="ax-label" for="is_active" style="margin:0;">Active</label>
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('corporate-rates.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
