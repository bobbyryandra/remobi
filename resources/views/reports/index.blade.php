@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Laporan</h1>
      <p class="ax-page-head__subtitle">Daftar laporan sistem</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('reports.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Buat Laporan</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- KPI 1 - Total --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Laporan {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v4H4z"/><path d="M4 12h10v8H4z"/><path d="M18 12h2v8h-2z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Laporan</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- KPI 2 - Generated --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Generated {{ $stats['generated'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Generated</div>
      <div class="ax-kpi__value ax-num">{{ $stats['generated'] }}</div>
    </div>
  </div>

  {{-- KPI 3 - Draft --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Draft {{ $stats['draft'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1 -2 -2V5a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 13h6"/><path d="M9 17h6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Draft</div>
      <div class="ax-kpi__value ax-num">{{ $stats['draft'] }}</div>
    </div>
  </div>

  {{-- KPI 4 - Failed --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Failed {{ $stats['failed'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6"/><path d="M9 9l6 6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Failed</div>
      <div class="ax-kpi__value ax-num">{{ $stats['failed'] }}</div>
    </div>
  </div>

  {{-- TABLE CARD --}}

  {{-- Quick PDF Report Generator --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Generate Laporan PDF">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Generate Laporan PDF</h2>
        <p class="ax-card__subtitle">Unduh laporan analitik dalam format PDF</p>
      </div>
    </div>
    <div class="ax-card__body" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:var(--ax-space-3);">
      <a href="{{ route('reports.revenue') }}" target="_blank" class="ax-btn ax-btn--secondary" style="justify-content:flex-start;text-align:left;">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        <span class="ax-btn__label">Laporan Pendapatan</span>
      </a>
      <a href="{{ route('reports.utilization') }}" target="_blank" class="ax-btn ax-btn--secondary" style="justify-content:flex-start;text-align:left;">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l6 -6l4 4l8 -8"/><path d="M14 7l7 0l0 7"/></svg>
        <span class="ax-btn__label">Laporan Utilisasi Armada</span>
      </a>
      <a href="{{ route('reports.driver') }}" target="_blank" class="ax-btn ax-btn--secondary" style="justify-content:flex-start;text-align:left;">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 17h14l-1.5 -9h-11z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
        <span class="ax-btn__label">Laporan Kinerja Supir</span>
      </a>
      <a href="{{ route('reports.customer') }}" target="_blank" class="ax-btn ax-btn--secondary" style="justify-content:flex-start;text-align:left;">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M4 21v-1a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v1"/></svg>
        <span class="ax-btn__label">Laporan Customer</span>
      </a>
    </div>
  </section>

  <section class="ax-card ax-col--12" role="region" aria-label="Reports table">
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Laporan</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $reports->total() }} total laporan</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('reports.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari nama laporan..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari laporan">
          </div>
          <select class="ax-select ax-select--sm" name="status" aria-label="Filter status" style="flex:1 1 150px;min-width:130px;">
            <option value="">Semua Status</option>
            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="generated" {{ request('status') === 'generated' ? 'selected' : '' }}>Generated</option>
            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
          </select>
          <select class="ax-select ax-select--sm" name="type" aria-label="Filter tipe" style="flex:1 1 160px;min-width:140px;">
            <option value="">Semua Tipe</option>
            <option value="laba_rugi" {{ request('type') === 'laba_rugi' ? 'selected' : '' }}>Laba Rugi</option>
            <option value="cashflow" {{ request('type') === 'cashflow' ? 'selected' : '' }}>Cashflow</option>
            <option value="profit_unit" {{ request('type') === 'profit_unit' ? 'selected' : '' }}>Profit per Unit</option>
            <option value="piutang" {{ request('type') === 'piutang' ? 'selected' : '' }}>Piutang</option>
            <option value="ppn" {{ request('type') === 'ppn' ? 'selected' : '' }}>PPN</option>
            <option value="vendor_payable" {{ request('type') === 'vendor_payable' ? 'selected' : '' }}>Vendor Payable</option>
            <option value="custom" {{ request('type') === 'custom' ? 'selected' : '' }}>Custom</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('status') || request('type'))
            <a href="{{ route('reports.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($reports->count() > 0)
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:800px;">
        <caption class="ax-visually-hidden">Daftar laporan sistem</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Nama</th>
            <th class="ax-table__th" scope="col">Tipe</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col">Generated</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($reports as $r)
            @php
              $statusBadge = match($r->status) {
                'generated' => 'success',
                'failed' => 'danger',
                'draft' => 'neutral',
                default => 'neutral'
              };
              $typeBadge = match($r->type) {
                'laba_rugi' => 'accent',
                'cashflow' => 'info',
                'profit_unit' => 'accent',
                'piutang' => 'warning',
                'ppn' => 'warning',
                'vendor_payable' => 'neutral',
                'custom' => 'neutral',
                default => 'neutral'
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td"><span style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $r->name }}</span></td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $typeBadge }}"><span class="ax-badge__dot"></span>{{ ucwords(str_replace('_', ' ', $r->type)) }}</span>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($r->status) }}</span>
              </td>
              <td class="ax-table__td" style="white-space:nowrap;color:var(--ax-text-subtle);">{{ $r->generated_at?->format('d M Y H:i') ?? '-' }}</td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('reports.show', $r) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('reports.edit', $r) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('reports.destroy', $r) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus laporan ini?')">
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

    @if(method_exists($reports, 'links') && $reports->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $reports->firstItem() }}-{{ $reports->lastItem() }} of {{ $reports->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $reports->links() }}
      </nav>
    </div>
    @endif

    @else
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M4 4h16v4H4z"/><path d="M4 12h10v8H4z"/><path d="M18 12h2v8h-2z"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada laporan</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Buat laporan untuk analisis bisnis Anda.</p>
      <a href="{{ route('reports.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Buat Laporan</span>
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
