@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Utilization Report</h1>
      <p class="ax-page-head__subtitle">{{ $report->unit->plat_nomor ?? '-' }} — {{ $report->period }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('utilization-reports.edit', $report) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('utilization-reports.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Utilization Report</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Unit</td>
          <td>{{ $report->unit->plat_nomor ?? '-' }} ({{ $report->unit->merk }} {{ $report->unit->model }})</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Periode</td>
          <td>{{ $report->period }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Total Days</td>
          <td>{{ $report->total_days }} hari</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Booked Days</td>
          <td>{{ $report->booked_days }} hari</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Utilization Rate</td>
          <td>
            @php
              $rateBadge = $report->utilization_rate >= 80 ? 'success' : ($report->utilization_rate >= 50 ? 'warning' : 'danger');
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $rateBadge }}" style="font-size:1.1em;">{{ number_format($report->utilization_rate, 1) }}%</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Revenue Total</td>
          <td><strong>Rp{{ number_format($report->revenue_total, 0, ',', '.') }}</strong></td>
        </tr>
        @if($report->maintenance_days)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Maintenance Days</td>
          <td>{{ $report->maintenance_days }} hari</td>
        </tr>
        @endif
        @if($report->notes)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Catatan</td>
          <td>{{ $report->notes }}</td>
        </tr>
        @endif
      </tbody>
    </table>
  </div>
</div>

<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Visualisasi Utilisasi</h3>
  </div>
  <div class="ax-card__body">
    <div style="background:var(--ax-bg-secondary);border-radius:8px;padding:16px;">
      <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
        <span style="font-weight:600;">Utilization Rate</span>
        <span>{{ number_format($report->utilization_rate, 1) }}%</span>
      </div>
      <div style="background:var(--ax-border);border-radius:4px;height:24px;overflow:hidden;">
        <div style="background:{{ $report->utilization_rate >= 80 ? 'var(--ax-success)' : ($report->utilization_rate >= 50 ? 'var(--ax-warning)' : 'var(--ax-danger)') }};width:{{ min($report->utilization_rate, 100) }}%;height:100%;transition:width 0.3s;"></div>
      </div>
      <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:0.875em;color:var(--ax-text-muted);">
        <span>Booked: {{ $report->booked_days }} hari</span>
        <span>Available: {{ $report->total_days - $report->booked_days }} hari</span>
      </div>
    </div>
  </div>
</div>
@endsection
