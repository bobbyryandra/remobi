@extends('layouts.app')
@section('content')
<div class="ax-page-head"><div class="ax-page-head__row"><div><nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav><h1 class="ax-page-head__title">Promo {{ $code->kode }}</h1><p class="ax-page-head__subtitle">Detail promo code.</p></div><div class="ax-page-head__actions"><a href="{{ route('promo-codes.edit', $code) }}" class="ax-btn ax-btn--primary">Edit</a></div></div></div>
<div class="ax-card"><div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Detail</h2></div></div><div class="ax-card__body" style="padding-top:0;">
<div class="ax-table-wrap"><table class="ax-table ax-table--compact">
<tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Kode</td><td class="ax-table__td"><strong>{{ $code->kode }}</strong></td></tr>
<tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td><span class="ax-badge ax-badge--soft ax-badge--accent">{{ $code->tipe }}</span></td></tr>
<tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Nilai</td><td class="ax-table__td">{{ $code->nilai }}</td></tr>
<tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Min Booking</td><td class="ax-table__td">{{ $code->min_booking ?? '-' }}</td></tr>
<tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Max Discount</td><td class="ax-table__td">{{ $code->max_discount ?? '-' }}</td></tr>
<tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Kuota</td><td class="ax-table__td">{{ $code->kuota ?? 'Unlimited' }}</td></tr>
<tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Berlaku</td><td class="ax-table__td">{{ $code->berlaku_mulai->format('d M Y') }} - {{ $code->berlaku_selesai->format('d M Y') }}</td></tr>
<tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $code->is_active?'success':'default' }}">{{ $code->is_active ? 'Active' : 'Inactive' }}</span></td></tr>
</table></div>
</div></div>
@endsection