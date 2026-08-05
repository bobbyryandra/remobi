@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Pipeline CRM</h1>
      <p class="ax-page-head__subtitle">Sales pipeline mengikuti alur: Prospect &rarr; Qualified &rarr; Quotation &rarr; Negotiation &rarr; Deal &rarr; After Sales.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('crm-leads.index') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
        <span class="ax-btn__label">Daftar Leads</span>
      </a>
      <a href="{{ route('crm-leads.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Lead</span>
      </a>
    </div>
  </div>
</div>

{{-- Summary KPIs --}}
<div class="ax-dash-grid" style="margin-bottom:var(--ax-space-5);">
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Leads {{ $overallStats['total_leads'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top"><span class="ax-kpi__icon ax-kpi__icon--c1"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/><path d="M17.5 21a5.5 5.5 0 0 0 -11 0"/></svg></span></div>
      <div class="ax-kpi__label">Total Leads</div>
      <div class="ax-kpi__value ax-num">{{ $overallStats['total_leads'] }}</div>
    </div>
  </div>
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Nilai Pipeline Aktif">
    <div class="ax-card__body">
      <div class="ax-kpi__top"><span class="ax-kpi__icon ax-kpi__icon--c2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 14l4 -4l4 4l5 -5"/></svg></span></div>
      <div class="ax-kpi__label">Nilai Pipeline Aktif</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($overallStats['active_value'], 0, ',', '.') }}</div>
    </div>
  </div>
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Won">
    <div class="ax-card__body">
      <div class="ax-kpi__top"><span class="ax-kpi__icon ax-kpi__icon--c3"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg></span></div>
      <div class="ax-kpi__label">Deal Won ({{ $overallStats['won_count'] }})</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($overallStats['won_value'], 0, ',', '.') }}</div>
    </div>
  </div>
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Lost Leads">
    <div class="ax-card__body">
      <div class="ax-kpi__top"><span class="ax-kpi__icon ax-kpi__icon--c4"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6l-12 12"/><path d="M6 6l12 12"/></svg></span></div>
      <div class="ax-kpi__label">Lost</div>
      <div class="ax-kpi__value ax-num">{{ $overallStats['lost_count'] }}</div>
    </div>
  </div>
</div>

