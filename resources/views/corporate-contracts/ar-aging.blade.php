@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">AR Aging Report</h1>
      <p class="ax-page-head__subtitle">Aging piutang kontrak korporat - dikelompokkan per rentang keterlambatan</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('corporate-contracts.index') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 14l-4 -4l4 -4"/><path d="M5 10h11a4 4 0 0 1 4 4v4"/></svg>
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">

  {{-- KPI Summary --}}
  <div class="ax-card ax-kpi ax-col--3">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Outstanding</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['total_outstanding'], 0, ',', '.') }}</div>
    </div>
  </div>

  <div class="ax-card ax-kpi ax-col--3">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Belum Jatuh Tempo</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);color:var(--ax-success-500);">Rp{{ number_format($stats['current_total'], 0, ',', '.') }}</div>
    </div>
  </div>

  <div class="ax-card ax-kpi ax-col--3">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Terlambat</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);color:var(--ax-danger-500);">Rp{{ number_format($stats['overdue_total'], 0, ',', '.') }}</div>
    </div>
  </div>

  <div class="ax-card ax-kpi ax-col--3">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 5l18 0"/><path d="M3 12l18 0"/><path d="M3 19l18 0"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Jumlah Invoice</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total_invoices'] }}</div>
    </div>
  </div>

  {{-- Aging Buckets --}}
  @php
    $bucketColors = [
      'current' => 'success',
      '1-30' => 'info',
      '31-60' => 'warning',
      '61-90' => 'warning',
      '90+' => 'danger',
    ];
    $bucketOrder = ['current', '1-30', '31-60', '61-90', '90+'];
  @endphp

  @foreach($bucketOrder as $key)
    @php $bucket = $buckets[$key]; @endphp
    <section class="ax-card ax-col--12">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <h2 class="ax-card__title">
            <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $bucketColors[$key] }}" style="margin-inline-end:8px;">{{ $bucket['items']->count() }}</span>
            {{ $bucket['label'] }}
          </h2>
          <p class="ax-card__subtitle">Total nilai: <strong style="color:var(--ax-text-strong);">Rp{{ number_format($bucket['total'], 0, ',', '.') }}</strong></p>
        </div>
      </div>

      @if($bucket['items']->isNotEmpty())
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--hover" style="min-width:800px;">
          <thead class="ax-table__head">
            <tr>
              <th class="ax-table__th" scope="col">No. Invoice</th>
              <th class="ax-table__th" scope="col">Perusahaan</th>
              <th class="ax-table__th" scope="col">No. Booking</th>
              <th class="ax-table__th" scope="col">Jatuh Tempo</th>
              @if($key !== 'current')
              <th class="ax-table__th ax-table__th--num" scope="col">Hari Terlambat</th>
              @endif
              <th class="ax-table__th ax-table__th--num" scope="col">DPP</th>
              <th class="ax-table__th ax-table__th--num" scope="col">PPN</th>
              <th class="ax-table__th ax-table__th--num" scope="col">Total</th>
              <th class="ax-table__th" scope="col">Status</th>
              <th class="ax-table__th" scope="col" style="width:80px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($bucket['items'] as $inv)
              @php
                $daysOverdue = $key === 'current' ? 0 : ($inv->due_date ? \Carbon\Carbon::parse($inv->due_date)->diffInDays(now()) : 0);
                $riskBadge = $inv->booking->customer->risk_score ?? 'good';
                $riskBadgeColor = match($riskBadge) { 'flagged' => 'warning', 'blacklist' => 'danger', default => 'neutral' };
              @endphp
              <tr class="ax-table__row">
                <td class="ax-table__td">
                  <span style="font-family:var(--ax-font-mono);font-weight:600;font-size:var(--ax-text-sm);">{{ $inv->no_invoice }}</span>
                </td>
                <td class="ax-table__td">
                  <div style="font-weight:var(--ax-weight-medium);">{{ $inv->booking->customer->perusahaan ?? $inv->booking->customer->nama }}</div>
                  @if($riskBadge !== 'good')
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $riskBadgeColor }}" style="font-size:9px;margin-top:2px;"><span class="ax-badge__dot"></span>Risk</span>
                  @endif
                </td>
                <td class="ax-table__td">
                  <a href="{{ route('corporate-contracts.show', $inv->booking_id) }}" style="color:var(--ax-accent);">{{ $inv->booking->no_booking ?? '-' }}</a>
                </td>
                <td class="ax-table__td" style="white-space:nowrap;">{{ $inv->due_date?->format('d M Y') }}</td>
                @if($key !== 'current')
                <td class="ax-table__td ax-table__th--num" style="font-weight:var(--ax-weight-semibold);color:var(--ax-danger-500);">{{ $daysOverdue }} hari</td>
                @endif
                <td class="ax-table__td ax-table__th--num">Rp{{ number_format($inv->dpp, 0, ',', '.') }}</td>
                <td class="ax-table__td ax-table__th--num">Rp{{ number_format($inv->ppn_amount, 0, ',', '.') }}</td>
                <td class="ax-table__td ax-table__th--num" style="font-weight:700;">Rp{{ number_format($inv->total, 0, ',', '.') }}</td>
                <td class="ax-table__td">
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $bucketColors[$key] }}"><span class="ax-badge__dot"></span>{{ ucfirst($inv->status) }}</span>
                </td>
                <td class="ax-table__td">
                  <a href="{{ route('invoices.show', $inv) }}" class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" aria-label="Lihat Invoice">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr style="border-top:2px solid var(--ax-border);">
              <td colspan="{{ $key === 'current' ? 4 : 5 }}" style="padding:var(--ax-space-3);font-weight:700;text-align:right;">SUBTOTAL {{ $bucket['label'] }}</td>
              <td class="ax-table__th--num" style="padding:var(--ax-space-3);font-weight:700;">Rp{{ number_format($bucket['items']->sum('dpp'), 0, ',', '.') }}</td>
              <td class="ax-table__th--num" style="padding:var(--ax-space-3);font-weight:700;">Rp{{ number_format($bucket['items']->sum('ppn_amount'), 0, ',', '.') }}</td>
              <td class="ax-table__th--num" style="padding:var(--ax-space-3);font-weight:800;color:var(--ax-danger-500);">Rp{{ number_format($bucket['total'], 0, ',', '.') }}</td>
              <td colspan="2"></td>
            </tr>
          </tfoot>
        </table>
      </div>
      @else
      <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-6);color:var(--ax-text-muted);">
        Tidak ada invoice pada bucket ini.
      </div>
      @endif
    </section>
  @endforeach

</div>
@endsection
