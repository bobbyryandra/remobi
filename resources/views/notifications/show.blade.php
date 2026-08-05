@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Notification</h1>
      <p class="ax-page-head__subtitle">{{ $notification->channel->name ?? 'Notification' }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('notifications.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--8">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Notifikasi</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Type</td><td class="ax-table__td">{{ ucfirst($notification->type) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Channel</td><td class="ax-table__td">{{ $notification->channel->name ?? '-' }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Recipient</td><td class="ax-table__td">{{ $notification->recipient }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Subject</td><td class="ax-table__td">{{ $notification->subject }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td>
              <td class="ax-table__td">
                @php $s = match($notification->status){'sent'=>'success','delivered'=>'info','failed'=>'danger',default=>'default'}; @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $s }}">{{ ucfirst($notification->status) }}</span>
              </td>
            </tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Sent At</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($notification->sent_at)->format('d M Y H:i') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Message</td><td class="ax-table__td" style="max-width:500px;">{{ $notification->message }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection