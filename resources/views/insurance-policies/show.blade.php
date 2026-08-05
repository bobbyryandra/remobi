@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Insurance Policy</h1>
      <p class="ax-page-head__subtitle">{{ $policy->unit->plat_nomor ?? '-' }} — {{ $policy->policy_number }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('insurance-policies.edit', $policy) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('insurance-policies.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Polis Asuransi</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Unit</td>
          <td>{{ $policy->unit->plat_nomor ?? '-' }} ({{ $policy->unit->merk }} {{ $policy->unit->model }})</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Policy Number</td>
          <td><code>{{ $policy->policy_number }}</code></td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Provider</td>
          <td>{{ $policy->provider }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Coverage Type</td>
          <td>
            @php
              $coverageBadge = match($policy->coverage_type) {
                'comprehensive' => 'success',
                'third_party' => 'info',
                'liability' => 'warning',
                'collision' => 'primary',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $coverageBadge }}">{{ str_replace('_', ' ', ucfirst($policy->coverage_type)) }}</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Status</td>
          <td>
            @php
              $statusBadge = match($policy->status) {
                'active' => 'success',
                'expired' => 'danger',
                'pending' => 'warning',
                'cancelled' => 'secondary',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $statusBadge }}">{{ ucfirst($policy->status) }}</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Valid Until</td>
          <td>
            {{ \Carbon\Carbon::parse($policy->valid_until)->format('d M Y') }}
            @if(\Carbon\Carbon::parse($policy->valid_until)->isPast())
              <span class="ax-badge ax-badge--soft ax-badge--danger" style="margin-left:8px;">Expired</span>
            @elseif(\Carbon\Carbon::parse($policy->valid_until)->diffInDays(now()) < 30)
              <span class="ax-badge ax-badge--soft ax-badge--warning" style="margin-left:8px;">Segera Expired</span>
            @endif
          </td>
        </tr>
        @if($policy->premium_amount)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Premi</td>
          <td>Rp{{ number_format($policy->premium_amount, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if($policy->deductible)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Deductible / Francais</td>
          <td>Rp{{ number_format($policy->deductible, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if($policy->notes)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Catatan</td>
          <td>{{ $policy->notes }}</td>
        </tr>
        @endif
      </tbody>
    </table>
  </div>
</div>
@endsection
