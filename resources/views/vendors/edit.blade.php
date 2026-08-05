@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Vendor</h1>
      <p class="ax-page-head__subtitle">Ubah data vendor.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('vendors.update', $vendor) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="nama_perusahaan">Perusahaan <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="nama_perusahaan" id="nama_perusahaan" class="ax-input @error('nama_perusahaan') ax-input--invalid @enderror" value="{{ old('nama_perusahaan', $vendor->nama_perusahaan) }}" required maxlength="255">
          @error('nama_perusahaan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="npwp">NPWP</label>
          <input type="text" name="npwp" id="npwp" class="ax-input @error('npwp') ax-input--invalid @enderror" value="{{ old('npwp', $vendor->npwp) }}" maxlength="32">
          @error('npwp')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="kontak_person">Kontak Person</label>
          <input type="text" name="kontak_person" id="kontak_person" class="ax-input @error('kontak_person') ax-input--invalid @enderror" value="{{ old('kontak_person', $vendor->kontak_person) }}" maxlength="255">
          @error('kontak_person')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="telepon">Telepon</label>
          <input type="text" name="telepon" id="telepon" class="ax-input @error('telepon') ax-input--invalid @enderror" value="{{ old('telepon', $vendor->telepon) }}" maxlength="20">
          @error('telepon')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="email">Email</label>
          <input type="email" name="email" id="email" class="ax-input @error('email') ax-input--invalid @enderror" value="{{ old('email', $vendor->email) }}" maxlength="255">
          @error('email')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="bank_nama">Bank</label>
          <input type="text" name="bank_nama" id="bank_nama" class="ax-input @error('bank_nama') ax-input--invalid @enderror" value="{{ old('bank_nama', $vendor->bank_nama) }}" maxlength="100">
          @error('bank_nama')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="bank_rekening">No. Rekening</label>
          <input type="text" name="bank_rekening" id="bank_rekening" class="ax-input @error('bank_rekening') ax-input--invalid @enderror" value="{{ old('bank_rekening', $vendor->bank_rekening) }}" maxlength="50">
          @error('bank_rekening')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror" required>
            <option value="aktif" {{ old('status', $vendor->status)=='aktif'?'selected':'' }}>Aktif</option>
            <option value="nonaktif" {{ old('status', $vendor->status)=='nonaktif'?'selected':'' }}>Nonaktif</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('vendors.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection