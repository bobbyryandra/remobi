@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $unit->plat_nomor }}</h1>
      <p class="ax-page-head__subtitle">{{ $unit->merk }} {{ $unit->model }} ({{ $unit->tahun }})</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('units.edit', $unit) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('units.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Unit</h3>
  </div>
  <div class="ax-card__body">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Plat Nomor</td>
          <td>{{ $unit->plat_nomor }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Merk</td>
          <td>{{ $unit->merk }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Model</td>
          <td>{{ $unit->model }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tahun</td>
          <td>{{ $unit->tahun }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Warna</td>
          <td>{{ $unit->warna }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Harga Perolehan</td>
          <td>Rp{{ number_format($unit->harga_perolehan, 0, ',', '.') }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Metode Beli</td>
          <td>{{ $unit->metode_beli === 'cash' ? 'Cash' : 'Kredit' }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Kepemilikan</td>
          <td>
            @php
              $ownBadge = $unit->ownership_type === 'owned' ? 'primary' : 'warning';
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $ownBadge }}">
              {{ $unit->ownership_type === 'owned' ? 'Milik Sendiri' : 'Vendor' }}
            </span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Status</td>
          <td>
            @php
              $statusBadge = match($unit->status) {
                'available' => 'success',
                'rented' => 'info',
                'maintenance' => 'warning',
                'retired' => 'secondary',
                'sold' => 'danger',
                default => 'default'
              };
              $statusLabel = match($unit->status) {
                'available' => 'Tersedia',
                'rented' => 'Disewa',
                'maintenance' => 'Perbaikan',
                'retired' => 'Pensiun',
                'sold' => 'Terjual',
                default => $unit->status
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $statusBadge }}">{{ $statusLabel }}</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">KM Saat Ini</td>
          <td>{{ number_format($unit->km_sekarang, 0, ',', '.') }} km</td>
        </tr>
      </tbody>
    </table></div>
  </div>
</div>

@if($unit->bookings->count() > 0)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Riwayat Booking</h3>
  </div>
  <div class="ax-card__body" style="padding:0;">
    <div class="ax-table-responsive">
      <table class="ax-table ax-table--hover">
        <thead>
          <tr>
            <th>No. Booking</th>
            <th>Customer</th>
            <th>Tgl Mulai</th>
            <th>Tgl Selesai</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($unit->bookings as $booking)
            <tr>
              <td><a href="{{ route('bookings.show', $booking) }}">{{ $booking->no_booking }}</a></td>
              <td>{{ $booking->customer->nama ?? '-' }}</td>
              <td>{{ \Carbon\Carbon::parse($booking->tgl_mulai)->format('d M Y') }}</td>
              <td>{{ \Carbon\Carbon::parse($booking->tgl_selesai)->format('d M Y') }}</td>
              <td>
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
      </table>
    </div>
  </div>
</div>
@endif

@if($unit->maintenances->count() > 0)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Riwayat Maintenance</h3>
  </div>
  <div class="ax-card__body" style="padding:0;">
    <div class="ax-table-responsive">
      <table class="ax-table ax-table--hover">
        <thead>
          <tr>
            <th>Tipe</th>
            <th>KM</th>
            <th>Biaya</th>
            <th>Tgl Service</th>
            <th>Bengkel</th>
          </tr>
        </thead>
        <tbody>
          @foreach($unit->maintenances as $m)
            <tr>
              <td>
                @php
                  $mBadge = match($m->tipe) {
                    'service_rutin' => 'success',
                    'perbaikan' => 'danger',
                    'ganti_ban' => 'warning',
                    'ganti_accu' => 'info',
                    'pajak' => 'primary',
                    'asuransi' => 'secondary',
                    default => 'default'
                  };
                  $mLabel = match($m->tipe) {
                    'service_rutin' => 'Service Rutin',
                    'perbaikan' => 'Perbaikan',
                    'ganti_ban' => 'Ganti Ban',
                    'ganti_accu' => 'Ganti Accu',
                    'pajak' => 'Pajak',
                    'asuransi' => 'Asuransi',
                    default => $m->tipe
                  };
                @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $mBadge }}">{{ $mLabel }}</span>
              </td>
              <td>{{ number_format($m->km_saat_ini, 0, ',', '.') }} km</td>
              <td>Rp{{ number_format($m->biaya, 0, ',', '.') }}</td>
              <td>{{ \Carbon\Carbon::parse($m->tgl_service)->format('d M Y') }}</td>
              <td>{{ $m->bengkel ?? '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endif
  </div>
</div>
@endsection
