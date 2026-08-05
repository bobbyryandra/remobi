@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Detail Booking Pricing</h1>
      <p class="ax-page-head__subtitle">Informasi pricing calculation.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('booking-pricing.edit', $pricing) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Pricing</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">No. Booking</td><td class="ax-table__td">{{ $pricing->booking->no_booking ?? '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Base Rate</td><td class="ax-table__td">Rp {{ number_format($pricing->base_rate, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Seasonal Multiplier</td><td class="ax-table__td">{{ $pricing->seasonal_multiplier }}x</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Promo Discount</td><td class="ax-table__td">Rp {{ number_format($pricing->promo_discount, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Corporate Rate</td><td class="ax-table__td">Rp {{ number_format($pricing->corporate_rate ?? 0, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Final Rate</td><td class="ax-table__td">Rp {{ number_format($pricing->final_rate, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">PPN (11%)</td><td class="ax-table__td">Rp {{ number_format($pricing->ppn, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;"><strong>Total</strong></td><td class="ax-table__td"><strong>Rp {{ number_format($pricing->total, 0, ',', '.') }}</strong></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Dibuat</td><td class="ax-table__td">{{ $pricing->created_at->format('d M Y H:i') }}</td></tr>
      </table></div>
    </div>
  </div>
</div>
@endsection
