@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Kontrak Korporat</h1>
      <p class="ax-page-head__subtitle">Manajemen kontrak tahunan corporate dengan billing bulanan</p>
    </div>
    <div class="ax-page-head__actions">
      <div class="ax-cluster" style="gap:var(--ax-space-2);flex-wrap:nowrap;">
        <a href="{{ route('corporate-contracts.ar-aging') }}" class="ax-btn ax-btn--secondary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 5l18 0"/><path d="M3 12l18 0"/><path d="M3 19l18 0"/></svg>
          <span class="ax-btn__label">AR Aging</span>
        </a>
        <a href="{{ route('corporate-contracts.create') }}" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
          <span class="ax-btn__label">Tambah Kontrak</span>
        </a>
      </div>
    </div>
  </div>
</div>

{{-- KPI Stats Row --}}
<div class="ax-dash-grid">

  {{-- 1 - Total Kontrak --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Kontrak {{ $stats['total_contracts'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12l2 2l4 -4"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Kontrak</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total_contracts'] }}</div>
    </div>
  </div>

  {{-- 2 - Nilai Kontrak Tahunan --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Nilai Tahunan">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Nilai Kontrak Tahunan</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['total_annual_value'], 0, ',', '.') }}</div>
    </div>
  </div>

  {{-- 3 - Pendapatan Bulanan Berulang --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Pendapatan Bulanan Berulang">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 1l4 4l-4 4"/><path d="M3 11V9a4 4 0 0 1 4 -4h14"/><path d="M7 23l-4 -4l4 -4"/><path d="M21 13v2a4 4 0 0 1 -4 4H3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">MRR (Pendapatan / Bulan)</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['monthly_recurring'], 0, ',', '.') }}</div>
    </div>
  </div>

  {{-- 4 - Invoice Overdue --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Invoice Overdue {{ $stats['overdue_count'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Invoice Terlambat</div>
      <div class="ax-kpi__value ax-num">{{ $stats['overdue_count'] }}</div>
    </div>
  </div>

  {{-- Data Table --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Daftar kontrak korporat">
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Kontrak Korporat</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $contracts->total() }} total kontrak</p>
      </div>
      <div class="ax-card__actions">
        <form method="GET" action="{{ route('corporate-contracts.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari kontrak / perusahaan..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari kontrak">
          </div>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <span class="ax-btn__label">Cari</span>
          </button>
        </form>
      </div>
    </div>

    @if($contracts->count() > 0)
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:1000px;">
        <caption class="ax-visually-hidden">Daftar kontrak korporat tahunan</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">No. Booking</th>
            <th class="ax-table__th" scope="col">Perusahaan</th>
            <th class="ax-table__th" scope="col">Unit</th>
            <th class="ax-table__th" scope="col">Periode</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Nilai / Tahun</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Invoice</th>
            <th class="ax-table__th" scope="col">Billing</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col" style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contracts as $booking)
            @php
              $totalInvoices = $booking->invoices->count();
              $paidInvoices = $booking->invoices->where('status', 'paid')->count();
              $progressPct = $totalInvoices > 0 ? round(($paidInvoices / $totalInvoices) * 100) : 0;
              $statusBadge = match($booking->status) {
                'pending' => 'warning',
                'confirmed' => 'info',
                'active' => 'success',
                'completed' => 'success',
                'cancelled' => 'danger',
                default => 'neutral'
              };
              $statusLabel = match($booking->status) {
                'pending' => 'Pending',
                'confirmed' => 'Confirmed',
                'active' => 'Aktif',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
                default => ucfirst($booking->status)
              };
              $riskBadge = $booking->customer->risk_score === 'flagged' ? 'warning' : ($booking->customer->risk_score === 'blacklist' ? 'danger' : 'neutral');
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <a href="{{ route('corporate-contracts.show', $booking) }}" style="color:var(--ax-accent);font-weight:600;text-decoration:none;">{{ $booking->no_booking }}</a>
              </td>
              <td class="ax-table__td">
                <div style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $booking->customer->perusahaan ?? $booking->customer->nama }}</div>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">
                  @if($booking->customer->risk_score !== 'good')
                    <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $riskBadge }}" style="font-size:9px;"><span class="ax-badge__dot"></span>Risk: {{ ucfirst($booking->customer->risk_score) }}</span>
                  @else
                    {{ $booking->customer->telp ?? '' }}
                  @endif
                </div>
              </td>
              <td class="ax-table__td">
                <div style="font-weight:var(--ax-weight-medium);">{{ $booking->unit->plat_nomor ?? '-' }}</div>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $booking->unit->merk ?? '' }} {{ $booking->unit->model ?? '' }}</div>
              </td>
              <td class="ax-table__td" style="white-space:nowrap;">
                <div style="font-size:var(--ax-text-sm);">{{ $booking->tgl_mulai?->format('d M Y') }}</div>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">s/d {{ $booking->tgl_selesai?->format('d M Y') }}</div>
              </td>
              <td class="ax-table__td ax-table__th--num" style="font-weight:var(--ax-weight-semibold);white-space:nowrap;">
                Rp{{ number_format($booking->total, 0, ',', '.') }}
              </td>
              <td class="ax-table__td ax-table__th--num">
                <div style="font-weight:var(--ax-weight-semibold);">{{ $paidInvoices }}/{{ $totalInvoices }}</div>
                @if($totalInvoices > 0)
                <div style="width:60px;height:4px;background:var(--ax-surface-subtle);border-radius:2px;margin-top:4px;overflow:hidden;">
                  <div style="width:{{ $progressPct }}%;height:100%;background:var(--ax-success-500);"></div>
                </div>
                @endif
              </td>
              <td class="ax-table__td" style="white-space:nowrap;">
                <span class="ax-badge ax-badge--soft ax-badge--pill">{{ ucfirst($booking->billing_cycle ?? 'monthly') }}</span>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);margin-top:2px;">Tgl {{ $booking->billing_day ?? 1 }}</div>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $statusLabel }}</span>
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('corporate-contracts.show', $booking) }}" aria-label="Lihat" title="Lihat Detail">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('corporate-contracts.amortization-pdf', $booking) }}" target="_blank" aria-label="PDF Schedule" title="Jadwal Pembayaran PDF">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0 -2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2V8z"/><path d="M14 2v6h6"/></svg>
                  </a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @if(method_exists($contracts, 'links') && $contracts->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $contracts->firstItem() }} - {{ $contracts->lastItem() }} of {{ $contracts->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $contracts->links() }}
      </nav>
    </div>
    @endif

    @else
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;"><path d="M9 12l2 2l4 -4"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada kontrak korporat</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah kontrak tahunan untuk customer perusahaan.</p>
      <a href="{{ route('corporate-contracts.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Kontrak</span>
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
