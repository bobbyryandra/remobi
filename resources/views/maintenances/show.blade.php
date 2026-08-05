@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Maintenance {{ $maintenance->unit->plat_nomor ?? '' }}</h1>
      <p class="ax-page-head__subtitle">Detail maintenance unit.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('maintenances.edit', $maintenance) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Maintenance</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Unit</td><td class="ax-table__td"><a href="{{ route('units.show', $maintenance->unit) }}">{{ $maintenance->unit->plat_nomor ?? '-' }} ({{ $maintenance->unit->merk ?? '' }} {{ $maintenance->unit->model ?? '' }})</a></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td><span class="ax-badge ax-badge--soft ax-badge--accent">{{ str_replace('_', ' ', $maintenance->tipe) }}</span></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">KM Saat Ini</td><td class="ax-table__td">{{ $maintenance->km_saat_ini ? number_format($maintenance->km_saat_ini).' KM' : '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Biaya</td><td class="ax-table__td"><strong>Rp{{ number_format($maintenance->biaya, 0, ',', '.') }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Service</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($maintenance->tgl_service)->format('d M Y') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Bengkel</td><td class="ax-table__td">{{ $maintenance->bengkel ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Nota</td><td class="ax-table__td">{{ $maintenance->nota_url ? '<a href="'.$maintenance->nota_url.'" target="_blank">Lihat Nota</a>' : '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Keterangan</td><td class="ax-table__td">{{ $maintenance->keterangan ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Dicatat</td><td class="ax-table__td">{{ $maintenance->created_at->format('d M Y H:i') }}</td></tr>
    </table></div>
  </div>
</div>
@endsection
