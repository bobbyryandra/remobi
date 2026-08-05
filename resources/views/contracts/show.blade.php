@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Kontrak {{ $contract->no_kontrak }}</h1>
      <p class="ax-page-head__subtitle">Detail kontrak sewa.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('contracts.edit', $contract) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Kontrak</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">No. Kontrak</td><td class="ax-table__td"><strong>{{ $contract->no_kontrak }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Booking</td><td class="ax-table__td"><a href="{{ route('bookings.show', $contract->booking) }}">{{ $contract->booking->no_booking ?? '-' }}</a></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Customer</td><td class="ax-table__td">{{ $contract->booking->customer->nama ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Unit</td><td class="ax-table__td">{{ $contract->booking->unit->plat_nomor ?? '-' }} ({{ $contract->booking->unit->merk ?? '' }} {{ $contract->booking->unit->model ?? '' }})</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Mulai</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($contract->tgl_mulai)->format('d M Y') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Akhir</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($contract->tgl_akhir)->format('d M Y') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Jenis Jaminan</td><td><span class="ax-badge ax-badge--soft ax-badge--accent">{{ $contract->jenis_jaminan }}</span></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Nomor Jaminan</td><td class="ax-table__td">{{ $contract->nomor_jaminan ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Syarat</td><td class="ax-table__td">{{ $contract->syarat ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Dibuat</td><td class="ax-table__td">{{ $contract->created_at->format('d M Y H:i') }}</td></tr>
    </table></div>
  </div>
</div>
@endsection
