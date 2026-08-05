@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Kontrak {{ $booking->no_booking }}</h1>
      <p class="ax-page-head__subtitle">{{ $booking->customer->perusahaan ?? $booking->customer->nama }} - {{ $booking->tgl_mulai?->format('d M Y') }} s/d {{ $booking->tgl_selesai?->format('d M Y') }}</p>
    </div>
    <div class="ax-page-head__actions">
      <div class="ax-cluster" style="gap:var(--ax-space-2);flex-wrap:nowrap;">
        <a href="{{ route('corporate-contracts.amortization-pdf', $booking) }}" target="_blank" class="ax-btn ax-btn--secondary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0 -2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2V8z"/><path d="M14 2v6h6"/></svg>
          <span class="ax-btn__label">Jadwal PDF</span>
        </a>
        @if($invoices->isEmpty())
        <form action="{{ route('corporate-contracts.generate-schedule', $booking) }}" method="POST" onsubmit="return confirm('Generate invoice bulanan untuk kontrak ini?')">
          @csrf
          <button type="submit" class="ax-btn ax-btn--primary">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
            <span class="ax-btn__label">Generate Invoice</span>
          </button>
        </form>
        @endif
      </div>
    </div>
  </div>
</div>

<div class="ax-dash-grid">

  {{-- KPI cards --}}
  <div class="ax-card ax-kpi ax-col--3">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 5l18 0"/><path d="M3 12l18 0"/><path d="M3 19l18 0"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Invoice</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total_invoices'] }}</div>
    </div>
  </div>

  <div class="ax-card ax-kpi ax-col--3">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Lunas</div>
      <div class="ax-kpi__value ax-num">{{ $stats['paid'] }}</div>
    </div>
  </div>

  <div class="ax-card ax-kpi ax-col--3">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Sudah Diterima</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['collected'], 0, ',', '.') }}</div>
    </div>
  </div>

  <div class="ax-card ax-kpi ax-col--3">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Sisa / Outstanding</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);color:var(--ax-warning-500);">Rp{{ number_format($stats['remaining'], 0, ',', '.') }}</div>
    </div>
  </div>

  {{-- Contract Info --}}
  <section class="ax-card ax-col--4">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Informasi Kontrak</h2>
      </div>
    </div>
    <div class="ax-card__body">
      <table class="ax-table ax-table--compactax-table--borderless">
        <tbody>
          <tr><td style="color:var(--ax-text-subtle);width:40%;">No. Booking</td><td style="font-weight:600;">{{ $booking->no_booking }}</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Customer</td><td style="font-weight:600;">{{ $booking->customer->nama }}</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Perusahaan</td><td>{{ $booking->customer->perusahaan ?? '-' }}</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Telp</td><td>{{ $booking->customer->telp ?? '-' }}</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Risk Score</td>
            <td>
              @php $riskBadge = match($booking->customer->risk_score) { 'flagged' => 'warning', 'blacklist' => 'danger', default => 'success' }; @endphp
              <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $riskBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($booking->customer->risk_score ?? 'good') }}</span>
            </td>
          </tr>
          <tr><td style="color:var(--ax-text-subtle);">Tgl Mulai</td><td>{{ $booking->tgl_mulai?->format('d M Y') }}</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Tgl Selesai</td><td>{{ $booking->tgl_selesai?->format('d M Y') }}</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Durasi</td><td>{{ $booking->durasi_hari }} hari (1 tahun)</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Billing Cycle</td><td><span class="ax-badge ax-badge--soft ax-badge--pill">{{ ucfirst($booking->billing_cycle ?? 'monthly') }}</span></td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Tgl Jatuh Tempo</td><td>Tanggal {{ $booking->billing_day ?? 1 }} tiap bulan</td></tr>
          @if($booking->contract_signed_at)
          <tr><td style="color:var(--ax-text-subtle);">Disahkan</td><td>{{ $booking->contract_signed_at?->format('d M Y H:i') }}</td></tr>
          @endif
        </tbody>
      </table>
    </div>
  </section>

  {{-- Unit + Pricing --}}
  <section class="ax-card ax-col--4">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Kendaraan & Nilai Kontrak</h2>
      </div>
    </div>
    <div class="ax-card__body">
      <table class="ax-table ax-table--compactax-table--borderless">
        <tbody>
          <tr><td style="color:var(--ax-text-subtle);width:40%;">Plat Nomor</td><td style="font-weight:600;">{{ $booking->unit->plat_nomor ?? '-' }}</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Merk / Model</td><td>{{ $booking->unit->merk ?? '-' }} {{ $booking->unit->model ?? '' }}</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Tarif / Hari</td><td>Rp{{ number_format($booking->tarif_per_hari, 0, ',', '.') }}</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">Subtotal (DPP)</td><td>Rp{{ number_format($booking->subtotal, 0, ',', '.') }}</td></tr>
          <tr><td style="color:var(--ax-text-subtle);">PPN ({{ $booking->ppn_rate }}%)</td><td>Rp{{ number_format($booking->ppn_amount, 0, ',', '.') }}</td></tr>
          <tr style="border-top:2px solid var(--ax-border);"><td style="font-weight:700;">TOTAL KONTRAK</td><td style="font-weight:800;font-size:var(--ax-text-lg);">Rp{{ number_format($booking->total, 0, ',', '.') }}</td></tr>
          @if($booking->dp > 0)
          <tr><td style="color:var(--ax-text-subtle);">DP</td><td>Rp{{ number_format($booking->dp, 0, ',', '.') }}</td></tr>
          @endif
        </tbody>
      </table>
    </div>
  </section>

  {{-- Payment Progress --}}
  <section class="ax-card ax-col--4">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Progress Pembayaran</h2>
      </div>
    </div>
    <div class="ax-card__body">
      @php
        $progressPct = $stats['total_invoices'] > 0 ? round(($stats['paid'] / $stats['total_invoices']) * 100) : 0;
      @endphp
      <div style="font-size:var(--ax-text-2xl);font-weight:800;color:var(--ax-text-strong);">{{ $progressPct }}%</div>
      <div style="width:100%;height:10px;background:var(--ax-surface-subtle);border-radius:5px;margin:var(--ax-space-3) 0;overflow:hidden;">
        <div style="width:{{ $progressPct }}%;height:100%;background:linear-gradient(90deg,var(--ax-success-400),var(--ax-success-600));transition:width .3s ease;"></div>
      </div>
      <div style="display:flex;justify-content:space-between;font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">
        <span>{{ $stats['paid'] }} dari {{ $stats['total_invoices'] }} invoice lunas</span>
        <span>{{ $stats['outstanding'] }} pending</span>
      </div>
      @if($stats['overdue'] > 0)
      <div style="margin-top:var(--ax-space-3);padding:var(--ax-space-2) var(--ax-space-3);background:color-mix(in oklab,var(--ax-danger-500) 12%,transparent);border-radius:var(--ax-radius-sm);font-size:var(--ax-text-xs);color:var(--ax-danger-500);font-weight:600;">
        <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--danger" style="margin-inline-end:6px;">{{ $stats['overdue'] }}</span> invoice terlambat. Customer berisiko di-flag.
      </div>
      @endif
    </div>
  </section>

  {{-- Monthly Invoice Table --}}
  <section class="ax-card ax-col--12">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Jadwal Invoice Bulanan</h2>
        <p class="ax-card__subtitle">{{ $invoices->count() }} invoice total</p>
      </div>
      <div class="ax-card__actions">
        @if($invoices->isEmpty())
        <form action="{{ route('corporate-contracts.generate-schedule', $booking) }}" method="POST" onsubmit="return confirm('Generate invoice bulanan?')">
          @csrf
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <span class="ax-btn__label">Generate Invoice</span>
          </button>
        </form>
        @endif
      </div>
    </div>

    @if($invoices->isNotEmpty())
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--compactax-table--compact" style="min-width:900px;">
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col" style="width:50px;">No.</th>
            <th class="ax-table__th" scope="col">No. Invoice</th>
            <th class="ax-table__th" scope="col">Periode</th>
            <th class="ax-table__th ax-table__th--num" scope="col">DPP</th>
            <th class="ax-table__th ax-table__th--num" scope="col">PPN ({{ $booking->ppn_rate }}%)</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Total</th>
            <th class="ax-table__th" scope="col">Jatuh Tempo</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th" scope="col" style="width:80px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($invoices as $i => $inv)
            @php
              $statusBadge = match($inv->status) {
                'draft' => 'neutral',
                'sent' => 'info',
                'paid' => 'success',
                'overdue' => 'danger',
                'cancelled' => 'neutral',
                default => 'neutral'
              };
              $statusLabel = match($inv->status) {
                'draft' => 'Draft',
                'sent' => 'Terkirim',
                'paid' => 'Lunas',
                'overdue' => 'Terlambat',
                'cancelled' => 'Batal',
                default => ucfirst($inv->status)
              };
              $isOverdue = $inv->due_date && $inv->due_date->isPast() && in_array($inv->status, ['draft','sent']);
              $payment = $booking->payments->where('tipe','installment')->get($i);
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td" style="color:var(--ax-text-subtle);">{{ $i + 1 }}</td>
              <td class="ax-table__td">
                <span style="font-family:var(--ax-font-mono);font-weight:600;font-size:var(--ax-text-sm);">{{ $inv->no_invoice }}</span>
              </td>
              <td class="ax-table__td">{{ $inv->due_date?->format('M Y') }}</td>
              <td class="ax-table__td ax-table__th--num">Rp{{ number_format($inv->dpp, 0, ',', '.') }}</td>
              <td class="ax-table__td ax-table__th--num">Rp{{ number_format($inv->ppn_amount, 0, ',', '.') }}</td>
              <td class="ax-table__td ax-table__th--num" style="font-weight:var(--ax-weight-semibold);">Rp{{ number_format($inv->total, 0, ',', '.') }}</td>
              <td class="ax-table__td" style="white-space:nowrap;">{{ $inv->due_date?->format('d M Y') }}</td>
              <td class="ax-table__td">
                @if($isOverdue && $inv->status !== 'paid')
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--danger"><span class="ax-badge__dot"></span>Terlambat</span>
                @else
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $statusLabel }}</span>
                @endif
              </td>
              <td class="ax-table__td">
                <a href="{{ route('invoices.pdf', $inv) }}" target="_blank" class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" aria-label="PDF">
                  <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0 -2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2V8z"/><path d="M14 2v6h6"/></svg>
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr style="border-top:2px solid var(--ax-border);">
            <td colspan="3" style="padding:var(--ax-space-3);font-weight:700;text-align:right;">TOTAL</td>
            <td class="ax-table__th--num" style="padding:var(--ax-space-3);font-weight:700;">Rp{{ number_format($invoices->sum('dpp'), 0, ',', '.') }}</td>
            <td class="ax-table__th--num" style="padding:var(--ax-space-3);font-weight:700;">Rp{{ number_format($invoices->sum('ppn_amount'), 0, ',', '.') }}</td>
            <td class="ax-table__th--num" style="padding:var(--ax-space-3);font-weight:800;">Rp{{ number_format($invoices->sum('total'), 0, ',', '.') }}</td>
            <td colspan="2"></td>
          </tr>
        </tfoot>
      </table>
    </div>
    @else
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-8);">
      <p style="color:var(--ax-text-muted);margin-bottom:var(--ax-space-4);">Belum ada invoice untuk kontrak ini.</p>
      <form action="{{ route('corporate-contracts.generate-schedule', $booking) }}" method="POST" onsubmit="return confirm('Generate invoice bulanan?')">
        @csrf
        <button type="submit" class="ax-btn ax-btn--primary">
          <span class="ax-btn__label">Generate 12 Invoice Bulanan</span>
        </button>
      </form>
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
