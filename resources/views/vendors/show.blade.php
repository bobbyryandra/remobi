@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $vendor->nama_perusahaan }}</h1>
      <p class="ax-page-head__subtitle">Detail vendor mitra.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('vendors.edit', $vendor) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>
<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Vendor</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">Perusahaan</td><td class="ax-table__td"><strong>{{ $vendor->nama_perusahaan }}</strong></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">NPWP</td><td class="ax-table__td">{{ $vendor->npwp ?? '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Kontak</td><td class="ax-table__td">{{ $vendor->kontak_person ?? '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Telepon</td><td class="ax-table__td">{{ $vendor->telepon ?? '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Email</td><td class="ax-table__td">{{ $vendor->email ?? '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Bank</td><td class="ax-table__td">{{ $vendor->bank_nama ?? '-' }} {{ $vendor->bank_rekening ? '('.$vendor->bank_rekening.')' : '' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $vendor->status=='aktif'?'success':'danger' }}">{{ $vendor->status }}</span></td></tr>
      </table></div>
    </div>
  </div>
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Kontrak Aktif</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      @if($vendor->contracts->count() > 0)
        <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
          <thead><tr class="ax-table__row"><th>No. Kontrak</th><th>Unit</th><th>Mulai</th><th>Selesai</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($vendor->contracts as $c)
              <tr class="ax-table__row">
                <td class="ax-table__td">{{ $c->nomor_kontrak }}</td>
                <td class="ax-table__td">{{ $c->unit->plat_nomor ?? '-' }}</td>
                <td class="ax-table__td">{{ $c->tanggal_mulai->format('d M Y') }}</td>
                <td class="ax-table__td">{{ $c->tanggal_selesai->format('d M Y') }}</td>
                <td><span class="ax-badge ax-badge--soft ax-badge--{{ $c->status=='aktif'?'success':'default' }}">{{ $c->status }}</span></td>
              </tr>
            @endforeach
          </tbody>
        </table></div>
      @else
        <p style="text-align:center;padding:20px;color:var(--ax-text-muted);">Belum ada kontrak.</p>
      @endif
    </div>
  </div>
</div>
@endsection