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
      @if($conflict->status === 'pending')
      <form method="POST" action="{{ route('driver-conflicts.resolve', $conflict) }}" style="display:inline;">
        @csrf @method('PATCH')
        <button type="submit" class="ax-btn ax-btn--primary">Mark Resolved</button>
      </form>
      @endif
      <a href="{{ route('driver-conflicts.edit', $conflict) }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Edit</span>
      </a>
      <a href="{{ route('driver-conflicts.index') }}" class="ax-btn ax-btn--secondary">
        <span class="ax-btn__label">Kembali</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--8">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail Konflik</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Driver</td><td class="ax-table__td"><a href="{{ route('drivers.show', $conflict->driver) }}">{{ $conflict->driver->nama ?? '-' }}</a> ({{ $conflict->driver->no_sim ?? '-' }})</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe Konflik</td>
              <td class="ax-table__td">
                @php $typeBadge = match($conflict->conflict_type) { 'double_booking'=>'warning', 'license_expired'=>'danger', 'blacklisted'=>'danger', 'unavailable'=>'info', default=>'default' }; @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $typeBadge }}">{{ str_replace('_', ' ', ucfirst($conflict->conflict_type)) }}</span>
              </td>
            </tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Deskripsi</td><td class="ax-table__td">{{ $conflict->description }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal</td><td class="ax-table__td">{{ \Carbon\Carbon::parse($conflict->created_at)->format('d M Y H:i') }}</td></tr>
            <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td>
              <td class="ax-table__td">
                @if($conflict->resolved)
                  <span class="ax-badge ax-badge--soft ax-badge--success">Resolved</span>
                  <br><small>Tgl: {{ \Carbon\Carbon::parse($conflict->resolved_at)->format('d M Y') }}</small>
                @else
                  <span class="ax-badge ax-badge--soft ax-badge--danger">Pending</span>
                @endif
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection