@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Periode Payroll</h1>
      <p class="ax-page-head__subtitle">Ubah periode penggajian.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('payroll-periods.update', $period) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="periode">Periode <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="periode" id="periode" class="ax-input @error('periode') ax-input--invalid @enderror" value="{{ old('periode', $period->periode) }}" required maxlength="7" placeholder="2026-07">
          @error('periode')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror" required>
            <option value="draft" {{ old('status', $period->status) == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="approved" {{ old('status', $period->status) == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="paid" {{ old('status', $period->status) == 'paid' ? 'selected' : '' }}>Paid</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_mulai">Tanggal Mulai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_mulai" id="tgl_mulai" class="ax-input @error('tgl_mulai') ax-input--invalid @enderror" value="{{ old('tgl_mulai', $period->tgl_mulai) }}" required>
          @error('tgl_mulai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_selesai">Tanggal Selesai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_selesai" id="tgl_selesai" class="ax-input @error('tgl_selesai') ax-input--invalid @enderror" value="{{ old('tgl_selesai', $period->tgl_selesai) }}" required>
          @error('tgl_selesai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_bayar">Tanggal Bayar</label>
          <input type="date" name="tgl_bayar" id="tgl_bayar" class="ax-input @error('tgl_bayar') ax-input--invalid @enderror" value="{{ old('tgl_bayar', $period->tgl_bayar) }}">
          @error('tgl_bayar')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="catatan">Catatan</label>
          <textarea name="catatan" id="catatan" class="ax-input @error('catatan') ax-input--invalid @enderror" rows="3">{{ old('catatan', $period->catatan) }}</textarea>
          @error('catatan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('payroll-periods.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
