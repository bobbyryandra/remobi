@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $lead->nama }}</h1>
      <p class="ax-page-head__subtitle">
        Lead detail &middot;
        @php $pc = match($lead->pipeline_stage){'prospect'=>'neutral','qualified'=>'info','quotation_sent'=>'accent','negotiation'=>'warning','deal'=>'success','lost'=>'danger',default=>'neutral'}; @endphp
        <span class="ax-badge ax-badge--soft ax-badge--{{ $pc }}">{{ ucfirst(str_replace('_', ' ', $lead->pipeline_stage)) }}</span>
      </p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('crm-leads.kanban') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M9 5v14"/><path d="M15 5v14"/></svg>
        <span class="ax-btn__label">Pipeline</span>
      </a>
      <a href="{{ route('crm-leads.edit', $lead) }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
        <span class="ax-btn__label">Edit</span>
      </a>
    </div>
  </div>
</div>

{{-- Pipeline stage actions strip --}}
@if(!in_array($lead->pipeline_stage, ['deal', 'lost'], true) || $lead->pipeline_stage === 'deal')
  <div class="ax-card" style="margin-bottom:var(--ax-space-4);">
    <div class="ax-card__body" style="padding:var(--ax-space-3) var(--ax-space-4);">
      <div class="ax-cluster" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
        <div>
          <strong style="color:var(--ax-text-strong);font-size:var(--ax-text-sm);">Aksi Pipeline:</strong>
          <span style="color:var(--ax-text-muted);font-size:var(--ax-text-xs);margin-inline-start:6px;">
            @if($nextStage) Lanjut ke <strong>{{ ucfirst(str_replace('_', ' ', $nextStage)) }}</strong> @else Tahap akhir @endif
          </span>
        </div>
        @include('crm-leads._pipeline_actions', ['lead' => $lead, 'nextStage' => $nextStage])
      </div>
    </div>
  </div>
@endif

