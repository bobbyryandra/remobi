@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Laporan PPN</h1>
      <p class="ax-page-head__subtitle">Ubah laporan PPN.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('tax-reports.update', $report) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="periode">Periode <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="periode" id="periode" class="ax-input @error('periode') ax-input--invalid @enderror" value="{{ old('periode', $report->periode) }}" required maxlength="7" placeholder="YYYY-MM">
          @error('periode')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="ppn_keluaran">PPN Keluaran <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="ppn_keluaran" id="ppn_keluaran" class="ax-input @error('ppn_keluaran') ax-input--invalid @enderror" value="{{ old('ppn_keluaran', $report->ppn_keluaran) }}" required min="0" x-format-number>
          @error('ppn_keluaran')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="ppn_masukan">PPN Masukan <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="ppn_masukan" id="ppn_masukan" class="ax-input @error('ppn_masukan') ax-input--invalid @enderror" value="{{ old('ppn_masukan', $report->ppn_masukan) }}" required min="0" x-format-number>
          @error('ppn_masukan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror" required>
            <option value="draft" {{ old('status',$report->status)=='draft'?'selected':'' }}>Draft</option>
            <option value="submitted" {{ old('status',$report->status)=='submitted'?'selected':'' }}>Submitted</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('tax-reports.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection