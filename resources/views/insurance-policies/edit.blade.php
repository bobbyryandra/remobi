@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Insurance Policy</h1>
      <p class="ax-page-head__subtitle">{{ $policy->unit->plat_nomor ?? '-' }} — {{ $policy->policy_number }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('insurance-policies.update', $policy) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div>
          <label class="ax-label" for="unit_id">Unit <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="unit_id" id="unit_id" class="ax-input @error('unit_id') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Unit --</option>
            @foreach($units as $unit)
              <option value="{{ $unit->id }}" {{ old('unit_id', $policy->unit_id) == $unit->id ? 'selected' : '' }}>
                {{ $unit->plat_nomor }} — {{ $unit->merk }} {{ $unit->model }}
              </option>
            @endforeach
          </select>
          @error('unit_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="policy_number">Policy Number <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="policy_number" id="policy_number" class="ax-input @error('policy_number') ax-input--invalid @enderror"
            value="{{ old('policy_number', $policy->policy_number) }}" required>
          @error('policy_number')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="provider">Provider <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="provider" id="provider" class="ax-input @error('provider') ax-input--invalid @enderror"
            value="{{ old('provider', $policy->provider) }}" required>
          @error('provider')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="coverage_type">Coverage Type <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="coverage_type" id="coverage_type" class="ax-input @error('coverage_type') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Coverage --</option>
            <option value="comprehensive" {{ old('coverage_type', $policy->coverage_type) == 'comprehensive' ? 'selected' : '' }}>Comprehensive</option>
            <option value="third_party" {{ old('coverage_type', $policy->coverage_type) == 'third_party' ? 'selected' : '' }}>Third Party</option>
            <option value="liability" {{ old('coverage_type', $policy->coverage_type) == 'liability' ? 'selected' : '' }}>Liability</option>
            <option value="collision" {{ old('coverage_type', $policy->coverage_type) == 'collision' ? 'selected' : '' }}>Collision</option>
          </select>
          @error('coverage_type')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="status">Status</label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror">
            <option value="">-- Pilih Status --</option>
            <option value="active" {{ old('status', $policy->status) == 'active' ? 'selected' : '' }}>Active</option>
            <option value="expired" {{ old('status', $policy->status) == 'expired' ? 'selected' : '' }}>Expired</option>
            <option value="pending" {{ old('status', $policy->status) == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="cancelled" {{ old('status', $policy->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
          </select>
          @error('status')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="valid_until">Valid Until <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="valid_until" id="valid_until" class="ax-input @error('valid_until') ax-input--invalid @enderror"
            value="{{ old('valid_until', \Carbon\Carbon::parse($policy->valid_until)->format('Y-m-d')) }}" required>
          @error('valid_until')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="premium_amount">Premi (Rp)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="premium_amount" id="premium_amount" class="ax-input @error('premium_amount') ax-input--invalid @enderror"
            value="{{ old('premium_amount', $policy->premium_amount) }}" x-format-number>
          @error('premium_amount')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="deductible">Deductible / Francais (Rp)</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="deductible" id="deductible" class="ax-input @error('deductible') ax-input--invalid @enderror"
            value="{{ old('deductible', $policy->deductible) }}" x-format-number>
          @error('deductible')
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
        <a href="{{ route('insurance-policies.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
