@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Konflik Driver</h1>
      <p class="ax-page-head__subtitle">Daftar konflik dan masalah driver</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('driver-conflicts.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Konflik</span>
      </a>
    </div>
  </div>
</div>

{{-- KPI + TABLE IN ONE GRID --}}
<div class="ax-dash-grid">

  {{-- 1 · Total --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Konflik">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4"/><path d="M12 16h.01"/><path d="M10.29 3.86l-8.18 14.14c-.41.71.08 1.61.93 1.61h16.92c.85 0 1.34-.9.93-1.61l-8.18-14.14c-.42-.71-1.34-.71-1.76 0z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Konflik</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Pending --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Konflik Pending">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Pending</div>
      <div class="ax-kpi__value ax-num">{{ $stats['pending'] }}</div>
    </div>
  </div>

  {{-- 3 · Resolved --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Konflik Resolved">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Resolved</div>
      <div class="ax-kpi__value ax-num">{{ $stats['resolved'] }}</div>
    </div>
  </div>

  {{-- 4 · Double Booking --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Double Booking">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M14 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M4 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Double Booking</div>
      <div class="ax-kpi__value ax-num">{{ $stats['double_booking'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Konflik driver table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <span class="ax-card__eyebrow">OPERASIONAL</span>
        <h2 class="ax-card__title">Daftar Konflik Driver</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $driverConflicts->total() }} total konflik</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('driver-conflicts.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari konflik..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari konflik">
          </div>
          <select class="ax-select ax-select--sm" name="conflict_type" aria-label="Filter tipe" style="flex:1 1 150px;min-width:130px;">
            <option value="">Semua Tipe</option>
            <option value="double_booking" {{ request('conflict_type') === 'double_booking' ? 'selected' : '' }}>Double Booking</option>
            <option value="license_expired" {{ request('conflict_type') === 'license_expired' ? 'selected' : '' }}>SIM Expired</option>
            <option value="blacklisted" {{ request('conflict_type') === 'blacklisted' ? 'selected' : '' }}>Blacklisted</option>
            <option value="unavailable" {{ request('conflict_type') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
          </select>
          <select class="ax-select ax-select--sm" name="resolved" aria-label="Filter status" style="flex:1 1 150px;min-width:130px;">
            <option value="">Semua Status</option>
            <option value="0" {{ request('resolved') === '0' ? 'selected' : '' }}>Pending</option>
            <option value="1" {{ request('resolved') === '1' ? 'selected' : '' }}>Resolved</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('conflict_type') || request('resolved'))
            <a href="{{ route('driver-conflicts.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($driverConflicts->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:800px;">
        <caption class="ax-visually-hidden">Daftar konflik driver</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Driver</th>
            <th class="ax-table__th" scope="col">Tipe Konflik</th>
            <th class="ax-table__th" scope="col">Deskripsi</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col">Tanggal</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($driverConflicts as $conflict)
            @php
              $typeBadge = match($conflict->conflict_type) {
                'double_booking' => 'warning',
                'license_expired' => 'danger',
                'blacklisted' => 'danger',
                'unavailable' => 'info',
                default => 'default'
              };
              $typeLabel = match($conflict->conflict_type) {
                'double_booking' => 'Double Booking',
                'license_expired' => 'SIM Expired',
                'blacklisted' => 'Blacklisted',
                'unavailable' => 'Unavailable',
                default => ucfirst($conflict->conflict_type)
              };
              $statusBadge = $conflict->resolved ? 'success' : 'warning';
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:var(--ax-space-3);flex-wrap:nowrap;">
                  <span class="ax-avatar ax-avatar--sm ax-avatar--squircle" style="background:color-mix(in oklab,var(--ax-viz-violet) 18%,transparent);color:var(--ax-viz-violet);font-weight:700;font-size:10px;">
                    {{ strtoupper(substr($conflict->driver->nama ?? 'X', 0, 1)) }}
                  </span>
                  <div style="min-width:0;">
                    <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $conflict->driver->nama ?? '-' }}</div>
                  </div>
                </div>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $typeBadge }}"><span class="ax-badge__dot"></span>{{ $typeLabel }}</span>
              </td>
              <td class="ax-table__td" style="max-width:300px;">
                <div class="ax-text-truncate" style="color:var(--ax-text-muted);">{{ Str::limit($conflict->description, 60) }}</div>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $conflict->resolved ? 'Resolved' : 'Pending' }}</span>
              </td>
              <td class="ax-table__td" style="font-size:var(--ax-text-sm);color:var(--ax-text-subtle);white-space:nowrap;">
                {{ $conflict->created_at?->format('d M Y') }}
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('driver-conflicts.show', $conflict) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('driver-conflicts.edit', $conflict) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('driver-conflicts.destroy', $conflict) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus konflik ini?')">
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
    @if(method_exists($driverConflicts, 'links') && $driverConflicts->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $driverConflicts->firstItem() }}–{{ $driverConflicts->lastItem() }} of {{ $driverConflicts->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $driverConflicts->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M12 9v4"/><path d="M12 16h.01"/><path d="M10.29 3.86l-8.18 14.14c-.41.71.08 1.61.93 1.61h16.92c.85 0 1.34-.9.93-1.61l-8.18-14.14c-.42-.71-1.34-.71-1.76 0z"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada konflik</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai catat konflik driver untuk mengelola masalah.</p>
      <a href="{{ route('driver-conflicts.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Konflik</span>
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