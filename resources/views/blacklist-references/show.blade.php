@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $reference->nama }}</h1>
      <p class="ax-page-head__subtitle">Detail blacklist reference.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Nama</td><td class="ax-table__td"><strong>{{ $reference->nama }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">No. KTP</td><td class="ax-table__td">{{ $reference->no_ktp }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">No. SIM</td><td class="ax-table__td">{{ $reference->no_sim ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Alasan</td><td class="ax-table__td">{{ $reference->reason }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Ditambahkan</td><td class="ax-table__td">{{ $reference->created_at->format('d M Y H:i') }}</td></tr>
    </table></div>
  </div>
</div>
@endsection