@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Revenue Analytics</h1>
      <p class="ax-page-head__subtitle">{{ $analytic->period }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('revenue-analytics.edit', $analytic) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('revenue-analytics.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Ringkasan Revenue</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Periode</td>
          <td>{{ $analytic->period }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Gross Revenue</td>
          <td><strong style="font-size:1.25em;">Rp{{ number_format($analytic->gross_revenue, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">PPN Total</td>
          <td>Rp{{ number_format($analytic->ppn_total, 0, ',', '.') }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Total Costs</td>
          <td>Rp{{ number_format($analytic->costs, 0, ',', '.') }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Net Revenue</td>
          <td><strong style="font-size:1.25em;color:var(--ax-primary);">Rp{{ number_format($analytic->net_revenue, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Margin Percent</td>
          <td>
            @php
              $marginBadge = $analytic->margin_percent >= 30 ? 'success' : ($analytic->margin_percent >= 15 ? 'warning' : 'danger');
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $marginBadge }}" style="font-size:1.1em;">{{ number_format($analytic->margin_percent, 1) }}%</span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Rincian Costs</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        @php
          $costs = is_array($analytic->costs_breakdown) ? $analytic->costs_breakdown : [
            'vendor' => $analytic->vendor_costs ?? 0,
            'payroll' => $analytic->payroll_costs ?? 0,
            'maintenance' => $analytic->maintenance_costs ?? 0,
            'other' => $analytic->other_costs ?? 0
          ];
        @endphp
        @foreach($costs as $label => $amount)
          @if($amount > 0)
          <tr>
            <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">{{ ucfirst($label) }}</td>
            <td>Rp{{ number_format($amount, 0, ',', '.') }}</td>
          </tr>
          @endif
        @endforeach
        <tr style="border-top:2px solid var(--ax-border);">
          <td style="font-weight:700;">Total Costs</td>
          <td style="font-weight:700;">Rp{{ number_format($analytic->costs, 0, ',', '.') }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Visualisasi Margin</h3>
  </div>
  <div class="ax-card__body">
    <div style="background:var(--ax-bg-secondary);border-radius:8px;padding:16px;">
      <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
        <span style="font-weight:600;">Profit Margin</span>
        <span>{{ number_format($analytic->margin_percent, 1) }}%</span>
      </div>
      <div style="background:var(--ax-border);border-radius:4px;height:24px;overflow:hidden;">
        <div style="background:{{ $analytic->margin_percent >= 30 ? 'var(--ax-success)' : ($analytic->margin_percent >= 15 ? 'var(--ax-warning)' : 'var(--ax-danger)') }};width:{{ min($analytic->margin_percent, 100) }}%;height:100%;transition:width 0.3s;"></div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:16px;">
        <div style="background:var(--ax-bg);padding:12px;border-radius:6px;">
          <div style="font-size:0.875em;color:var(--ax-text-muted);">Gross Revenue</div>
          <div style="font-weight:700;font-size:1.1em;">Rp{{ number_format($analytic->gross_revenue, 0, ',', '.') }}</div>
        </div>
        <div style="background:var(--ax-bg);padding:12px;border-radius:6px;">
          <div style="font-size:0.875em;color:var(--ax-text-muted);">Net Revenue</div>
          <div style="font-weight:700;font-size:1.1em;color:var(--ax-primary);">Rp{{ number_format($analytic->net_revenue, 0, ',', '.') }}</div>
        </div>
      </div>
    </div>
  </div>
</div>

@if($analytic->notes)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Catatan</h3>
  </div>
  <div class="ax-card__body">
    <p>{{ $analytic->notes }}</p>
  </div>
</div>
@endif
@endsection
