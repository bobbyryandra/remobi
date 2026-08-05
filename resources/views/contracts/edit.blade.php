@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Kontrak</h1>
      <p class="ax-page-head__subtitle">Ubah data kontrak.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('contracts.update', $contract) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="booking_id">Booking <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="booking_id" id="booking_id" class="ax-input @error('booking_id') ax-input--invalid @enderror" required>
            @foreach($bookings as $b)
              <option value="{{ $b->id }}" {{ old('booking_id', $contract->booking_id) == $b->id ? 'selected' : '' }}>{{ $b->no_booking }} - {{ $b->customer->nama ?? '' }}</option>
            @endforeach
          </select>
          @error('booking_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="jenis_jaminan">Jenis Jaminan <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="jenis_jaminan" id="jenis_jaminan" class="ax-input @error('jenis_jaminan') ax-input--invalid @enderror" required>
            <option value="ktp" {{ old('jenis_jaminan', $contract->jenis_jaminan) == 'ktp' ? 'selected' : '' }}>KTP</option>
            <option value="bpkb" {{ old('jenis_jaminan', $contract->jenis_jaminan) == 'bpkb' ? 'selected' : '' }}>BPKB</option>
            <option value="deposit_tunai" {{ old('jenis_jaminan', $contract->jenis_jaminan) == 'deposit_tunai' ? 'selected' : '' }}>Deposit Tunai</option>
          </select>
          @error('jenis_jaminan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_mulai">Tanggal Mulai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_mulai" id="tgl_mulai" class="ax-input @error('tgl_mulai') ax-input--invalid @enderror" value="{{ old('tgl_mulai', $contract->tgl_mulai) }}" required>
          @error('tgl_mulai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_akhir">Tanggal Akhir <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_akhir" id="tgl_akhir" class="ax-input @error('tgl_akhir') ax-input--invalid @enderror" value="{{ old('tgl_akhir', $contract->tgl_akhir) }}" required>
          @error('tgl_akhir')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="nomor_jaminan">Nomor Jaminan</label>
          <input type="text" name="nomor_jaminan" id="nomor_jaminan" class="ax-input @error('nomor_jaminan') ax-input--invalid @enderror" value="{{ old('nomor_jaminan', $contract->nomor_jaminan) }}" maxlength="100">
          @error('nomor_jaminan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="syarat">Syarat & Ketentuan</label>
          <textarea name="syarat" id="syarat" class="ax-input @error('syarat') ax-input--invalid @enderror" rows="4">{{ old('syarat', $contract->syarat) }}</textarea>
          @error('syarat')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('contracts.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
