@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Invoice</h1>
      <p class="ax-page-head__subtitle">Ubah invoice & PPN.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('invoices.update', $invoice) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="booking_id">Booking <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="booking_id" id="booking_id" class="ax-input @error('booking_id') ax-input--invalid @enderror" required>
            @foreach($bookings as $b)
              <option value="{{ $b->id }}" {{ old('booking_id',$invoice->booking_id)==$b->id?'selected':'' }}>{{ $b->no_booking }} - {{ $b->customer->nama ?? '' }}</option>
            @endforeach
          </select>
          @error('booking_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="no_invoice">No. Invoice <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="no_invoice" id="no_invoice" class="ax-input @error('no_invoice') ax-input--invalid @enderror" value="{{ old('no_invoice', $invoice->no_invoice) }}" required maxlength="50">
          @error('no_invoice')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="dpp">DPP <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="dpp" id="dpp" class="ax-input @error('dpp') ax-input--invalid @enderror" value="{{ old('dpp', $invoice->dpp) }}" required min="0" x-format-number>
          @error('dpp')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="ppn_rate">PPN Rate (%) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="ppn_rate" id="ppn_rate" class="ax-input @error('ppn_rate') ax-input--invalid @enderror" value="{{ old('ppn_rate', $invoice->ppn_rate) }}" required min="0" max="100" x-format-number>
          @error('ppn_rate')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="ppn_amount">PPN Amount <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="ppn_amount" id="ppn_amount" class="ax-input @error('ppn_amount') ax-input--invalid @enderror" value="{{ old('ppn_amount', $invoice->ppn_amount) }}" required min="0" x-format-number>
          @error('ppn_amount')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="total">Total <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="total" id="total" class="ax-input @error('total') ax-input--invalid @enderror" value="{{ old('total', $invoice->total) }}" required min="0" x-format-number>
          @error('total')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror" required>
            <option value="draft" {{ old('status',$invoice->status)=='draft'?'selected':'' }}>Draft</option>
            <option value="sent" {{ old('status',$invoice->status)=='sent'?'selected':'' }}>Sent</option>
            <option value="paid" {{ old('status',$invoice->status)=='paid'?'selected':'' }}>Paid</option>
            <option value="cancelled" {{ old('status',$invoice->status)=='cancelled'?'selected':'' }}>Cancelled</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="due_date">Jatuh Tempo</label>
          <input type="date" name="due_date" id="due_date" class="ax-input @error('due_date') ax-input--invalid @enderror" value="{{ old('due_date', $invoice->due_date) }}">
          @error('due_date')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('invoices.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection