@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Utilization Report</h1>
      <p class="ax-page-head__subtitle">{{ $report->unit->plat_nomor ?? '-' }} — {{ \Carbon\Carbon::parse($report->periode_mulai)->format('M Y') }}</p>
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

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Utilisasi</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Unit</td><td class="ax-table__td"><a href="{{ route('units.show', $report->unit) }}">{{ $report->unit->plat_nomor ?? '-' }}</a></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Periode</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($report->periode_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($report->periode_selesai)->format('d M Y') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Hari</td><td class="ax-table__td">{{ $report->total_hari }} hari</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Hari Disewa</td><td class="ax-table__td">{{ $report->hari_disewa }} hari</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Persentase</td><td class="ax-table__td"><strong>{{ number_format($report->persentase, 1) }}%</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Alasan Idle</td><td class="ax-table__td">{{ $report->alasan_idle ?? '-' }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection