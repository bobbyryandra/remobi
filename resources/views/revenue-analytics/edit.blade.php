@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Revenue Analytics</h1>
      <p class="ax-page-head__subtitle">{{ $analytic->period }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('revenue-analytics.update', $analytic) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="period">Periode <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="period" id="period" class="ax-input @error('period') ax-input--invalid @enderror"
            value="{{ old('period', $analytic->period) }}" required>
          @error('period')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="gross_revenue">Gross Revenue (Rp) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="gross_revenue" id="gross_revenue" class="ax-input @error('gross_revenue') ax-input--invalid @enderror"
            value="{{ old('gross_revenue', $analytic->gross_revenue) }}" x-format-numberrequired>
          @error('gross_revenue')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="ppn_total">PPN Total (Rp) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="ppn_total" id="ppn_total" class="ax-input @error('ppn_total') ax-input--invalid @enderror"
            value="{{ old('ppn_total', $analytic->ppn_total) }}" x-format-numberrequired>
          @error('ppn_total')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="vendor_costs">Vendor Costs (Rp)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="vendor_costs" id="vendor_costs" class="ax-input @error('vendor_costs') ax-input--invalid @enderror"
            value="{{ old('vendor_costs', $analytic->vendor_costs ?? 0) }}" x-format-number>
          @error('vendor_costs')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="payroll_costs">Payroll Costs (Rp)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="payroll_costs" id="payroll_costs" class="ax-input @error('payroll_costs') ax-input--invalid @enderror"
            value="{{ old('payroll_costs', $analytic->payroll_costs ?? 0) }}" x-format-number>
          @error('payroll_costs')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="maintenance_costs">Maintenance Costs (Rp)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="maintenance_costs" id="maintenance_costs" class="ax-input @error('maintenance_costs') ax-input--invalid @enderror"
            value="{{ old('maintenance_costs', $analytic->maintenance_costs ?? 0) }}" x-format-number>
          @error('maintenance_costs')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="other_costs">Other Costs (Rp)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="other_costs" id="other_costs" class="ax-input @error('other_costs') ax-input--invalid @enderror"
            value="{{ old('other_costs', $analytic->other_costs ?? 0) }}" x-format-number>
          @error('other_costs')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="notes">Catatan</label>
          <textarea name="notes" id="notes" class="ax-input @error('notes') ax-input--invalid @enderror"
            rows="3">{{ old('notes', $analytic->notes) }}</textarea>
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
        <a href="{{ route('revenue-analytics.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
