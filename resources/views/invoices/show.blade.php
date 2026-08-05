@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Invoice {{ $invoice->no_invoice }}</h1>
      <p class="ax-page-head__subtitle">Detail invoice & PPN.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('invoices.edit', $invoice) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Invoice</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">No. Invoice</td><td class="ax-table__td"><strong>{{ $invoice->no_invoice }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Booking</td><td class="ax-table__td"><a href="{{ route('bookings.show', $invoice->booking) }}">{{ $invoice->booking->no_booking ?? '-' }}</a></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">DPP</td><td class="ax-table__td">Rp{{ number_format($invoice->dpp, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">PPN Rate</td><td class="ax-table__td">{{ $invoice->ppn_rate }}%</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">PPN Amount</td><td class="ax-table__td">Rp{{ number_format($invoice->ppn_amount, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;border-top:2px solid var(--ax-border);">Total</td><td class="ax-table__td" style="border-top:2px solid var(--ax-border);"><strong>Rp{{ number_format($invoice->total, 0, ',', '.') }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $invoice->status=='paid'?'success':($invoice->status=='sent'?'warning':($invoice->status=='cancelled'?'danger':'default')) }}">{{ $invoice->status }}</span></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Jatuh Tempo</td><td class="ax-table__td">{{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') : '-' }}</td></tr>
    </table></div>
  </div>
</div>
@endsection