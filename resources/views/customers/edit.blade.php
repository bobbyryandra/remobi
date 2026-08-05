@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Customer</h1>
      <p class="ax-page-head__subtitle">Ubah data customer.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('customers.update', $customer) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="nama">Nama <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="nama" id="nama" class="ax-input @error('nama') ax-input--invalid @enderror" value="{{ old('nama', $customer->nama) }}" required>
          @error('nama')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="no_ktp">No. KTP <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="no_ktp" id="no_ktp" class="ax-input @error('no_ktp') ax-input--invalid @enderror" value="{{ old('no_ktp', $customer->no_ktp) }}" required maxlength="32">
          @error('no_ktp')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="no_sim">No. SIM</label>
          <input type="text" name="no_sim" id="no_sim" class="ax-input @error('no_sim') ax-input--invalid @enderror" value="{{ old('no_sim', $customer->no_sim) }}" maxlength="32">
          @error('no_sim')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="telp">Telepon</label>
          <input type="text" name="telp" id="telp" class="ax-input @error('telp') ax-input--invalid @enderror" value="{{ old('telp', $customer->telp) }}" maxlength="20">
          @error('telp')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tipe">Tipe <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror" required>
            <option value="individual" {{ old('tipe', $customer->tipe) == 'individual' ? 'selected' : '' }}>Individual</option>
            <option value="perusahaan" {{ old('tipe', $customer->tipe) == 'perusahaan' ? 'selected' : '' }}>Perusahaan</option>
          </select>
          @error('tipe')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="perusahaan">Nama Perusahaan</label>
          <input type="text" name="perusahaan" id="perusahaan" class="ax-input @error('perusahaan') ax-input--invalid @enderror" value="{{ old('perusahaan', $customer->perusahaan) }}" maxlength="255">
          @error('perusahaan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="risk_score">Risk Score <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="risk_score" id="risk_score" class="ax-input @error('risk_score') ax-input--invalid @enderror" required>
            <option value="good" {{ old('risk_score', $customer->risk_score) == 'good' ? 'selected' : '' }}>Good</option>
            <option value="flagged" {{ old('risk_score', $customer->risk_score) == 'flagged' ? 'selected' : '' }}>Flagged</option>
            <option value="blacklist" {{ old('risk_score', $customer->risk_score) == 'blacklist' ? 'selected' : '' }}>Blacklist</option>
          </select>
          @error('risk_score')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="alamat">Alamat</label>
          <textarea name="alamat" id="alamat" class="ax-input @error('alamat') ax-input--invalid @enderror" rows="3">{{ old('alamat', $customer->alamat) }}</textarea>
          @error('alamat')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="risk_notes">Risk Notes</label>
          <textarea name="risk_notes" id="risk_notes" class="ax-input @error('risk_notes') ax-input--invalid @enderror" rows="2">{{ old('risk_notes', $customer->risk_notes) }}</textarea>
          @error('risk_notes')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('customers.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
