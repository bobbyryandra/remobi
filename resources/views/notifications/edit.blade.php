@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Notifikasi</h1>
      <p class="ax-page-head__subtitle">{{ $notification->title }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('notifications.update', $notification) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div>
          <label class="ax-label" for="type">Tipe <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="type" id="type" class="ax-input @error('type') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="booking_reminder" {{ old('type', $notification->type) == 'booking_reminder' ? 'selected' : '' }}>Booking Reminder</option>
            <option value="payment_due" {{ old('type', $notification->type) == 'payment_due' ? 'selected' : '' }}>Payment Due</option>
            <option value="maintenance_due" {{ old('type', $notification->type) == 'maintenance_due' ? 'selected' : '' }}>Maintenance Due</option>
            <option value="vendor_settlement" {{ old('type', $notification->type) == 'vendor_settlement' ? 'selected' : '' }}>Vendor Settlement</option>
            <option value="system" {{ old('type', $notification->type) == 'system' ? 'selected' : '' }}>System</option>
          </select>
          @error('type')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="title">Judul <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="title" id="title" class="ax-input @error('title') ax-input--invalid @enderror"
            value="{{ old('title', $notification->title) }}" required>
          @error('title')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="message">Pesan <span style="color:var(--ax-danger-500);">*</span></label>
          <textarea name="message" id="message" class="ax-input @error('message') ax-input--invalid @enderror"
            rows="4" required>{{ old('message', $notification->message) }}</textarea>
          @error('message')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Update</span>
        </button>
        <a href="{{ route('notifications.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection