@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Booking</h1>
      <p class="ax-page-head__subtitle">Daftar seluruh transaksi booking / penyewaan</p>
    </div>
    <div class="ax-page-head__actions">
      <div class="ax-cluster" style="gap:var(--ax-space-2);flex-wrap:nowrap;">
        {{-- Export dropdown --}}
        <details class="ax-dropdown" style="position:relative;">
          <summary class="ax-btn ax-btn--secondary ax-btn--sm" style="cursor:pointer;list-style:none;">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1 -2 -2V5a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M12 17v-6"/><path d="M9 14l3 3l3 -3"/></svg>
            <span class="ax-btn__label">Export</span>
          </summary>
          <div style="position:absolute;right:0;top:100%;margin-top:4px;z-index:100;min-width:160px;background:var(--ax-surface);border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);box-shadow:var(--ax-shadow-md);overflow:hidden;">
            <a href="{{ route('bookings.export', ['format' => 'csv'] + request()->query()) }}" style="display:block;padding:8px 14px;font-size:var(--ax-text-sm);color:var(--ax-text-strong);text-decoration:none;border-bottom:1px solid var(--ax-border-subtle);">CSV (.csv)</a>
            <a href="{{ route('bookings.export', ['format' => 'excel'] + request()->query()) }}" style="display:block;padding:8px 14px;font-size:var(--ax-text-sm);color:var(--ax-text-strong);text-decoration:none;border-bottom:1px solid var(--ax-border-subtle);">Excel (.xls)</a>
            <a href="{{ route('bookings.export', ['format' => 'pdf'] + request()->query()) }}" target="_blank" style="display:block;padding:8px 14px;font-size:var(--ax-text-sm);color:var(--ax-text-strong);text-decoration:none;">PDF (.pdf)</a>
          </div>
        </details>
        <a href="{{ route('bookings.create') }}" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
          <span class="ax-btn__label">Tambah Booking</span>
        </a>
      </div>
    </div>
  </div>
</div>

{{-- KPI STATS ROW --}}
<div class="ax-dash-grid">
  {{-- 1 · Total Booking --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Booking {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M4 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M14 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M14 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Booking</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Booking Aktif --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Booking Aktif {{ $stats['active'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l14 0"/><circle cx="12" cy="12" r="3"/><path d="M5 12l7 -7l-7 7"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Booking Aktif</div>
      <div class="ax-kpi__value ax-num">{{ $stats['active'] }}</div>
    </div>
  </div>

  {{-- 3 · Pending --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Booking Pending {{ $stats['pending'] }}">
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

  {{-- 4 · Revenue --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Revenue Rp{{ number_format($stats['revenue'], 0, ',', '.') }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Revenue</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['revenue'], 0, ',', '.') }}</div>
    </div>
  </div>


{{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Booking table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Booking</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $bookings->total() }} total booking</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('bookings.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari booking..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari booking">
          </div>
          <select class="ax-select ax-select--sm" name="status" aria-label="Filter status" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
          </select>
          <select class="ax-select ax-select--sm" name="tipe" aria-label="Filter tipe" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Tipe</option>
            <option value="short_term" {{ request('tipe') === 'short_term' ? 'selected' : '' }}>Short Term</option>
            <option value="long_term" {{ request('tipe') === 'long_term' ? 'selected' : '' }}>Long Term</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('status') || request('tipe'))
            <a href="{{ route('bookings.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($bookings->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:960px;">
        <caption class="ax-visually-hidden">Daftar booking rental mobil</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col" style="min-width:140px;">No. Booking</th>
            <th class="ax-table__th" scope="col">Customer</th>
            <th class="ax-table__th" scope="col">Unit</th>
            <th class="ax-table__th" scope="col">Supir</th>
            <th class="ax-table__th" scope="col">Tipe</th>
            <th class="ax-table__th" scope="col">Periode</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Total</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($bookings as $booking)
            @php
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
              $tipeBadge = $booking->tipe === 'short_term' ? 'default' : 'accent';
            @endphp
            <tr class="ax-table__row">
              {{-- No. Booking --}}
              <td class="ax-table__td">
                <a href="{{ route('bookings.show', $booking) }}" style="color:var(--ax-accent);font-weight:600;text-decoration:none;">{{ $booking->no_booking }}</a>
              </td>

              {{-- Customer --}}
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:var(--ax-space-3);flex-wrap:nowrap;">
                  <span class="ax-avatar ax-avatar--sm ax-avatar--squircle" style="background:color-mix(in oklab,var(--ax-viz-cyan) 18%,transparent);color:var(--ax-viz-cyan);font-weight:700;font-size:10px;">
                    {{ strtoupper(substr($booking->customer->nama ?? 'X', 0, 1)) }}
                  </span>
                  <div style="min-width:0;">
                    <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $booking->customer->nama ?? '-' }}</div>
                    <div class="ax-text-truncate" style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $booking->customer->telp ?? '' }}</div>
                  </div>
                </div>
              </td>

              {{-- Unit --}}
              <td class="ax-table__td">
                <div style="min-width:0;">
                  <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $booking->unit->plat_nomor ?? '-' }}</div>
                  <div class="ax-text-truncate" style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $booking->unit->merk ?? '' }} {{ $booking->unit->model ?? '' }}</div>
                </div>
              </td>

              {{-- Supir --}}
              <td class="ax-table__td">
                @if($booking->driver)
                  <div style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $booking->driver->nama }}</div>
                  <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $booking->driver->telp ?? '' }}</div>
                @else
                  <span style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);">—</span>
                @endif
              </td>

              {{-- Tipe --}}
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $tipeBadge }}"><span class="ax-badge__dot"></span>{{ $booking->tipe === 'short_term' ? 'Short' : 'Long' }}</span>
              </td>

              {{-- Periode --}}
              <td class="ax-table__td" style="white-space:nowrap;">
                <div style="font-size:var(--ax-text-sm);color:var(--ax-text);">{{ $booking->tgl_mulai?->format('d M Y') }}</div>
                <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $booking->durasi_hari ?? '-' }} hari</div>
              </td>

              {{-- Total --}}
              <td class="ax-table__td ax-table__th--num" style="font-weight:var(--ax-weight-semibold);color:var(--ax-text-strong);white-space:nowrap;">
                Rp{{ number_format($booking->total, 0, ',', '.') }}
              </td>

              {{-- Status --}}
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $statusLabel }}</span>
              </td>

              {{-- Aksi --}}
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('bookings.kontrak', $booking) }}" aria-label="Kontrak PDF" title="Kontrak PDF" target="_blank">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0 -2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2V8z"/><path d="M14 2v6h6"/><path d="M9 13l2 2l4 -4"/></svg>
                  </a>
                  <form action="{{ route('bookings.notify', $booking) }}" method="POST" style="display:inline;" onsubmit="return confirm('Kirim notifikasi WhatsApp ke customer?')">
                    @csrf
                    <button type="submit" class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" aria-label="Kirim WA" title="Kirim WA" style="color:#16a34a;">
                      <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9"/><path d="M9 10a.5 .5 0 0 0 1 0V9a.5 .5 0 0 0 -1 0a5 5 0 0 0 5 5a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1"/></svg>
                    </button>
                  </form>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('bookings.show', $booking) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('bookings.edit', $booking) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('bookings.destroy', $booking) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus booking ini?')">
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
    @if(method_exists($bookings, 'links') && $bookings->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} of {{ $bookings->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $bookings->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M4 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M4 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M14 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/><path d="M14 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada booking</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambah booking untuk mengelola penyewaan.</p>
      <a href="{{ route('bookings.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Booking</span>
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