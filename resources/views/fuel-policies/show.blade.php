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

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Fuel Policy</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Booking</td>
          <td><a href="{{ route('bookings.show', $policy->booking) }}">{{ $policy->booking->no_booking ?? '-' }}</a></td>
        </tr>
        @if($policy->booking && $policy->booking->unit)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Unit</td>
          <td>{{ $policy->booking->unit->plat_nomor }}</td>
        </tr>
        @endif
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Fuel Level Start</td>
          <td>
            @php
              $fuelBadge = match($policy->fuel_level_start) {
                'full' => 'success',
                '3/4' => 'info',
                '1/2' => 'warning',
                '1/4' => 'warning',
                'empty' => 'danger',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $fuelBadge }}">{{ ucfirst($policy->fuel_level_start) }}</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Fuel Level End</td>
          <td>
            @php
              $fuelBadge = match($policy->fuel_level_end) {
                'full' => 'success',
                '3/4' => 'info',
                '1/2' => 'warning',
                '1/4' => 'warning',
                'empty' => 'danger',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $fuelBadge }}">{{ ucfirst($policy->fuel_level_end) }}</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Fuel Charge</td>
          <td>Rp{{ number_format($policy->fuel_charge, 0, ',', '.') }}</td>
        </tr>
        @if($policy->fuel_price_per_liter)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Harga per Liter</td>
          <td>Rp{{ number_format($policy->fuel_price_per_liter, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if($policy->notes)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Catatan</td>
          <td>{{ $policy->notes }}</td>
        </tr>
        @endif
      </tbody>
    </table>
  </div>
</div>
@endsection
