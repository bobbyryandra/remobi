@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Claim Documents</h1>
      <p class="ax-page-head__subtitle">Daftar dokumen klaim asuransi.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('claim-documents.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Dokumen</span>
      </a>
    </div>
  </div>
</div>

{{-- KPI STATS ROW --}}
<div class="ax-dash-grid">
  {{-- 1 - Total --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Dokumen {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1 -2 -2V5a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Dokumen</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 - Kontrak --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Dokumen Kontrak {{ $stats['kontrak'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 14l-4 -4l4 -4"/><path d="M16 10l4 4l-4 4"/><path d="M14 4l-4 16"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Dokumen Kontrak</div>
      <div class="ax-kpi__value ax-num">{{ $stats['kontrak'] }}</div>
    </div>
  </div>

  {{-- 3 - Polis --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Dokumen Polis {{ $stats['polis'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 4v5c0 5 -3.5 8 -8 9c-4.5 -1 -8 -4 -8 -9V7l8 -4z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Dokumen Polis</div>
      <div class="ax-kpi__value ax-num">{{ $stats['polis'] }}</div>
    </div>
  </div>

  {{-- 4 - Lainnya --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Dokumen Lainnya {{ $stats['lainnya'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7l9 -4l9 4"/><path d="M3 7v10l9 4l9 -4V7"/><path d="M3 7l9 4l9 -4"/><path d="M12 11v10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Lainnya</div>
      <div class="ax-kpi__value ax-num">{{ $stats['lainnya'] }}</div>
    </div>
  </div>

{{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Claim documents table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <span class="ax-card__eyebrow">CLAIM DOCUMENTS</span>
        <h2 class="ax-card__title">Daftar Dokumen Klaim</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $documents->total() }} total dokumen</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('claim-documents.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari dokumen..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari dokumen">
          </div>
          <select class="ax-select ax-select--sm" name="tipe" aria-label="Filter tipe" style="flex:1 1 140px;min-width:120px;">
            <option value="">Semua Tipe</option>
            <option value="kontrak" {{ request('tipe') === 'kontrak' ? 'selected' : '' }}>Kontrak</option>
            <option value="polis" {{ request('tipe') === 'polis' ? 'selected' : '' }}>Polis</option>
            <option value="lainnya" {{ request('tipe') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('tipe'))
            <a href="{{ route('claim-documents.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($documents->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:700px;">
        <caption class="ax-visually-hidden">Daftar dokumen klaim asuransi</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Claim ID</th>
            <th class="ax-table__th" scope="col">Tipe</th>
            <th class="ax-table__th" scope="col">File URL</th>
            <th class="ax-table__th" scope="col" style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($documents as $document)
            @php
              $tipeBadge = match($document->tipe) {
                'kontrak' => 'accent',
                'polis'   => 'info',
                default   => 'neutral',
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $document->insuranceClaim->claim_number ?? '#' . $document->claim_id }}</td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $tipeBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($document->tipe) }}</span>
              </td>
              <td class="ax-table__td">
                <a href="{{ $document->file_url }}" target="_blank" rel="noopener" style="text-decoration:none;color:var(--ax-accent);">{{ Str::limit($document->file_url, 50) }}</a>
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a href="{{ route('claim-documents.show', $document) }}" class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" aria-label="Lihat Detail">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:18px;height:18px;"><path d="M2 12s3-7.5 10-7.5 10 7.5 10 7.5-3 7.5-10 7.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </a>
                  <a href="{{ route('claim-documents.edit', $document) }}" class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" aria-label="Edit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:18px;height:18px;"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('claim-documents.destroy', $document) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus dokumen ini?')">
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
    @if(method_exists($documents, 'links') && $documents->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $documents->firstItem() }}-{{ $documents->lastItem() }} of {{ $documents->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $documents->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1 -2 -2V5a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada dokumen</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah dokumen klaim untuk arsip asuransi.</p>
      <a href="{{ route('claim-documents.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Dokumen</span>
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
