@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Driver Conflict</h1>
      <p class="ax-page-head__subtitle">{{ $conflict->driver->nama ?? '-' }} — {{ str_replace('_', ' ', ucfirst($conflict->conflict_type)) }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('driver-conflicts.update', $conflict) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="driver_id">Driver <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="driver_id" id="driver_id" class="ax-input @error('driver_id') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Driver --</option>
            @foreach($drivers as $driver)
              <option value="{{ $driver->id }}" {{ old('driver_id', $conflict->driver_id) == $driver->id ? 'selected' : '' }}>
                {{ $driver->nama }} — {{ $driver->no_sim }}
              </option>
            @endforeach
          </select>
          @error('driver_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="conflict_type">Tipe Konflik <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="conflict_type" id="conflict_type" class="ax-input @error('conflict_type') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="attendance" {{ old('conflict_type', $conflict->conflict_type) == 'attendance' ? 'selected' : '' }}>Attendance</option>
            <option value="performance" {{ old('conflict_type', $conflict->conflict_type) == 'performance' ? 'selected' : '' }}>Performance</option>
            <option value="behavior" {{ old('conflict_type', $conflict->conflict_type) == 'behavior' ? 'selected' : '' }}>Behavior</option>
            <option value="policy" {{ old('conflict_type', $conflict->conflict_type) == 'policy' ? 'selected' : '' }}>Policy Violation</option>
            <option value="customer_complaint" {{ old('conflict_type', $conflict->conflict_type) == 'customer_complaint' ? 'selected' : '' }}>Customer Complaint</option>
          </select>
          @error('conflict_type')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="severity">Severity</label>
          <select name="severity" id="severity" class="ax-input @error('severity') ax-input--invalid @enderror">
            <option value="">-- Pilih Severity --</option>
            <option value="low" {{ old('severity', $conflict->severity) == 'low' ? 'selected' : '' }}>Low</option>
            <option value="medium" {{ old('severity', $conflict->severity) == 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="high" {{ old('severity', $conflict->severity) == 'high' ? 'selected' : '' }}>High</option>
            <option value="critical" {{ old('severity', $conflict->severity) == 'critical' ? 'selected' : '' }}>Critical</option>
          </select>
          @error('severity')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="description">Deskripsi <span style="color:var(--ax-danger-500);">*</span></label>
          <textarea name="description" id="description" class="ax-input @error('description') ax-input--invalid @enderror"
            rows="4" required>{{ old('description', $conflict->description) }}</textarea>
          @error('description')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="resolution_notes">Catatan Resolusi</label>
          <textarea name="resolution_notes" id="resolution_notes" class="ax-input @error('resolution_notes') ax-input--invalid @enderror"
            rows="3">{{ old('resolution_notes', $conflict->resolution_notes) }}</textarea>
          @error('resolution_notes')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="resolved">Status</label>
          <select name="resolved" id="resolved" class="ax-input @error('resolved') ax-input--invalid @enderror">
            <option value="0" {{ old('resolved', $conflict->resolved) == 0 ? 'selected' : '' }}>Pending</option>
            <option value="1" {{ old('resolved', $conflict->resolved) == 1 ? 'selected' : '' }}>Resolved</option>
          </select>
          @error('resolved')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Update</span>
        </button>
        <a href="{{ route('driver-conflicts.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
