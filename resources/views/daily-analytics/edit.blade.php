@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Data Harian</h1>
      <p class="ax-page-head__subtitle">Ubah data performa harian.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('daily-analytics.update', $dailyAnalytic) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="date">Tanggal <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="date" id="date" class="ax-input @error('date') ax-input--invalid @enderror" value="{{ old('date', $dailyAnalytic->date) }}" required>
          @error('date')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total_revenue">Total Revenue</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="total_revenue" id="total_revenue" class="ax-input @error('total_revenue') ax-input--invalid @enderror" value="{{ old('total_revenue', $dailyAnalytic->total_revenue) }}" min="0" x-format-number>
          @error('total_revenue')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total_bookings">Total Booking</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="total_bookings" id="total_bookings" class="ax-input @error('total_bookings') ax-input--invalid @enderror" value="{{ old('total_bookings', $dailyAnalytic->total_bookings) }}" min="0" x-format-number>
          @error('total_bookings')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total_units_rented">Unit Rented</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="total_units_rented" id="total_units_rented" class="ax-input @error('total_units_rented') ax-input--invalid @enderror" value="{{ old('total_units_rented', $dailyAnalytic->total_units_rented) }}" min="0" x-format-number>
          @error('total_units_rented')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total_new_customers">Customer Baru</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="total_new_customers" id="total_new_customers" class="ax-input @error('total_new_customers') ax-input--invalid @enderror" value="{{ old('total_new_customers', $dailyAnalytic->total_new_customers) }}" min="0" x-format-number>
          @error('total_new_customers')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total_expenses">Total Expenses</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="total_expenses" id="total_expenses" class="ax-input @error('total_expenses') ax-input--invalid @enderror" value="{{ old('total_expenses', $dailyAnalytic->total_expenses) }}" min="0" x-format-number>
          @error('total_expenses')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total_vendor_cost">Vendor Cost</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="total_vendor_cost" id="total_vendor_cost" class="ax-input @error('total_vendor_cost') ax-input--invalid @enderror" value="{{ old('total_vendor_cost', $dailyAnalytic->total_vendor_cost) }}" min="0" x-format-number>
          @error('total_vendor_cost')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="net_profit">Net Profit</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="net_profit" id="net_profit" class="ax-input @error('net_profit') ax-input--invalid @enderror" value="{{ old('net_profit', $dailyAnalytic->net_profit) }}" x-format-number>
          @error('net_profit')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('daily-analytics.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection