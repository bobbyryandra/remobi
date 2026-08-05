@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Penawaran {{ $quotation->no_quotation }}</h1>
      <p class="ax-page-head__subtitle">Detail penawaran harga.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('quotations.pdf', $quotation) }}" class="ax-btn ax-btn--secondary" target="_blank">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0 -2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2V8z"/><path d="M14 2v6h6"/><path d="M9 13l2 2l4 -4"/></svg>
        <span class="ax-btn__label">Download PDF</span>
      </a>
      @if($quotation->status === 'accepted' && !$quotation->booking_id)
        <form action="{{ route('quotations.convert', $quotation) }}" method="POST" onsubmit="return confirm('Konversi penawaran ini menjadi booking?')">
          @csrf
          <button type="submit" class="ax-btn ax-btn--primary">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
            <span class="ax-btn__label">Jadikan Booking</span>
          </button>
        </form>
      @endif
      <a href="{{ route('quotations.edit', $quotation) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- Main detail card --}}
  <div class="ax-card ax-col--8">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Detail Penawaran</h2>
      </div>
    </div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">No. Penawaran</td><td class="ax-table__td"><strong>{{ $quotation->no_quotation }}</strong></td></tr>
        <tr class="ax-table__row">
          <td class="ax-table__td" style="font-weight:600;">Status</td>
          <td class="ax-table__td">
            @php
              $statusBadge = match($quotation->status) {
                'accepted' => 'success',
                'sent'     => 'info',
                'rejected' => 'danger',
                'expired'  => 'warning',
                'draft'    => 'neutral',
                default    => 'default'
              };
              $statusLabel = match($quotation->status) {
                'accepted' => 'Diterima',
                'sent'     => 'Terkirim',
                'rejected' => 'Ditolak',
                'expired'  => 'Kedaluwarsa',
                'draft'    => 'Draft',
                default    => ucfirst($quotation->status)
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ $statusLabel }}</span>
          </td>
        </tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Berlaku Sampai</td><td class="ax-table__td">{{ $quotation->valid_until ? $quotation->valid_until->format('d F Y') : '-' }}</td></tr>
        @if($quotation->booking_id)
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Booking Terkait</td><td class="ax-table__td"><a href="{{ route('bookings.show', $quotation->booking) }}" style="color:var(--ax-accent);font-weight:600;">{{ $quotation->booking->no_booking }}</a></td></tr>
        @endif
      </table></div>

      <h3 style="font-size:var(--ax-text-sm);font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--ax-text-muted);margin:var(--ax-space-5) 0 var(--ax-space-3);">Customer</h3>
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">Nama</td><td class="ax-table__td">{{ $quotation->nama_customer ?: ($quotation->customer?->nama ?: '-') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Perusahaan</td><td class="ax-table__td">{{ $quotation->perusahaan ?: ($quotation->customer?->perusahaan ?: '-') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Telepon</td><td class="ax-table__td">{{ $quotation->telp_customer ?: ($quotation->customer?->telp ?: '-') }}</td></tr>
        @if($quotation->email_customer)
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Email</td><td class="ax-table__td">{{ $quotation->email_customer }}</td></tr>
        @endif
      </table></div>

      <h3 style="font-size:var(--ax-text-sm);font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--ax-text-muted);margin:var(--ax-space-5) 0 var(--ax-space-3);">Kendaraan & Periode</h3>
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">Kendaraan</td><td class="ax-table__td">{{ $quotation->nama_unit ?: trim(($quotation->unit?->merk ?? '') . ' ' . ($quotation->unit?->model ?? '')) ?: '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Plat Nomor</td><td class="ax-table__td">{{ $quotation->plat_nomor ?: ($quotation->unit?->plat_nomor ?: '-') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe Sewa</td><td class="ax-table__td">{{ $quotation->tipe === 'long_term' ? 'Long Term' : 'Short Term' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Mulai</td><td class="ax-table__td">{{ $quotation->tgl_mulai?->format('d F Y') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Selesai</td><td class="ax-table__td">{{ $quotation->tgl_selesai?->format('d F Y') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Durasi</td><td class="ax-table__td">{{ $quotation->durasi_hari }} hari</td></tr>
      </table></div>

      <h3 style="font-size:var(--ax-text-sm);font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--ax-text-muted);margin:var(--ax-space-5) 0 var(--ax-space-3);">Rincian Harga</h3>
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">Tarif per Hari</td><td class="ax-table__td">Rp{{ number_format($quotation->tarif_per_hari, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Subtotal ({{ $quotation->durasi_hari }} hari)</td><td class="ax-table__td">Rp{{ number_format($quotation->subtotal, 0, ',', '.') }}</td></tr>
        @if($quotation->extra_charge > 0)
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Biaya Tambahan</td><td class="ax-table__td">Rp{{ number_format($quotation->extra_charge, 0, ',', '.') }}@if($quotation->extra_charge_desc) ({{ $quotation->extra_charge_desc }})@endif</td></tr>
        @endif
        @if($quotation->discount > 0)
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Diskon</td><td class="ax-table__td" style="color:var(--ax-danger-500);">- Rp{{ number_format($quotation->discount, 0, ',', '.') }}</td></tr>
        @endif
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">PPN ({{ $quotation->ppn_rate }}%)</td><td class="ax-table__td">Rp{{ number_format($quotation->ppn_amount, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:800;border-top:2px solid var(--ax-border);">Total</td><td class="ax-table__td" style="font-weight:800;border-top:2px solid var(--ax-border);font-size:var(--ax-text-lg);">Rp{{ number_format($quotation->total, 0, ',', '.') }}</td></tr>
      </table></div>

      @if($quotation->catatan || $quotation->syarat_ketentuan)
      <h3 style="font-size:var(--ax-text-sm);font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--ax-text-muted);margin:var(--ax-space-5) 0 var(--ax-space-3);">Catatan & Syarat</h3>
      @if($quotation->catatan)
      <p style="margin-bottom:var(--ax-space-3);color:var(--ax-text);">{{ $quotation->catatan }}</p>
      @endif
      @if($quotation->syarat_ketentuan)
      <div style="white-space:pre-line;color:var(--ax-text-muted);font-size:var(--ax-text-sm);">{{ $quotation->syarat_ketentuan }}</div>
      @endif
      @endif
    </div>
  </div>

  {{-- Side card: meta --}}
  <div class="ax-card ax-col--4">
    <div class="ax-card__header">
      <div class="ax-card__titles"><h2 class="ax-card__title">Informasi</h2></div>
    </div>
    <div class="ax-card__body">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Dibuat</td><td class="ax-table__td">{{ $quotation->created_at->format('d M Y H:i') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Diperbarui</td><td class="ax-table__td">{{ $quotation->updated_at->format('d M Y H:i') }}</td></tr>
        @if($quotation->customer_id)
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Customer DB</td><td class="ax-table__td"><a href="{{ route('customers.show', $quotation->customer) }}" style="color:var(--ax-accent);">{{ $quotation->customer->nama }}</a></td></tr>
        @endif
        @if($quotation->unit_id)
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Unit DB</td><td class="ax-table__td"><a href="{{ route('units.show', $quotation->unit) }}" style="color:var(--ax-accent);">{{ $quotation->unit->plat_nomor }}</a></td></tr>
        @endif
      </table></div>

      @if($quotation->status === 'accepted' && !$quotation->booking_id)
      <div style="margin-top:var(--ax-space-4);padding:var(--ax-space-3);background:var(--ax-success-bg,var(--ax-surface-subtle));border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);">
        <p style="font-size:var(--ax-text-sm);color:var(--ax-text);margin-bottom:var(--ax-space-2);">Penawaran ini telah diterima dan siap dikonversi menjadi booking.</p>
        <form action="{{ route('quotations.convert', $quotation) }}" method="POST" onsubmit="return confirm('Konversi penawaran ini menjadi booking?')">
          @csrf
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
            <span class="ax-btn__label">Jadikan Booking</span>
          </button>
        </form>
      </div>
      @endif
    </div>
  </div>
</div>

@if(session('success'))
  <div style="position:fixed;bottom:80px;right:20px;z-index:9999;">
    <div class="ax-alert ax-alert--success" role="note" style="margin:0;box-shadow:var(--ax-shadow-lg);">
      <span class="ax-alert__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg></span>
      <div class="ax-alert__content"><p class="ax-alert__message">{{ session('success') }}</p></div>
    </div>
  </div>
@endif
@if(session('error'))
  <div style="position:fixed;bottom:80px;right:20px;z-index:9999;">
    <div class="ax-alert ax-alert--danger" role="alert" style="margin:0;box-shadow:var(--ax-shadow-lg);">
      <span class="ax-alert__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4"/><path d="M12 17h.01"/><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71 -3L13.71 3.86a2 2 0 0 0 -3.42 0z"/></svg></span>
      <div class="ax-alert__content"><p class="ax-alert__message">{{ session('error') }}</p></div>
    </div>
  </div>
@endif
@endsection
