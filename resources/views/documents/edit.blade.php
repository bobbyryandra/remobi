@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Dokumen</h1>
      <p class="ax-page-head__subtitle">Ubah data dokumen.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('documents.update', $document) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="booking_id">Booking <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="booking_id" id="booking_id" class="ax-input @error('booking_id') ax-input--invalid @enderror" required>
            @foreach($bookings as $b)
              <option value="{{ $b->id }}" {{ old('booking_id', $document->booking_id) == $b->id ? 'selected' : '' }}>{{ $b->no_booking }} - {{ $b->customer->nama ?? '' }}</option>
            @endforeach
          </select>
          @error('booking_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tipe">Tipe Dokumen <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror" required>
            <option value="ktp" {{ old('tipe', $document->tipe) == 'ktp' ? 'selected' : '' }}>KTP</option>
            <option value="sim" {{ old('tipe', $document->tipe) == 'sim' ? 'selected' : '' }}>SIM</option>
            <option value="kontrak" {{ old('tipe', $document->tipe) == 'kontrak' ? 'selected' : '' }}>Kontrak</option>
            <option value="foto_unit" {{ old('tipe', $document->tipe) == 'foto_unit' ? 'selected' : '' }}>Foto Unit</option>
            <option value="jaminan" {{ old('tipe', $document->tipe) == 'jaminan' ? 'selected' : '' }}>Jaminan</option>
            <option value="lainnya" {{ old('tipe', $document->tipe) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
          </select>
          @error('tipe')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="original_name">Nama File <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="original_name" id="original_name" class="ax-input @error('original_name') ax-input--invalid @enderror" value="{{ old('original_name', $document->original_name) }}" required maxlength="255">
          @error('original_name')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="file_url">URL File <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="file_url" id="file_url" class="ax-input @error('file_url') ax-input--invalid @enderror" value="{{ old('file_url', $document->file_url) }}" required maxlength="255">
          @error('file_url')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="catatan">Catatan</label>
          <textarea name="catatan" id="catatan" class="ax-input @error('catatan') ax-input--invalid @enderror" rows="3">{{ old('catatan', $document->catatan) }}</textarea>
          @error('catatan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('documents.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
