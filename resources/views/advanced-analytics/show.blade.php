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

<div class="ax-dash-grid">
  <div class="ax-card ax-col--8">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Metrik</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Nama Metrik</td><td class="ax-table__td">{{ $advancedAnalytic->name }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td class="ax-table__td">{{ ucfirst($advancedAnalytic->type) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Periode</td><td class="ax-table__td">{{ ucfirst($advancedAnalytic->period) }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Nilai</td><td class="ax-table__td"><strong>{{ number_format($advancedAnalytic->value, 0, ',', '.') }}</strong></td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Target</td><td class="ax-table__td">{{ number_format($advancedAnalytic->target, 0, ',', '.') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Satuan</td><td class="ax-table__td">{{ $advancedAnalytic->unit ?? '-' }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td>
              <td class="ax-table__td">
                @php $s = match($advancedAnalytic->status){'on_track'=>'success','at_risk'=>'warning','overdue'=>'danger',default=>'default'}; @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $s }}">{{ ucfirst($advancedAnalytic->status) }}</span>
              </td>
            </tr>
            @if($advancedAnalytic->notes)
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Catatan</td><td class="ax-table__td">{{ $advancedAnalytic->notes }}</td></tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection