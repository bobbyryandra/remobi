@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Followup</h1>
      <p class="ax-page-head__subtitle">Ubah data followup.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('crm-followups.update', $followup) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="lead_id">Lead <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="lead_id" id="lead_id" class="ax-input @error('lead_id') ax-input--invalid @enderror" required>
            @foreach($leads as $l)
              <option value="{{ $l->id }}" {{ old('lead_id', $followup->lead_id) == $l->id ? 'selected' : '' }}>{{ $l->nama }} ({{ $l->status }})</option>
            @endforeach
          </select>
          @error('lead_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tipe">Tipe <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror" required>
            <option value="telepon" {{ old('tipe', $followup->tipe) == 'telepon' ? 'selected' : '' }}>Telepon</option>
            <option value="whatsapp" {{ old('tipe', $followup->tipe) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
            <option value="email" {{ old('tipe', $followup->tipe) == 'email' ? 'selected' : '' }}>Email</option>
            <option value="visit" {{ old('tipe', $followup->tipe) == 'visit' ? 'selected' : '' }}>Visit</option>
            <option value="lainnya" {{ old('tipe', $followup->tipe) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
          </select>
          @error('tipe')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_followup">Tanggal Followup <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_followup" id="tgl_followup" class="ax-input @error('tgl_followup') ax-input--invalid @enderror" value="{{ old('tgl_followup', $followup->tgl_followup ? $followup->tgl_followup->format('Y-m-d') : '') }}" required>
          @error('tgl_followup')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="hasil">Hasil <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="hasil" id="hasil" class="ax-input @error('hasil') ax-input--invalid @enderror" required>
            <option value="positif" {{ old('hasil', $followup->hasil) == 'positif' ? 'selected' : '' }}>Positif</option>
            <option value="negatif" {{ old('hasil', $followup->hasil) == 'negatif' ? 'selected' : '' }}>Negatif</option>
            <option value="followup_lagi" {{ old('hasil', $followup->hasil) == 'followup_lagi' ? 'selected' : '' }}>Followup Lagi</option>
            <option value="deal" {{ old('hasil', $followup->hasil) == 'deal' ? 'selected' : '' }}>Deal</option>
          </select>
          @error('hasil')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_followup_berikutnya">Tanggal Followup Berikutnya</label>
          <input type="date" name="tgl_followup_berikutnya" id="tgl_followup_berikutnya" class="ax-input @error('tgl_followup_berikutnya') ax-input--invalid @enderror" value="{{ old('tgl_followup_berikutnya', $followup->tgl_followup_berikutnya ? $followup->tgl_followup_berikutnya->format('Y-m-d') : '') }}">
          @error('tgl_followup_berikutnya')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="catatan">Catatan <span style="color:var(--ax-danger-500);">*</span></label>
          <textarea name="catatan" id="catatan" class="ax-input @error('catatan') ax-input--invalid @enderror" rows="4" required>{{ old('catatan', $followup->catatan) }}</textarea>
          @error('catatan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('crm-followups.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection