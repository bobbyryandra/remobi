@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $customer->nama }}</h1>
      <p class="ax-page-head__subtitle">Detail customer.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('customers.edit', $customer) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Customer</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap">
        <table class="ax-table ax-table--compact">
          <tbody>
            <tr class="ax-table__row">
              <td class="ax-table__td" style="width:180px;font-weight:600;">Nama</td>
              <td class="ax-table__td" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $customer->nama }}</td>
            </tr>
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:600;">No. KTP</td>
              <td class="ax-table__td">{{ $customer->no_ktp }}</td>
            </tr>
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:600;">No. SIM</td>
              <td class="ax-table__td">{{ $customer->no_sim ?? '-' }}</td>
            </tr>
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:600;">Telepon</td>
              <td class="ax-table__td">{{ $customer->telp ?? '-' }}</td>
            </tr>
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:600;">Alamat</td>
              <td class="ax-table__td">{{ $customer->alamat ?? '-' }}</td>
            </tr>
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:600;">Tipe</td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--{{ $customer->tipe === 'perusahaan' ? 'accent' : 'default' }}">{{ $customer->tipe }}</span>
              </td>
            </tr>
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:600;">Perusahaan</td>
              <td class="ax-table__td">{{ $customer->perusahaan ?? '-' }}</td>
            </tr>
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:600;">Risk Score</td>
              <td class="ax-table__td">
                @php $rc = match($customer->risk_score){'good'=>'success','flagged'=>'warning','blacklist'=>'danger',default=>'default'}; @endphp
                <span class="ax-badge ax-badge--soft ax-badge--{{ $rc }}">{{ $customer->risk_score }}</span>
                @if($customer->risk_notes)<br><small style="color:var(--ax-text-muted);">{{ $customer->risk_notes }}</small>@endif
              </td>
            </tr>
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:600;">Bergabung</td>
              <td class="ax-table__td">{{ $customer->created_at->format('d M Y') }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Riwayat Booking</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      @if($customer->bookings->count() > 0)
        <div class="ax-table-wrap">
          <table class="ax-table ax-table--compact">
            <thead class="ax-table__head">
              <tr>
                <th class="ax-table__th" scope="col">No. Booking</th>
                <th class="ax-table__th" scope="col">Unit</th>
                <th class="ax-table__th" scope="col">Tanggal</th>
                <th class="ax-table__th" scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach($customer->bookings as $b)
                <tr class="ax-table__row">
                  <td class="ax-table__td"><a href="{{ route('bookings.show', $b) }}">{{ $b->no_booking }}</a></td>
                  <td class="ax-table__td">{{ $b->unit->plat_nomor ?? '-' }}</td>
                  <td class="ax-table__td">{{ $b->tgl_mulai->format('d M Y') }} - {{ $b->tgl_selesai->format('d M Y') }}</td>
                  <td class="ax-table__td"><span class="ax-badge ax-badge--soft ax-badge--{{ $b->status === 'completed' ? 'success' : ($b->status === 'active' ? 'warning' : 'default') }}">{{ $b->status }}</span></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <p style="color:var(--ax-text-muted);text-align:center;padding:var(--ax-space-6);">Belum ada booking.</p>
      @endif
    </div>
  </div>
</div>
@endsection
