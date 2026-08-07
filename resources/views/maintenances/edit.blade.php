@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Maintenance</h1>
      <p class="ax-page-head__subtitle">Ubah data maintenance.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('maintenances.update', $maintenance) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="unit_id">Unit <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="unit_id" id="unit_id" class="ax-input @error('unit_id') ax-input--invalid @enderror" required>
            @foreach($units as $u)
              <option value="{{ $u->id }}" {{ old('unit_id', $maintenance->unit_id) == $u->id ? 'selected' : '' }}>{{ $u->plat_nomor }} - {{ $u->merk }} {{ $u->model }}</option>
            @endforeach
          </select>
          @error('unit_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tipe">Tipe Maintenance <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror" required>
            <option value="service_rutin" {{ old('tipe', $maintenance->tipe) == 'service_rutin' ? 'selected' : '' }}>Service Rutin</option>
            <option value="perbaikan" {{ old('tipe', $maintenance->tipe) == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
            <option value="ganti_ban" {{ old('tipe', $maintenance->tipe) == 'ganti_ban' ? 'selected' : '' }}>Ganti Ban</option>
            <option value="ganti_accu" {{ old('tipe', $maintenance->tipe) == 'ganti_accu' ? 'selected' : '' }}>Ganti Accu</option>
            <option value="pajak" {{ old('tipe', $maintenance->tipe) == 'pajak' ? 'selected' : '' }}>Pajak</option>
            <option value="asuransi" {{ old('tipe', $maintenance->tipe) == 'asuransi' ? 'selected' : '' }}>Asuransi</option>
            <option value="lainnya" {{ old('tipe', $maintenance->tipe) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
          </select>
          @error('tipe')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="km_saat_ini">KM Saat Ini</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="km_saat_ini" id="km_saat_ini" class="ax-input @error('km_saat_ini') ax-input--invalid @enderror" value="{{ old('km_saat_ini', $maintenance->km_saat_ini) }}" min="0" x-format-number>
          @error('km_saat_ini')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="biaya">Biaya <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="biaya" id="biaya" class="ax-input @error('biaya') ax-input--invalid @enderror" value="{{ old('biaya', $maintenance->biaya) }}" required min="0" x-format-number>
          @error('biaya')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_service">Tanggal Service <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_service" id="tgl_service" class="ax-input @error('tgl_service') ax-input--invalid @enderror" value="{{ old('tgl_service', $maintenance->tgl_service) }}" required>
          @error('tgl_service')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="bengkel">Bengkel</label>
          <input type="text" name="bengkel" id="bengkel" class="ax-input @error('bengkel') ax-input--invalid @enderror" value="{{ old('bengkel', $maintenance->bengkel) }}" maxlength="255">
          @error('bengkel')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="nota_url">URL Nota</label>
          <input type="text" name="nota_url" id="nota_url" class="ax-input @error('nota_url') ax-input--invalid @enderror" value="{{ old('nota_url', $maintenance->nota_url) }}" maxlength="255">
          @error('nota_url')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="keterangan">Keterangan</label>
          <textarea name="keterangan" id="keterangan" class="ax-input @error('keterangan') ax-input--invalid @enderror" rows="3">{{ old('keterangan', $maintenance->keterangan) }}</textarea>
          @error('keterangan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('maintenances.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
