@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Blacklist</h1>
      <p class="ax-page-head__subtitle">Ubah data blacklist.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('blacklist-references.update', $reference) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="no_ktp">No. KTP <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="no_ktp" id="no_ktp" class="ax-input @error('no_ktp') ax-input--invalid @enderror" value="{{ old('no_ktp', $reference->no_ktp) }}" required maxlength="32">
          @error('no_ktp')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="no_sim">No. SIM</label>
          <input type="text" name="no_sim" id="no_sim" class="ax-input @error('no_sim') ax-input--invalid @enderror" value="{{ old('no_sim', $reference->no_sim) }}" maxlength="32">
          @error('no_sim')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="nama">Nama <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="nama" id="nama" class="ax-input @error('nama') ax-input--invalid @enderror" value="{{ old('nama', $reference->nama) }}" required maxlength="255">
          @error('nama')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="reason">Alasan <span style="color:var(--ax-danger-500);">*</span></label>
          <textarea name="reason" id="reason" class="ax-input @error('reason') ax-input--invalid @enderror" required rows="3">{{ old('reason', $reference->reason) }}</textarea>
          @error('reason')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('blacklist-references.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection