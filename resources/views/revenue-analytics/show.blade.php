@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Revenue Analytic</h1>
      <p class="ax-page-head__subtitle">{{ ucfirst($revenueAnalytic->category) }} — {{ \Carbon\Carbon::parse($revenueAnalytic->period_start)->format('M Y') }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('revenue-analytics.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Pendapatan</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Kategori</td><td class="ax-table__td">{{ ucfirst($revenueAnalytic->category) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Periode</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($revenueAnalytic->period_start)->format('d M Y') }} - {{ \Carbon\Carbon::parse($revenueAnalytic->period_end)->format('d M Y') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Revenue</td><td class="ax-table__td"><strong>Rp{{ number_format($revenueAnalytic->total_revenue, 0, ',', '.') }}</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Cost</td><td class="ax-table__td">Rp{{ number_format($revenueAnalytic->total_cost, 0, ',', '.') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Margin</td><td class="ax-table__td">Rp{{ number_format($revenueAnalytic->margin, 0, ',', '.') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Margin %</td><td class="ax-table__td">{{ number_format($revenueAnalytic->margin_percent, 1) }}%</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Booking Count</td><td class="ax-table__td">{{ $revenueAnalytic->booking_count }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection