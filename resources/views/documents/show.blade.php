@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $document->original_name }}</h1>
      <p class="ax-page-head__subtitle">Detail dokumen.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('documents.edit', $document) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Dokumen</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Booking</td><td class="ax-table__td"><a href="{{ route('bookings.show', $document->booking) }}">{{ $document->booking->no_booking ?? '-' }}</a></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td><span class="ax-badge ax-badge--soft ax-badge--accent">{{ $document->tipe }}</span></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Nama File</td><td class="ax-table__td">{{ $document->original_name }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">URL</td><td class="ax-table__td"><a href="{{ $document->file_url }}" target="_blank">{{ $document->file_url }}</a></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Catatan</td><td class="ax-table__td">{{ $document->catatan ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Diupload</td><td class="ax-table__td">{{ $document->created_at->format('d M Y H:i') }}</td></tr>
    </table></div>
  </div>
</div>
@endsection
