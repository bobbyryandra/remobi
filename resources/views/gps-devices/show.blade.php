@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">GPS Device</h1>
      <p class="ax-page-head__subtitle">{{ $gpsDevice->unit->plat_nomor ?? '-' }} — {{ $gpsDevice->device_id }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('gps-devices.edit', $gpsDevice) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('gps-devices.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Informasi Device</h3>
  </div>
  <div class="ax-card__body">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tbody>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="width:200px;font-weight:600;">Unit</td>
          <td class="ax-table__td">{{ $gpsDevice->unit->plat_nomor ?? '-' }} ({{ $gpsDevice->unit->merk }} {{ $gpsDevice->unit->model }})</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;">Device ID</td>
          <td class="ax-table__td"><code>{{ $gpsDevice->device_id }}</code></td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;">Phone Number</td>
          <td class="ax-table__td">{{ $gpsDevice->phone_number }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;">Status</td>
          <td class="ax-table__td">
            @php
              $statusBadge = match($gpsDevice->status) {
                'active' => 'success',
                'inactive' => 'danger',
                'offline' => 'secondary',
                'maintenance' => 'warning',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $statusBadge }}">{{ ucfirst($gpsDevice->status) }}</span>
          </td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;">Last Ping</td>
          <td class="ax-table__td">
            @if($gpsDevice->last_ping_at)
              {{ \Carbon\Carbon::parse($gpsDevice->last_ping_at)->format('d M Y H:i:s') }}
              <span>({{ \Carbon\Carbon::parse($gpsDevice->last_ping_at)->diffForHumans() }})</span>
            @else
              <span >Belum pernah</span>
            @endif
          </td>
        </tr>
        @if($gpsDevice->notes)
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;">Catatan</td>
          <td class="ax-table__td">{{ $gpsDevice->notes }}</td>
        </tr>
        @endif
      </tbody>
    </table></div>
  </div>
</div>

@if($gpsDevice->tracks && $gpsDevice->tracks->count() > 0)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Riwayat Tracking Terakhir</h3>
  </div>
  <div class="ax-card__body" style="padding:0;">
    <div class="ax-table-responsive">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <thead class="ax-table__head">
          <tr class="ax-table__row">
            <th class="ax-table__th">Timestamp</th>
            <th class="ax-table__th">Latitude</th>
            <th class="ax-table__th">Longitude</th>
            <th class="ax-table__th">Kecepatan</th>
          </tr>
        </thead>
        <tbody>
          @foreach($gpsDevice->tracks->take(10) as $track)
            <tr class="ax-table__row">
              <td class="ax-table__td">{{ \Carbon\Carbon::parse($track->timestamp)->format('d M Y H:i') }}</td>
              <td class="ax-table__td">{{ number_format($track->latitude, 6) }}</td>
              <td class="ax-table__td">{{ number_format($track->longitude, 6) }}</td>
              <td class="ax-table__td">{{ number_format($track->speed, 1) }} km/h</td>
            </tr>
          @endforeach
        </tbody>
      </table></div>
    </div>
  </div>
  <div class="ax-card__footer" style="padding:12px 20px;">
    <a href="{{ route('gps-tracks.index') }}" style="color:var(--ax-primary);">Lihat semua GPS tracks →</a>
  </div>
</div>
@endif
@endsection
