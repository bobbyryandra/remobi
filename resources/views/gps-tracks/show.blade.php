@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Detail GPS Track</h1>
      <p class="ax-page-head__subtitle">{{ $gpsTrack->unit->plat_nomor ?? '-' }} — {{ \Carbon\Carbon::parse($gpsTrack->timestamp)->format('d M Y H:i') }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('gps-tracks.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Informasi Pelacakan</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Unit</td>
          <td>{{ $gpsTrack->unit->plat_nomor ?? '-' }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Timestamp</td>
          <td>{{ \Carbon\Carbon::parse($gpsTrack->timestamp)->format('d M Y H:i:s') }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Latitude</td>
          <td>{{ number_format($gpsTrack->latitude, 6) }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Longitude</td>
          <td>{{ number_format($gpsTrack->longitude, 6) }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Kecepatan</td>
          <td>{{ number_format($gpsTrack->speed, 1) }} km/h</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Arah (Heading)</td>
          <td>{{ $gpsTrack->heading ?? '-' }}°</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

@if($gpsTrack->booking)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Informasi Booking Terkait</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">No. Booking</td>
          <td><a href="{{ route('bookings.show', $gpsTrack->booking) }}">{{ $gpsTrack->booking->no_booking }}</a></td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Customer</td>
          <td>{{ $gpsTrack->booking->customer->nama ?? '-' }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tgl Mulai</td>
          <td>{{ \Carbon\Carbon::parse($gpsTrack->booking->tgl_mulai)->format('d M Y') }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tgl Selesai</td>
          <td>{{ \Carbon\Carbon::parse($gpsTrack->booking->tgl_selesai)->format('d M Y') }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Status</td>
          <td>
            @php
              $statusBadge = match($gpsTrack->booking->status) {
                'pending' => 'warning',
                'confirmed' => 'info',
                'active' => 'success',
                'completed' => 'primary',
                'cancelled' => 'danger',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $statusBadge }}">{{ ucfirst($gpsTrack->booking->status) }}</span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endif

@if($gpsTrack->booking && $gpsTrack->booking->driver)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Informasi Driver</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Nama Driver</td>
          <td>{{ $gpsTrack->booking->driver->nama ?? '-' }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">No. SIM</td>
          <td>{{ $gpsTrack->booking->driver->no_sim ?? '-' }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Telp</td>
          <td>{{ $gpsTrack->booking->driver->telp ?? '-' }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endif
@endsection
