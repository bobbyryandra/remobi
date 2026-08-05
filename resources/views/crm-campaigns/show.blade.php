@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $campaign->nama }}</h1>
      <p class="ax-page-head__subtitle">Detail campaign marketing.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('crm-campaigns.edit', $campaign) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Campaign</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">Nama</td><td class="ax-table__td"><strong>{{ $campaign->nama }}</strong></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td><span class="ax-badge ax-badge--soft ax-badge--accent">{{ $campaign->tipe }}</span></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Mulai</td><td class="ax-table__td">{{ $campaign->tgl_mulai ? $campaign->tgl_mulai->format('d M Y') : '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Selesai</td><td class="ax-table__td">{{ $campaign->tgl_selesai ? $campaign->tgl_selesai->format('d M Y') : '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td>
          <td class="ax-table__td">
            @php $sc = match($campaign->status){'draft'=>'default','aktif'=>'success','selesai'=>'accent','dibatalkan'=>'danger',default=>'default'}; @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $sc }}">{{ $campaign->status }}</span>
          </td>
        </tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Anggaran</td><td class="ax-table__td">Rp {{ number_format($campaign->anggaran ?? 0, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Target Leads</td><td class="ax-table__td">{{ $campaign->target_leads ?? 0 }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Leads Deal</td><td class="ax-table__td">{{ $campaign->leads_deal ?? 0 }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Deskripsi</td><td class="ax-table__td">{{ $campaign->deskripsi ?? '-' }}</td></tr>
      </table></div>
    </div>
  </div>
</div>
@endsection