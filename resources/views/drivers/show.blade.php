@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $driver->nama }}</h1>
      <p class="ax-page-head__subtitle">SIM: {{ $driver->no_sim }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('drivers.edit', $driver) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('drivers.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Driver</h3>
  </div>
  <div class="ax-card__body">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compactax-table--compact">
      <tbody>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="width:200px;font-weight:600;color:var(--ax-text-muted);">Nama</td>
          <td class="ax-table__td">{{ $driver->nama }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">No. SIM</td>
          <td class="ax-table__td">{{ $driver->no_sim }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Telp</td>
          <td class="ax-table__td">{{ $driver->telp ?? '-' }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Alamat</td>
          <td class="ax-table__td">{{ $driver->alamat ?? '-' }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Shift</td>
          <td class="ax-table__td">
            @php
              $shiftBadge = match($driver->shift) {
                'pagi' => 'warning',
                'malam' => 'info',
                'flexible' => 'primary',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $shiftBadge }}">{{ ucfirst($driver->shift) }}</span>
          </td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Tarif Harian</td>
          <td class="ax-table__td">Rp{{ number_format($driver->tarif_harian, 0, ',', '.') }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Tarif Overtime</td>
          <td class="ax-table__td">Rp{{ number_format($driver->tarif_overtime, 0, ',', '.') }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Status</td>
          <td class="ax-table__td">
            @php
              $statusBadge = match($driver->status) {
                'aktif' => 'success',
                'cuti' => 'warning',
                'nonaktif' => 'danger',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $statusBadge }}">{{ ucfirst($driver->status) }}</span>
          </td>
        </tr>
      </tbody>
    </table></div>
  </div>
</div>

@if($driver->bookings->count() > 0)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Riwayat Booking</h3>
  </div>
  <div class="ax-card__body" style="padding:0;">
    <div class="ax-table-responsive">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compactax-table--compact">
        <thead class="ax-table__head">
          <tr class="ax-table__row">
            <th>No. Booking</th>
            <th>Unit</th>
            <th>Tgl Mulai</th>
            <th>Tgl Selesai</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($driver->bookings as $booking)
            <tr class="ax-table__row">
              <td class="ax-table__td"><a href="{{ route('bookings.show', $booking) }}">{{ $booking->no_booking }}</a></td>
              <td class="ax-table__td">{{ $booking->unit->plat_nomor ?? '-' }}</td>
              <td class="ax-table__td">{{ \Carbon\Carbon::parse($booking->tgl_mulai)->format('d M Y') }}</td>
              <td class="ax-table__td">{{ \Carbon\Carbon::parse($booking->tgl_selesai)->format('d M Y') }}</td>
              <td class="ax-table__td">
                @php
                  $bStatus = match($booking->status) {
                    'pending' => 'warning',
                    'confirmed' => 'info',
                    'active' => 'success',
                    'completed' => 'primary',
                    'cancelled' => 'danger',
                    default => 'default'
                  };
                @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $bStatus }}">{{ $booking->status }}</span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table></div>
    </div>
  </div>
</div>
@endif
@endsection
