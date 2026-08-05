@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Channel</h1>
      <p class="ax-page-head__subtitle">{{ $notificationChannel->name }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('notification-channels.update', $notificationChannel) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div>
          <label class="ax-label" for="name">Nama <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="name" id="name" class="ax-input @error('name') ax-input--invalid @enderror"
            value="{{ old('name', $notificationChannel->name) }}" required>
          @error('name')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="slug">Slug <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="slug" id="slug" class="ax-input @error('slug') ax-input--invalid @enderror"
            value="{{ old('slug', $notificationChannel->slug) }}" required>
          @error('slug')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <div style="margin-top:8px;">
            <label class="ax-cluster" style="gap:8px;cursor:pointer;">
              <input type="checkbox" name="is_active" value="1" {{ old('is_active', $notificationChannel->is_active) ? 'checked' : '' }}>
              <span style="font-size:var(--ax-text-sm);">Aktif</span>
            </label>
          </div>
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Update</span>
        </button>
        <a href="{{ route('notification-channels.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection