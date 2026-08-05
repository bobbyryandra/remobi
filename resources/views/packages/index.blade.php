@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Paket Rental</h1>
      <p class="ax-page-head__subtitle">Daftar paket harga rental</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('packages.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Paket</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- 1 · Total Paket --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Paket {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0 -1 -1.73l-7 -4a2 2 0 0 0 -2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7 -4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96L12 12.01l8.73 -5.05"/><path d="M12 22V12"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Paket</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Aktif --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Aktif {{ $stats['active'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Aktif</div>
      <div class="ax-kpi__value ax-num">{{ $stats['active'] }}</div>
    </div>
  </div>

  {{-- 3 · Dengan Supir --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Dengan Supir {{ $stats['dengan_supir'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 17H3v-6l2-5h11l2 5v6h-2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Dengan Supir</div>
      <div class="ax-kpi__value ax-num">{{ $stats['dengan_supir'] }}</div>
    </div>
  </div>

  {{-- 4 · Lepas Kunci --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Lepas Kunci {{ $stats['lepas_kunci'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="M10.85 12.15L19 4"/><path d="M18 5l2 2"/><path d="M15 8l2 2"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Lepas Kunci</div>
      <div class="ax-kpi__value ax-num">{{ $stats['lepas_kunci'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Package table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Paket Rental</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $packages->total() }} total paket</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('packages.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari nama paket..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari paket">
          </div>
          <select class="ax-select ax-select--sm" name="tipe" aria-label="Filter tipe" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Tipe</option>
            <option value="harian" {{ request('tipe') === 'harian' ? 'selected' : '' }}>Harian</option>
            <option value="mingguan" {{ request('tipe') === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
            <option value="bulanan" {{ request('tipe') === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
            <option value="tahunan" {{ request('tipe') === 'tahunan' ? 'selected' : '' }}>Tahunan</option>
          </select>
          <select class="ax-select ax-select--sm" name="jenis" aria-label="Filter jenis" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Jenis</option>
            <option value="lepas_kunci" {{ request('jenis') === 'lepas_kunci' ? 'selected' : '' }}>Lepas Kunci</option>
            <option value="dengan_supir" {{ request('jenis') === 'dengan_supir' ? 'selected' : '' }}>Dengan Supir</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('tipe') || request('jenis'))
            <a href="{{ route('packages.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($packages->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:960px;">
        <caption class="ax-visually-hidden">Daftar paket rental</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Nama Paket</th>
            <th class="ax-table__th" scope="col">Tipe</th>
            <th class="ax-table__th" scope="col">Jenis</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Tarif</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Min. Hari</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($packages as $package)
            @php
              $tipeBadge = match($package->tipe) {
                'harian' => 'warning',
                'mingguan' => 'info',
                'bulanan' => 'accent',
                'tahunan' => 'success',
                default => 'default'
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <a href="{{ route('packages.show', $package) }}" style="color:var(--ax-accent);font-weight:600;text-decoration:none;">{{ $package->nama }}</a>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $tipeBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($package->tipe) }}</span>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $package->jenis === 'lepas_kunci' ? 'neutral' : 'accent' }}"><span class="ax-badge__dot"></span>{{ $package->jenis === 'lepas_kunci' ? 'Lepas Kunci' : 'Dengan Supir' }}</span>
              </td>
              <td class="ax-table__td ax-table__th--num" style="font-weight:var(--ax-weight-semibold);color:var(--ax-text-strong);white-space:nowrap;">Rp{{ number_format($package->tarif, 0, ',', '.') }}</td>
              <td class="ax-table__td ax-table__th--num">{{ $package->min_hari ?? '-' }} hari</td>
              <td class="ax-table__td">
                @if($package->is_active)
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--success"><span class="ax-badge__dot"></span>Aktif</span>
                @else
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--danger"><span class="ax-badge__dot"></span>Nonaktif</span>
                @endif
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('packages.show', $package) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('packages.edit', $package) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('packages.destroy', $package) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus paket ini?')">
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
    @if(method_exists($packages, 'links') && $packages->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $packages->firstItem() }}-{{ $packages->lastItem() }} of {{ $packages->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $packages->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M21 16V8a2 2 0 0 0 -1 -1.73l-7 -4a2 2 0 0 0 -2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7 -4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96L12 12.01l8.73 -5.05"/><path d="M12 22V12"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada paket</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah paket untuk harga rental.</p>
      <a href="{{ route('packages.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Paket</span>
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
