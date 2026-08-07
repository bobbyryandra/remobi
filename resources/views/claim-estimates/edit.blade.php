@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Claim Estimate</h1>
      <p class="ax-page-head__subtitle">Ubah estimasi biaya klaim.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('claim-estimates.update', $estimate) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="claim_id">Claim <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="claim_id" id="claim_id" class="ax-input @error('claim_id') ax-input--invalid @enderror" required>
            @foreach($claims ?? [] as $claim)
              <option value="{{ $claim->id }}" {{ old('claim_id', $estimate->claim_id) == $claim->id ? 'selected' : '' }}>Claim #{{ $claim->id }}</option>
            @endforeach
          </select>
          @error('claim_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="item">Item <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="item" id="item" class="ax-input @error('item') ax-input--invalid @enderror" value="{{ old('item', $estimate->item) }}" required>
          @error('item')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="biaya">Biaya (Rp) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="biaya" id="biaya" class="ax-input @error('biaya') ax-input--invalid @enderror" value="{{ old('biaya', $estimate->biaya) }}" required x-format-number>
          @error('biaya')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="display:flex;align-items:center;gap:var(--ax-space-2);padding-top:var(--ax-space-6);">
          <input type="checkbox" name="approved" id="approved" class="ax-input" value="1" {{ old('approved', $estimate->approved) ? 'checked' : '' }}>
          <label class="ax-label" for="approved" style="margin:0;">Approved</label>
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('claim-estimates.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
