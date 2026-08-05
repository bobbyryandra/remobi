@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Maintenance</h1>
      <p class="ax-page-head__subtitle">Daftar service dan perbaikan unit armada</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('maintenances.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Maintenance</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- KPI 1 - Total --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Maintenance {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77 -3.77a6 6 0 0 1 -7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1 -3 -3l6.91 -6.91a6 6 0 0 1 7.94 -7.94l-3.76 3.76z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Maintenance</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- KPI 2 - Bulan Ini --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Maintenance Bulan Ini {{ $stats['bulan_ini'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Bulan Ini</div>
      <div class="ax-kpi__value ax-num">{{ $stats['bulan_ini'] }}</div>
    </div>
  </div>

  {{-- KPI 3 - Total Biaya --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Biaya Bulan Ini Rp{{ number_format($stats['total_biaya'], 0, ',', '.') }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Biaya Bulan Ini</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['total_biaya'], 0, ',', '.') }}</div>
    </div>
  </div>

  {{-- KPI 4 - Unit Diservis --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Unit Diservis Bulan Ini {{ $stats['unit_serviced'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 17h14"/><path d="M5 17a2 2 0 1 0 4 0"/><path d="M15 17a2 2 0 1 0 4 0"/><path d="M7 17v-5l1 -3h8l1 3v5"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Unit Diservis</div>
      <div class="ax-kpi__value ax-num">{{ $stats['unit_serviced'] }}</div>
    </div>
  </div>

  {{-- TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Maintenance table">
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Maintenance</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $maintenances->total() }} total maintenance</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('maintenances.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari unit, bengkel, keterangan..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari maintenance">
          </div>
          <select class="ax-select ax-select--sm" name="tipe" aria-label="Filter tipe" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Tipe</option>
            <option value="service_rutin" {{ request('tipe') === 'service_rutin' ? 'selected' : '' }}>Service Rutin</option>
            <option value="perbaikan" {{ request('tipe') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
            <option value="ganti_ban" {{ request('tipe') === 'ganti_ban' ? 'selected' : '' }}>Ganti Ban</option>
            <option value="ganti_accu" {{ request('tipe') === 'ganti_accu' ? 'selected' : '' }}>Ganti Accu</option>
            <option value="pajak" {{ request('tipe') === 'pajak' ? 'selected' : '' }}>Pajak</option>
            <option value="asuransi" {{ request('tipe') === 'asuransi' ? 'selected' : '' }}>Asuransi</option>
            <option value="lainnya" {{ request('tipe') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('tipe'))
            <a href="{{ route('maintenances.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($maintenances->count() > 0)
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:900px;">
        <caption class="ax-visually-hidden">Daftar maintenance armada</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Unit</th>
            <th class="ax-table__th" scope="col">Tipe</th>
            <th class="ax-table__th ax-table__th--num" scope="col">KM</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Biaya</th>
            <th class="ax-table__th" scope="col">Tanggal</th>
            <th class="ax-table__th" scope="col">Bengkel</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($maintenances as $m)
            @php
              $tipeBadge = match($m->tipe) {
                'service_rutin' => 'info',
                'perbaikan' => 'warning',
                'ganti_ban', 'ganti_accu' => 'accent',
                'pajak', 'asuransi' => 'success',
                default => 'neutral'
              };
              $tipeLabel = str_replace('_', ' ', $m->tipe);
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div style="min-width:0;">
                  <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $m->unit->plat_nomor ?? '-' }}</div>
                  <div class="ax-text-truncate" style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $m->unit->merk ?? '' }} {{ $m->unit->model ?? '' }}</div>
                </div>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $tipeBadge }}"><span class="ax-badge__dot"></span>{{ ucwords($tipeLabel) }}</span>
              </td>
              <td class="ax-table__td ax-table__th--num" style="font-family:var(--ax-font-mono);">{{ $m->km_saat_ini ? number_format($m->km_saat_ini) : '-' }}</td>
              <td class="ax-table__td ax-table__th--num" style="font-weight:var(--ax-weight-semibold);white-space:nowrap;">Rp{{ number_format($m->biaya, 0, ',', '.') }}</td>
              <td class="ax-table__td" style="white-space:nowrap;">{{ $m->tgl_service?->format('d M Y') }}</td>
              <td class="ax-table__td">{{ $m->bengkel ?? '-' }}</td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('maintenances.show', $m) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('maintenances.edit', $m) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('maintenances.destroy', $m) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus maintenance ini?')">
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

    @if(method_exists($maintenances, 'links') && $maintenances->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $maintenances->firstItem() }}-{{ $maintenances->lastItem() }} of {{ $maintenances->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $maintenances->links() }}
      </nav>
    </div>
    @endif

    @else
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77 -3.77a6 6 0 0 1 -7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1 -3 -3l6.91 -6.91a6 6 0 0 1 7.94 -7.94l-3.76 3.76z"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada maintenance</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Catat service atau perbaikan unit armada Anda.</p>
      <a href="{{ route('maintenances.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Maintenance</span>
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
