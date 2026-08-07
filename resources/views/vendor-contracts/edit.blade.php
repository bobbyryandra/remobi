@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Kontrak Vendor</h1>
      <p class="ax-page-head__subtitle">Ubah kontrak vendor.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('vendor-contracts.update', $contract) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="vendor_id">Vendor <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="vendor_id" id="vendor_id" class="ax-input @error('vendor_id') ax-input--invalid @enderror" required>
            @foreach($vendors as $v)
              <option value="{{ $v->id }}" {{ old('vendor_id',$contract->vendor_id)==$v->id?'selected':'' }}>{{ $v->nama_perusahaan }}</option>
            @endforeach
          </select>
          @error('vendor_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="unit_id">Unit</label>
          <select name="unit_id" id="unit_id" class="ax-input @error('unit_id') ax-input--invalid @enderror">
            @foreach($units as $u)
              <option value="{{ $u->id }}" {{ old('unit_id',$contract->unit_id)==$u->id?'selected':'' }}>{{ $u->plat_nomor }} - {{ $u->merk }} {{ $u->model }}</option>
            @endforeach
          </select>
          @error('unit_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tanggal_mulai">Tanggal Mulai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="ax-input @error('tanggal_mulai') ax-input--invalid @enderror" value="{{ old('tanggal_mulai', $contract->tanggal_mulai) }}" required>
          @error('tanggal_mulai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tanggal_selesai">Tanggal Selesai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="ax-input @error('tanggal_selesai') ax-input--invalid @enderror" value="{{ old('tanggal_selesai', $contract->tanggal_selesai) }}" required>
          @error('tanggal_selesai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tipe_biaya">Tipe Biaya <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="tipe_biaya" id="tipe_biaya" class="ax-input @error('tipe_biaya') ax-input--invalid @enderror" required>
            <option value="persentase" {{ old('tipe_biaya',$contract->tipe_biaya)=='persentase'?'selected':'' }}>Persentase</option>
            <option value="fixed" {{ old('tipe_biaya',$contract->tipe_biaya)=='fixed'?'selected':'' }}>Fixed</option>
          </select>
          @error('tipe_biaya')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="nilai_biaya">Nilai Biaya <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="nilai_biaya" id="nilai_biaya" class="ax-input @error('nilai_biaya') ax-input--invalid @enderror" value="{{ old('nilai_biaya', $contract->nilai_biaya) }}" required min="0" x-format-number>
          @error('nilai_biaya')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="settlement_cycle">Siklus Settlement <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="settlement_cycle" id="settlement_cycle" class="ax-input @error('settlement_cycle') ax-input--invalid @enderror" required>
            <option value="per_booking" {{ old('settlement_cycle',$contract->settlement_cycle)=='per_booking'?'selected':'' }}>Per Booking</option>
            <option value="bulanan" {{ old('settlement_cycle',$contract->settlement_cycle)=='bulanan'?'selected':'' }}>Bulanan</option>
          </select>
          @error('settlement_cycle')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror" required>
            <option value="draft" {{ old('status',$contract->status)=='draft'?'selected':'' }}>Draft</option>
            <option value="aktif" {{ old('status',$contract->status)=='aktif'?'selected':'' }}>Aktif</option>
            <option value="berakhir" {{ old('status',$contract->status)=='berakhir'?'selected':'' }}>Berakhir</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <div style="margin-top:24px;">
            <label class="ax-cluster" style="gap:8px;cursor:pointer;">
              <input type="checkbox" name="with_driver" value="1" {{ old('with_driver', $contract->with_driver)?'checked':'' }}>
              <span style="font-size:var(--ax-text-sm);">Dengan Supir</span>
            </label>
          </div>
        </div>
        <div>
          <label class="ax-label" for="driver_cost_per_day">Biaya Supir/hari</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="driver_cost_per_day" id="driver_cost_per_day" class="ax-input @error('driver_cost_per_day') ax-input--invalid @enderror" value="{{ old('driver_cost_per_day', $contract->driver_cost_per_day) }}" min="0" x-format-number>
          @error('driver_cost_per_day')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('vendor-contracts.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection