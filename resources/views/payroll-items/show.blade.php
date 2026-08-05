@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Detail Payroll Item</h1>
      <p class="ax-page-head__subtitle">Perhitungan gaji karyawan.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('payroll-items.edit', $item) }}" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span class="ax-btn__label">Edit</span></a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Perhitungan Gaji</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
      <tr class="ax-table__row"><td class="ax-table__td" style="width:200px;font-weight:600;">Periode</td><td class="ax-table__td">{{ $item->payrollPeriod->periode ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Karyawan</td><td class="ax-table__td"><strong>{{ $item->employee->nama ?? '-' }}</strong> ({{ $item->employee->nik ?? '-' }})</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Jabatan</td><td class="ax-table__td">{{ $item->employee->jabatan ?? '-' }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;border-top:2px solid var(--ax-border);">Gaji Pokok</td><td class="ax-table__td" style="border-top:2px solid var(--ax-border);">Rp{{ number_format($item->gaji_pokok, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tunjangan</td><td class="ax-table__td">Rp{{ number_format($item->tunjangan, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">THR</td><td class="ax-table__td">Rp{{ number_format($item->thr, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Lembur</td><td class="ax-table__td">Rp{{ number_format($item->lembur, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;border-top:2px solid var(--ax-border);">Subtotal</td><td class="ax-table__td" style="border-top:2px solid var(--ax-border);">Rp{{ number_format($item->gaji_pokok + $item->tunjangan + $item->thr + $item->lembur, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;color:var(--ax-danger-500);">BPJS Kesehatan</td><td class="ax-table__td" style="color:var(--ax-danger-500);">- Rp{{ number_format($item->bpjs_kesehatan, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;color:var(--ax-danger-500);">BPJS Ketenagakerjaan</td><td class="ax-table__td" style="color:var(--ax-danger-500);">- Rp{{ number_format($item->bpjs_ketenagakerjaan, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;color:var(--ax-danger-500);">PPh</td><td class="ax-table__td" style="color:var(--ax-danger-500);">- Rp{{ number_format($item->pph, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;color:var(--ax-danger-500);">Potongan</td><td class="ax-table__td" style="color:var(--ax-danger-500);">- Rp{{ number_format($item->potongan, 0, ',', '.') }}</td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;border-top:2px solid var(--ax-border);font-size:var(--ax-text-md);">Total Diterima</td><td class="ax-table__td" style="border-top:2px solid var(--ax-border);font-size:var(--ax-text-md);"><strong>Rp{{ number_format($item->total_diterima, 0, ',', '.') }}</strong></td></tr>
      <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Catatan</td><td class="ax-table__td">{{ $item->catatan ?? '-' }}</td></tr>
    </table></div>
  </div>
</div>
@endsection
