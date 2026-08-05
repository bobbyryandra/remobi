@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Kontrak Vendor</h1>
      <p class="ax-page-head__subtitle">Daftar kontrak sewa unit dari vendor.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('vendor-contracts.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Kontrak</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- 1 · Total Kontrak --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Kontrak {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0 -2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h8"/><path d="M8 9h2"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Kontrak</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Aktif --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Kontrak Aktif {{ $stats['aktif'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Aktif</div>
      <div class="ax-kpi__value ax-num">{{ $stats['aktif'] }}</div>
    </div>
  </div>

  {{-- 3 · Draft --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Draft {{ $stats['draft'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Draft</div>
      <div class="ax-kpi__value ax-num">{{ $stats['draft'] }}</div>
    </div>
  </div>

  {{-- 4 · Berakhir --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Berakhir {{ $stats['berakhir'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7l16 0"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Berakhir</div>
      <div class="ax-kpi__value ax-num">{{ $stats['berakhir'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Vendor contract table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Kontrak Vendor</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $contracts->total() }} total kontrak</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('vendor-contracts.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari no. kontrak / vendor..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari kontrak">
          </div>
          <select class="ax-select ax-select--sm" name="status" aria-label="Filter status" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Status</option>
            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="berakhir" {{ request('status') === 'berakhir' ? 'selected' : '' }}>Berakhir</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('status'))
            <a href="{{ route('vendor-contracts.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($contracts->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:1060px;">
        <caption class="ax-visually-hidden">Daftar kontrak vendor</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col" style="min-width:140px;">No. Kontrak</th>
            <th class="ax-table__th" scope="col">Vendor</th>
            <th class="ax-table__th" scope="col">Unit</th>
            <th class="ax-table__th" scope="col">Mulai</th>
            <th class="ax-table__th" scope="col">Selesai</th>
            <th class="ax-table__th" scope="col">Biaya</th>
            <th class="ax-table__th" scope="col">Settlement</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contracts as $c)
            @php
              $statusBadge = match($c->status) {
                'aktif' => 'success',
                'berakhir' => 'neutral',
                'draft' => 'warning',
                default => 'default'
              };
              $statusLabel = match($c->status) {
                'aktif' => 'Aktif',
                'berakhir' => 'Berakhir',
                'draft' => 'Draft',
                default => ucfirst($c->status)
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <a href="{{ route('vendor-contracts.show', $c) }}" style="color:var(--ax-accent);font-weight:600;text-decoration:none;">{{ $c->nomor_kontrak }}</a>
              </td>
              <td class="ax-table__td">
                <div style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $c->vendor->nama_perusahaan ?? '-' }}</div>
              </td>
              <td class="ax-table__td">
                <div style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $c->unit->plat_nomor ?? '-' }}</div>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $c->unit->merk ?? '' }} {{ $c->unit->model ?? '' }}</div>
              </td>
              <td class="ax-table__td" style="white-space:nowrap;">{{ $c->tanggal_mulai?->format('d M Y') }}</td>
              <td class="ax-table__td" style="white-space:nowrap;">{{ $c->tanggal_selesai?->format('d M Y') }}</td>
              <td class="ax-table__td" style="white-space:nowrap;">
                @if($c->tipe_biaya == 'persentase')
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--accent"><span class="ax-badge__dot"></span>{{ $c->nilai_biaya }}%</span>
                @else
                  Rp{{ number_format($c->nilai_biaya, 0, ',', '.') }}
                @endif
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--accent"><span class="ax-badge__dot"></span>{{ str_replace('_', ' ', ucfirst($c->settlement_cycle)) }}</span>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $statusLabel }}</span>
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('vendor-contracts.show', $c) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('vendor-contracts.edit', $c) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('vendor-contracts.destroy', $c) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus kontrak ini?')">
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
    @if(method_exists($contracts, 'links') && $contracts->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $contracts->firstItem() }}-{{ $contracts->lastItem() }} of {{ $contracts->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $contracts->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M14 2H6a2 2 0 0 0 -2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h8"/><path d="M8 9h2"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada kontrak vendor</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah kontrak untuk mengelola sewa unit vendor.</p>
      <a href="{{ route('vendor-contracts.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Kontrak</span>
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
