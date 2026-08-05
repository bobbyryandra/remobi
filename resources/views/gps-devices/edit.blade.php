@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit GPS Device</h1>
      <p class="ax-page-head__subtitle">{{ $gpsDevice->unit->plat_nomor ?? '-' }} — {{ $gpsDevice->device_id }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('gps-devices.update', $gpsDevice) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div>
          <label class="ax-label" for="unit_id">Unit <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="unit_id" id="unit_id" class="ax-input @error('unit_id') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Unit --</option>
            @foreach($units as $unit)
              <option value="{{ $unit->id }}" {{ old('unit_id', $gpsDevice->unit_id) == $unit->id ? 'selected' : '' }}>
                {{ $unit->plat_nomor }} — {{ $unit->merk }} {{ $unit->model }}
              </option>
            @endforeach
          </select>
          @error('unit_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="device_id">Device ID <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="device_id" id="device_id" class="ax-input @error('device_id') ax-input--invalid @enderror"
            value="{{ old('device_id', $gpsDevice->device_id) }}" required>
          @error('device_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="phone_number">Phone Number <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="phone_number" id="phone_number" class="ax-input @error('phone_number') ax-input--invalid @enderror"
            value="{{ old('phone_number', $gpsDevice->phone_number) }}">
          @error('phone_number')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="status">Status</label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror">
            <option value="">-- Pilih Status --</option>
            <option value="active" {{ old('status', $gpsDevice->status) == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $gpsDevice->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
            <option value="offline" {{ old('status', $gpsDevice->status) == 'offline' ? 'selected' : '' }}>Offline</option>
            <option value="maintenance" {{ old('status', $gpsDevice->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
          </select>
          @error('status')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="notes">Catatan</label>
          <textarea name="notes" id="notes" class="ax-input @error('notes') ax-input--invalid @enderror"
            rows="3">{{ old('notes', $gpsDevice->notes) }}</textarea>
          @error('notes')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Update</span>
        </button>
        <a href="{{ route('gps-devices.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
