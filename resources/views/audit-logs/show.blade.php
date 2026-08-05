@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Audit Log</h1>
      <p class="ax-page-head__subtitle">Detail aktivitas sistem.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Log</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">User</td><td class="ax-table__td">{{ $auditLog->user->name ?? 'System' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Aksi</td><td class="ax-table__td"><code>{{ $auditLog->action }}</code></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Model</td><td class="ax-table__td">{{ class_basename($auditLog->model_type) ?? '-' }} #{{ $auditLog->model_id ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">IP</td><td class="ax-table__td">{{ $auditLog->ip_address ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">User Agent</td><td class="ax-table__td"><small>{{ $auditLog->user_agent ?? '-' }}</small></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Waktu</td><td class="ax-table__td">{{ $auditLog->created_at->format('d M Y H:i:s') }}</td></tr>
    </table></div>
  </div>
</div>
@if($auditLog->old_values || $auditLog->new_values)
<div class="ax-dash-grid" style="margin-top:var(--ax-space-4);">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Nilai Lama</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <pre style="font-size:var(--ax-text-xs);">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT) }}</pre>
    </div>
  </div>
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Nilai Baru</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <pre style="font-size:var(--ax-text-xs);">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT) }}</pre>
    </div>
  </div>
</div>
@endif
@endsection