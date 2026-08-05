@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Fuel Policies</h1>
      <p class="ax-page-head__subtitle">Kebijakan dan catatan bahan bakar per booking</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('fuel-policies.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Policy</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- KPI 1 - Total --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Policy {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 22l0 -6a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v6"/><path d="M3 14l1 -6a1 1 0 0 1 1 -1h8a1 1 0 0 1 1 1l1 6"/><path d="M13 7v-3a1 1 0 0 0 -1 -1H6a1 1 0 0 0 -1 1v3"/><path d="M16 19h3a2 2 0 0 0 2 -2v-5l-2 -3"/><path d="M18 12V8a1 1 0 0 0 -1 -1"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Policy</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- KPI 2 - Ada Charge --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Ada Charge {{ $stats['ada_charge'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Ada Fuel Charge</div>
      <div class="ax-kpi__value ax-num">{{ $stats['ada_charge'] }}</div>
    </div>
  </div>

  {{-- KPI 3 - Total Charge --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Charge Rp{{ number_format($stats['total_charge'], 0, ',', '.') }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Charge</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['total_charge'], 0, ',', '.') }}</div>
    </div>
  </div>

  {{-- KPI 4 - Kosong --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Kembali Kosong {{ $stats['kosong'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2C6.5 2 2 6 2 11c0 5 10 11 10 11s10 -6 10 -11c0 -5 -4.5 -9 -10 -9z"/><path d="M12 7v8"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Kembali Kosong</div>
      <div class="ax-kpi__value ax-num">{{ $stats['kosong'] }}</div>
    </div>
  </div>

  {{-- TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Fuel Policies table">
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Fuel Policy</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $fuelPolicies->total() }} total policy</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('fuel-policies.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 200px;min-width:170px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari no. booking, catatan..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari fuel policy">
          </div>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search'))
            <a href="{{ route('fuel-policies.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($fuelPolicies->count() > 0)
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:900px;">
        <caption class="ax-visually-hidden">Daftar fuel policies</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Booking</th>
            <th class="ax-table__th" scope="col">Fuel Start</th>
            <th class="ax-table__th" scope="col">Fuel End</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Fuel Charge</th>
            <th class="ax-table__th" scope="col">Notes</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($fuelPolicies as $fuelPolicy)
            @php
              $fuelBadge = function($level) {
                return match($level) {
                  'full' => 'success',
                  'three_quarters' => 'info',
                  'half' => 'warning',
                  'quarter' => 'warning',
                  'empty' => 'danger',
                  default => 'neutral'
                };
              };
              $fuelLabel = function($level) {
                return match($level) {
                  'full' => 'Full',
                  'three_quarters' => '3/4',
                  'half' => '1/2',
                  'quarter' => '1/4',
                  'empty' => 'Empty',
                  default => ucfirst($level ?? '')
                };
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                @if($fuelPolicy->booking)
                  <a href="{{ route('bookings.show', $fuelPolicy->booking) }}" style="color:var(--ax-accent);font-weight:600;text-decoration:none;">{{ $fuelPolicy->booking->no_booking }}</a>
                @else
                  <span style="color:var(--ax-text-muted);">-</span>
                @endif
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $fuelBadge($fuelPolicy->fuel_level_start) }}"><span class="ax-badge__dot"></span>{{ $fuelLabel($fuelPolicy->fuel_level_start) }}</span>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $fuelBadge($fuelPolicy->fuel_level_end) }}"><span class="ax-badge__dot"></span>{{ $fuelLabel($fuelPolicy->fuel_level_end) }}</span>
              </td>
              <td class="ax-table__td ax-table__th--num" style="white-space:nowrap;font-weight:var(--ax-weight-semibold);">Rp{{ number_format($fuelPolicy->fuel_charge ?? 0, 0, ',', '.') }}</td>
              <td class="ax-table__td"><span class="ax-text-truncate" style="display:inline-block;max-width:250px;color:var(--ax-text-subtle);">{{ $fuelPolicy->notes ? Str::limit($fuelPolicy->notes, 50) : '-' }}</span></td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('fuel-policies.show', $fuelPolicy) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('fuel-policies.edit', $fuelPolicy) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('fuel-policies.destroy', $fuelPolicy) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus policy ini?')">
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

    @if(method_exists($fuelPolicies, 'links') && $fuelPolicies->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $fuelPolicies->firstItem() }}-{{ $fuelPolicies->lastItem() }} of {{ $fuelPolicies->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $fuelPolicies->links() }}
      </nav>
    </div>
    @endif

    @else
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M3 22l0 -6a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v6"/><path d="M3 14l1 -6a1 1 0 0 1 1 -1h8a1 1 0 0 1 1 1l1 6"/><path d="M13 7v-3a1 1 0 0 0 -1 -1H6a1 1 0 0 0 -1 1v3"/><path d="M16 19h3a2 2 0 0 0 2 -2v-5l-2 -3"/><path d="M18 12V8a1 1 0 0 0 -1 -1"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada fuel policy</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Catat kondisi bahan bakar untuk booking Anda.</p>
      <a href="{{ route('fuel-policies.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Policy</span>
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
