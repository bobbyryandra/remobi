@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Item Settlement</h1>
      <p class="ax-page-head__subtitle">Detail item settlement vendor.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Item</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Settlement</td><td class="ax-table__td">{{ $item->settlement->vendor->nama_perusahaan ?? '-' }} ({{ $item->settlement_id }})</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Booking</td><td class="ax-table__td"><a href="{{ route('bookings.show', $item->booking) }}">{{ $item->booking->no_booking ?? '-' }}</a></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal</td><td class="ax-table__td">{{ $item->tanggal->format('d M Y') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Hari</td><td class="ax-table__td">{{ $item->hari }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tarif Sewa</td><td class="ax-table__td">Rp{{ number_format($item->tarif_sewa, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Vendor Cost</td><td class="ax-table__td">Rp{{ number_format($item->vendor_cost, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;border-top:2px solid var(--ax-border);">Margin</td><td class="ax-table__td" style="border-top:2px solid var(--ax-border);"><strong>Rp{{ number_format($item->margin, 0, ',', '.') }}</strong></td></tr>
    </table></div>
  </div>
</div>
@endsection