{{-- Kanban Board --}}
<div style="overflow-x:auto;padding-bottom:var(--ax-space-4);">
  <div style="display:grid;grid-template-columns:repeat(6, minmax(280px, 1fr));gap:var(--ax-space-3);align-items:start;">

    @foreach($leadsByStage as $stage => $leads)
      @php
        $stageColor = match($stage) {
          'prospect'       => 'neutral',
          'qualified'      => 'info',
          'quotation_sent' => 'accent',
          'negotiation'    => 'warning',
          'deal'           => 'success',
          'lost'           => 'danger',
          default          => 'neutral',
        };
        $stageIcon = match($stage) {
          'prospect'       => '<path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/><path d="M17.5 21a5.5 5.5 0 0 0 -11 0"/>',
          'qualified'      => '<circle cx="12" cy="12" r="9"/><path d="M9 12l2 2l4 -4"/>',
          'quotation_sent' => '<path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1 -2 -2V5a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 13h6"/><path d="M9 17h6"/>',
          'negotiation'    => '<path d="M8 10h.01"/><path d="M12 10h.01"/><path d="M16 10h.01"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>',
          'deal'           => '<path d="M5 12l5 5l10 -10"/>',
          'lost'           => '<path d="M18 6l-12 12"/><path d="M6 6l12 12"/>',
          default          => '',
        };
      @endphp

      <section class="ax-card" role="region" aria-label="Kolom {{ $stageLabels[$stage] }}" style="background:var(--ax-surface-subtle);">
        {{-- Column header --}}
        <div class="ax-card__header" style="padding:var(--ax-space-3);">
          <div class="ax-card__titles" style="display:flex;align-items:center;gap:8px;">
            <span class="ax-avatar ax-avatar--sm ax-avatar--squircle" style="background:color-mix(in oklab,var(--ax-accent) 14%,transparent);color:var(--ax-accent);">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:14px;height:14px;">{!! $stageIcon !!}</svg>
            </span>
            <div>
              <h2 class="ax-card__title" style="font-size:var(--ax-text-sm);margin:0;">{{ $stageLabels[$stage] }}</h2>
              <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);margin:0;">
                {{ $stageTotals[$stage]['count'] }} lead &middot; Rp{{ number_format($stageTotals[$stage]['value'], 0, ',', '.') }}
              </p>
            </div>
          </div>
        </div>

        {{-- Cards container --}}
        <div style="padding:var(--ax-space-2);display:flex;flex-direction:column;gap:var(--ax-space-2);min-height:120px;">

          @forelse($leads as $lead)
            <article class="ax-card" style="background:var(--ax-surface);border:1px solid var(--ax-border);">
              <div class="ax-card__body" style="padding:var(--ax-space-3);">

                {{-- Top: name + source --}}
                <div style="display:flex;justify-content:space-between;gap:var(--ax-space-2);align-items:flex-start;">
                  <a href="{{ route('crm-leads.show', $lead) }}" style="text-decoration:none;color:inherit;flex:1;min-width:0;">
                    <div style="font-weight:var(--ax-weight-semibold);font-size:var(--ax-text-sm);color:var(--ax-text-strong);" class="ax-text-truncate">{{ $lead->nama }}</div>
                    @if($lead->perusahaan)
                      <div style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);" class="ax-text-truncate">{{ $lead->perusahaan }}</div>
                    @endif
                  </a>
                  <span class="ax-badge ax-badge--soft ax-badge--{{ match($lead->sumber){'walk_in'=>'neutral','referral'=>'info','telepon'=>'neutral','whatsapp'=>'accent','instagram'=>'accent','website'=>'accent',default=>'neutral'} }} ax-badge--pill" style="font-size:10px;flex-shrink:0;">{{ str_replace('_', ' ', ucfirst($lead->sumber)) }}</span>
                </div>

                {{-- Estimated value --}}
                <div style="margin-top:var(--ax-space-2);display:flex;justify-content:space-between;align-items:baseline;">
                  <span style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">Estimasi</span>
                  <span class="ax-num" style="font-family:var(--ax-font-mono);font-weight:var(--ax-weight-semibold);font-size:var(--ax-text-sm);">{{ $lead->estimasi_nilai ? 'Rp'.number_format($lead->estimasi_nilai, 0, ',', '.') : '-' }}</span>
                </div>

                {{-- Linked quotation / booking indicator --}}
                @if($lead->quotation || $lead->booking)
                  <div style="margin-top:var(--ax-space-2);display:flex;gap:4px;flex-wrap:wrap;">
                    @if($lead->quotation)
                      <span class="ax-badge ax-badge--soft ax-badge--accent" style="font-size:10px;">Q: {{ $lead->quotation->no_quotation }}</span>
                    @endif
                    @if($lead->booking)
                      <span class="ax-badge ax-badge--soft ax-badge--success" style="font-size:10px;">B: {{ $lead->booking->no_booking }}</span>
                    @endif
                  </div>
                @endif

                @if($lead->pipeline_stage === 'lost' && $lead->lost_reason)
                  <p style="margin-top:var(--ax-space-2);font-size:var(--ax-text-xs);color:var(--ax-danger-500);font-style:italic;">{{ Str::limit($lead->lost_reason, 80) }}</p>
                @endif

                @if($lead->pipeline_stage === 'deal' && $lead->satisfaction_score)
                  <p style="margin-top:var(--ax-space-2);font-size:var(--ax-text-xs);color:var(--ax-success-500);">{{ str_repeat('★', $lead->satisfaction_score) }}{{ str_repeat('☆', 5 - $lead->satisfaction_score) }} kepuasan</p>
                @endif

                {{-- Actions --}}
                @if(!in_array($lead->pipeline_stage, ['deal', 'lost'], true))
                  <div id="pipeline-actions-{{ $lead->id }}" style="margin-top:var(--ax-space-3);border-top:1px dashed var(--ax-border);padding-top:var(--ax-space-2);">
                    @include('crm-leads._pipeline_actions', ['lead' => $lead, 'nextStage' => $lead->nextStage()])
                  </div>
                @elseif($lead->pipeline_stage === 'deal')
                  <div id="pipeline-actions-{{ $lead->id }}" style="margin-top:var(--ax-space-3);border-top:1px dashed var(--ax-border);padding-top:var(--ax-space-2);">
                    @include('crm-leads._pipeline_actions', ['lead' => $lead, 'nextStage' => null])
                  </div>
                @endif
              </div>
            </article>
          @empty
            <div style="text-align:center;padding:var(--ax-space-5) var(--ax-space-2);color:var(--ax-text-subtle);">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;margin:0 auto var(--ax-space-2);display:block;opacity:.6;"><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/><path d="M17.5 21a5.5 5.5 0 0 0 -11 0"/></svg>
              <p style="font-size:var(--ax-text-xs);">Belum ada lead di tahap ini.</p>
            </div>
          @endforelse

        </div>
      </section>
    @endforeach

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
