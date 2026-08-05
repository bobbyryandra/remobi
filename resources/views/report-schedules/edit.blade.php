@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Jadwal</h1>
      <p class="ax-page-head__subtitle">Ubah jadwal laporan.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('report-schedules.update', $reportSchedule) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="report_id">Laporan <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="report_id" id="report_id" class="ax-input @error('report_id') ax-input--invalid @enderror" required>
            @foreach($reports as $r)
              <option value="{{ $r->id }}" {{ old('report_id',$reportSchedule->report_id)==$r->id?'selected':'' }}>{{ $r->name }}</option>
            @endforeach
          </select>
          @error('report_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="frequency">Frekuensi <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="frequency" id="frequency" class="ax-input @error('frequency') ax-input--invalid @enderror" required>
            <option value="daily" {{ old('frequency',$reportSchedule->frequency)=='daily'?'selected':'' }}>Daily</option>
            <option value="weekly" {{ old('frequency',$reportSchedule->frequency)=='weekly'?'selected':'' }}>Weekly</option>
            <option value="monthly" {{ old('frequency',$reportSchedule->frequency)=='monthly'?'selected':'' }}>Monthly</option>
            <option value="quarterly" {{ old('frequency',$reportSchedule->frequency)=='quarterly'?'selected':'' }}>Quarterly</option>
            <option value="yearly" {{ old('frequency',$reportSchedule->frequency)=='yearly'?'selected':'' }}>Yearly</option>
          </select>
          @error('frequency')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="recipients">Penerima (JSON)</label>
          <input type="text" name="recipients" id="recipients" class="ax-input @error('recipients') ax-input--invalid @enderror" value="{{ old('recipients', $reportSchedule->recipients) }}">
          @error('recipients')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <div style="margin-top:24px;">
            <label class="ax-cluster" style="gap:8px;cursor:pointer;">
              <input type="checkbox" name="is_active" value="1" {{ old('is_active', $reportSchedule->is_active) ? 'checked' : '' }}>
              <span style="font-size:var(--ax-text-sm);">Aktif</span>
            </label>
          </div>
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('report-schedules.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection