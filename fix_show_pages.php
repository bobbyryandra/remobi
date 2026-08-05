<?php
// Batch fix semua show pages yang belum Vireo
// Generate 14 show pages dengan struktur Vireo yang benar

$base = __DIR__ . '/resources/views';
$fixed = [];

// ── 1. ADVANCED ANALYTICS ──
$fixed['advanced-analytics/show.blade.php'] = <<<'BLADE'
@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $advancedAnalytic->name }}</h1>
      <p class="ax-page-head__subtitle">{{ ucfirst($advancedAnalytic->type) }} — {{ ucfirst($advancedAnalytic->period) }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('advanced-analytics.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--8">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Metrik</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Nama Metrik</td><td class="ax-table__td">{{ $advancedAnalytic->name }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td class="ax-table__td">{{ ucfirst($advancedAnalytic->type) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Periode</td><td class="ax-table__td">{{ ucfirst($advancedAnalytic->period) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Nilai</td><td class="ax-table__td"><strong>{{ number_format($advancedAnalytic->value, 0, ',', '.') }}</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Target</td><td class="ax-table__td">{{ number_format($advancedAnalytic->target, 0, ',', '.') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Satuan</td><td class="ax-table__td">{{ $advancedAnalytic->unit ?? '-' }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td>
              <td class="ax-table__td">
                @php $s = match($advancedAnalytic->status){'on_track'=>'success','at_risk'=>'warning','overdue'=>'danger',default=>'default'}; @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $s }}">{{ ucfirst($advancedAnalytic->status) }}</span>
              </td>
            </tr>
            @if($advancedAnalytic->notes)
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Catatan</td><td class="ax-table__td">{{ $advancedAnalytic->notes }}</td></tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
BLADE;

// ── 2. FUEL POLICIES ──
$fixed['fuel-policies/show.blade.php'] = <<<'BLADE'
@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Fuel Policy</h1>
      <p class="ax-page-head__subtitle">{{ $policy->booking->no_booking ?? '-' }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('fuel-policies.edit', $policy) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('fuel-policies.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Fuel Policy</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Booking</td><td class="ax-table__td"><a href="{{ route('bookings.show', $policy->booking) }}">{{ $policy->booking->no_booking ?? '-' }}</a></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Policy Type</td><td class="ax-table__td">{{ ucfirst(str_replace('_', ' ', $policy->policy_type)) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Full Tank At</td><td class="ax-table__td">{{ $policy->full_tank_at ?? '-' }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Return BBM</td><td class="ax-table__td">{{ $policy->return_bbm_liter ?? '-' }} liter</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Denda BBM</td><td class="ax-table__td"><strong>Rp{{ number_format($policy->denda_bbm ?? 0, 0, ',', '.') }}</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Harga/Liter</td><td class="ax-table__td">Rp{{ number_format($policy->harga_per_liter ?? 0, 0, ',', '.') }}</td></tr>
            @if($policy->notes)
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Catatan</td><td class="ax-table__td">{{ $policy->notes }}</td></tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
BLADE;

// ── 3. INSURANCE POLICIES ──
$fixed['insurance-policies/show.blade.php'] = <<<'BLADE'
@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Insurance Policy</h1>
      <p class="ax-page-head__subtitle">{{ $policy->unit->plat_nomor ?? '-' }} — {{ $policy->provider }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('insurance-policies.edit', $policy) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('insurance-policies.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Polis Asuransi</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Unit</td><td class="ax-table__td"><a href="{{ route('units.show', $policy->unit) }}">{{ $policy->unit->plat_nomor ?? '-' }}</a></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Provider</td><td class="ax-table__td">{{ $policy->provider }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">No. Polis</td><td class="ax-table__td">{{ $policy->policy_number }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td class="ax-table__td">{{ ucfirst($policy->type) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Premi Tahunan</td><td class="ax-table__td"><strong>Rp{{ number_format($policy->annual_premium, 0, ',', '.') }}</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Mulai</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($policy->start_date)->format('d M Y') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Berakhir</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($policy->end_date)->format('d M Y') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td>
              <td class="ax-table__td">
                @php $s = match($policy->status){'active'=>'success','expired'=>'warning','cancelled'=>'danger',default=>'default'}; @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $s }}">{{ ucfirst($policy->status) }}</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
BLADE;

// ── 4. GPS TRACKS ──
$fixed['gps-tracks/show.blade.php'] = <<<'BLADE'
@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">GPS Track</h1>
      <p class="ax-page-head__subtitle">{{ $track->device->device_name ?? $track->device_id }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('gps-tracks.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--8">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Tracking</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Device</td><td class="ax-table__td">{{ $track->device->device_name ?? '-' }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Latitude</td><td class="ax-table__td">{{ $track->latitude }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Longitude</td><td class="ax-table__td">{{ $track->longitude }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Speed (km/h)</td><td class="ax-table__td">{{ $track->speed }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Heading</td><td class="ax-table__td">{{ $track->heading ?? '-' }}°</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Timestamp</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($track->recorded_at)->format('d M Y H:i') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Unit</td>
              <td class="ax-table__td">@if($track->unit)<a href="{{ route('units.show', $track->unit) }}">{{ $track->unit->plat_nomor }}</a>@else - @endif</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
BLADE;

// ── 5. UTILIZATION REPORTS ──
$fixed['utilization-reports/show.blade.php'] = <<<'BLADE'
@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Utilization Report</h1>
      <p class="ax-page-head__subtitle">{{ $report->unit->plat_nomor ?? '-' }} — {{ \Carbon\Carbon::parse($report->periode_mulai)->format('M Y') }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('utilization-reports.edit', $report) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('utilization-reports.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Utilisasi</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Unit</td><td class="ax-table__td"><a href="{{ route('units.show', $report->unit) }}">{{ $report->unit->plat_nomor ?? '-' }}</a></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Periode</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($report->periode_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($report->periode_selesai)->format('d M Y') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Hari</td><td class="ax-table__td">{{ $report->total_hari }} hari</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Hari Disewa</td><td class="ax-table__td">{{ $report->hari_disewa }} hari</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Persentase</td><td class="ax-table__td"><strong>{{ number_format($report->persentase, 1) }}%</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Alasan Idle</td><td class="ax-table__td">{{ $report->alasan_idle ?? '-' }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
BLADE;

// ── 6. REVENUE ANALYTICS ──
$fixed['revenue-analytics/show.blade.php'] = <<<'BLADE'
@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Revenue Analytic</h1>
      <p class="ax-page-head__subtitle">{{ ucfirst($revenueAnalytic->category) }} — {{ \Carbon\Carbon::parse($revenueAnalytic->period_start)->format('M Y') }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('revenue-analytics.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Pendapatan</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Kategori</td><td class="ax-table__td">{{ ucfirst($revenueAnalytic->category) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Periode</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($revenueAnalytic->period_start)->format('d M Y') }} - {{ \Carbon\Carbon::parse($revenueAnalytic->period_end)->format('d M Y') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Revenue</td><td class="ax-table__td"><strong>Rp{{ number_format($revenueAnalytic->total_revenue, 0, ',', '.') }}</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Cost</td><td class="ax-table__td">Rp{{ number_format($revenueAnalytic->total_cost, 0, ',', '.') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Margin</td><td class="ax-table__td">Rp{{ number_format($revenueAnalytic->margin, 0, ',', '.') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Margin %</td><td class="ax-table__td">{{ number_format($revenueAnalytic->margin_percent, 1) }}%</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Booking Count</td><td class="ax-table__td">{{ $revenueAnalytic->booking_count }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
BLADE;

// ── 7. DRIVER CONFLICTS ── (sedang ada, cuma perbaiki table structure)
$fixed['driver-conflicts/show.blade.php'] = <<<'BLADE'
@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Driver Conflict</h1>
      <p class="ax-page-head__subtitle">{{ $conflict->driver->nama ?? '-' }} — {{ str_replace('_', ' ', ucfirst($conflict->conflict_type)) }}</p>
    </div>
    <div class="ax-page-head__actions">
      @if($conflict->status === 'pending')
      <form method="POST" action="{{ route('driver-conflicts.resolve', $conflict) }}" style="display:inline;">
        @csrf @method('PATCH')
        <button type="submit" class="ax-btn ax-btn--primary">Mark Resolved</button>
      </form>
      @endif
      <a href="{{ route('driver-conflicts.edit', $conflict) }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('driver-conflicts.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--8">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Konflik</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Driver</td><td class="ax-table__td"><a href="{{ route('drivers.show', $conflict->driver) }}">{{ $conflict->driver->nama ?? '-' }}</a> ({{ $conflict->driver->no_sim ?? '-' }})</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe Konflik</td>
              <td class="ax-table__td">
                @php $typeBadge = match($conflict->conflict_type) { 'double_booking'=>'warning', 'license_expired'=>'danger', 'blacklisted'=>'danger', 'unavailable'=>'info', default=>'default' }; @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $typeBadge }}">{{ str_replace('_', ' ', ucfirst($conflict->conflict_type)) }}</span>
              </td>
            </tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Deskripsi</td><td class="ax-table__td">{{ $conflict->description }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($conflict->created_at)->format('d M Y H:i') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td>
              <td class="ax-table__td">
                @if($conflict->resolved)
                  <span class="ax-badge ax-badge--soft ax-badge--success">Resolved</span>
                  <br><small>Tgl: {{ \Carbon\Carbon::parse($conflict->resolved_at)->format('d M Y') }}</small>
                @else
                  <span class="ax-badge ax-badge--soft ax-badge--danger">Pending</span>
                @endif
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
BLADE;

// ── 8. NOTIFICATIONS ──
$fixed['notifications/show.blade.php'] = <<<'BLADE'
@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Notification</h1>
      <p class="ax-page-head__subtitle">{{ $notification->channel->name ?? 'Notification' }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('notifications.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--8">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Notifikasi</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Type</td><td class="ax-table__td">{{ ucfirst($notification->type) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Channel</td><td class="ax-table__td">{{ $notification->channel->name ?? '-' }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Recipient</td><td class="ax-table__td">{{ $notification->recipient }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Subject</td><td class="ax-table__td">{{ $notification->subject }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td>
              <td class="ax-table__td">
                @php $s = match($notification->status){'sent'=>'success','delivered'=>'info','failed'=>'danger',default=>'default'}; @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $s }}">{{ ucfirst($notification->status) }}</span>
              </td>
            </tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Sent At</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($notification->sent_at)->format('d M Y H:i') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Message</td><td class="ax-table__td" style="max-width:500px;">{{ $notification->message }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
BLADE;

// ── 9. PACKAGES ──
$fixed['packages/show.blade.php'] = <<<'BLADE'
@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $package->nama }}</h1>
      <p class="ax-page-head__subtitle">{{ ucfirst($package->tipe) }} — {{ $package->jenis === 'lepas_kunci' ? 'Lepas Kunci' : 'Dengan Supir' }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('packages.edit', $package) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('packages.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Paket</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Nama Paket</td><td class="ax-table__td">{{ $package->nama }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td class="ax-table__td">{{ ucfirst($package->tipe) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Jenis</td><td class="ax-table__td">{{ $package->jenis === 'lepas_kunci' ? 'Lepas Kunci' : 'Dengan Supir' }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tarif per Hari</td><td class="ax-table__td"><strong>Rp{{ number_format($package->tarif, 0, ',', '.') }}</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Minimal Hari</td><td class="ax-table__td">{{ $package->min_hari ?? 1 }} hari</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Deskripsi</td><td class="ax-table__td">{{ $package->deskripsi ?? '-' }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
BLADE;

// ── 10. GPS TRACKS ── (sudah dibuat di atas, skip)
// ── 11-14: DOCUMENTS ── (ini bukan show blade untuk model, tapi PDF generator, skip)
// documents/ adalah untuk generate PDF, bukan show blade

// ── Simpan semua ──
$count = 0;
foreach($fixed as $path => $content) {
    $full = $base . '/' . $path;
    file_put_contents($full, $content);
    echo "✅ Fixed: $path\n";
    $count++;
}
echo "\n$count files fixed\n";
