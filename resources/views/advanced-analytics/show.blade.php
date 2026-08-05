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

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Metrik</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Nama Metrik</td>
          <td>{{ $advancedAnalytic->name }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tipe</td>
          <td>
            @php
              $typeBadge = match($advancedAnalytic->type) {
                'revenue' => 'success',
                'utilization' => 'info',
                'operational' => 'warning',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $typeBadge }}">{{ ucfirst($advancedAnalytic->type) }}</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Periode</td>
          <td>
            @php
              $periodBadge = match($advancedAnalytic->period) {
                'daily' => 'default',
                'weekly' => 'primary',
                'monthly' => 'info',
                'yearly' => 'success',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $periodBadge }}">{{ ucfirst($advancedAnalytic->period) }}</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Nilai</td>
          <td><strong style="font-size:1.25em;">{{ $advancedAnalytic->value }}</strong></td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Perubahan</td>
          <td>
            @if($advancedAnalytic->change_percent > 0)
              <span class="ax-badge ax-badge--soft ax-badge--success">↑ {{ number_format($advancedAnalytic->change_percent, 1) }}%</span>
              <span style="margin-left:8px;color:var(--ax-text-muted);">vs periode sebelumnya</span>
            @elseif($advancedAnalytic->change_percent < 0)
              <span class="ax-badge ax-badge--soft ax-badge--danger">↓ {{ number_format(abs($advancedAnalytic->change_percent), 1) }}%</span>
              <span style="margin-left:8px;color:var(--ax-text-muted);">vs periode sebelumnya</span>
            @else
              <span class="ax-badge ax-badge--soft ax-badge--default">= 0%</span>
            @endif
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tanggal</td>
          <td>{{ \Carbon\Carbon::parse($advancedAnalytic->date)->format('d M Y') }}</td>
        </tr>
        @if($advancedAnalytic->description)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Deskripsi</td>
          <td>{{ $advancedAnalytic->description }}</td>
        </tr>
        @endif
        @if($advancedAnalytic->metadata)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Metadata</td>
          <td><pre style="background:var(--ax-bg-secondary);padding:12px;border-radius:6px;overflow-x:auto;font-size:0.875em;">{{ json_encode($advancedAnalytic->metadata, JSON_PRETTY_PRINT) }}</pre></td>
        </tr>
        @endif
      </tbody>
    </table>
  </div>
</div>

@if($advancedAnalytic->type === 'revenue' && isset($advancedAnalytic->metadata['breakdown']))
<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Rincian Revenue</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        @foreach($advancedAnalytic->metadata['breakdown'] as $label => $value)
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">{{ ucfirst($label) }}</td>
          <td>{{ $value }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endif
@endsection
