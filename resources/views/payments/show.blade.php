@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Detail Pembayaran</h1>
      <p class="ax-page-head__subtitle">Booking: {{ $payment->booking->no_booking ?? '-' }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('payments.edit', $payment) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('payments.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Pembayaran</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Booking</td>
          <td><a href="{{ route('bookings.show', $payment->booking) }}">{{ $payment->booking->no_booking ?? '-' }}</a></td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Customer</td>
          <td>{{ $payment->booking->customer->nama ?? '-' }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tipe</td>
          <td>
            @php
              $pBadge = match($payment->tipe) {
                'dp' => 'warning',
                'pelunasan' => 'success',
                'denda' => 'danger',
                'extra' => 'info',
                'refund' => 'secondary',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $pBadge }}">{{ ucfirst($payment->tipe) }}</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Jumlah</td>
          <td><strong>Rp{{ number_format($payment->jumlah, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Metode</td>
          <td>{{ $payment->metode }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tgl Bayar</td>
          <td>{{ \Carbon\Carbon::parse($payment->tgl_bayar)->format('d M Y') }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Referensi</td>
          <td>{{ $payment->referensi ?? '-' }}</td>
        </tr>
        @if($payment->catatan)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Catatan</td>
          <td>{{ $payment->catatan }}</td>
        </tr>
        @endif
      </tbody>
    </table>
  </div>
</div>
@endsection
