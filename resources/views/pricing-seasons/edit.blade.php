@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Pricing Season</h1>
      <p class="ax-page-head__subtitle">Ubah pricing season.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('pricing-seasons.update', $season) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="nama">Nama Season <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="nama" id="nama" class="ax-input @error('nama') ax-input--invalid @enderror" value="{{ old('nama', $season->nama) }}" required maxlength="255">
          @error('nama')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tanggal_mulai">Tanggal Mulai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="ax-input @error('tanggal_mulai') ax-input--invalid @enderror" value="{{ old('tanggal_mulai', $season->tanggal_mulai) }}" required>
          @error('tanggal_mulai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tanggal_selesai">Tanggal Selesai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="ax-input @error('tanggal_selesai') ax-input--invalid @enderror" value="{{ old('tanggal_selesai', $season->tanggal_selesai) }}" required>
          @error('tanggal_selesai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="multiplier">Multiplier <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="multiplier" id="multiplier" class="ax-input @error('multiplier') ax-input--invalid @enderror" value="{{ old('multiplier', $season->multiplier) }}" required min="0" x-format-number>
          @error('multiplier')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="unit_type_id">Unit Type</label>
          <select name="unit_type_id" id="unit_type_id" class="ax-input @error('unit_type_id') ax-input--invalid @enderror">
            <option value="">Semua Unit</option>
            @foreach($unitTypes as $ut)
              <option value="{{ $ut->id }}" {{ old('unit_type_id',$season->unit_type_id)==$ut->id?'selected':'' }}>{{ $ut->type_name }}</option>
            @endforeach
          </select>
          @error('unit_type_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <div style="margin-top:24px;">
            <label class="ax-cluster" style="gap:8px;cursor:pointer;">
              <input type="checkbox" name="is_active" value="1" {{ old('is_active', $season->is_active)?'checked':'' }}>
              <span style="font-size:var(--ax-text-sm);">Active</span>
            </label>
          </div>
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('pricing-seasons.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection