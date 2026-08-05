@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Jadwal Laporan</h1>
      <p class="ax-page-head__subtitle">Jadwal generate laporan otomatis</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('report-schedules.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Jadwal</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- KPI 1 - Total --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Jadwal {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/><path d="M12 14l2 2l4 -4"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Jadwal</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- KPI 2 - Aktif --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Jadwal Aktif {{ $stats['aktif'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Jadwal Aktif</div>
      <div class="ax-kpi__value ax-num">{{ $stats['aktif'] }}</div>
    </div>
  </div>

  {{-- KPI 3 - Nonaktif --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Jadwal Nonaktif {{ $stats['nonaktif'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 12h8"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Jadwal Nonaktif</div>
      <div class="ax-kpi__value ax-num">{{ $stats['nonaktif'] }}</div>
    </div>
  </div>

  {{-- KPI 4 - Daily --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Jadwal Harian {{ $stats['daily'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Jadwal Harian</div>
      <div class="ax-kpi__value ax-num">{{ $stats['daily'] }}</div>
    </div>
  </div>

  {{-- TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Report Schedules table">
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Jadwal Laporan</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $reportSchedules->total() }} total jadwal</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('report-schedules.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 200px;min-width:170px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari nama laporan..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari jadwal">
          </div>
          <select class="ax-select ax-select--sm" name="frequency" aria-label="Filter frekuensi" style="flex:1 1 150px;min-width:130px;">
            <option value="">Semua Frekuensi</option>
            <option value="daily" {{ request('frequency') === 'daily' ? 'selected' : '' }}>Harian</option>
            <option value="weekly" {{ request('frequency') === 'weekly' ? 'selected' : '' }}>Mingguan</option>
            <option value="monthly" {{ request('frequency') === 'monthly' ? 'selected' : '' }}>Bulanan</option>
            <option value="quarterly" {{ request('frequency') === 'quarterly' ? 'selected' : '' }}>Kuartal</option>
            <option value="yearly" {{ request('frequency') === 'yearly' ? 'selected' : '' }}>Tahunan</option>
          </select>
          <select class="ax-select ax-select--sm" name="is_active" aria-label="Filter status aktif" style="flex:1 1 140px;min-width:120px;">
            <option value="">Semua Status</option>
            <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Nonaktif</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('frequency') || request()->has('is_active'))
            <a href="{{ route('report-schedules.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($reportSchedules->count() > 0)
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:800px;">
        <caption class="ax-visually-hidden">Daftar jadwal laporan</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Laporan</th>
            <th class="ax-table__th" scope="col">Frekuensi</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col">Terakhir Dijalankan</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($reportSchedules as $s)
            @php
              $freqBadge = match($s->frequency) {
                'daily' => 'info',
                'weekly' => 'accent',
                'monthly' => 'warning',
                'quarterly' => 'neutral',
                'yearly' => 'success',
                default => 'neutral'
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td"><span style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $s->report->name ?? '-' }}</span></td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $freqBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($s->frequency) }}</span>
              </td>
              <td class="ax-table__td">
                @if($s->is_active)
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--success"><span class="ax-badge__dot"></span>Aktif</span>
                @else
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--danger"><span class="ax-badge__dot"></span>Nonaktif</span>
                @endif
              </td>
              <td class="ax-table__td" style="white-space:nowrap;color:var(--ax-text-subtle);">{{ $s->last_run_at?->format('d M Y H:i') ?? 'Belum pernah' }}</td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('report-schedules.show', $s) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('report-schedules.edit', $s) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('report-schedules.destroy', $s) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus jadwal ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="ax-btn ax-btn--ghost ax-btn--icon ax-btn--sm" aria-label="Hapus" style="color:var(--ax-danger-500);">
                      <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @if(method_exists($reportSchedules, 'links') && $reportSchedules->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $reportSchedules->firstItem() }}-{{ $reportSchedules->lastItem() }} of {{ $reportSchedules->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $reportSchedules->links() }}
      </nav>
    </div>
    @endif

    @else
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada jadwal</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Buat jadwal untuk generate laporan otomatis.</p>
      <a href="{{ route('report-schedules.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Jadwal</span>
      </a>
    </div>
    @endif
  </section>
</div>

@if(session('success'))
  <div style="position:fixed;bottom:80px;right:20px;z-index:9999;">
    <div class="ax-alert ax-alert--success" role="note" style="margin:0;box-shadow:var(--ax-shadow-lg);">
      <span class="ax-alert__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg></span>
      <div class="ax-alert__content"><p class="ax-alert__message">{{ session('success') }}</p></div>
    </div>
  </div>
@endif
@endsection
