@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Audit Log</h1>
      <p class="ax-page-head__subtitle">Riwayat aktivitas sistem.</p>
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
      <div class="ax-kpi__label">Total Log</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Today --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Hari Ini {{ $stats['today'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Hari Ini</div>
      <div class="ax-kpi__value ax-num">{{ $stats['today'] }}</div>
    </div>
  </div>

  {{-- 3 · Create --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Create {{ $stats['create'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Create</div>
      <div class="ax-kpi__value ax-num">{{ $stats['create'] }}</div>
    </div>
  </div>

  {{-- 4 · Update --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Update {{ $stats['update'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Update</div>
      <div class="ax-kpi__value ax-num">{{ $stats['update'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Audit Log table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Log</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $auditLogs->total() }} total log</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('audit-logs.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari user/model..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari">
          </div>
          <select class="ax-select ax-select--sm" name="action" aria-label="Filter action" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Aksi</option>
            <option value="create" {{ request('action') === 'create' ? 'selected' : '' }}>Create</option>
            <option value="update" {{ request('action') === 'update' ? 'selected' : '' }}>Update</option>
            <option value="delete" {{ request('action') === 'delete' ? 'selected' : '' }}>Delete</option>
          </select>
          
                  <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm" style="margin-left:auto;">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>

          @if(request('search') || request('action'))
            <a href="{{ route('audit-logs.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($auditLogs->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:880px;">
        <caption class="ax-visually-hidden">Daftar audit log</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">User</th>
            <th class="ax-table__th" scope="col">Aksi</th>
            <th class="ax-table__th" scope="col">Model</th>
            <th class="ax-table__th" scope="col">Waktu</th>
            <th class="ax-table__th" scope="col" style="width:80px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($auditLogs as $l)
            @php
              $actionBadge = match($l->action) {
                'create' => 'success',
                'update' => 'info',
                'delete' => 'danger',
                default => 'neutral'
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:var(--ax-space-3);flex-wrap:nowrap;">
                  <span class="ax-avatar ax-avatar--sm ax-avatar--squircle" style="background:color-mix(in oklab,var(--ax-viz-cyan) 18%,transparent);color:var(--ax-viz-cyan);font-weight:700;font-size:10px;">
                    {{ strtoupper(substr($l->user->name ?? 'S', 0, 1)) }}
                  </span>
                  <div style="min-width:0;">
                    <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $l->user->name ?? 'System' }}</div>
                  </div>
                </div>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $actionBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($l->action) }}</span>
              </td>
              <td class="ax-table__td">
                <code style="font-family:var(--ax-font-mono);font-size:var(--ax-text-sm);color:var(--ax-text);">{{ class_basename($l->model_type) ?? '-' }}</code>
                <span style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">#{{ $l->model_id ?? '-' }}</span>
              </td>
              <td class="ax-table__td" style="white-space:nowrap;font-size:var(--ax-text-sm);color:var(--ax-text-subtle);">{{ $l->created_at->format('d M Y H:i') }}</td>
              <td class="ax-table__td">
                <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('audit-logs.show', $l) }}" aria-label="Lihat">
                  <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- footer / pagination --}}
    @if(method_exists($auditLogs, 'links') && $auditLogs->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $auditLogs->firstItem() }}-{{ $auditLogs->lastItem() }} of {{ $auditLogs->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $auditLogs->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h10"/></svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada audit log</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);">Riwayat aktivitas sistem akan tampil di sini.</p>
    </div>
    @endif

  </section>
</div>
@endsection
