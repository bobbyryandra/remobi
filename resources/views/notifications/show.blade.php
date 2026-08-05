@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $notification->title }}</h1>
      <p class="ax-page-head__subtitle">Detail notifikasi</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('notifications.edit', $notification) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('notifications.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Notifikasi</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Tipe</td>
          <td>
            @php
              $typeBadge = match($notification->type) {
                'booking_reminder' => 'info',
                'payment_due' => 'warning',
                'maintenance_due' => 'danger',
                'vendor_settlement' => 'primary',
                'system' => 'secondary',
                default => 'default'
              };
              $typeLabel = match($notification->type) {
                'booking_reminder' => 'Booking Reminder',
                'payment_due' => 'Payment Due',
                'maintenance_due' => 'Maintenance Due',
                'vendor_settlement' => 'Vendor Settlement',
                'system' => 'System',
                default => $notification->type
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $typeBadge }}">{{ $typeLabel }}</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Judul</td>
          <td><strong>{{ $notification->title }}</strong></td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Pesan</td>
          <td>{{ $notification->message }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Status Baca</td>
          <td>
            @if($notification->read_at)
              <span class="ax-badge ax-badge--soft ax-badge--success">Dibaca {{ \Carbon\Carbon::parse($notification->read_at)->format('d M Y H:i') }}</span>
            @else
              <span class="ax-badge ax-badge--soft ax-badge--warning">Belum Dibaca</span>
            @endif
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Dibuat</td>
          <td>{{ \Carbon\Carbon::parse($notification->created_at)->format('d M Y H:i') }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Diupdate</td>
          <td>{{ \Carbon\Carbon::parse($notification->updated_at)->format('d M Y H:i') }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection