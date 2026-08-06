@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Customer Risk Log</h1>
      <p class="ax-page-head__subtitle">Riwayat perubahan level risiko customer.</p>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- 1 · Total Logs --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Log {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l-6 6l6 6"/><path d="M15 6l6 6l-6 6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Perubahan</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · High Risk --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="High Risk {{ $stats['high'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2" style="background:color-mix(in oklab,var(--ax-danger-500) 16%,transparent);color:var(--ax-danger-500);">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4"/><path d="M12 17h.01"/><path d="M10.29 3.86l-8.18 14.18a2 2 0 0 0 1.71 3h16.36a2 2 0 0 0 1.71 -3l-8.18 -14.18a2 2 0 0 0 -3.42 0z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">High Risk</div>
      <div class="ax-kpi__value ax-num">{{ $stats['high'] }}</div>
    </div>
  </div>

  {{-- 3 · Medium Risk --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Medium Risk {{ $stats['medium'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Medium Risk</div>
      <div class="ax-kpi__value ax-num">{{ $stats['medium'] }}</div>
    </div>
  </div>

  {{-- 4 · Low Risk --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Low Risk {{ $stats['low'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Low Risk</div>
      <div class="ax-kpi__value ax-num">{{ $stats['low'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Customer Risk Log table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Risk Log</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $logs->total() }} total log</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('customer-risk-logs.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari customer..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari customer">
          </div>
          <select class="ax-select ax-select--sm" name="level" aria-label="Filter level" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Level</option>
            <option value="high" {{ request('level') === 'high' ? 'selected' : '' }}>High</option>
            <option value="medium" {{ request('level') === 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="low" {{ request('level') === 'low' ? 'selected' : '' }}>Low</option>
          </select>
          
                  <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm" style="margin-left:auto;">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>

          @if(request('search') || request('level'))
            <a href="{{ route('customer-risk-logs.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($logs->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:960px;">
        <caption class="ax-visually-hidden">Daftar customer risk log</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Customer</th>
            <th class="ax-table__th" scope="col">Old Level</th>
            <th class="ax-table__th" scope="col">New Level</th>
            <th class="ax-table__th" scope="col">Reason</th>
            <th class="ax-table__th" scope="col">Changed By</th>
            <th class="ax-table__th" scope="col">Tanggal</th>
            <th class="ax-table__th" scope="col" style="width:80px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($logs as $log)
            @php
              $newBadge = $log->new_level === 'high' ? 'danger' : ($log->new_level === 'medium' ? 'warning' : 'success');
              $oldBadge = $log->old_level === 'high' ? 'danger' : ($log->old_level === 'medium' ? 'warning' : 'success');
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:var(--ax-space-3);flex-wrap:nowrap;">
                  <span class="ax-avatar ax-avatar--sm ax-avatar--squircle" style="background:color-mix(in oklab,var(--ax-viz-cyan) 18%,transparent);color:var(--ax-viz-cyan);font-weight:700;font-size:10px;">
                    {{ strtoupper(substr($log->customer->nama ?? 'X', 0, 1)) }}
                  </span>
                  <div style="min-width:0;">
                    <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $log->customer->nama ?? '-' }}</div>
                  </div>
                </div>
              </td>
              <td class="ax-table__td">
                @if($log->old_level)
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $oldBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($log->old_level) }}</span>
                @else
                  <span style="color:var(--ax-text-muted);">-</span>
                @endif
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $newBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($log->new_level) }}</span>
              </td>
              <td class="ax-table__td">
                <span class="ax-text-truncate" style="display:inline-block;max-width:240px;color:var(--ax-text);">{{ Str::limit($log->reason, 50) }}</span>
              </td>
              <td class="ax-table__td" style="color:var(--ax-text);">{{ $log->changedBy->name ?? 'System' }}</td>
              <td class="ax-table__td" style="white-space:nowrap;font-size:var(--ax-text-sm);color:var(--ax-text-subtle);">{{ $log->created_at->format('d M Y H:i') }}</td>
              <td class="ax-table__td">
                <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('customer-risk-logs.show', $log) }}" aria-label="Lihat">
                  <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- footer / pagination --}}
    @if(method_exists($logs, 'links') && $logs->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $logs->firstItem() }}-{{ $logs->lastItem() }} of {{ $logs->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $logs->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;"><path d="M12 9v4"/><path d="M12 17h.01"/><path d="M10.29 3.86l-8.18 14.18a2 2 0 0 0 1.71 3h16.36a2 2 0 0 0 1.71 -3l-8.18 -14.18a2 2 0 0 0 -3.42 0z"/></svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada risk log</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);">Riwayat perubahan level risiko customer akan tampil di sini.</p>
    </div>
    @endif

  </section>
</div>
@endsection
