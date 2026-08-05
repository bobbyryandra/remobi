@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Utilization Reports</h1>
      <p class="ax-page-head__subtitle">Laporan utilisasi unit kendaraan</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('utilization-reports.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Report</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- 1 · Total Reports --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Reports {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M4 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M14 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M14 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Reports</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Avg Utilization --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Rata-rata Utilisasi {{ number_format($stats['avg_rate'], 1) }}%">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 14l4 -4l4 4l4 -6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Rata-rata Utilisasi</div>
      <div class="ax-kpi__value ax-num">{{ number_format($stats['avg_rate'], 1) }}%</div>
    </div>
  </div>

  {{-- 3 · Total Revenue --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Revenue Rp{{ number_format($stats['total_revenue'], 0, ',', '.') }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Revenue</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
    </div>
  </div>

  {{-- 4 · High Utilization --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Utilisasi Tinggi {{ $stats['high_util'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L3 14h9l-1 8l10 -12h-9l1 -8z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Utilisasi Tinggi (&ge;80%)</div>
      <div class="ax-kpi__value ax-num">{{ $stats['high_util'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Utilization Report table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Utilization Report</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $utilizationReports->total() }} total report</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('utilization-reports.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari plat nomor..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari report">
          </div>
          <select class="ax-select ax-select--sm" name="rate" aria-label="Filter utilization" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Rate</option>
            <option value="high" {{ request('rate') === 'high' ? 'selected' : '' }}>&ge;80% Tinggi</option>
            <option value="mid" {{ request('rate') === 'mid' ? 'selected' : '' }}>50-79% Sedang</option>
            <option value="low" {{ request('rate') === 'low' ? 'selected' : '' }}>&lt;50% Rendah</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('rate'))
            <a href="{{ route('utilization-reports.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($utilizationReports->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:960px;">
        <caption class="ax-visually-hidden">Daftar utilization report kendaraan</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Unit</th>
            <th class="ax-table__th" scope="col">Periode</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Total Days</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Booked Days</th>
            <th class="ax-table__th" scope="col">Utilization Rate</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Revenue Total</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($utilizationReports as $utilizationReport)
            @php
              $rateBadge = $utilizationReport->utilization_rate >= 80 ? 'success' : ($utilizationReport->utilization_rate >= 50 ? 'warning' : 'danger');
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $utilizationReport->unit->plat_nomor ?? '-' }}</div>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $utilizationReport->unit->merk ?? '' }} {{ $utilizationReport->unit->model ?? '' }}</div>
              </td>
              <td class="ax-table__td" style="white-space:nowrap;">
                <div style="font-size:var(--ax-text-sm);">{{ $utilizationReport->period_start?->format('d M Y') }}</div>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $utilizationReport->period_end?->format('d M Y') }}</div>
              </td>
              <td class="ax-table__td ax-table__th--num">{{ $utilizationReport->total_days }} hari</td>
              <td class="ax-table__td ax-table__th--num">{{ $utilizationReport->booked_days }} hari</td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $rateBadge }}"><span class="ax-badge__dot"></span>{{ number_format($utilizationReport->utilization_rate, 1) }}%</span>
              </td>
              <td class="ax-table__td ax-table__th--num" style="font-weight:var(--ax-weight-semibold);color:var(--ax-text-strong);white-space:nowrap;">
                Rp{{ number_format($utilizationReport->revenue_total, 0, ',', '.') }}
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('utilization-reports.show', $utilizationReport) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('utilization-reports.edit', $utilizationReport) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('utilization-reports.destroy', $utilizationReport) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus report ini?')">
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

    {{-- footer / pagination --}}
    @if(method_exists($utilizationReports, 'links') && $utilizationReports->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $utilizationReports->firstItem() }}-{{ $utilizationReports->lastItem() }} of {{ $utilizationReports->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $utilizationReports->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;"><path d="M4 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M4 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M14 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M14 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/></svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada utilization report</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah report untuk memantau utilisasi kendaraan.</p>
      <a href="{{ route('utilization-reports.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Report</span>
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
