@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Lead</h1>
      <p class="ax-page-head__subtitle">Ubah data prospek.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('crm-leads.update', $lead) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="nama">Nama <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="nama" id="nama" class="ax-input @error('nama') ax-input--invalid @enderror" value="{{ old('nama', $lead->nama) }}" required>
          @error('nama')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="telepon">Telepon</label>
          <input type="text" name="telepon" id="telepon" class="ax-input @error('telepon') ax-input--invalid @enderror" value="{{ old('telepon', $lead->telepon) }}" maxlength="20">
          @error('telepon')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="email">Email</label>
          <input type="email" name="email" id="email" class="ax-input @error('email') ax-input--invalid @enderror" value="{{ old('email', $lead->email) }}" maxlength="255">
          @error('email')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="perusahaan">Perusahaan</label>
          <input type="text" name="perusahaan" id="perusahaan" class="ax-input @error('perusahaan') ax-input--invalid @enderror" value="{{ old('perusahaan', $lead->perusahaan) }}" maxlength="255">
          @error('perusahaan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="sumber">Sumber <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="sumber" id="sumber" class="ax-input @error('sumber') ax-input--invalid @enderror" required>
            <option value="walk_in" {{ old('sumber', $lead->sumber) == 'walk_in' ? 'selected' : '' }}>Walk In</option>
            <option value="referral" {{ old('sumber', $lead->sumber) == 'referral' ? 'selected' : '' }}>Referral</option>
            <option value="telepon" {{ old('sumber', $lead->sumber) == 'telepon' ? 'selected' : '' }}>Telepon</option>
            <option value="whatsapp" {{ old('sumber', $lead->sumber) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
            <option value="instagram" {{ old('sumber', $lead->sumber) == 'instagram' ? 'selected' : '' }}>Instagram</option>
            <option value="website" {{ old('sumber', $lead->sumber) == 'website' ? 'selected' : '' }}>Website</option>
            <option value="lainnya" {{ old('sumber', $lead->sumber) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
          </select>
          @error('sumber')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="pipeline_stage">Pipeline Stage <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="pipeline_stage" id="pipeline_stage" class="ax-input @error('pipeline_stage') ax-input--invalid @enderror" required>
            @isset($stages)
              @foreach($stages as $value => $label)
                <option value="{{ $value }}" {{ old('pipeline_stage', $lead->pipeline_stage) == $value ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            @else
              <option value="prospect" {{ old('pipeline_stage', $lead->pipeline_stage) == 'prospect' ? 'selected' : '' }}>Prospect</option>
              <option value="qualified" {{ old('pipeline_stage', $lead->pipeline_stage) == 'qualified' ? 'selected' : '' }}>Qualified</option>
              <option value="quotation_sent" {{ old('pipeline_stage', $lead->pipeline_stage) == 'quotation_sent' ? 'selected' : '' }}>Quotation Sent</option>
              <option value="negotiation" {{ old('pipeline_stage', $lead->pipeline_stage) == 'negotiation' ? 'selected' : '' }}>Negotiation</option>
              <option value="deal" {{ old('pipeline_stage', $lead->pipeline_stage) == 'deal' ? 'selected' : '' }}>Deal</option>
              <option value="lost" {{ old('pipeline_stage', $lead->pipeline_stage) == 'lost' ? 'selected' : '' }}>Lost</option>
            @endisset
          </select>
          @error('pipeline_stage')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="estimasi_nilai">Estimasi Nilai</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="estimasi_nilai" id="estimasi_nilai" class="ax-input @error('estimasi_nilai') ax-input--invalid @enderror" value="{{ old('estimasi_nilai', $lead->estimasi_nilai ?? 0) }}" min="0" x-format-number>
          @error('estimasi_nilai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="kebutuhan">Kebutuhan</label>
          <textarea name="kebutuhan" id="kebutuhan" class="ax-input @error('kebutuhan') ax-input--invalid @enderror" rows="3">{{ old('kebutuhan', $lead->kebutuhan) }}</textarea>
          @error('kebutuhan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('crm-leads.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection