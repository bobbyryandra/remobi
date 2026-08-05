@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Insurance Claims</h1>
      <p class="ax-page-head__subtitle">Daftar klaim asuransi unit rental.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('insurance-claims.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Klaim</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- 1 · Total Klaim --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Klaim {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 5-3.5 8-8 9c-4.5 -1 -8 -4 -8 -9v-6z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Klaim</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Draft / Submitted --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Pending {{ $stats['pending'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Draft / Submitted</div>
      <div class="ax-kpi__value ax-num">{{ $stats['pending'] }}</div>
    </div>
  </div>

  {{-- 3 · Approved / Paid --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Approved {{ $stats['approved'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Approved / Paid</div>
      <div class="ax-kpi__value ax-num">{{ $stats['approved'] }}</div>
    </div>
  </div>

  {{-- 4 · Rejected --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Rejected {{ $stats['rejected'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6"/><path d="M9 9l6 6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Rejected</div>
      <div class="ax-kpi__value ax-num">{{ $stats['rejected'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Insurance claim table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Klaim Asuransi</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $claims->total() }} total klaim</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('insurance-claims.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari plat nomor / deskripsi..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari klaim">
          </div>
          <select class="ax-select ax-select--sm" name="status" aria-label="Filter status" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Status</option>
            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
            <option value="survey" {{ request('status') === 'survey' ? 'selected' : '' }}>Survey</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('status'))
            <a href="{{ route('insurance-claims.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($claims->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:860px;">
        <caption class="ax-visually-hidden">Daftar klaim asuransi</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">No. Booking</th>
            <th class="ax-table__th" scope="col">Plat Nomor</th>
            <th class="ax-table__th" scope="col">Tgl Kejadian</th>
            <th class="ax-table__th" scope="col">Deskripsi</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($claims as $claim)
            @php
              $statusBadge = match($claim->status) {
                'approved' => 'success',
                'paid' => 'success',
                'submitted' => 'info',
                'survey' => 'warning',
                'rejected' => 'danger',
                'draft' => 'neutral',
                default => 'default'
              };
              $statusLabel = match($claim->status) {
                'draft' => 'Draft',
                'submitted' => 'Submitted',
                'survey' => 'Survey',
                'approved' => 'Approved',
                'rejected' => 'Rejected',
                'paid' => 'Paid',
                default => ucfirst($claim->status)
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $claim->booking->no_booking ?? '-' }}</div>
              </td>
              <td class="ax-table__td">
                <div style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $claim->unit->plat_nomor ?? '-' }}</div>
              </td>
              <td class="ax-table__td" style="white-space:nowrap;">{{ $claim->tgl_kejadian?->format('d M Y') }}</td>
              <td class="ax-table__td">
                <div class="ax-text-truncate" style="max-width:240px;color:var(--ax-text);">{{ Illuminate\Support\Str::limit($claim->deskripsi, 50) }}</div>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $statusLabel }}</span>
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('insurance-claims.show', $claim) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('insurance-claims.edit', $claim) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('insurance-claims.destroy', $claim) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus klaim ini?')">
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
    @if(method_exists($claims, 'links') && $claims->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $claims->firstItem() }}-{{ $claims->lastItem() }} of {{ $claims->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $claims->links() }}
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
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada klaim</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah klaim untuk pengajuan asuransi.</p>
      <a href="{{ route('insurance-claims.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Klaim</span>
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
