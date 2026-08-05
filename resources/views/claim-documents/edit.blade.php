@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Claim Document</h1>
      <p class="ax-page-head__subtitle">Ubah dokumen klaim.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('claim-documents.update', $document) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="claim_id">Claim <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="claim_id" id="claim_id" class="ax-input @error('claim_id') ax-input--invalid @enderror" required>
            @foreach($claims ?? [] as $claim)
              <option value="{{ $claim->id }}" {{ old('claim_id', $document->claim_id) == $claim->id ? 'selected' : '' }}>Claim #{{ $claim->id }}</option>
            @endforeach
          </select>
          @error('claim_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tipe">Tipe Dokumen <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror" value="{{ old('tipe', $document->tipe) }}" required>
          @error('tipe')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="file_url">File URL <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="file_url" id="file_url" class="ax-input @error('file_url') ax-input--invalid @enderror" value="{{ old('file_url', $document->file_url) }}" required>
          @error('file_url')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('claim-documents.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
