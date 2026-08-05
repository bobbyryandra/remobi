@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Laporan</h1>
      <p class="ax-page-head__subtitle">Ubah laporan.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('reports.update', $report) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="name">Nama <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="name" id="name" class="ax-input @error('name') ax-input--invalid @enderror" value="{{ old('name', $report->name) }}" required maxlength="255">
          @error('name')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="type">Tipe <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="type" id="type" class="ax-input @error('type') ax-input--invalid @enderror" required>
            <option value="laba_rugi" {{ old('type',$report->type)=='laba_rugi'?'selected':'' }}>Laba Rugi</option>
            <option value="cashflow" {{ old('type',$report->type)=='cashflow'?'selected':'' }}>Cashflow</option>
            <option value="profit_unit" {{ old('type',$report->type)=='profit_unit'?'selected':'' }}>Profit per Unit</option>
            <option value="piutang" {{ old('type',$report->type)=='piutang'?'selected':'' }}>Piutang</option>
            <option value="ppn" {{ old('type',$report->type)=='ppn'?'selected':'' }}>PPN</option>
            <option value="vendor_payable" {{ old('type',$report->type)=='vendor_payable'?'selected':'' }}>Vendor Payable</option>
            <option value="custom" {{ old('type',$report->type)=='custom'?'selected':'' }}>Custom</option>
          </select>
          @error('type')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status</label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror">
            <option value="draft" {{ old('status',$report->status)=='draft'?'selected':'' }}>Draft</option>
            <option value="generated" {{ old('status',$report->status)=='generated'?'selected':'' }}>Generated</option>
            <option value="failed" {{ old('status',$report->status)=='failed'?'selected':'' }}>Failed</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('reports.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection