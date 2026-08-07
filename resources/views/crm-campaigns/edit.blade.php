@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Campaign</h1>
      <p class="ax-page-head__subtitle">Ubah campaign marketing.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('crm-campaigns.update', $campaign) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="nama">Nama Campaign <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="nama" id="nama" class="ax-input @error('nama') ax-input--invalid @enderror" value="{{ old('nama', $campaign->nama) }}" required>
          @error('nama')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tipe">Tipe <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror" required>
            <option value="promo" {{ old('tipe', $campaign->tipe) == 'promo' ? 'selected' : '' }}>Promo</option>
            <option value="event" {{ old('tipe', $campaign->tipe) == 'event' ? 'selected' : '' }}>Event</option>
            <option value="email" {{ old('tipe', $campaign->tipe) == 'email' ? 'selected' : '' }}>Email</option>
            <option value="whatsapp" {{ old('tipe', $campaign->tipe) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
            <option value="telepon" {{ old('tipe', $campaign->tipe) == 'telepon' ? 'selected' : '' }}>Telepon</option>
            <option value="lainnya" {{ old('tipe', $campaign->tipe) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
          </select>
          @error('tipe')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_mulai">Tanggal Mulai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_mulai" id="tgl_mulai" class="ax-input @error('tgl_mulai') ax-input--invalid @enderror" value="{{ old('tgl_mulai', $campaign->tgl_mulai ? $campaign->tgl_mulai->format('Y-m-d') : '') }}" required>
          @error('tgl_mulai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_selesai">Tanggal Selesai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_selesai" id="tgl_selesai" class="ax-input @error('tgl_selesai') ax-input--invalid @enderror" value="{{ old('tgl_selesai', $campaign->tgl_selesai ? $campaign->tgl_selesai->format('Y-m-d') : '') }}" required>
          @error('tgl_selesai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="anggaran">Anggaran</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="anggaran" id="anggaran" class="ax-input @error('anggaran') ax-input--invalid @enderror" value="{{ old('anggaran', $campaign->anggaran ?? 0) }}" min="0" x-format-number>
          @error('anggaran')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="target_leads">Target Leads</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="target_leads" id="target_leads" class="ax-input @error('target_leads') ax-input--invalid @enderror" value="{{ old('target_leads', $campaign->target_leads ?? 0) }}" min="0" x-format-number>
          @error('target_leads')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror" required>
            <option value="draft" {{ old('status', $campaign->status) == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="aktif" {{ old('status', $campaign->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="selesai" {{ old('status', $campaign->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="dibatalkan" {{ old('status', $campaign->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="deskripsi">Deskripsi</label>
          <textarea name="deskripsi" id="deskripsi" class="ax-input @error('deskripsi') ax-input--invalid @enderror" rows="4">{{ old('deskripsi', $campaign->deskripsi) }}</textarea>
          @error('deskripsi')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('crm-campaigns.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection