@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Periode {{ $period->periode }}</h1>
      <p class="ax-page-head__subtitle">Detail periode penggajian.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('payroll-periods.edit', $period) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Periode</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Periode</td><td class="ax-table__td"><strong>{{ $period->periode }}</strong></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Mulai</td><td class="ax-table__td">{{ $period->tgl_mulai ? $period->tgl_mulai->format('d M Y') : '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Selesai</td><td class="ax-table__td">{{ $period->tgl_selesai ? $period->tgl_selesai->format('d M Y') : '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Bayar</td><td class="ax-table__td">{{ $period->tgl_bayar ? $period->tgl_bayar->format('d M Y') : '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Gaji</td><td class="ax-table__td">Rp{{ number_format($period->total_gaji, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total Tunjangan</td><td class="ax-table__td">Rp{{ number_format($period->total_tunjangan, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total BPJS</td><td class="ax-table__td">Rp{{ number_format($period->total_bpjs, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total PPh</td><td class="ax-table__td">Rp{{ number_format($period->total_pph, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Total THR</td><td class="ax-table__td">Rp{{ number_format($period->total_thr, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;border-top:2px solid var(--ax-border);">Total Diterima</td><td class="ax-table__td" style="border-top:2px solid var(--ax-border);"><strong>Rp{{ number_format($period->total_diterima, 0, ',', '.') }}</strong></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $period->status === 'paid' ? 'success' : ($period->status === 'approved' ? 'accent' : 'default') }}">{{ $period->status }}</span></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Catatan</td><td class="ax-table__td">{{ $period->catatan ?? '-' }}</td></tr>
      </table></div>
    </div>
  </div>

  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Item Payroll</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      @if($period->payrollItems->count() > 0)
        <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
          <thead><tr class="ax-table__row"><th>Karyawan</th><th>Gaji Pokok</th><th>BPJS</th><th>PPh</th><th>Diterima</th></tr></thead>
          <tbody>
            @foreach($period->payrollItems as $item)
              <tr class="ax-table__row">
                <td class="ax-table__td">{{ $item->employee->nama ?? '-' }}</td>
                <td class="ax-table__td">Rp{{ number_format($item->gaji_pokok, 0, ',', '.') }}</td>
                <td class="ax-table__td">Rp{{ number_format($item->bpjs_kesehatan + $item->bpjs_ketenagakerjaan, 0, ',', '.') }}</td>
                <td class="ax-table__td">Rp{{ number_format($item->pph, 0, ',', '.') }}</td>
                <td class="ax-table__td"><strong>Rp{{ number_format($item->total_diterima, 0, ',', '.') }}</strong></td>
              </tr>
            @endforeach
          </tbody>
        </table></div>
      @else
        <p style="text-align:center;padding:20px;color:var(--ax-text-muted);">Belum ada item payroll.</p>
      @endif
    </div>
  </div>
</div>
@endsection
