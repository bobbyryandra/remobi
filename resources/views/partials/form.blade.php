@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $title ?? 'Form' }}</h1>
      <p class="ax-page-head__subtitle">{{ $subtitle ?? '' }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ $action }}" method="POST" {{ isset($hasFile) && $hasFile ? 'enctype=multipart/form-data' : '' }}>
      @csrf
      @if($method ?? 'POST' !== 'GET')
        @method($method ?? 'POST')
      @endif

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        @foreach($fields as $field)
          <div style="{{ ($field['full_width'] ?? false) ? 'grid-column:1/-1;' : '' }}">
            <label class="ax-label" for="{{ $field['name'] }}">
              {{ $field['label'] }}
              @if($field['required'] ?? false)
                <span style="color:var(--ax-danger-500);">*</span>
              @endif
            </label>

            @if($field['type'] === 'select')
              <select name="{{ $field['name'] }}" id="{{ $field['name'] }}"
                class="ax-input @error($field['name']) ax-input--invalid @enderror"
                {{ ($field['required'] ?? false) ? 'required' : '' }}>
                <option value="">-- Pilih {{ $field['label'] }} --</option>
                @foreach($field['options'] as $optValue => $optLabel)
                  <option value="{{ $optValue }}" {{ old($field['name'], $field['value'] ?? '') == $optValue ? 'selected' : '' }}>
                    {{ $optLabel }}
                  </option>
                @endforeach
              </select>

            @elseif($field['type'] === 'textarea')
              <textarea name="{{ $field['name'] }}" id="{{ $field['name'] }}"
                class="ax-input @error($field['name']) ax-input--invalid @enderror"
                rows="{{ $field['rows'] ?? 3 }}"
                {{ ($field['required'] ?? false) ? 'required' : '' }}>{{ old($field['name'], $field['value'] ?? '') }}</textarea>

            @elseif($field['type'] === 'number')
              <input type="text" inputmode="numeric" pattern="[0-9.]*" step="{{ $field['step'] ?? '0.01' }}" min="{{ $field['min'] ?? '0' }}"
                name="{{ $field['name'] }}" id="{{ $field['name'] }}"
                class="ax-input @error($field['name']) ax-input--invalid @enderror"
                value="{{ old($field['name'], $field['value'] ?? '') }}"
                placeholder="{{ $field['placeholder'] ?? '' }}"
                {{ ($field['required'] ?? false) ? 'required' : '' }} x-format-number>

            @elseif($field['type'] === 'date')
              <input type="date"
                name="{{ $field['name'] }}" id="{{ $field['name'] }}"
                class="ax-input @error($field['name']) ax-input--invalid @enderror"
                value="{{ old($field['name'], $field['value'] ?? '') }}"
                {{ ($field['required'] ?? false) ? 'required' : '' }}>

            @elseif($field['type'] === 'checkbox')
              <div style="margin-top:8px;">
                <label class="ax-cluster" style="gap:8px;cursor:pointer;">
                  <input type="checkbox" name="{{ $field['name'] }}" value="1"
                    {{ old($field['name'], $field['value'] ?? false) ? 'checked' : '' }}>
                  <span style="font-size:var(--ax-text-sm);">{{ $field['label_checkbox'] ?? $field['label'] }}</span>
                </label>
              </div>

            @else
              <input type="{{ $field['type'] ?? 'text' }}"
                name="{{ $field['name'] }}" id="{{ $field['name'] }}"
                class="ax-input @error($field['name']) ax-input--invalid @enderror"
                value="{{ old($field['name'], $field['value'] ?? '') }}"
                placeholder="{{ $field['placeholder'] ?? '' }}"
                {{ ($field['required'] ?? false) ? 'required' : '' }}
                {{ isset($field['maxlength']) ? 'maxlength='.$field['maxlength'] : '' }}>
            @endif

            @error($field['name'])
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror

            @if(isset($field['help']))
              <div style="color:var(--ax-text-subtle);font-size:var(--ax-text-xs);margin-top:4px;">{{ $field['help'] }}</div>
            @endif
          </div>
        @endforeach
      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Simpan</span>
        </button>
        <a href="{{ $backRoute ?? url()->previous() }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
