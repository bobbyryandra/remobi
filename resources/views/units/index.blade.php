@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Unit Kendaraan</h1>
      <p class="ax-page-head__subtitle">Daftar seluruh unit kendaraan yang tersedia</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('units.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Unit</span>
      </a>
    </div>
  </div>
</div>

{{-- KPI STATS + DATA TABLE IN ONE GRID --}}
<div class="ax-dash-grid">

  {{-- 1 · Total Unit --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Unit">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M5 17h-2v-6l2-5h9l2 5v6h-2"/><path d="M14 7l-3 -5"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Unit</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Tersedia --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Unit Tersedia">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Tersedia</div>
      <div class="ax-kpi__value ax-num">{{ $stats['available'] }}</div>
    </div>
  </div>

  {{-- 3 · Disewa --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Unit Disewa">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Disewa</div>
      <div class="ax-kpi__value ax-num">{{ $stats['rented'] }}</div>
    </div>
  </div>

  {{-- 4 · Maintenance --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Unit Maintenance">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.066 2.573c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.573 1.066c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.066 -2.573c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.573 -1.066z"/><circle cx="12" cy="12" r="3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Maintenance</div>
      <div class="ax-kpi__value ax-num">{{ $stats['maintenance'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Unit table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <span class="ax-card__eyebrow">Armada</span>
        <h2 class="ax-card__title">Daftar Unit</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $units->total() }} total unit</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('units.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Plat nomor, merk..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari unit">
          </div>
          <select class="ax-select ax-select--sm" name="status" aria-label="Filter status" style="flex:1 1 150px;min-width:130px;">
            <option value="">Semua Status</option>
            <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
            <option value="rented" {{ request('status') === 'rented' ? 'selected' : '' }}>Disewa</option>
            <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
          </select>
          <select class="ax-select ax-select--sm" name="ownership_type" aria-label="Filter kepemilikan" style="flex:1 1 150px;min-width:130px;">
            <option value="">Semua</option>
            <option value="owned" {{ request('ownership_type') === 'owned' ? 'selected' : '' }}>Milik Sendiri</option>
            <option value="vendor" {{ request('ownership_type') === 'vendor' ? 'selected' : '' }}>Vendor</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('status') || request('ownership_type'))
            <a href="{{ route('units.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($units->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:900px;">
        <caption class="ax-visually-hidden">Daftar unit kendaraan</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col" style="min-width:140px;">Plat Nomor</th>
            <th class="ax-table__th" scope="col">Kendaraan</th>
            <th class="ax-table__th" scope="col">Tahun</th>
            <th class="ax-table__th" scope="col">Warna</th>
            <th class="ax-table__th" scope="col">Kepemilikan</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th ax-table__th--num" scope="col">KM</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($units as $unit)
            @php
              $statusBadge = match($unit->status) {
                'available' => 'success',
                'rented' => 'info',
                'maintenance' => 'warning',
                default => 'neutral'
              };
              $statusLabel = match($unit->status) {
                'available' => 'Tersedia',
                'rented' => 'Disewa',
                'maintenance' => 'Maintenance',
                default => ucfirst($unit->status)
              };
              $ownBadge = $unit->ownership_type === 'owned' ? 'primary' : 'warning';
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <a href="{{ route('units.show', $unit) }}" style="color:var(--ax-accent);font-weight:600;text-decoration:none;">{{ $unit->plat_nomor }}</a>
              </td>
              <td class="ax-table__td">
                <div style="min-width:0;">
                  <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $unit->merk }}</div>
                  <div class="ax-text-truncate" style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $unit->model }}</div>
                </div>
              </td>
              <td class="ax-table__td">{{ $unit->tahun }}</td>
              <td class="ax-table__td">{{ $unit->warna }}</td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $ownBadge }}"><span class="ax-badge__dot"></span>{{ $unit->ownership_type === 'owned' ? 'Milik Sendiri' : 'Vendor' }}</span>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $statusLabel }}</span>
              </td>
              <td class="ax-table__td ax-table__th--num" style="font-weight:var(--ax-weight-semibold);white-space:nowrap;">{{ number_format($unit->km_sekarang ?? 0, 0, ',', '.') }} km</td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('units.show', $unit) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('units.edit', $unit) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('units.destroy', $unit) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus unit ini?')">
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
    @if(method_exists($units, 'links') && $units->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $units->firstItem() }}–{{ $units->lastItem() }} of {{ $units->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $units->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M5 17h-2v-6l2-5h9l2 5v6h-2"/><path d="M14 7l-3 -5"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada unit</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah unit kendaraan untuk mengelola armada.</p>
      <a href="{{ route('units.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Unit</span>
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