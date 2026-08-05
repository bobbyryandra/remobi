@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Booking: {{ $booking->no_booking }}</h1>
      <p class="ax-page-head__subtitle">{{ $booking->customer->nama ?? '-' }} — {{ $booking->unit->plat_nomor ?? '-' }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('bookings.edit', $booking) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('bookings.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Booking</h3>
  </div>
  <div class="ax-card__body">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tbody>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="width:200px;font-weight:600;color:var(--ax-text-muted);">No. Booking</td>
          <td class="ax-table__td"><strong>{{ $booking->no_booking }}</strong></td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Customer</td>
          <td class="ax-table__td">{{ $booking->customer->nama ?? '-' }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Unit</td>
          <td class="ax-table__td">{{ $booking->unit->plat_nomor ?? '-' }} — {{ $booking->unit->merk ?? '' }} {{ $booking->unit->model ?? '' }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Driver</td>
          <td class="ax-table__td">{{ $booking->driver->nama ?? '-' }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Paket</td>
          <td class="ax-table__td">{{ $booking->package->nama ?? '-' }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Tipe Sewa</td>
          <td class="ax-table__td">
            @php
              $tipeLabel = $booking->tipe === 'short_term' ? 'Short Term' : 'Long Term';
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--info">{{ $tipeLabel }}</span>
          </td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Tgl Mulai</td>
          <td class="ax-table__td">{{ \Carbon\Carbon::parse($booking->tgl_mulai)->format('d M Y') }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Tgl Selesai</td>
          <td class="ax-table__td">{{ \Carbon\Carbon::parse($booking->tgl_selesai)->format('d M Y') }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Tarif Per Hari</td>
          <td class="ax-table__td">Rp{{ number_format($booking->tarif_per_hari, 0, ',', '.') }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Total</td>
          <td class="ax-table__td"><strong>Rp{{ number_format($booking->total, 0, ',', '.') }}</strong></td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">DP</td>
          <td class="ax-table__td">Rp{{ number_format($booking->dp, 0, ',', '.') }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Status</td>
          <td class="ax-table__td">
            @php
              $statusBadge = match($booking->status) {
                'pending' => 'warning',
                'confirmed' => 'info',
                'active' => 'success',
                'completed' => 'primary',
                'cancelled' => 'danger',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $statusBadge }}">{{ ucfirst($booking->status) }}</span>
          </td>
        </tr>
        @if($booking->catatan)
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Catatan</td>
          <td class="ax-table__td">{{ $booking->catatan }}</td>
        </tr>
        @endif
      </tbody>
    </table></div>
  </div>
</div>

@if($booking->payments->count() > 0)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Pembayaran</h3>
  </div>
  <div class="ax-card__body" style="padding:0;">
    <div class="ax-table-responsive">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <thead class="ax-table__head">
          <tr class="ax-table__row">
            <th class="ax-table__th">Tipe</th>
            <th class="ax-table__th">Jumlah</th>
            <th class="ax-table__th">Metode</th>
            <th class="ax-table__th">Tgl Bayar</th>
            <th class="ax-table__th">Referensi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($booking->payments as $payment)
            <tr class="ax-table__row">
              <td class="ax-table__td">
                @php
                  $pBadge = match($payment->tipe) {
                    'dp' => 'warning',
                    'pelunasan' => 'success',
                    'denda' => 'danger',
                    'extra' => 'info',
                    'refund' => 'secondary',
                    default => 'default'
                  };
                @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $pBadge }}">{{ ucfirst($payment->tipe) }}</span>
              </td>
              <td class="ax-table__td">Rp{{ number_format($payment->jumlah, 0, ',', '.') }}</td>
              <td class="ax-table__td">{{ $payment->metode }}</td>
              <td class="ax-table__td">{{ \Carbon\Carbon::parse($payment->tgl_bayar)->format('d M Y') }}</td>
              <td class="ax-table__td">{{ $payment->referensi ?? '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table></div>
    </div>
  </div>
</div>
@endif

@if($booking->inspections->count() > 0)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Inspeksi</h3>
  </div>
  <div class="ax-card__body" style="padding:0;">
    <div class="ax-table-responsive">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <thead class="ax-table__head">
          <tr class="ax-table__row">
            <th class="ax-table__th">Tipe</th>
            <th class="ax-table__th">KM</th>
            <th class="ax-table__th">BBM (Liter)</th>
            <th class="ax-table__th">Fuel Policy</th>
            <th class="ax-table__th">Kondisi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($booking->inspections as $ins)
            <tr class="ax-table__row">
              <td class="ax-table__td">
                @php
                  $iBadge = $ins->tipe === 'awal' ? 'info' : 'warning';
                @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $iBadge }}">{{ ucfirst($ins->tipe) }}</span>
              </td>
              <td class="ax-table__td">{{ number_format($ins->km, 0, ',', '.') }} km</td>
              <td class="ax-table__td">{{ $ins->bbm_liter ?? '-' }}</td>
              <td class="ax-table__td">
                @php
                  $fBadge = $ins->fuel_policy === 'full_to_full' ? 'success' : 'warning';
                @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $fBadge }}">
                  {{ $ins->fuel_policy === 'full_to_full' ? 'Full to Full' : 'Bayar Pemakaian' }}
                </span>
              </td>
              <td class="ax-table__td">{{ Str::limit($ins->kondisi_notes, 50) ?? '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table></div>
    </div>
  </div>
</div>
@endif

@if($booking->documents->count() > 0)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Dokumen</h3>
  </div>
  <div class="ax-card__body" style="padding:0;">
    <div class="ax-table-responsive">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <thead class="ax-table__head">
          <tr class="ax-table__row">
            <th class="ax-table__th">Tipe</th>
            <th class="ax-table__th">Nama File</th>
            <th class="ax-table__th">File</th>
          </tr>
        </thead>
        <tbody>
          @foreach($booking->documents as $doc)
            <tr class="ax-table__row">
              <td class="ax-table__td">
                @php
                  $dBadge = match($doc->tipe) {
                    'ktp' => 'primary',
                    'sim' => 'warning',
                    'kontrak' => 'success',
                    'foto_unit' => 'info',
                    'jaminan' => 'secondary',
                    default => 'default'
                  };
                @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $dBadge }}">{{ strtoupper($doc->tipe) }}</span>
              </td>
              <td class="ax-table__td">{{ $doc->original_name }}</td>
              <td class="ax-table__td"><a href="{{ $doc->file_url }}" target="_blank" class="ax-btn ax-btn--ghost ax-btn--sm">Lihat</a></td>
            </tr>
          @endforeach
        </tbody>
      </table></div>
    </div>
  </div>
</div>
@endif

@if($booking->contract)
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Kontrak</h3>
  </div>
  <div class="ax-card__body">
    <div class="ax-table-wrap"><table class="ax-table">
      <tbody>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="width:200px;font-weight:600;color:var(--ax-text-muted);">No. Kontrak</td>
          <td class="ax-table__td"><strong>{{ $booking->contract->no_kontrak }}</strong></td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Tgl Mulai</td>
          <td class="ax-table__td">{{ \Carbon\Carbon::parse($booking->contract->tgl_mulai)->format('d M Y') }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Tgl Akhir</td>
          <td class="ax-table__td">{{ \Carbon\Carbon::parse($booking->contract->tgl_akhir)->format('d M Y') }}</td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Jenis Jaminan</td>
          <td class="ax-table__td">
            @php
              $jBadge = match($booking->contract->jenis_jaminan) {
                'ktp' => 'primary',
                'bpkb' => 'warning',
                'deposit_tunai' => 'success',
                default => 'default'
              };
              $jLabel = match($booking->contract->jenis_jaminan) {
                'ktp' => 'KTP',
                'bpkb' => 'BPKB',
                'deposit_tunai' => 'Deposit Tunai',
                default => $booking->contract->jenis_jaminan
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $jBadge }}">{{ $jLabel }}</span>
          </td>
        </tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;color:var(--ax-text-muted);">Nomor Jaminan</td>
          <td class="ax-table__td">{{ $booking->contract->nomor_jaminan ?? '-' }}</td>
        </tr>
      </tbody>
    </table></div>
  </div>
</div>
@endif
@endsection
