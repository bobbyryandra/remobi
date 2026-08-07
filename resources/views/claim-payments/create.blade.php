@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Tambah Claim Payment</h1>
      <p class="ax-page-head__subtitle">Input pembayaran klaim baru.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('claim-payments.store') }}" method="POST">
      @csrf
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="claim_id">Claim <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="claim_id" id="claim_id" class="ax-input @error('claim_id') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Claim --</option>
            @foreach($claims ?? [] as $claim)
              <option value="{{ $claim->id }}" {{ old('claim_id') == $claim->id ? 'selected' : '' }}>Claim #{{ $claim->id }}</option>
            @endforeach
          </select>
          @error('claim_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="amount">Amount (Rp) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="amount" id="amount" class="ax-input @error('amount') ax-input--invalid @enderror" value="{{ old('amount') }}" required x-format-number>
          @error('amount')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="paid_at">Tanggal Bayar <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="paid_at" id="paid_at" class="ax-input @error('paid_at') ax-input--invalid @enderror" value="{{ old('paid_at') }}" required>
          @error('paid_at')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="metode">Metode Pembayaran <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="metode" id="metode" class="ax-input @error('metode') ax-input--invalid @enderror" value="{{ old('metode', 'Transfer Bank') }}" required placeholder="e.g., Transfer Bank, Tunai">
          @error('metode')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Simpan</span>
        </button>
        <a href="{{ route('claim-payments.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
