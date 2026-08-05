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