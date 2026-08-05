@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Tambah Blacklist</h1>
      <p class="ax-page-head__subtitle">Masukkan customer ke daftar hitam.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('blacklist-references.index') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l14 0"/><path d="M12 5l-7 7l7 7"/></svg>
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <section class="ax-card ax-col--12" role="region" aria-label="Form blacklist">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <span class="ax-card__eyebrow">CUSTOMER</span>
        <h2 class="ax-card__title">Form Blacklist</h2>
        <p class="ax-card__subtitle">Lengkapi data customer bermasalah</p>
      </div>
    </div>
    <div class="ax-card__body">
      <form action="{{ route('blacklist-references.store') }}" method="POST">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

          <div>
            <label class="ax-label" for="no_ktp">No. KTP <span style="color:var(--ax-danger-500);">*</span></label>
            <input type="text" name="no_ktp" id="no_ktp" class="ax-input @error('no_ktp') ax-input--invalid @enderror" value="{{ old('no_ktp') }}" required maxlength="32" placeholder="Contoh: 3214567890123456">
            @error('no_ktp')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          <div>
            <label class="ax-label" for="no_sim">No. SIM</label>
            <input type="text" name="no_sim" id="no_sim" class="ax-input @error('no_sim') ax-input--invalid @enderror" value="{{ old('no_sim') }}" maxlength="32" placeholder="Opsional">
            @error('no_sim')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          <div>
            <label class="ax-label" for="nama">Nama <span style="color:var(--ax-danger-500);">*</span></label>
            <input type="text" name="nama" id="nama" class="ax-input @error('nama') ax-input--invalid @enderror" value="{{ old('nama') }}" required maxlength="255" placeholder="Nama lengkap customer">
            @error('nama')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          <div style="grid-column:1/-1;">
            <label class="ax-label" for="reason">Alasan Blacklist <span style="color:var(--ax-danger-500);">*</span></label>
            <textarea name="reason" id="reason" class="ax-input @error('reason') ax-input--invalid @enderror" required rows="4" placeholder="Jelaskan alasan masuk daftar hitam...">{{ old('reason') }}</textarea>
            @error('reason')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

        </div>

        <div style="margin-top:var(--ax-space-5);display:flex;gap:var(--ax-space-3);justify-content:flex-end;">
          <a href="{{ route('blacklist-references.index') }}" class="ax-btn ax-btn--secondary">Batal</a>
          <button type="submit" class="ax-btn ax-btn--primary">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
            <span class="ax-btn__label">Simpan</span>
          </button>
        </div>
      </form>
    </div>
  </section>
</div>
@endsection