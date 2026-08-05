@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Insurance Claim</h1>
      <p class="ax-page-head__subtitle">Ubah informasi klaim asuransi.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('insurance-claims.update', $claim) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="booking_id">Booking <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="booking_id" id="booking_id" class="ax-input @error('booking_id') ax-input--invalid @enderror" required>
            @foreach($bookings ?? [] as $booking)
              <option value="{{ $booking->id }}" {{ old('booking_id', $claim->booking_id) == $booking->id ? 'selected' : '' }}>{{ $booking->no_booking }}</option>
            @endforeach
          </select>
          @error('booking_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="unit_id">Unit <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="unit_id" id="unit_id" class="ax-input @error('unit_id') ax-input--invalid @enderror" required>
            @foreach($units ?? [] as $unit)
              <option value="{{ $unit->id }}" {{ old('unit_id', $claim->unit_id) == $unit->id ? 'selected' : '' }}>{{ $unit->plat_nomor }}</option>
            @endforeach
          </select>
          @error('unit_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="policy_id">Policy ID</label>
          <select name="policy_id" id="policy_id" class="ax-input @error('policy_id') ax-input--invalid @enderror">
            <option value="">-- Pilih Policy (opsional) --</option>
            @foreach($policies ?? [] as $policy)
              <option value="{{ $policy->id }}" {{ old('policy_id', $claim->policy_id) == $policy->id ? 'selected' : '' }}>{{ $policy->no_policy }}</option>
            @endforeach
          </select>
          @error('policy_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_kejadian">Tanggal Kejadian <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_kejadian" id="tgl_kejadian" class="ax-input @error('tgl_kejadian') ax-input--invalid @enderror" value="{{ old('tgl_kejadian', $claim->tgl_kejadian) }}" required>
          @error('tgl_kejadian')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="lokasi">Lokasi Kejadian <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="lokasi" id="lokasi" class="ax-input @error('lokasi') ax-input--invalid @enderror" value="{{ old('lokasi', $claim->lokasi) }}" required>
          @error('lokasi')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="deskripsi">Deskripsi <span style="color:var(--ax-danger-500);">*</span></label>
          <textarea name="deskripsi" id="deskripsi" class="ax-input @error('deskripsi') ax-input--invalid @enderror" rows="4" required>{{ old('deskripsi', $claim->deskripsi) }}</textarea>
          @error('deskripsi')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror" required>
            <option value="draft" {{ old('status', $claim->status) == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="submitted" {{ old('status', $claim->status) == 'submitted' ? 'selected' : '' }}>Submitted</option>
            <option value="survey" {{ old('status', $claim->status) == 'survey' ? 'selected' : '' }}>Survey</option>
            <option value="approved" {{ old('status', $claim->status) == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ old('status', $claim->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
            <option value="paid" {{ old('status', $claim->status) == 'paid' ? 'selected' : '' }}>Paid</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('insurance-claims.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
