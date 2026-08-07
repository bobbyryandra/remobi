@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Item Settlement</h1>
      <p class="ax-page-head__subtitle">Ubah item settlement vendor.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('vendor-settlement-items.update', $item) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="settlement_id">Settlement <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="settlement_id" id="settlement_id" class="ax-input @error('settlement_id') ax-input--invalid @enderror" required>
            @foreach($settlements as $s)
              <option value="{{ $s->id }}" {{ old('settlement_id',$item->settlement_id)==$s->id?'selected':'' }}>{{ $s->vendor->nama_perusahaan ?? '' }} ({{ $s->periode_type }})</option>
            @endforeach
          </select>
          @error('settlement_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="booking_id">Booking <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="booking_id" id="booking_id" class="ax-input @error('booking_id') ax-input--invalid @enderror" required>
            @foreach($bookings as $b)
              <option value="{{ $b->id }}" {{ old('booking_id',$item->booking_id)==$b->id?'selected':'' }}>{{ $b->no_booking }} - {{ $b->customer->nama ?? '' }}</option>
            @endforeach
          </select>
          @error('booking_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tanggal">Tanggal <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tanggal" id="tanggal" class="ax-input @error('tanggal') ax-input--invalid @enderror" value="{{ old('tanggal', $item->tanggal) }}" required>
          @error('tanggal')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="hari">Hari <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="hari" id="hari" class="ax-input @error('hari') ax-input--invalid @enderror" value="{{ old('hari', $item->hari) }}" required min="1" x-format-number>
          @error('hari')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tarif_sewa">Tarif Sewa <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="tarif_sewa" id="tarif_sewa" class="ax-input @error('tarif_sewa') ax-input--invalid @enderror" value="{{ old('tarif_sewa', $item->tarif_sewa) }}" required min="0" x-format-number>
          @error('tarif_sewa')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="vendor_cost">Vendor Cost <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="vendor_cost" id="vendor_cost" class="ax-input @error('vendor_cost') ax-input--invalid @enderror" value="{{ old('vendor_cost', $item->vendor_cost) }}" required min="0" x-format-number>
          @error('vendor_cost')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="margin">Margin <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="margin" id="margin" class="ax-input @error('margin') ax-input--invalid @enderror" value="{{ old('margin', $item->margin) }}" required x-format-number>
          @error('margin')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('vendor-settlement-items.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection