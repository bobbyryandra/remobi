@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Settlement {{ $settlement->vendor->nama_perusahaan ?? '' }}</h1>
      <p class="ax-page-head__subtitle">Detail settlement vendor.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('vendor-settlements.edit', $settlement) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>
<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Settlement</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Vendor</td><td class="ax-table__td"><strong>{{ $settlement->vendor->nama_perusahaan ?? '-' }}</strong></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td><span class="ax-badge ax-badge--soft ax-badge--accent">{{ $settlement->periode_type }}</span></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Periode</td><td class="ax-table__td">{{ $settlement->periode_mulai->format('d M Y') }} - {{ $settlement->periode_selesai->format('d M Y') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Hari</td><td class="ax-table__td">{{ $settlement->total_hari }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Revenue</td><td class="ax-table__td">Rp{{ number_format($settlement->total_revenue, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Vendor Cost</td><td class="ax-table__td">Rp{{ number_format($settlement->total_vendor_cost, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;border-top:2px solid var(--ax-border);">Margin</td><td class="ax-table__td" style="border-top:2px solid var(--ax-border);"><strong>Rp{{ number_format($settlement->total_margin, 0, ',', '.') }}</strong></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $settlement->status=='paid'?'success':($settlement->status=='partial'?'warning':'default') }}">{{ $settlement->status }}</span></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Dibayar</td><td class="ax-table__td">{{ $settlement->paid_at ? $settlement->paid_at->format('d M Y H:i') : '-' }}</td></tr>
      </table></div>
    </div>
  </div>
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Items</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      @if($settlement->items->count() > 0)
        <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
          <thead><tr class="ax-table__row"><th>Booking</th><th>Tanggal</th><th>Hari</th><th>Tarif</th><th>Cost</th><th>Margin</th></tr></thead>
          <tbody>
            @foreach($settlement->items as $item)
              <tr class="ax-table__row">
                <td class="ax-table__td">{{ $item->booking->no_booking ?? '-' }}</td>
                <td class="ax-table__td">{{ $item->tanggal->format('d M Y') }}</td>
                <td class="ax-table__td">{{ $item->hari }}</td>
                <td class="ax-table__td">Rp{{ number_format($item->tarif_sewa, 0, ',', '.') }}</td>
                <td class="ax-table__td">Rp{{ number_format($item->vendor_cost, 0, ',', '.') }}</td>
                <td class="ax-table__td">Rp{{ number_format($item->margin, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table></div>
      @else
        <p style="text-align:center;padding:20px;color:var(--ax-text-muted);">Belum ada items.</p>
      @endif
    </div>
  </div>
</div>
@endsection