@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Tambah Advanced Analytic</h1>
      <p class="ax-page-head__subtitle">Input data analytic metric baru</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('advanced-analytics.index') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--12">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <span class="ax-card__eyebrow">ANALYTIC</span>
        <h2 class="ax-card__title">Data Metric</h2>
      </div>
    </div>
    <div class="ax-card__body">
      <form method="POST" action="{{ route('advanced-analytics.store') }}">
        @csrf
        <div class="ax-field">
          <label class="ax-label" for="metric_name">Metric Name <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="metric_name" id="metric_name" class="ax-input @error('metric_name') ax-input--invalid @enderror" value="{{ old('metric_name') }}" required>
          @error('metric_name')<p class="ax-field__message ax-field__message--error">{{ $message }}</p>@enderror
        </div>
        <div class="ax-field">
          <label class="ax-label" for="metric_value">Metric Value <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="number" step="0.01" name="metric_value" id="metric_value" class="ax-input @error('metric_value') ax-input--invalid @enderror" value="{{ old('metric_value') }}" required x-format-number>
          @error('metric_value')<p class="ax-field__message ax-field__message--error">{{ $message }}</p>@enderror
        </div>
        <div class="ax-field">
          <label class="ax-label" for="period_start">Period Start <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="period_start" id="period_start" class="ax-input @error('period_start') ax-input--invalid @enderror" value="{{ old('period_start') }}" required>
          @error('period_start')<p class="ax-field__message ax-field__message--error">{{ $message }}</p>@enderror
        </div>
        <div class="ax-field">
          <label class="ax-label" for="period_end">Period End <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="period_end" id="period_end" class="ax-input @error('period_end') ax-input--invalid @enderror" value="{{ old('period_end') }}" required>
          @error('period_end')<p class="ax-field__message ax-field__message--error">{{ $message }}</p>@enderror
        </div>
        <div class="ax-field">
          <label class="ax-label" for="metadata">Metadata (JSON)</label>
          <textarea name="metadata" id="metadata" class="ax-input" rows="3" placeholder='{"key": "value"}'>{{ old('metadata') }}</textarea>
        </div>
        <div class="ax-cluster" style="margin-top:var(--ax-space-4);">
          <button type="submit" class="ax-btn ax-btn--primary">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
            <span class="ax-btn__label">Simpan</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@if(session('success'))
<div style="position:fixed;bottom:80px;right:20px;z-index:9999;">
  <div class="ax-alert ax-alert--success" role="note" style="margin:0;box-shadow:var(--ax-shadow-lg);">
    <span class="ax-alert__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg></span>
    <div class="ax-alert__content"><p class="ax-alert__message">{{ session('success') }}</p></div>
  </div>
</div>
@endif
@endsection