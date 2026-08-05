@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Data {{ $dailyAnalytic->date->format('d M Y') }}</h1>
      <p class="ax-page-head__subtitle">Detail performa bisnis harian.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('daily-analytics.edit', $dailyAnalytic) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>
<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Ringkasan</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Tanggal</td><td class="ax-table__td"><strong>{{ $dailyAnalytic->date->format('d M Y') }}</strong></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Revenue</td><td class="ax-table__td">Rp{{ number_format($dailyAnalytic->total_revenue, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Booking</td><td class="ax-table__td">{{ $dailyAnalytic->total_bookings }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Unit Rented</td><td class="ax-table__td">{{ $dailyAnalytic->total_units_rented }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Customer Baru</td><td class="ax-table__td">{{ $dailyAnalytic->total_new_customers }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Expenses</td><td class="ax-table__td">Rp{{ number_format($dailyAnalytic->total_expenses, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Vendor Cost</td><td class="ax-table__td">Rp{{ number_format($dailyAnalytic->total_vendor_cost, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;border-top:2px solid var(--ax-border);">Net Profit</td><td class="ax-table__td" style="border-top:2px solid var(--ax-border);"><strong>Rp{{ number_format($dailyAnalytic->net_profit, 0, ',', '.') }}</strong></td></tr>
      </table></div>
    </div>
  </div>
</div>
@endsection