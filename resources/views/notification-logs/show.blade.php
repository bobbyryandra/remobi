@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Log Notifikasi</h1>
      <p class="ax-page-head__subtitle">Detail pengiriman notifikasi.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Log</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">Channel</td><td class="ax-table__td">{{ $notificationLog->channel->name ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Penerima</td><td class="ax-table__td">{{ $notificationLog->recipient }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Subjek</td><td class="ax-table__td">{{ $notificationLog->subject ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Body</td><td class="ax-table__td"><pre style="white-space:pre-wrap;font-size:var(--ax-text-sm);">{{ $notificationLog->body }}</pre></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $notificationLog->status=='sent'?'success':($notificationLog->status=='pending'?'warning':'danger') }}">{{ $notificationLog->status }}</span></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Dikirim</td><td class="ax-table__td">{{ $notificationLog->sent_at ? $notificationLog->sent_at->format('d M Y H:i') : '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Error</td><td class="ax-table__td" style="color:var(--ax-danger-500);">{{ $notificationLog->error_message ?? '-' }}</td></tr>
    </table></div>
  </div>
</div>
@endsection