@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Settlement</h1>
      <p class="ax-page-head__subtitle">Ubah settlement vendor.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('vendor-settlements.update', $settlement) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="vendor_id">Vendor <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="vendor_id" id="vendor_id" class="ax-input @error('vendor_id') ax-input--invalid @enderror" required>
            @foreach($vendors as $v)
              <option value="{{ $v->id }}" {{ old('vendor_id',$settlement->vendor_id)==$v->id?'selected':'' }}>{{ $v->nama_perusahaan }}</option>
            @endforeach
          </select>
          @error('vendor_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="periode_type">Tipe Periode <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="periode_type" id="periode_type" class="ax-input @error('periode_type') ax-input--invalid @enderror" required>
            <option value="booking" {{ old('periode_type',$settlement->periode_type)=='booking'?'selected':'' }}>Per Booking</option>
            <option value="bulanan" {{ old('periode_type',$settlement->periode_type)=='bulanan'?'selected':'' }}>Bulanan</option>
          </select>
          @error('periode_type')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="periode_mulai">Periode Mulai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="periode_mulai" id="periode_mulai" class="ax-input @error('periode_mulai') ax-input--invalid @enderror" value="{{ old('periode_mulai', $settlement->periode_mulai) }}" required>
          @error('periode_mulai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="periode_selesai">Periode Selesai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="periode_selesai" id="periode_selesai" class="ax-input @error('periode_selesai') ax-input--invalid @enderror" value="{{ old('periode_selesai', $settlement->periode_selesai) }}" required>
          @error('periode_selesai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total_hari">Total Hari <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="total_hari" id="total_hari" class="ax-input @error('total_hari') ax-input--invalid @enderror" value="{{ old('total_hari', $settlement->total_hari) }}" required min="0" x-format-number>
          @error('total_hari')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total_revenue">Total Revenue <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="total_revenue" id="total_revenue" class="ax-input @error('total_revenue') ax-input--invalid @enderror" value="{{ old('total_revenue', $settlement->total_revenue) }}" required min="0" x-format-number>
          @error('total_revenue')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total_vendor_cost">Vendor Cost <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="total_vendor_cost" id="total_vendor_cost" class="ax-input @error('total_vendor_cost') ax-input--invalid @enderror" value="{{ old('total_vendor_cost', $settlement->total_vendor_cost) }}" required min="0" x-format-number>
          @error('total_vendor_cost')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total_margin">Margin <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="total_margin" id="total_margin" class="ax-input @error('total_margin') ax-input--invalid @enderror" value="{{ old('total_margin', $settlement->total_margin) }}" required x-format-number>
          @error('total_margin')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror" required>
            <option value="outstanding" {{ old('status',$settlement->status)=='outstanding'?'selected':'' }}>Outstanding</option>
            <option value="paid" {{ old('status',$settlement->status)=='paid'?'selected':'' }}>Paid</option>
            <option value="partial" {{ old('status',$settlement->status)=='partial'?'selected':'' }}>Partial</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('vendor-settlements.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection