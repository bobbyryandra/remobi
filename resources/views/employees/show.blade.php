@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $employee->nama }}</h1>
      <p class="ax-page-head__subtitle">Detail karyawan.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('employees.edit', $employee) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Karyawan</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">NIK</td><td class="ax-table__td">{{ $employee->nik }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Nama</td><td class="ax-table__td">{{ $employee->nama }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Jabatan</td><td class="ax-table__td">{{ $employee->jabatan ?? '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tipe</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $employee->tipe === 'staff' ? 'info' : ($employee->tipe === 'supir' ? 'warning' : 'accent') }}">{{ $employee->tipe }}</span></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--{{ $employee->status === 'aktif' ? 'success' : 'danger' }}">{{ $employee->status }}</span></td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">NPWP</td><td class="ax-table__td">{{ $employee->npwp ?? '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Masuk</td><td class="ax-table__td">{{ $employee->tgl_masuk ? $employee->tgl_masuk->format('d M Y') : '-' }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tanggal Keluar</td><td class="ax-table__td">{{ $employee->tgl_keluar ? $employee->tgl_keluar->format('d M Y') : '-' }}</td></tr>
      </table></div>
    </div>
  </div>

  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Komponen Gaji</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
        <tr class="ax-table__row"><td class="ax-table__td" style="width:180px;font-weight:600;">Gaji Pokok</td><td class="ax-table__td">Rp {{ number_format($employee->gaji_pokok, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">Tunjangan</td><td class="ax-table__td">Rp {{ number_format($employee->tunjangan ?? 0, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">BPJS Kesehatan</td><td class="ax-table__td">Rp {{ number_format($employee->bpjs_kesehatan ?? 0, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">BPJS Ketenagakerjaan</td><td class="ax-table__td">Rp {{ number_format($employee->bpjs_ketenagakerjaan ?? 0, 0, ',', '.') }}</td></tr>
        <tr class="ax-table__row"><td class="ax-table__td" style="font-weight:600;">PPH per Bulan</td><td class="ax-table__td">Rp {{ number_format($employee->pph_per_bulan ?? 0, 0, ',', '.') }}</td></tr>
      </table></div>
    </div>
  </div>
</div>

<div class="ax-card" style="margin-top:var(--ax-space-4);">
  <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Riwayat Payroll</h2></div></div>
  <div class="ax-card__body" style="padding-top:0;">
    @if($employee->payrollItems->count() > 0)
      <div class="ax-table-responsive">
        <div class="ax-table-wrap"><table class="ax-table ax-table--compact">
          <thead><tr class="ax-table__row"><th>Periode</th><th>Gaji Pokok</th><th>Tunjangan</th><th>BPJS</th><th>PPH</th><th>Total Diterima</th></tr></thead>
          <tbody>
            @foreach($employee->payrollItems as $pi)
              <tr class="ax-table__row">
                <td class="ax-table__td">{{ $pi->payrollPeriod->periode ?? '-' }}</td>
                <td class="ax-table__td">Rp {{ number_format($pi->gaji_pokok, 0, ',', '.') }}</td>
                <td class="ax-table__td">Rp {{ number_format($pi->tunjangan ?? 0, 0, ',', '.') }}</td>
                <td class="ax-table__td">Rp {{ number_format(($pi->bpjs_kesehatan ?? 0) + ($pi->bpjs_ketenagakerjaan ?? 0), 0, ',', '.') }}</td>
                <td class="ax-table__td">Rp {{ number_format($pi->pph ?? 0, 0, ',', '.') }}</td>
                <td class="ax-table__td"><strong>Rp {{ number_format($pi->total_diterima, 0, ',', '.') }}</strong></td>
              </tr>
            @endforeach
          </tbody>
        </table></div>
      </div>
    @else
      <p style="color:var(--ax-text-muted);text-align:center;padding:20px;">Belum ada riwayat payroll.</p>
    @endif
  </div>
</div>
@endsection