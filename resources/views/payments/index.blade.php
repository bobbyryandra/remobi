@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Pembayaran</h1>
      <p class="ax-page-head__subtitle">Daftar seluruh transaksi pembayaran / settlement</p>
    </div>
    <div class="ax-page-head__actions">
      <div class="ax-cluster" style="gap:var(--ax-space-2);flex-wrap:nowrap;">
        <details class="ax-dropdown" style="position:relative;">
          <summary class="ax-btn ax-btn--secondary ax-btn--sm" style="cursor:pointer;list-style:none;">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1 -2 -2V5a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M12 17v-6"/><path d="M9 14l3 3l3 -3"/></svg>
            <span class="ax-btn__label">Export</span>
          </summary>
          <div style="position:absolute;right:0;top:100%;margin-top:4px;z-index:100;min-width:160px;background:var(--ax-surface);border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);box-shadow:var(--ax-shadow-md);overflow:hidden;">
            <a href="{{ route('payments.export', ['format' => 'csv'] + request()->query()) }}" style="display:block;padding:8px 14px;font-size:var(--ax-text-sm);color:var(--ax-text-strong);text-decoration:none;border-bottom:1px solid var(--ax-border-subtle);">CSV (.csv)</a>
            <a href="{{ route('payments.export', ['format' => 'excel'] + request()->query()) }}" style="display:block;padding:8px 14px;font-size:var(--ax-text-sm);color:var(--ax-text-strong);text-decoration:none;border-bottom:1px solid var(--ax-border-subtle);">Excel (.xls)</a>
            <a href="{{ route('payments.export', ['format' => 'pdf'] + request()->query()) }}" target="_blank" style="display:block;padding:8px 14px;font-size:var(--ax-text-sm);color:var(--ax-text-strong);text-decoration:none;">PDF (.pdf)</a>
          </div>
        </details>
        <a href="{{ route('payments.create') }}" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
          <span class="ax-btn__label">Tambah Pembayaran</span>
        </a>
      </div>
    </div>
  </div>
</div>

{{-- KPI STATS ROW --}}
<div class="ax-dash-grid">
  {{-- 1 · Total Pembayaran --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Pembayaran {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Pembayaran</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Lunas --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Lunas {{ $stats['lunas'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Lunas</div>
      <div class="ax-kpi__value ax-num">{{ $stats['lunas'] }}</div>
    </div>
  </div>

  {{-- 3 · Sebagian --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Sebagian {{ $stats['sebagian'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Sebagian</div>
      <div class="ax-kpi__value ax-num">{{ $stats['sebagian'] }}</div>
    </div>
  </div>

  {{-- 4 · Belum Bayar --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Belum Bayar {{ $stats['belum_bayar'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6"/><path d="M9 9l6 6"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Belum Bayar</div>
      <div class="ax-kpi__value ax-num">{{ $stats['belum_bayar'] }}</div>
    </div>
  </div>


{{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Pembayaran table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Pembayaran</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $payments->total() }} total pembayaran</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('payments.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari pembayaran..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari pembayaran">
          </div>
          <select class="ax-select ax-select--sm" name="status" aria-label="Filter status" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Tipe</option>
            <option value="dp" {{ request('status') === 'dp' ? 'selected' : '' }}>DP</option>
            <option value="pelunasan" {{ request('status') === 'pelunasan' ? 'selected' : '' }}>Pelunasan</option>
            <option value="denda" {{ request('status') === 'denda' ? 'selected' : '' }}>Denda</option>
            <option value="extra" {{ request('status') === 'extra' ? 'selected' : '' }}>Extra</option>
            <option value="refund" {{ request('status') === 'refund' ? 'selected' : '' }}>Refund</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('status'))
            <a href="{{ route('payments.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($payments->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:800px;">
        <caption class="ax-visually-hidden">Daftar pembayaran rental mobil</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col" style="min-width:120px;">No. Pembayaran</th>
            <th class="ax-table__th" scope="col">Booking</th>
            <th class="ax-table__th" scope="col">Tgl Bayar</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Jumlah</th>
            <th class="ax-table__th" scope="col">Metode</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($payments as $payment)
            @php
              $statusBadge = match($payment->tipe) {
                'dp' => 'warning',
                'pelunasan' => 'success',
                'denda' => 'danger',
                'extra' => 'info',
                'refund' => 'secondary',
                default => 'neutral'
              };
              $statusLabel = match($payment->tipe) {
                'dp' => 'DP',
                'pelunasan' => 'Lunas',
                'denda' => 'Denda',
                'extra' => 'Extra',
                'refund' => 'Refund',
                default => ucfirst($payment->tipe)
              };
              $metodeBadge = match($payment->metode) {
                'tunai' => 'default',
                'transfer' => 'accent',
                'kartu' => 'info',
                'qris' => 'success',
                default => 'neutral'
              };
            @endphp
            <tr class="ax-table__row">
              {{-- No. Pembayaran --}}
              <td class="ax-table__td">
                <a href="{{ route('payments.show', $payment) }}" style="color:var(--ax-accent);font-weight:600;text-decoration:none;">PAY-{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</a>
              </td>

              {{-- Booking --}}
              <td class="ax-table__td">
                <a href="{{ route('bookings.show', $payment->booking) }}" style="color:var(--ax-accent);text-decoration:none;">{{ $payment->booking->no_booking ?? '-' }}</a>
              </td>

              {{-- Tgl Bayar --}}
              <td class="ax-table__td" style="white-space:nowrap;">
                {{ $payment->tgl_bayar?->format('d M Y') ?? '-' }}
              </td>

              {{-- Jumlah --}}
              <td class="ax-table__td ax-table__th--num" style="font-weight:var(--ax-weight-semibold);color:var(--ax-text-strong);white-space:nowrap;">
                Rp{{ number_format($payment->jumlah, 0, ',', '.') }}
              </td>

              {{-- Metode --}}
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $metodeBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($payment->metode) }}</span>
              </td>

              {{-- Status / Tipe --}}
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $statusLabel }}</span>
              </td>

              {{-- Aksi --}}
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('payments.show', $payment) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('payments.edit', $payment) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  @if(\App\Models\Setting::get('midtrans.enable_payment'))
                    @if($payment->midtrans_payment_url)
                      <a class="ax-btn ax-btn--primary ax-btn--sm ax-btn--icon" href="{{ $payment->midtrans_payment_url }}" target="_blank" rel="noopener" aria-label="Bayar Online" title="Bayar Online">
                        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
                      </a>
                    @else
                      <form action="{{ route('payments.midtrans', $payment) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm ax-btn--icon" aria-label="Bayar Online" title="Bayar Online">
                          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
                        </button>
                      </form>
                    @endif
                  @endif
                  <form action="{{ route('payments.destroy', $payment) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus pembayaran ini?')">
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
    @if(method_exists($payments, 'links') && $payments->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $payments->firstItem() }}–{{ $payments->lastItem() }} of {{ $payments->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $payments->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada pembayaran</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai catat pembayaran untuk mengelola settlement.</p>
      <a href="{{ route('payments.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Pembayaran</span>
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