@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $notificationChannel->name }}</h1>
      <p class="ax-page-head__subtitle">Detail channel notifikasi</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('notification-channels.edit', $notificationChannel) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('notification-channels.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Channel</h3>
  </div>
  <div class="ax-card__body">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compactax-table--compact">
      <tbody>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="width:200px;font-weight:600;color:var(--ax-text-muted);">Nama</td>
          <td class="ax-table__td"><strong>{{ $notificationChannel->name }}</strong></td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Slug</td>
          <td class="ax-table__td"><code>{{ $notificationChannel->slug }}</code></td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Status</td>
          <td class="ax-table__td">
            @if($notificationChannel->is_active)
              <span class="ax-badge ax-badge--soft ax-badge--success">Aktif</span>
            @else
              <span class="ax-badge ax-badge--soft ax-badge--danger">Nonaktif</span>
            @endif
          </td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Dibuat</td>
          <td class="ax-table__td">{{ \Carbon\Carbon::parse($notificationChannel->created_at)->format('d M Y H:i') }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Diupdate</td>
          <td class="ax-table__td">{{ \Carbon\Carbon::parse($notificationChannel->updated_at)->format('d M Y H:i') }}</td>
        </tr>
      </tbody>
    </table></div>
  </div>
</div>

@if($notificationChannel->templates->count() > 0)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Template Terkait</h3>
  </div>
  <div class="ax-card__body" style="padding:0;">
    <div class="ax-table-responsive">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compactax-table--compact">
        <thead class="ax-table__head">
          <tr class="ax-table__row">
            <th>Nama</th>
            <th>Subjek</th>
            <th style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($notificationChannel->templates as $template)
            <tr class="ax-table__row">
              <td class="ax-table__td"><strong>{{ $template->name }}</strong></td>
              <td class="ax-table__td">{{ $template->subject ?? '-' }}</td>
              <td class="ax-table__td">
                <a href="{{ route('notification-templates.show', $template) }}" class="ax-btn ax-btn--ghost ax-btn--icon ax-btn--sm" title="Lihat">
                  <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="16" height="16" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table></div>
    </div>
  </div>
</div>
@endif
@endsection