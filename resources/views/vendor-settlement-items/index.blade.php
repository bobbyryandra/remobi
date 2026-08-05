@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Item Settlement</h1>
      <p class="ax-page-head__subtitle">Detail per-booking dalam settlement vendor.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('vendor-settlement-items.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Item</span>
      </a>
    </div>
  </div>
</div>

{{-- KPI STATS ROW --}}
<div class="ax-dash-grid">
  {{-- 1 - Total Items --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Item {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16"/><path d="M4 7l1 13a1 1 0 0 0 1 1h12a1 1 0 0 0 1 -1l1 -13"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Item</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 - Total Tarif Sewa --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Tarif Sewa Rp{{ number_format($stats['total_tarif'], 0, ',', '.') }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Tarif Sewa</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['total_tarif'], 0, ',', '.') }}</div>
    </div>
  </div>

  {{-- 3 - Total Vendor Cost --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Vendor Cost Rp{{ number_format($stats['total_cost'], 0, ',', '.') }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 19q0 1 1 1h16q1 0 1 -1"/><path d="M3 19V8a1 1 0 0 1 1 -1h4.586a1 1 0 0 1 .707.293l3.414 3.414a1 1 0 0 0 .707.293H20a1 1 0 0 1 1 1V19"/><path d="M7 11V7m0 4h10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Vendor Cost</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['total_cost'], 0, ',', '.') }}</div>
    </div>
  </div>

  {{-- 4 - Total Margin --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Margin Rp{{ number_format($stats['total_margin'], 0, ',', '.') }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l6 -6l4 4l8 -8"/><path d="M14 7l7 0l0 7"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Margin</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['total_margin'], 0, ',', '.') }}</div>
    </div>
  </div>

{{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Settlement items table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <span class="ax-card__eyebrow">SETTLEMENT ITEMS</span>
        <h2 class="ax-card__title">Daftar Item Settlement</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $items->total() }} total item</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('vendor-settlement-items.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 220px;min-width:180px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari booking / vendor..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari booking atau vendor">
          </div>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search'))
            <a href="{{ route('vendor-settlement-items.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($items->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:960px;">
        <caption class="ax-visually-hidden">Daftar item settlement vendor</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col" style="min-width:160px;">Settlement</th>
            <th class="ax-table__th" scope="col">Booking</th>
            <th class="ax-table__th" scope="col">Tanggal</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Hari</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Tarif Sewa</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Vendor Cost</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Margin</th>
            <th class="ax-table__th" scope="col" style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($items as $i)
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $i->settlement->vendor->nama_perusahaan ?? '-' }}</td>
              <td class="ax-table__td" style="color:var(--ax-text-muted);">{{ $i->booking->no_booking ?? '-' }}</td>
              <td class="ax-table__td" style="white-space:nowrap;color:var(--ax-text-muted);font-family:var(--ax-font-mono);font-size:var(--ax-text-sm);">{{ $i->tanggal instanceof \Illuminate\Support\Carbon ? $i->tanggal->format('d M Y') : $i->tanggal }}</td>
              <td class="ax-table__td ax-table__td--num">{{ $i->hari }}</td>
              <td class="ax-table__td ax-table__td--num" style="color:var(--ax-text-strong);font-weight:var(--ax-weight-semibold);">Rp{{ number_format($i->tarif_sewa, 0, ',', '.') }}</td>
              <td class="ax-table__td ax-table__td--num" style="color:var(--ax-text);">Rp{{ number_format($i->vendor_cost, 0, ',', '.') }}</td>
              <td class="ax-table__td ax-table__td--num" style="color:var(--ax-viz-emerald);font-weight:var(--ax-weight-semibold);">Rp{{ number_format($i->margin, 0, ',', '.') }}</td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a href="{{ route('vendor-settlement-items.show', $i) }}" class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" aria-label="Lihat Detail">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:18px;height:18px;"><path d="M2 12s3-7.5 10-7.5 10 7.5 10 7.5-3 7.5-10 7.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </a>
                  <a href="{{ route('vendor-settlement-items.edit', $i) }}" class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" aria-label="Edit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:18px;height:18px;"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('vendor-settlement-items.destroy', $i) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus item ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="ax-btn ax-btn--ghost ax-btn--icon ax-btn--sm" aria-label="Hapus" style="color:var(--ax-danger-500);">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:18px;height:18px;"><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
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
    @if(method_exists($items, 'links') && $items->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $items->firstItem() }}-{{ $items->lastItem() }} of {{ $items->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $items->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M4 7h16"/><path d="M4 7l1 13a1 1 0 0 0 1 1h12a1 1 0 0 0 1 -1l1 -13"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada item</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah item settlement untuk rekam jejak vendor.</p>
      <a href="{{ route('vendor-settlement-items.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Item</span>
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
