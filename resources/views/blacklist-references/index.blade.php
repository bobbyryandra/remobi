@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Blacklist</h1>
      <p class="ax-page-head__subtitle">Daftar hitam customer bermasalah</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('blacklist-references.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Blacklist</span>
      </a>
    </div>
  </div>
</div>

{{-- KPI + TABLE IN ONE GRID --}}
<div class="ax-dash-grid">

  {{-- 1 · Total --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Blacklist">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4"/><path d="M12 16h.01"/><path d="M10.29 3.86l-8.18 14.14c-.41.71.08 1.61.93 1.61h16.92c.85 0 1.34-.9.93-1.61l-8.18-14.14c-.42-.71-1.34-.71-1.76 0z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Blacklist</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Blacklist table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <span class="ax-card__eyebrow">CUSTOMER</span>
        <h2 class="ax-card__title">Daftar Hitam</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $references->total() }} total entri</p>
      </div>
    </div>

    @if($references->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:700px;">
        <caption class="ax-visually-hidden">Daftar blacklist customer</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">NAMA</th>
            <th class="ax-table__th" scope="col">NO. KTP</th>
            <th class="ax-table__th" scope="col">NO. SIM</th>
            <th class="ax-table__th" scope="col">ALASAN</th>
            <th class="ax-table__th" scope="col" style="width:100px;">AKSI</th>
          </tr>
        </thead>
        <tbody>
          @foreach($references as $ref)
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:var(--ax-space-3);flex-wrap:nowrap;">
                  <span class="ax-avatar ax-avatar--sm ax-avatar--squircle" style="background:color-mix(in oklab,var(--ax-danger-500) 18%,transparent);color:var(--ax-danger-500);font-weight:700;font-size:10px;">
                    {{ strtoupper(substr($ref->nama, 0, 1)) }}
                  </span>
                  <div style="min-width:0;">
                    <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $ref->nama }}</div>
                  </div>
                </div>
              </td>
              <td class="ax-table__td" style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);font-family:var(--ax-font-mono);">{{ $ref->no_ktp }}</td>
              <td class="ax-table__td" style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);">{{ $ref->no_sim ?? '-' }}</td>
              <td class="ax-table__td" style="max-width:300px;">
                <div class="ax-text-truncate" style="color:var(--ax-text-muted);">{{ Str::limit($ref->reason, 60) }}</div>
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('blacklist-references.show', $ref) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('blacklist-references.edit', $ref) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('blacklist-references.destroy', $ref) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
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
    @if(method_exists($references, 'links') && $references->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $references->firstItem() }}-{{ $references->lastItem() }} of {{ $references->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $references->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M18.364 18.364a9 9 0 1 0 -12.728 0"/><path d="M8 8l4 4"/><path d="M12 4v5"/><circle cx="12" cy="12" r="1"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada blacklist</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Tambahkan customer bermasalah ke daftar hitam.</p>
      <a href="{{ route('blacklist-references.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Blacklist</span>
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