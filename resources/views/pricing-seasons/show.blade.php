@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $season->nama }}</h1>
      <p class="ax-page-head__subtitle">Detail pricing season.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('pricing-seasons.edit', $season) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Nama</td><td class="ax-table__td"><strong>{{ $season->nama }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Periode</td><td class="ax-table__td">{{ $season->tanggal_mulai->format('d M Y') }} - {{ $season->tanggal_selesai->format('d M Y') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Multiplier</td><td><span class="ax-badge ax-badge--soft ax-badge--accent">{{ $season->multiplier }}x</span></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Unit Type</td><td class="ax-table__td">{{ $season->unitType->type_name ?? 'Semua Unit' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $season->is_active?'success':'default' }}">{{ $season->is_active ? 'Active' : 'Inactive' }}</span></td></tr>
    </table></div>
  </div>
</div>
@endsection