@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Fuel Policy</h1>
      <p class="ax-page-head__subtitle">{{ $policy->booking->no_booking ?? '-' }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('fuel-policies.edit', $policy) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('fuel-policies.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Fuel Policy</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Booking</td><td class="ax-table__td"><a href="{{ route('bookings.show', $policy->booking) }}">{{ $policy->booking->no_booking ?? '-' }}</a></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Policy Type</td><td class="ax-table__td">{{ ucfirst(str_replace('_', ' ', $policy->policy_type)) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Full Tank At</td><td class="ax-table__td">{{ $policy->full_tank_at ?? '-' }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Return BBM</td><td class="ax-table__td">{{ $policy->return_bbm_liter ?? '-' }} liter</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Denda BBM</td><td class="ax-table__td"><strong>Rp{{ number_format($policy->denda_bbm ?? 0, 0, ',', '.') }}</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Harga/Liter</td><td class="ax-table__td">Rp{{ number_format($policy->harga_per_liter ?? 0, 0, ',', '.') }}</td></tr>
            @if($policy->notes)
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Catatan</td><td class="ax-table__td">{{ $policy->notes }}</td></tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection