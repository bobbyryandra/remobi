@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $package->nama }}</h1>
      <p class="ax-page-head__subtitle">{{ ucfirst($package->tipe) }} — {{ $package->jenis === 'lepas_kunci' ? 'Lepas Kunci' : 'Dengan Supir' }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('packages.edit', $package) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('packages.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header">
    <h3 class="ax-card__title">Detail Paket</h3>
  </div>
  <div class="ax-card__body">
    <table class="ax-table" style="border:0;">
      <tbody>
        <tr>
          <td style="width:200px;font-weight:600;color:var(--ax-text-muted);">Nama Paket</td>
          <td>{{ $package->nama }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tipe</td>
          <td>
            @php
              $tipeBadge = match($package->tipe) {
                'harian' => 'warning',
                'mingguan' => 'info',
                'bulanan' => 'primary',
                'tahunan' => 'success',
                default => 'default'
              };
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $tipeBadge }}">{{ ucfirst($package->tipe) }}</span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Jenis</td>
          <td>
            @php
              $jenisBadge = $package->jenis === 'lepas_kunci' ? 'secondary' : 'primary';
            @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $jenisBadge }}">
              {{ $package->jenis === 'lepas_kunci' ? 'Lepas Kunci' : 'Dengan Supir' }}
            </span>
          </td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Tarif</td>
          <td><strong>Rp{{ number_format($package->tarif, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Min. Hari</td>
          <td>{{ $package->min_hari ?? '-' }} hari</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Max KM</td>
          <td>{{ $package->max_km ? number_format($package->max_km, 0, ',', '.') . ' km' : '-' }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Denda KM Lebih</td>
          <td>{{ $package->denda_km_lebih ? 'Rp' . number_format($package->denda_km_lebih, 0, ',', '.') : '-' }}</td>
        </tr>
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Status</td>
          <td>
            @if($package->is_active)
              <span class="ax-badge ax-badge--soft ax-badge--success">Aktif</span>
            @else
              <span class="ax-badge ax-badge--soft ax-badge--danger">Nonaktif</span>
            @endif
          </td>
        </tr>
        @if($package->keterangan)
        <tr>
          <td style="font-weight:600;color:var(--ax-text-muted);">Keterangan</td>
          <td>{{ $package->keterangan }}</td>
        </tr>
        @endif
      </tbody>
    </table>
  </div>
</div>
@endsection
