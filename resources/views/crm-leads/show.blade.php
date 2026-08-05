@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $lead->nama }}</h1>
      <p class="ax-page-head__subtitle">Detail lead / prospek.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('crm-leads.edit', $lead) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Lead</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <table class="ax-table ax-table--compact">
        <tr><td style="width:180px;font-weight:600;">Nama</td><td>{{ $lead->nama }}</td></tr>
        <tr><td style="font-weight:600;">Telepon</td><td>{{ $lead->telepon ?? '-' }}</td></tr>
        <tr><td style="font-weight:600;">Email</td><td>{{ $lead->email ?? '-' }}</td></tr>
        <tr><td style="font-weight:600;">Perusahaan</td><td>{{ $lead->perusahaan ?? '-' }}</td></tr>
        <tr><td style="font-weight:600;">Sumber</td><td><span class="ax-badge ax-badge--soft ax-badge--info">{{ $lead->sumber }}</span></td></tr>
        <tr><td style="font-weight:600;">Status</td>
          <td>
            @php $sc = match($lead->status){'baru'=>'info','dihubungi'=>'warning','negosiasi'=>'accent','deal'=>'success','batal'=>'danger',default=>'default'}; @endphp
            <span class="ax-badge ax-badge--soft ax-badge--{{ $sc }}">{{ $lead->status }}</span>
          </td>
        </tr>
        <tr><td style="font-weight:600;">Estimasi Nilai</td><td>Rp {{ number_format($lead->estimasi_nilai ?? 0, 0, ',', '.') }}</td></tr>
        <tr><td style="font-weight:600;">Kebutuhan</td><td>{{ $lead->kebutuhan ?? '-' }}</td></tr>
        <tr><td style="font-weight:600;">Dibuat</td><td>{{ $lead->created_at->format('d M Y H:i') }}</td></tr>
      </table>
    </div>
  </div>

  <div class="ax-card ax-col--6">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Riwayat Followup</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      @if($lead->followups->count() > 0)
        <div class="ax-table-responsive">
          <table class="ax-table ax-table--compact">
            <thead><tr><th>Tgl</th><th>Tipe</th><th>Hasil</th><th>Catatan</th></tr></thead>
            <tbody>
              @foreach($lead->followups as $f)
                <tr>
                  <td>{{ $f->tgl_followup ? $f->tgl_followup->format('d M Y') : '-' }}</td>
                  <td><span class="ax-badge ax-badge--soft ax-badge--info">{{ $f->tipe }}</span></td>
                  <td>
                    @php $fc = match($f->hasil){'positif'=>'success','negatif'=>'danger','followup_lagi'=>'warning','deal'=>'accent',default=>'default'}; @endphp
                    <span class="ax-badge ax-badge--soft ax-badge--{{ $fc }}">{{ $f->hasil }}</span>
                  </td>
                  <td>{{ Str::limit($f->catatan, 50) }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <p style="color:var(--ax-text-muted);text-align:center;padding:20px;">Belum ada followup.</p>
      @endif
    </div>
  </div>
</div>
@endsection