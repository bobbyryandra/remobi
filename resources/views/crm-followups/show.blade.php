@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Detail Followup</h1>
      <p class="ax-page-head__subtitle">{{ $followup->lead->nama ?? '-' }} — {{ $followup->tipe }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('crm-followups.edit', $followup) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Lead</td><td class="ax-table__td"><strong>{{ $followup->lead->nama ?? '-' }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td><span class="ax-badge ax-badge--soft ax-badge--info">{{ $followup->tipe }}</span></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Followup</td><td class="ax-table__td">{{ $followup->tgl_followup ? $followup->tgl_followup->format('d M Y') : '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Hasil</td>
        <td class="ax-table__td">
          @php $hc = match($followup->hasil){'positif'=>'success','negatif'=>'danger','followup_lagi'=>'warning','deal'=>'accent',default=>'default'}; @endphp
          <span class="ax-badge ax-badge--soft ax-badge--{{ $hc }}">{{ $followup->hasil }}</span>
        </td>
      </tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Followup Berikutnya</td><td class="ax-table__td">{{ $followup->tgl_followup_berikutnya ? $followup->tgl_followup_berikutnya->format('d M Y') : '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Catatan</td><td class="ax-table__td">{{ $followup->catatan }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Dibuat</td><td class="ax-table__td">{{ $followup->created_at->format('d M Y H:i') }}</td></tr>
    </table></div>
  </div>
</div>
@endsection