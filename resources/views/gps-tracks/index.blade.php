@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">GPS Tracks</h1>
      <p class="ax-page-head__subtitle">Riwayat pelacakan GPS seluruh unit</p>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- KPI 1 - Total --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Track {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l6 -6l4 4l8 -8"/><path d="M14 7l7 0l0 7"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Track</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- KPI 2 - Hari Ini --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Track Hari Ini {{ $stats['hari_ini'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Track Hari Ini</div>
      <div class="ax-kpi__value ax-num">{{ $stats['hari_ini'] }}</div>
    </div>
  </div>

  {{-- KPI 3 - Rata-rata Speed --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Rata-rata Kecepatan {{ $stats['rata_speed'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/><path d="M12 12l4 -3"/><path d="M12 7v0"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Rata-rata Speed</div>
      <div class="ax-kpi__value ax-num">{{ $stats['rata_speed'] }} <span style="font-size:var(--ax-text-sm);color:var(--ax-text-subtle);">km/h</span></div>
    </div>
  </div>

  {{-- KPI 4 - Bookings Tracked --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Booking Terlacak {{ $stats['bookings'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"/><path d="M4 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"/><path d="M14 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"/><path d="M14 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Booking Terlacak</div>
      <div class="ax-kpi__value ax-num">{{ $stats['bookings'] }}</div>
    </div>
  </div>

  {{-- TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="GPS Tracks table">
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Riwayat GPS Tracks</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $gpsTracks->total() }} total track</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('gps-tracks.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 200px;min-width:170px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari no. booking, plat..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari GPS track">
          </div>
          <input type="date" class="ax-input ax-input--sm" name="date" value="{{ request('date') }}" aria-label="Filter tanggal" style="flex:1 1 160px;min-width:140px;">
          
                  <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm" style="margin-left:auto;">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>

          @if(request('search') || request('date') || request('sort_by'))
            <a href="{{ route('gps-tracks.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($gpsTracks->count() > 0)
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:900px;">
        <caption class="ax-visually-hidden">Riwayat pelacakan GPS</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Booking</th>
            <th class="ax-table__th" scope="col">Timestamp</th>
            <th class="ax-table__th" scope="col">Latitude</th>
            <th class="ax-table__th" scope="col">Longitude</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Speed (km/h)</th>
            <th class="ax-table__th" scope="col" style="width:80px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($gpsTracks as $track)
            <tr class="ax-table__row">
              <td class="ax-table__td">
                @if($track->booking)
                  <a href="{{ route('bookings.show', $track->booking) }}" style="color:var(--ax-accent);font-weight:600;text-decoration:none;">{{ $track->booking->no_booking }}</a>
                  <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $track->booking->unit->plat_nomor ?? '-' }}</div>
                @else
                  <span style="color:var(--ax-text-muted);">-</span>
                @endif
              </td>
              <td class="ax-table__td" style="white-space:nowrap;font-family:var(--ax-font-mono);font-size:var(--ax-text-sm);">{{ $track->recorded_at?->format('d M Y H:i') }}</td>
              <td class="ax-table__td" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-sm);">{{ number_format($track->latitude, 6) }}</td>
              <td class="ax-table__td" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-sm);">{{ number_format($track->longitude, 6) }}</td>
              <td class="ax-table__td ax-table__th--num" style="font-family:var(--ax-font-mono);font-weight:var(--ax-weight-semibold);">{{ number_format($track->speed, 1) }}</td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('gps-tracks.show', $track) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @if(method_exists($gpsTracks, 'links') && $gpsTracks->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $gpsTracks->firstItem() }}-{{ $gpsTracks->lastItem() }} of {{ $gpsTracks->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $gpsTracks->links() }}
      </nav>
    </div>
    @endif

    @else
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M3 17l6 -6l4 4l8 -8"/><path d="M14 7l7 0l0 7"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada data GPS track</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);">Data pelacakan GPS akan muncul otomatis dari perangkat.</p>
    </div>
    @endif
  </section>
</div>
@endsection
