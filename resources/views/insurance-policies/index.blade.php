@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Insurance Policies</h1>
      <p class="ax-page-head__subtitle">Polis asuransi unit kendaraan</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('insurance-policies.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Policy</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- 1 · Total Policy --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Policy {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 5-3.5 8-8 9c-4.5 -1 -8 -4 -8 -9v-6z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Policy</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Active --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Active {{ $stats['active'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Active</div>
      <div class="ax-kpi__value ax-num">{{ $stats['active'] }}</div>
    </div>
  </div>

  {{-- 3 · Coverage Amount --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Coverage Rp{{ number_format($stats['coverage_amount'], 0, ',', '.') }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Coverage</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['coverage_amount'], 0, ',', '.') }}</div>
    </div>
  </div>

  {{-- 4 · Expired --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Expired {{ $stats['expired'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Expired / Cancelled</div>
      <div class="ax-kpi__value ax-num">{{ $stats['expired'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Insurance policy table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Polis Asuransi</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $insurancePolicies->total() }} total policy</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('insurance-policies.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari policy / provider..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari policy">
          </div>
          <select class="ax-select ax-select--sm" name="status" aria-label="Filter status" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
          </select>
          <select class="ax-select ax-select--sm" name="coverage_type" aria-label="Filter coverage" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Coverage</option>
            <option value="comprehensive" {{ request('coverage_type') === 'comprehensive' ? 'selected' : '' }}>Comprehensive</option>
            <option value="third_party" {{ request('coverage_type') === 'third_party' ? 'selected' : '' }}>Third Party</option>
            <option value="fire_theft" {{ request('coverage_type') === 'fire_theft' ? 'selected' : '' }}>Fire & Theft</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('status') || request('coverage_type'))
            <a href="{{ route('insurance-policies.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($insurancePolicies->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:960px;">
        <caption class="ax-visually-hidden">Daftar polis asuransi</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Unit (Plat Nomor)</th>
            <th class="ax-table__th" scope="col" style="min-width:140px;">Policy Number</th>
            <th class="ax-table__th" scope="col">Provider</th>
            <th class="ax-table__th" scope="col">Coverage Type</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col">Valid Until</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($insurancePolicies as $insurancePolicy)
            @php
              $coverageBadge = match($insurancePolicy->coverage_type) {
                'comprehensive' => 'success',
                'third_party' => 'info',
                'fire_theft' => 'warning',
                default => 'default'
              };
              $statusBadge = match($insurancePolicy->status) {
                'active' => 'success',
                'expired' => 'danger',
                'cancelled' => 'neutral',
                default => 'default'
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $insurancePolicy->unit->plat_nomor ?? '-' }}</div>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $insurancePolicy->unit->merk ?? '' }} {{ $insurancePolicy->unit->model ?? '' }}</div>
              </td>
              <td class="ax-table__td">
                <code style="font-family:var(--ax-font-mono);font-size:var(--ax-text-sm);color:var(--ax-text-strong);">{{ $insurancePolicy->policy_number }}</code>
              </td>
              <td class="ax-table__td">
                <div style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $insurancePolicy->provider }}</div>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $coverageBadge }}"><span class="ax-badge__dot"></span>{{ str_replace('_', ' ', ucfirst($insurancePolicy->coverage_type)) }}</span>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($insurancePolicy->status) }}</span>
              </td>
              <td class="ax-table__td" style="white-space:nowrap;">
                {{ $insurancePolicy->valid_until?->format('d M Y') }}
                @if($insurancePolicy->valid_until && $insurancePolicy->valid_until->isPast())
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--danger" style="margin-left:6px;"><span class="ax-badge__dot"></span>Expired</span>
                @endif
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('insurance-policies.show', $insurancePolicy) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('insurance-policies.edit', $insurancePolicy) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('insurance-policies.destroy', $insurancePolicy) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus policy ini?')">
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
    @if(method_exists($insurancePolicies, 'links') && $insurancePolicies->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $insurancePolicies->firstItem() }}-{{ $insurancePolicies->lastItem() }} of {{ $insurancePolicies->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $insurancePolicies->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M12 3l8 3v6c0 5-3.5 8-8 9c-4.5 -1 -8 -4 -8 -9v-6z"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada data policy</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah polis untuk asuransi unit.</p>
      <a href="{{ route('insurance-policies.create') }}" class="ax-btn ax-btn--secondary">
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
