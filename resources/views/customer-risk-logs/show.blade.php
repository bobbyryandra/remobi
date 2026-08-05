@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Risk Log Detail</h1>
      <p class="ax-page-head__subtitle">Detail perubahan risiko customer.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Log</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Customer</td><td class="ax-table__td"><strong>{{ $log->customer->nama ?? '-' }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Old Level</td><td class="ax-table__td">{{ $log->old_level ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">New Level</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $log->new_level=='high'?'danger':($log->new_level=='medium'?'warning':'success') }}">{{ $log->new_level }}</span></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Reason</td><td class="ax-table__td">{{ $log->reason }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Changed By</td><td class="ax-table__td">{{ $log->changedBy->name ?? 'System' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal</td><td class="ax-table__td">{{ $log->created_at->format('d M Y H:i') }}</td></tr>
    </table></div>
  </div>
</div>
@endsection