<div class="ax-dash-grid">

  {{-- Left: Lead info + Linked quotation/booking --}}
  <div class="ax-card ax-col--4">
    <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Lead</h2></div></div>
    <div class="ax-card__body" style="padding-top:0;">
      <table class="ax-table ax-table--compact">
        <tr><td style="width:150px;font-weight:600;">Nama</td><td>{{ $lead->nama }}</td></tr>
        <tr><td style="font-weight:600;">Telepon</td><td style="font-family:var(--ax-font-mono);">{{ $lead->telepon ?? '-' }}</td></tr>
        <tr><td style="font-weight:600;">Email</td><td>{{ $lead->email ?? '-' }}</td></tr>
        <tr><td style="font-weight:600;">Perusahaan</td><td>{{ $lead->perusahaan ?? '-' }}</td></tr>
        <tr>
          <td style="font-weight:600;">Sumber</td>
          <td><span class="ax-badge ax-badge--soft ax-badge--info">{{ str_replace('_', ' ', ucfirst($lead->sumber)) }}</span></td>
        </tr>
        <tr>
          <td style="font-weight:600;">Stage</td>
          <td><span class="ax-badge ax-badge--soft ax-badge--{{ $pc }}">{{ ucfirst(str_replace('_', ' ', $lead->pipeline_stage)) }}</span></td>
        </tr>
        <tr><td style="font-weight:600;">Estimasi Nilai</td><td class="ax-num" style="font-weight:var(--ax-weight-semibold);">Rp{{ number_format($lead->estimasi_nilai ?? 0, 0, ',', '.') }}</td></tr>
        <tr><td style="font-weight:600;">Kebutuhan</td><td>{{ $lead->kebutuhan ?? '-' }}</td></tr>
        @if($lead->won_at)
          <tr><td style="font-weight:600;">Won At</td><td>{{ $lead->won_at->format('d M Y H:i') }}</td></tr>
        @endif
        @if($lead->lost_reason)
          <tr><td style="font-weight:600;color:var(--ax-danger-500);">Alasan Lost</td><td style="color:var(--ax-danger-500);">{{ $lead->lost_reason }}</td></tr>
        @endif
        <tr><td style="font-weight:600;">Dibuat</td><td>{{ $lead->created_at->format('d M Y H:i') }}</td></tr>
      </table>
    </div>
  </div>

  {{-- Middle: Timeline --}}
  <div class="ax-card ax-col--8">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Timeline Aktivitas</h2>
        <p class="ax-card__subtitle">Kronologi lengkap lead dari masuk hingga deal / lost.</p>
      </div>
    </div>
    <div class="ax-card__body" style="padding-top:0;">
      @if(!empty($timeline))
        <ol style="list-style:none;padding:0;margin:0;position:relative;">
          <div style="position:absolute;inset-inline-start:14px;top:4px;bottom:4px;width:2px;background:var(--ax-border);"></div>
          @foreach($timeline as $item)
            @php
              $timelineIcon = match($item['type']) {
                'created'      => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8"/><path d="M8 12h8"/>',
                'followup'     => '<path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>',
                'quotation'    => '<path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1 -2 -2V5a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/>',
                'deal'         => '<path d="M5 12l5 5l10 -10"/>',
                'lost'         => '<path d="M18 6l-12 12"/><path d="M6 6l12 12"/>',
                'satisfaction' => '<path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.875l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.875l1.179 6.873z"/>',
                default        => '<circle cx="12" cy="12" r="9"/>',
              };
              $timelineColor = match($item['type']) {
                'created'      => 'info',
                'followup'     => 'neutral',
                'quotation'    => 'accent',
                'deal'         => 'success',
                'lost'         => 'danger',
                'satisfaction' => 'warning',
                default        => 'neutral',
              };
            @endphp
            <li style="position:relative;padding-inline-start:40px;padding-block:var(--ax-space-3);border-bottom:1px solid var(--ax-border);">
              <span class="ax-avatar ax-avatar--sm ax-avatar--squircle" style="position:absolute;inset-inline-start:0;top:var(--ax-space-3);background:color-mix(in oklab,var(--ax-accent) 14%,transparent);color:var(--ax-accent);width:30px;height:30px;display:flex;align-items:center;justify-content:center;border:2px solid var(--ax-surface);z-index:1;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:14px;height:14px;">{!! $timelineIcon !!}</svg>
              </span>
              <div style="display:flex;justify-content:space-between;align-items:baseline;gap:var(--ax-space-2);flex-wrap:wrap;">
                <strong style="color:var(--ax-text-strong);font-size:var(--ax-text-sm);">{{ $item['label'] }}</strong>
                <time style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">
                  {{ $item['date'] ? $item['date']->format('d M Y, H:i') : '-' }}
                </time>
              </div>
              <p style="margin-top:4px;font-size:var(--ax-text-xs);color:var(--ax-text-muted);">{{ $item['detail'] }}</p>
            </li>
          @endforeach
        </ol>
      @else
        <p style="text-align:center;color:var(--ax-text-muted);padding:var(--ax-space-6);">Belum ada aktivitas.</p>
      @endif
    </div>
  </div>

  {{-- Linked Quotation --}}
  @if($lead->quotation)
    <div class="ax-card ax-col--4">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <h2 class="ax-card__title">Quotation Terkait</h2>
          <p class="ax-card__subtitle">{{ $lead->quotation->no_quotation }}</p>
        </div>
        <div class="ax-card__actions">
          <a href="{{ route('quotations.show', $lead->quotation) }}" class="ax-btn ax-btn--secondary ax-btn--sm"><span class="ax-btn__label">Lihat</span></a>
        </div>
      </div>
      <div class="ax-card__body" style="padding-top:0;">
        <table class="ax-table ax-table--compact">
          <tr><td style="font-weight:600;">No</td><td>{{ $lead->quotation->no_quotation }}</td></tr>
          <tr><td style="font-weight:600;">Customer</td><td>{{ $lead->quotation->nama_customer ?? '-' }}</td></tr>
          <tr><td style="font-weight:600;">Unit</td><td>{{ $lead->quotation->nama_unit ?? '-' }}</td></tr>
          <tr><td style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--info">{{ $lead->quotation->status ?? '-' }}</span></td></tr>
          <tr><td style="font-weight:600;">Total</td><td class="ax-num" style="font-weight:var(--ax-weight-semibold);">Rp{{ number_format($lead->quotation->total ?? 0, 0, ',', '.') }}</td></tr>
        </table>
      </div>
    </div>
  @endif

  {{-- Linked Booking --}}
  @if($lead->booking)
    <div class="ax-card ax-col--4">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <h2 class="ax-card__title">Booking Terkait</h2>
          <p class="ax-card__subtitle">{{ $lead->booking->no_booking }}</p>
        </div>
        <div class="ax-card__actions">
          <a href="{{ route('bookings.show', $lead->booking) }}" class="ax-btn ax-btn--secondary ax-btn--sm"><span class="ax-btn__label">Lihat</span></a>
        </div>
      </div>
      <div class="ax-card__body" style="padding-top:0;">
        <table class="ax-table ax-table--compact">
          <tr><td style="font-weight:600;">No Booking</td><td>{{ $lead->booking->no_booking }}</td></tr>
          <tr><td style="font-weight:600;">Tgl Mulai</td><td>{{ $lead->booking->tgl_mulai?->format('d M Y') ?? '-' }}</td></tr>
          <tr><td style="font-weight:600;">Tgl Selesai</td><td>{{ $lead->booking->tgl_selesai?->format('d M Y') ?? '-' }}</td></tr>
          <tr><td style="font-weight:600;">Status</td><td><span class="ax-badge ax-badge--soft ax-badge--success">{{ $lead->booking->status ?? '-' }}</span></td></tr>
          <tr><td style="font-weight:600;">Total</td><td class="ax-num" style="font-weight:var(--ax-weight-semibold);">Rp{{ number_format($lead->booking->total ?? 0, 0, ',', '.') }}</td></tr>
        </table>
      </div>
    </div>
  @endif

  {{-- Link quotation form (when stage >= qualified and no quotation yet) --}}
  @if(! $lead->quotation_id && in_array($lead->pipeline_stage, ['qualified', 'quotation_sent', 'negotiation'], true))
    <div class="ax-card ax-col--4">
      <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Link Quotation</h2></div></div>
      <div class="ax-card__body">
        <form method="POST" action="{{ route('crm-leads.linkQuotation', $lead) }}">
          @csrf
          <p style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);margin-bottom:var(--ax-space-2);">Pilih quotation yang sudah dibuat untuk di-link ke lead ini. Setelah di-link, stage otomatis naik ke <strong>Quotation Sent</strong>.</p>
          <label class="ax-label" for="quotation_id">Pilih Quotation</label>
          <select name="quotation_id" id="quotation_id" class="ax-input" required>
            <option value="">-- Pilih Quotation --</option>
            @foreach($quotations as $q)
              <option value="{{ $q->id }}">{{ $q->no_quotation }} - {{ $q->nama_customer }}</option>
            @endforeach
          </select>
          @error('quotation_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm" style="margin-top:var(--ax-space-3);">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 15l6 -6"/><path d="M11 6l.463 -.536a5 5 0 0 1 7.071 7.072l-.463 .464"/><path d="M13 18l-.397 .534a5.068 5.068 0 0 1 -7.162 0a4.972 4.972 0 0 1 0 -7.071l.534 -.463"/></svg>
            <span class="ax-btn__label">Link Quotation</span>
          </button>
        </form>
      </div>
    </div>
  @endif

  {{-- Convert to Booking form (when stage = negotiation and no booking yet) --}}
  @if(! $lead->booking_id && in_array($lead->pipeline_stage, ['negotiation', 'quotation_sent'], true))
    @php
      $units = \App\Models\Unit::orderBy('plat_nomor')->get(['id', 'plat_nomor', 'merk', 'model']);
    @endphp
    <div class="ax-card ax-col--12" id="convert">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <h2 class="ax-card__title">Convert to Booking</h2>
          <p class="ax-card__subtitle">Closing lead: buat booking langsung dari lead ini.</p>
        </div>
      </div>
      <div class="ax-card__body">
        <form method="POST" action="{{ route('crm-leads.convertToBooking', $lead) }}">
          @csrf
          <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:var(--ax-space-3);">
            <div>
              <label class="ax-label" for="unit_id">Unit <span style="color:var(--ax-danger-500);">*</span></label>
              <select name="unit_id" id="unit_id" class="ax-input" required>
                <option value="">-- Pilih Unit --</option>
                @foreach($units as $u)
                  <option value="{{ $u->id }}">{{ $u->plat_nomor }} - {{ $u->merk }} {{ $u->model }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="ax-label" for="tgl_mulai">Tgl Mulai <span style="color:var(--ax-danger-500);">*</span></label>
              <input type="date" name="tgl_mulai" id="tgl_mulai" class="ax-input" required value="{{ old('tgl_mulai', now()->format('Y-m-d')) }}">
            </div>
            <div>
              <label class="ax-label" for="tgl_selesai">Tgl Selesai <span style="color:var(--ax-danger-500);">*</span></label>
              <input type="date" name="tgl_selesai" id="tgl_selesai" class="ax-input" required value="{{ old('tgl_selesai', now()->addDays(3)->format('Y-m-d')) }}">
            </div>
            <div>
              <label class="ax-label" for="tarif_per_hari">Tarif/Hari <span style="color:var(--ax-danger-500);">*</span></label>
              <input type="number" name="tarif_per_hari" id="tarif_per_hari" class="ax-input" required min="0" value="{{ old('tarif_per_hari', (float)($lead->estimasi_nilai ?? 350000)) }}" x-format-number>
            </div>
          </div>
          <div style="margin-top:var(--ax-space-4);display:flex;gap:var(--ax-space-2);align-items:center;flex-wrap:wrap;">
            <button type="submit" class="ax-btn ax-btn--primary">
              <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
              <span class="ax-btn__label">Convert jadi Booking</span>
            </button>
            <span style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);">Akan otomatis: buat customer, booking, quotation, dan tandai deal.</span>
          </div>
        </form>
      </div>
    </div>
  @endif

  {{-- Satisfaction survey section (only if status deal) --}}
  @if($lead->pipeline_stage === 'deal')
    <div class="ax-card ax-col--12">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <h2 class="ax-card__title">After-Sales: Survei Kepuasan</h2>
          <p class="ax-card__subtitle">Catat feedback customer setelah deal.</p>
        </div>
        @if(! $lead->satisfaction_score)
          <div class="ax-card__actions">
            <a href="{{ route('crm-leads.satisfaction.form', $lead) }}" class="ax-btn ax-btn--primary ax-btn--sm">
              <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.875l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.875l1.179 6.873z"/></svg>
              <span class="ax-btn__label">Isi Survei</span>
            </a>
          </div>
        @endif
      </div>
      <div class="ax-card__body" style="padding-top:0;">
        @if($lead->satisfaction_score)
          <div style="display:flex;gap:var(--ax-space-4);align-items:center;flex-wrap:wrap;padding:var(--ax-space-3);background:var(--ax-surface-subtle);border-radius:var(--ax-radius-md);">
            <div>
              <span style="font-size:var(--ax-text-xl);color:var(--ax-warning-500, #f59e0b);">{{ str_repeat('★', $lead->satisfaction_score) }}{{ str_repeat('☆', 5 - $lead->satisfaction_score) }}</span>
              <p style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);">{{ $lead->satisfaction_score }} / 5</p>
            </div>
            <div style="flex:1;min-width:200px;">
              <p style="font-size:var(--ax-text-sm);color:var(--ax-text-strong);">{{ $lead->satisfaction_notes ?? 'Tidak ada catatan.' }}</p>
            </div>
          </div>
        @else
          <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);padding:var(--ax-space-3);">Belum ada survei kepuasan untuk lead ini.</p>
        @endif
      </div>
    </div>
  @endif

  {{-- Followups table (legacy view, kept) --}}
  <div class="ax-card ax-col--12">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Riwayat Followup</h2>
        <p class="ax-card__subtitle">{{ $lead->followups->count() }} aktivitas followup tercatat.</p>
      </div>
      <div class="ax-card__actions">
        <a href="{{ route('crm-followups.create') }}?lead={{ $lead->id }}" class="ax-btn ax-btn--secondary ax-btn--sm">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
          <span class="ax-btn__label">Tambah Followup</span>
        </a>
      </div>
    </div>
    <div class="ax-card__body" style="padding-top:0;">
      @if($lead->followups->count() > 0)
        <div class="ax-table-wrap">
          <table class="ax-table ax-table--compact">
            <thead class="ax-table__head">
              <tr>
                <th class="ax-table__th" scope="col">Tgl Followup</th>
                <th class="ax-table__th" scope="col">Tipe</th>
                <th class="ax-table__th" scope="col">Hasil</th>
                <th class="ax-table__th" scope="col">Catatan</th>
                <th class="ax-table__th" scope="col">Berikutnya</th>
                <th class="ax-table__th" scope="col">Oleh</th>
              </tr>
            </thead>
            <tbody>
              @foreach($lead->followups as $f)
                @php
                  $fc = match($f->hasil){'positif'=>'success','negatif'=>'danger','followup_lagi'=>'warning','deal'=>'accent',default=>'neutral'};
                @endphp
                <tr class="ax-table__row">
                  <td class="ax-table__td">{{ $f->tgl_followup ? $f->tgl_followup->format('d M Y') : '-' }}</td>
                  <td class="ax-table__td"><span class="ax-badge ax-badge--soft ax-badge--info">{{ $f->tipe }}</span></td>
                  <td class="ax-table__td"><span class="ax-badge ax-badge--soft ax-badge--{{ $fc }}">{{ $f->hasil }}</span></td>
                  <td class="ax-table__td">{{ Str::limit($f->catatan, 60) }}</td>
                  <td class="ax-table__td">{{ $f->tgl_followup_berikutnya?->format('d M Y') ?? '-' }}</td>
                  <td class="ax-table__td">{{ $f->follower?->name ?? '-' }}</td>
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

@if(session('success'))
  <div style="position:fixed;bottom:80px;right:20px;z-index:9999;">
    <div class="ax-alert ax-alert--success" role="note" style="margin:0;box-shadow:var(--ax-shadow-lg);">
      <span class="ax-alert__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg></span>
      <div class="ax-alert__content"><p class="ax-alert__message">{{ session('success') }}</p></div>
    </div>
  </div>
@endif
@endsection
