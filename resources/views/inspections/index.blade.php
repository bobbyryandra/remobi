@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Inspeksi</h1>
      <p class="ax-page-head__subtitle">Daftar inspeksi serah terima unit</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('inspections.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Inspeksi</span>
      </a>
    </div>
  </div>
</div>

{{-- KPI STATS ROW --}}
<div class="ax-dash-grid">
  {{-- 1 · Total Inspeksi --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Inspeksi {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3l8 -8"/><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Inspeksi</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Lulus --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Lulus {{ $stats['lulus'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Lulus</div>
      <div class="ax-kpi__value ax-num">{{ $stats['lulus'] }}</div>
    </div>
  </div>

  {{-- 3 · Perlu Perbaikan --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Perlu Perbaikan {{ $stats['perlu_perbaikan'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.24 20l-4.24 -1.6l-4.24 1.6l4.24 -14.4l4.24 14.4"/><path d="M20 6l-4 0l-2 6l4 0l-2 6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Perlu Perbaikan</div>
      <div class="ax-kpi__value ax-num">{{ $stats['perlu_perbaikan'] }}</div>
    </div>
  </div>

  {{-- 4 · Gagal --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Gagal {{ $stats['gagal'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6l-12 12"/><path d="M6 6l12 12"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Gagal</div>
      <div class="ax-kpi__value ax-num">{{ $stats['gagal'] }}</div>
    </div>
  </div>


{{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Inspeksi table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Inspeksi</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $inspections->total() }} total inspeksi</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('inspections.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari booking / unit..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari inspeksi">
          </div>
          <select class="ax-select ax-select--sm" name="status" aria-label="Filter status" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Status</option>
            <option value="lulus" {{ request('status') === 'lulus' ? 'selected' : '' }}>Lulus</option>
            <option value="perlu_perbaikan" {{ request('status') === 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
            <option value="gagal" {{ request('status') === 'gagal' ? 'selected' : '' }}>Gagal</option>
          </select>
          <select class="ax-select ax-select--sm" name="tipe" aria-label="Filter tipe" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Tipe</option>
            <option value="awal" {{ request('tipe') === 'awal' ? 'selected' : '' }}>Awal</option>
            <option value="akhir" {{ request('tipe') === 'akhir' ? 'selected' : '' }}>Akhir</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('status') || request('tipe'))
            <a href="{{ route('inspections.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($inspections->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:900px;">
        <caption class="ax-visually-hidden">Daftar inspeksi serah terima unit</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col" style="min-width:140px;">No. Booking</th>
            <th class="ax-table__th" scope="col">Unit</th>
            <th class="ax-table__th" scope="col">Tgl Inspeksi</th>
            <th class="ax-table__th" scope="col">Tipe</th>
            <th class="ax-table__th" scope="col">KM</th>
            <th class="ax-table__th ax-table__th--num" scope="col">BBM</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($inspections as $inspection)
            @php
              $statusBadge = match($inspection->status) {
                'lulus' => 'success',
                'perlu_perbaikan' => 'warning',
                'gagal' => 'danger',
                default => 'neutral'
              };
              $statusLabel = match($inspection->status) {
                'lulus' => 'Lulus',
                'perlu_perbaikan' => 'Perlu Perbaikan',
                'gagal' => 'Gagal',
                default => ucfirst($inspection->status ?? '-')
              };
              $tipeBadge = $inspection->tipe === 'awal' ? 'info' : 'accent';
              $tipeLabel = $inspection->tipe === 'awal' ? 'Awal' : 'Akhir';
            @endphp
            <tr class="ax-table__row">
              {{-- No. Booking --}}
              <td class="ax-table__td">
                <a href="{{ route('inspections.show', $inspection) }}" style="color:var(--ax-accent);font-weight:600;text-decoration:none;">{{ $inspection->booking->no_booking ?? '-' }}</a>
              </td>

              {{-- Unit --}}
              <td class="ax-table__td">
                <div style="min-width:0;">
                  <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $inspection->booking->unit->plat_nomor ?? '-' }}</div>
                  <div class="ax-text-truncate" style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $inspection->booking->unit->merk ?? '' }} {{ $inspection->booking->unit->model ?? '' }}</div>
                </div>
              </td>

              {{-- Tgl Inspeksi --}}
              <td class="ax-table__td" style="white-space:nowrap;">
                <div style="font-size:var(--ax-text-sm);color:var(--ax-text);">{{ $inspection->created_at?->format('d M Y') }}</div>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $inspection->created_at?->format('H:i') }}</div>
              </td>

              {{-- Tipe --}}
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $tipeBadge }}"><span class="ax-badge__dot"></span>{{ $tipeLabel }}</span>
              </td>

              {{-- KM --}}
              <td class="ax-table__td" style="white-space:nowrap;">
                {{ number_format($inspection->km) }} km
              </td>

              {{-- BBM --}}
              <td class="ax-table__td ax-table__th--num" style="white-space:nowrap;">
                @if($inspection->bbm_liter !== null)
                  {{ $inspection->bbm_liter }} L
                @else
                  <span style="color:var(--ax-text-muted);">—</span>
                @endif
              </td>

              {{-- Status --}}
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $statusLabel }}</span>
              </td>

              {{-- Aksi --}}
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('inspections.show', $inspection) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('inspections.edit', $inspection) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('inspections.destroy', $inspection) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus inspeksi ini?')">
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
    @if(method_exists($inspections, 'links') && $inspections->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $inspections->firstItem() }}–{{ $inspections->lastItem() }} of {{ $inspections->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $inspections->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M9 11l3 3l8 -8"/><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada inspeksi</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah inspeksi untuk mencatat serah terima unit.</p>
      <a href="{{ route('inspections.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Inspeksi</span>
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