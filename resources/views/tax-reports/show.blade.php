@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Laporan PPN {{ $report->periode }}</h1>
      <p class="ax-page-head__subtitle">Detail laporan PPN.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('tax-reports.edit', $report) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Laporan</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Periode</td><td class="ax-table__td"><strong>{{ $report->periode }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">PPN Keluaran</td><td class="ax-table__td">Rp{{ number_format($report->ppn_keluaran, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">PPN Masukan</td><td class="ax-table__td">Rp{{ number_format($report->ppn_masukan, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;border-top:2px solid var(--ax-border);">Selisih</td><td class="ax-table__td" style="border-top:2px solid var(--ax-border);"><strong>Rp{{ number_format($report->ppn_keluaran - $report->ppn_masukan, 0, ',', '.') }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $report->status=='submitted'?'success':'default' }}">{{ $report->status }}</span></td></tr>
    </table></div>
  </div>
</div>
@endsection