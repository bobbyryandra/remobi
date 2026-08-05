@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Kontrak {{ $contract->nomor_kontrak }}</h1>
      <p class="ax-page-head__subtitle">Detail kontrak vendor.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('vendor-contracts.edit', $contract) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Kontrak</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">No. Kontrak</td><td class="ax-table__td"><strong>{{ $contract->nomor_kontrak }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Vendor</td><td class="ax-table__td">{{ $contract->vendor->nama_perusahaan ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Unit</td><td class="ax-table__td">{{ $contract->unit->plat_nomor ?? '-' }} ({{ $contract->unit->merk ?? '' }} {{ $contract->unit->model ?? '' }})</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Mulai</td><td class="ax-table__td">{{ $contract->tanggal_mulai->format('d M Y') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Selesai</td><td class="ax-table__td">{{ $contract->tanggal_selesai->format('d M Y') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe Biaya</td><td><span class="ax-badge ax-badge--soft ax-badge--accent">{{ $contract->tipe_biaya }}</span></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Nilai Biaya</td><td class="ax-table__td">{{ $contract->tipe_biaya=='persentase' ? $contract->nilai_biaya.'%' : 'Rp'.number_format($contract->nilai_biaya,0,',','.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Settlement</td><td><span class="ax-badge ax-badge--soft ax-badge--accent">{{ $contract->settlement_cycle }}</span></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Dengan Supir</td><td class="ax-table__td">{{ $contract->with_driver ? 'Ya' : 'Tidak' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Biaya Supir</td><td class="ax-table__td">{{ $contract->driver_cost_per_day ? 'Rp'.number_format($contract->driver_cost_per_day,0,',','.').'/hari' : '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $contract->status=='aktif'?'success':($contract->status=='berakhir'?'default':'warning') }}">{{ $contract->status }}</span></td></tr>
    </table></div>
  </div>
</div>
@endsection