@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Advanced Analytics</h1>
      <p class="ax-page-head__subtitle">Metrik dan analitik lanjutan bisnis rental</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('advanced-analytics.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Metrik</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- KPI 1 - Total Records --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Data {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 16l4 -4l3 3l5 -6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Data</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- KPI 2 - Avg Value --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Avg Value {{ $stats['avg_value'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Avg Value</div>
      <div class="ax-kpi__value ax-num">{{ number_format($stats['avg_value'], 2) }}</div>
    </div>
  </div>

  {{-- KPI 3 - Sum Value --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Sum Value {{ $stats['sum_value'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Sum Value</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">{{ number_format($stats['sum_value'], 2) }}</div>
    </div>
  </div>

  {{-- KPI 4 - Metric Count --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Metrik Unik {{ $stats['metric_count'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h6v6H4z"/><path d="M14 4h6v6h-6z"/><path d="M4 14h6v6H4z"/><path d="M14 14h6v6h-6z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Metrik Unik</div>
      <div class="ax-kpi__value ax-num">{{ $stats['metric_count'] }}</div>
    </div>
  </div>

  {{-- TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Advanced Analytics table">
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Metrik</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $advancedAnalytics->total() }} total data</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('advanced-analytics.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 200px;min-width:170px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari nama metrik..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari metrik">
          </div>
          <input type="date" class="ax-input ax-input--sm" name="from" value="{{ request('from') }}" aria-label="Dari tanggal" style="flex:1 1 150px;min-width:140px;">
          <input type="date" class="ax-input ax-input--sm" name="to" value="{{ request('to') }}" aria-label="Sampai tanggal" style="flex:1 1 150px;min-width:140px;">
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('from') || request('to'))
            <a href="{{ route('advanced-analytics.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($advancedAnalytics->count() > 0)
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:900px;">
        <caption class="ax-visually-hidden">Daftar metrik analitik lanjutan</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Nama Metrik</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Value</th>
            <th class="ax-table__th" scope="col">Periode</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($advancedAnalytics as $metric)
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:var(--ax-space-2);flex-wrap:nowrap;">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:16px;height:16px;color:var(--ax-text-subtle);flex-shrink:0;"><path d="M3 3v18h18"/><path d="M7 16l4 -4l3 3l5 -6"/></svg>
                  <span class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $metric->metric_name }}</span>
                </div>
              </td>
              <td class="ax-table__td ax-table__th--num" style="white-space:nowrap;font-weight:var(--ax-weight-semibold);">
                {{ number_format($metric->metric_value, 2) }}
              </td>
              <td class="ax-table__td" style="white-space:nowrap;">
                <div style="font-size:var(--ax-text-sm);color:var(--ax-text);">{{ $metric->period_start?->format('d M Y') }}</div>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">s/d {{ $metric->period_end?->format('d M Y') }}</div>
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('advanced-analytics.show', $metric) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('advanced-analytics.edit', $metric) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('advanced-analytics.destroy', $metric) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus data metrik ini?')">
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

    @if(method_exists($advancedAnalytics, 'links') && $advancedAnalytics->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $advancedAnalytics->firstItem() }}-{{ $advancedAnalytics->lastItem() }} of {{ $advancedAnalytics->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $advancedAnalytics->links() }}
      </nav>
    </div>
    @endif

    @else
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M3 3v18h18"/><path d="M7 16l4 -4l3 3l5 -6"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada data metrik</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Tambah metrik untuk analisis lanjutan bisnis Anda.</p>
      <a href="{{ route('advanced-analytics.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Metrik</span>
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
