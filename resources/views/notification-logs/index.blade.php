@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Log Kirim Notifikasi</h1>
      <p class="ax-page-head__subtitle">Riwayat pengiriman notifikasi.</p>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- 1 · Total Logs --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Log {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Kirim</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Sent --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Terkirim {{ $stats['sent'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Terkirim</div>
      <div class="ax-kpi__value ax-num">{{ $stats['sent'] }}</div>
    </div>
  </div>

  {{-- 3 · Pending --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Pending {{ $stats['pending'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Pending</div>
      <div class="ax-kpi__value ax-num">{{ $stats['pending'] }}</div>
    </div>
  </div>

  {{-- 4 · Failed --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Gagal {{ $stats['failed'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4" style="background:color-mix(in oklab,var(--ax-danger-500) 16%,transparent);color:var(--ax-danger-500);">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 9l6 6m0 -6l-6 6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Gagal</div>
      <div class="ax-kpi__value ax-num">{{ $stats['failed'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Log Notifikasi table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Log</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $notificationLogs->total() }} total log</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('notification-logs.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari penerima..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari penerima">
          </div>
          <select class="ax-select ax-select--sm" name="status" aria-label="Filter status" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Status</option>
            <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Terkirim</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal</option>
          </select>
          
                  <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm" style="margin-left:auto;">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>

          @if(request('search') || request('status'))
            <a href="{{ route('notification-logs.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($notificationLogs->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:960px;">
        <caption class="ax-visually-hidden">Daftar log notifikasi</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Channel</th>
            <th class="ax-table__th" scope="col">Penerima</th>
            <th class="ax-table__th" scope="col">Subjek</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col">Dikirim</th>
            <th class="ax-table__th" scope="col" style="width:80px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($notificationLogs as $l)
            @php
              $statusBadge = $l->status === 'sent' ? 'success' : ($l->status === 'pending' ? 'warning' : 'danger');
              $statusLabel = $l->status === 'sent' ? 'Terkirim' : ($l->status === 'pending' ? 'Pending' : 'Gagal');
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--accent"><span class="ax-badge__dot"></span>{{ $l->channel->name ?? '-' }}</span>
              </td>
              <td class="ax-table__td" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $l->recipient }}</td>
              <td class="ax-table__td">
                <span class="ax-text-truncate" style="display:inline-block;max-width:240px;color:var(--ax-text);">{{ $l->subject ?? '-' }}</span>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $statusLabel }}</span>
              </td>
              <td class="ax-table__td" style="white-space:nowrap;font-size:var(--ax-text-sm);color:var(--ax-text-subtle);">
                {{ $l->sent_at ? $l->sent_at->format('d M Y H:i') : '-' }}
              </td>
              <td class="ax-table__td">
                <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('notification-logs.show', $l) }}" aria-label="Lihat">
                  <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- footer / pagination --}}
    @if(method_exists($notificationLogs, 'links') && $notificationLogs->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $notificationLogs->firstItem() }}-{{ $notificationLogs->lastItem() }} of {{ $notificationLogs->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $notificationLogs->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h10"/></svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada log notifikasi</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);">Riwayat pengiriman notifikasi akan tampil di sini.</p>
    </div>
    @endif

  </section>
</div>
@endsection
