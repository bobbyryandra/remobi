@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Pembayaran</h1>
      <p class="ax-page-head__subtitle">Booking: {{ $payment->booking->no_booking ?? '-' }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('payments.update', $payment) }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div>
          <label class="ax-label" for="booking_id">Booking <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="booking_id" id="booking_id" class="ax-input @error('booking_id') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Booking --</option>
            @foreach($bookings as $booking)
              <option value="{{ $booking->id }}" {{ old('booking_id', $payment->booking_id) == $booking->id ? 'selected' : '' }}>
                {{ $booking->no_booking }} — {{ $booking->customer->nama ?? '-' }}
              </option>
            @endforeach
          </select>
          @error('booking_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tipe">Tipe Pembayaran</label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror">
            <option value="">-- Pilih Tipe --</option>
            <option value="dp" {{ old('tipe', $payment->tipe) == 'dp' ? 'selected' : '' }}>DP</option>
            <option value="pelunasan" {{ old('tipe', $payment->tipe) == 'pelunasan' ? 'selected' : '' }}>Pelunasan</option>
            <option value="denda" {{ old('tipe', $payment->tipe) == 'denda' ? 'selected' : '' }}>Denda</option>
            <option value="extra" {{ old('tipe', $payment->tipe) == 'extra' ? 'selected' : '' }}>Extra</option>
            <option value="refund" {{ old('tipe', $payment->tipe) == 'refund' ? 'selected' : '' }}>Refund</option>
          </select>
          @error('tipe')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="jumlah">Jumlah <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="jumlah" id="jumlah"
            class="ax-input @error('jumlah') ax-input--invalid @enderror"
            value="{{ old('jumlah', $payment->jumlah) }}" required x-format-number>
          @error('jumlah')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="metode">Metode Pembayaran</label>
          <select name="metode" id="metode" class="ax-input @error('metode') ax-input--invalid @enderror">
            <option value="">-- Pilih Metode --</option>
            <option value="tunai" {{ old('metode', $payment->metode) == 'tunai' ? 'selected' : '' }}>Tunai</option>
            <option value="transfer" {{ old('metode', $payment->metode) == 'transfer' ? 'selected' : '' }}>Transfer</option>
            <option value="kartu" {{ old('metode', $payment->metode) == 'kartu' ? 'selected' : '' }}>Kartu</option>
            <option value="qris" {{ old('metode', $payment->metode) == 'qris' ? 'selected' : '' }}>QRIS</option>
          </select>
          @error('metode')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tgl_bayar">Tgl Bayar</label>
          <input type="date" name="tgl_bayar" id="tgl_bayar"
            class="ax-input @error('tgl_bayar') ax-input--invalid @enderror"
            value="{{ old('tgl_bayar', $payment->tgl_bayar ? $payment->tgl_bayar->format('Y-m-d') : '') }}">
          @error('tgl_bayar')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="referensi">Referensi</label>
          <input type="text" name="referensi" id="referensi" class="ax-input @error('referensi') ax-input--invalid @enderror"
            value="{{ old('referensi', $payment->referensi) }}">
          @error('referensi')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="catatan">Catatan</label>
          <textarea name="catatan" id="catatan" class="ax-input @error('catatan') ax-input--invalid @enderror"
            rows="3">{{ old('catatan', $payment->catatan) }}</textarea>
          @error('catatan')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Update</span>
        </button>
        <a href="{{ route('payments.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
