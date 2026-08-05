@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Detail Insurance Claim</h1>
      <p class="ax-page-head__subtitle">Informasi klaim asuransi.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('insurance-claims.edit', $claim) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Klaim</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">No. Booking</td><td class="ax-table__td">{{ $claim->booking->no_booking ?? '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Unit</td><td class="ax-table__td">{{ $claim->unit->plat_nomor ?? '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Policy</td><td class="ax-table__td">{{ $claim->policy->no_policy ?? '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Kejadian</td><td class="ax-table__td">{{ $claim->tgl_kejadian ? \Carbon\Carbon::parse($claim->tgl_kejadian)->format('d M Y') : '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Lokasi</td><td class="ax-table__td">{{ $claim->lokasi }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Deskripsi</td><td class="ax-table__td">{{ $claim->deskripsi }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td>
          <td class="ax-table__td">
            @php
              $statusClass = match($claim->status) {
                'draft' => 'default',
                'submitted' => 'info',
                'survey' => 'warning',
                'approved' => 'success',
                'rejected' => 'danger',
                'paid' => 'accent',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $statusClass }}">{{ $claim->status }}</span>
          </td>
        </tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Dibuat</td><td class="ax-table__td">{{ $claim->created_at->format('d M Y H:i') }}</td></tr>
      </table></div>
    </div>
  </div>
</div>
@endsection
