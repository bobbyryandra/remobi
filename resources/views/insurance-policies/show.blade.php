@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Insurance Policy</h1>
      <p class="ax-page-head__subtitle">{{ $policy->unit->plat_nomor ?? '-' }} — {{ $policy->provider }}</p>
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

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Polis Asuransi</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Unit</td><td class="ax-table__td"><a href="{{ route('units.show', $policy->unit) }}">{{ $policy->unit->plat_nomor ?? '-' }}</a></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Provider</td><td class="ax-table__td">{{ $policy->provider }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">No. Polis</td><td class="ax-table__td">{{ $policy->policy_number }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td class="ax-table__td">{{ ucfirst($policy->type) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Premi Tahunan</td><td class="ax-table__td"><strong>Rp{{ number_format($policy->annual_premium, 0, ',', '.') }}</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Mulai</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($policy->start_date)->format('d M Y') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Berakhir</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($policy->end_date)->format('d M Y') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td>
              <td class="ax-table__td">
                @php $s = match($policy->status){'active'=>'success','expired'=>'warning','cancelled'=>'danger',default=>'default'}; @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $s }}">{{ ucfirst($policy->status) }}</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection