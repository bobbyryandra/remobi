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
      <a href="{{ route('driver-conflicts.edit', $conflict) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('driver-conflicts.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Konflik</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Driver</td>
          <td>{{ $conflict->driver->nama ?? '-' }} ({{ $conflict->driver->no_sim ?? '-' }})</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tipe Konflik</td>
          <td>
            @php
              $typeBadge = match($conflict->conflict_type) {
                'attendance' => 'warning',
                'performance' => 'danger',
                'behavior' => 'info',
                'policy' => 'secondary',
                'customer_complaint' => 'danger',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $typeBadge }}">{{ str_replace('_', ' ', ucfirst($conflict->conflict_type)) }}</span>
          </td>
        </tr>
        @if($conflict->severity)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Severity</td>
          <td>
            @php
              $sevBadge = match($conflict->severity) {
                'low' => 'default',
                'medium' => 'warning',
                'high' => 'danger',
                'critical' => 'danger'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $sevBadge }}">{{ ucfirst($conflict->severity) }}</span>
          </td>
        </tr>
        @endif
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Status</td>
          <td>
            @php
              $statusBadge = $conflict->resolved ? 'success' : 'warning';
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $statusBadge }}">
              {{ $conflict->resolved ? 'Resolved' : 'Pending' }}
            </span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Deskripsi</td>
          <td style="white-space:pre-wrap;">{{ $conflict->description }}</td>
        </tr>
        @if($conflict->resolution_notes)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Catatan Resolusi</td>
          <td style="white-space:pre-wrap;">{{ $conflict->resolution_notes }}</td>
        </tr>
        @endif
        @if($conflict->resolved_at)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tanggal Resolved</td>
          <td>{{ \Carbon\Carbon::parse($conflict->resolved_at)->format('d M Y H:i') }}</td>
        </tr>
        @endif
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Dibuat</td>
          <td>{{ \Carbon\Carbon::parse($conflict->created_at)->format('d M Y H:i') }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Terakhir Diupdate</td>
          <td>{{ \Carbon\Carbon::parse($conflict->updated_at)->format('d M Y H:i') }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
