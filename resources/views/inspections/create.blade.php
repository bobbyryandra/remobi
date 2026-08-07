@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Buat Inspeksi</h1>
      <p class="ax-page-head__subtitle">Catat inspeksi awal/akhir unit.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('inspections.index') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l14 0"/><path d="M12 5l-7 7l7 7"/></svg>
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <section class="ax-card ax-col--12" role="region" aria-label="Form inspeksi">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <span class="ax-card__eyebrow">OPERASIONAL</span>
        <h2 class="ax-card__title">Form Inspeksi Unit</h2>
        <p class="ax-card__subtitle">Lengkapi data inspeksi kendaraan</p>
      </div>
    </div>
    <div class="ax-card__body">
      <form action="{{ route('inspections.store') }}" method="POST">
        @csrf

        {{-- Section: Booking & Tipe --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);margin-bottom:var(--ax-space-5);">
          <div>
            <label class="ax-label" for="booking_id">Booking <span style="color:var(--ax-danger-500);">*</span></label>
            <select name="booking_id" id="booking_id" class="ax-select @error('booking_id') ax-select--invalid @enderror" required>
              <option value="">-- Pilih Booking --</option>
              @foreach($bookings as $b)
                <option value="{{ $b->id }}" {{ old('booking_id') == $b->id ? 'selected' : '' }}>
                  {{ $b->no_booking }} - {{ $b->customer->nama ?? '-' }} ({{ $b->unit->plat_nomor ?? '-' }})
                </option>
              @endforeach
            </select>
            @error('booking_id')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          <div>
            <label class="ax-label" for="tipe">Tipe Inspeksi <span style="color:var(--ax-danger-500);">*</span></label>
            <select name="tipe" id="tipe" class="ax-select @error('tipe') ax-select--invalid @enderror" required>
              <option value="awal" {{ old('tipe') == 'awal' ? 'selected' : '' }}>Awal (Serah Terima)</option>
              <option value="akhir" {{ old('tipe') == 'akhir' ? 'selected' : '' }}>Akhir (Pengembalian)</option>
            </select>
            @error('tipe')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          <div>
            <label class="ax-label" for="status">Status Inspeksi <span style="color:var(--ax-danger-500);">*</span></label>
            <select name="status" id="status" class="ax-select @error('status') ax-select--invalid @enderror" required>
              <option value="lulus" {{ old('status') == 'lulus' ? 'selected' : '' }}>Lulus</option>
              <option value="perlu_perbaikan" {{ old('status') == 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
              <option value="gagal" {{ old('status') == 'gagal' ? 'selected' : '' }}>Gagal</option>
            </select>
            @error('status')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>
        </div>

        {{-- Section: Kondisi Kendaraan --}}
        <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-sm);color:var(--ax-text-strong);margin-bottom:var(--ax-space-3);text-transform:uppercase;letter-spacing:0.05em;">Kondisi Kendaraan</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);margin-bottom:var(--ax-space-5);">
          <div>
            <label class="ax-label" for="km">KM (Kilometer) <span style="color:var(--ax-danger-500);">*</span></label>
            <input type="text" inputmode="numeric" pattern="[0-9.]*" name="km" id="km" class="ax-input @error('km') ax-input--invalid @enderror" value="{{ old('km') }}" required min="0" placeholder="Contoh: 15000" x-format-number>
            @error('km')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          <div>
            <label class="ax-label" for="bbm_liter">BBM (Liter)</label>
            <input type="text" inputmode="numeric" pattern="[0-9.]*" name="bbm_liter" id="bbm_liter" class="ax-input @error('bbm_liter') ax-input--invalid @enderror" value="{{ old('bbm_liter') }}" min="0" placeholder="Contoh: 30" x-format-number>
            @error('bbm_liter')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>
        </div>

        {{-- Section: Fuel Policy --}}
        <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-sm);color:var(--ax-text-strong);margin-bottom:var(--ax-space-3);text-transform:uppercase;letter-spacing:0.05em;">Kebijakan BBM</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);margin-bottom:var(--ax-space-5);">
          <div>
            <label class="ax-label" for="fuel_policy">Fuel Policy <span style="color:var(--ax-danger-500);">*</span></label>
            <select name="fuel_policy" id="fuel_policy" class="ax-select @error('fuel_policy') ax-select--invalid @enderror" required>
              <option value="full_to_full" {{ old('fuel_policy') == 'full_to_full' ? 'selected' : '' }}>Full to Full (Isi penuh kembali penuh)</option>
              <option value="bayar_pemakaian" {{ old('fuel_policy') == 'bayar_pemakaian' ? 'selected' : '' }}>Bayar Pemakaian</option>
            </select>
            @error('fuel_policy')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          <div>
            <label class="ax-label" for="fuel_denda">Denda BBM (Rp)</label>
            <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="fuel_denda" id="fuel_denda" class="ax-input @error('fuel_denda') ax-input--invalid @enderror" value="{{ old('fuel_denda') }}" min="0" placeholder="Opsional" x-format-number>
            @error('fuel_denda')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>
        </div>

        {{-- Section: Catatan --}}
        <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-sm);color:var(--ax-text-strong);margin-bottom:var(--ax-space-3);text-transform:uppercase;letter-spacing:0.05em;">Catatan</h3>
        <div style="margin-bottom:var(--ax-space-5);">
          <label class="ax-label" for="kondisi_notes">Catatan Kondisi Kendaraan</label>
          <textarea name="kondisi_notes" id="kondisi_notes" class="ax-input @error('kondisi_notes') ax-input--invalid @enderror" rows="4" placeholder="Catat kondisi bodi, interior, mesin, dll.">{{ old('kondisi_notes') }}</textarea>
          @error('kondisi_notes')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:var(--ax-space-3);justify-content:flex-end;padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
          <a href="{{ route('inspections.index') }}" class="ax-btn ax-btn--secondary">Batal</a>
          <button type="submit" class="ax-btn ax-btn--primary">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
            <span class="ax-btn__label">Simpan Inspeksi</span>
          </button>
        </div>
      </form>
    </div>
  </section>
</div>
@endsection