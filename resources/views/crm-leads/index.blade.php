@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">CRM Leads</h1>
      <p class="ax-page-head__subtitle">Daftar prospek dan leads</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('crm-leads.kanban') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M9 5v14"/><path d="M15 5v14"/></svg>
        <span class="ax-btn__label">Pipeline</span>
      </a>
      <a href="{{ route('crm-leads.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Lead</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- KPI 1 - Total --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Leads {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/><path d="M17.5 21a5.5 5.5 0 0 0 -11 0"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Leads</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- KPI 2 - Lead Baru --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Lead Baru {{ $stats['baru'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Lead Baru</div>
      <div class="ax-kpi__value ax-num">{{ $stats['baru'] }}</div>
    </div>
  </div>

  {{-- KPI 3 - Deal --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Deal {{ $stats['deal'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Deal</div>
      <div class="ax-kpi__value ax-num">{{ $stats['deal'] }}</div>
    </div>
  </div>

  {{-- KPI 4 - Pipeline --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Nilai Pipeline Rp{{ number_format($stats['nilai_pipeline'], 0, ',', '.') }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Nilai Pipeline</div>
      <div class="ax-kpi__value ax-num" style="font-size:var(--ax-text-xl);">Rp{{ number_format($stats['nilai_pipeline'], 0, ',', '.') }}</div>
    </div>
  </div>

  {{-- TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="CRM Leads table">
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Leads</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $leads->total() }} total leads</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('crm-leads.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari nama, telepon, perusahaan..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari lead">
          </div>
          <select class="ax-select ax-select--sm" name="status" aria-label="Filter status" style="flex:1 1 160px;min-width:140px;">
            <option value="">Semua Stage</option>
            <option value="prospect" {{ request('status') === 'prospect' ? 'selected' : '' }}>Prospect</option>
            <option value="qualified" {{ request('status') === 'qualified' ? 'selected' : '' }}>Qualified</option>
            <option value="quotation_sent" {{ request('status') === 'quotation_sent' ? 'selected' : '' }}>Quotation Sent</option>
            <option value="negotiation" {{ request('status') === 'negotiation' ? 'selected' : '' }}>Negotiation</option>
            <option value="deal" {{ request('status') === 'deal' ? 'selected' : '' }}>Deal</option>
            <option value="lost" {{ request('status') === 'lost' ? 'selected' : '' }}>Lost</option>
          </select>
          <select class="ax-select ax-select--sm" name="sumber" aria-label="Filter sumber" style="flex:1 1 160px;min-width:140px;">
            <option value="">Semua Sumber</option>
            <option value="walk_in" {{ request('sumber') === 'walk_in' ? 'selected' : '' }}>Walk In</option>
            <option value="referral" {{ request('sumber') === 'referral' ? 'selected' : '' }}>Referral</option>
            <option value="telepon" {{ request('sumber') === 'telepon' ? 'selected' : '' }}>Telepon</option>
            <option value="whatsapp" {{ request('sumber') === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
            <option value="instagram" {{ request('sumber') === 'instagram' ? 'selected' : '' }}>Instagram</option>
            <option value="website" {{ request('sumber') === 'website' ? 'selected' : '' }}>Website</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('status') || request('sumber'))
            <a href="{{ route('crm-leads.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($leads->count() > 0)
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:900px;">
        <caption class="ax-visually-hidden">Daftar CRM leads</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Nama</th>
            <th class="ax-table__th" scope="col">Telepon</th>
            <th class="ax-table__th" scope="col">Sumber</th>
            <th class="ax-table__th" scope="col">Status</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Estimasi</th>
            <th class="ax-table__th ax-table__th--num" scope="col">Followup</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($leads as $lead)
            @php
              $statusBadge = match($lead->pipeline_stage) {
                'prospect' => 'neutral',
                'qualified' => 'info',
                'quotation_sent' => 'accent',
                'negotiation' => 'warning',
                'deal' => 'success',
                'lost' => 'danger',
                default => 'neutral'
              };
              $sumberBadge = match($lead->sumber) {
                'walk_in', 'telepon' => 'neutral',
                'referral' => 'info',
                'whatsapp', 'instagram', 'website' => 'accent',
                default => 'neutral'
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:var(--ax-space-3);flex-wrap:nowrap;">
                  <span class="ax-avatar ax-avatar--sm ax-avatar--squircle" style="background:color-mix(in oklab,var(--ax-viz-cyan) 18%,transparent);color:var(--ax-viz-cyan);font-weight:700;font-size:10px;">
                    {{ strtoupper(substr($lead->nama ?? 'X', 0, 1)) }}
                  </span>
                  <div style="min-width:0;">
                    <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $lead->nama }}</div>
                    <div class="ax-text-truncate" style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ $lead->perusahaan ?? '' }}</div>
                  </div>
                </div>
              </td>
              <td class="ax-table__td" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-sm);">{{ $lead->telepon ?? '-' }}</td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $sumberBadge }}"><span class="ax-badge__dot"></span>{{ str_replace('_', ' ', ucfirst($lead->sumber)) }}</span>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $statusBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst(str_replace('_', ' ', $lead->pipeline_stage ?? 'prospect')) }}</span>
              </td>
              <td class="ax-table__td ax-table__th--num" style="white-space:nowrap;font-weight:var(--ax-weight-semibold);">{{ $lead->estimasi_nilai ? 'Rp'.number_format($lead->estimasi_nilai, 0, ',', '.') : '-' }}</td>
              <td class="ax-table__td ax-table__th--num">{{ $lead->followups_count ?? 0 }}x</td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('crm-leads.show', $lead) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('crm-leads.edit', $lead) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('crm-leads.destroy', $lead) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus lead ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="ax-btn ax-btn--ghost ax-btn--icon ax-btn--sm" aria-label="Hapus" style="color:var(--ax-danger-500);">
                      <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @if(method_exists($leads, 'links') && $leads->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $leads->firstItem() }}-{{ $leads->lastItem() }} of {{ $leads->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $leads->links() }}
      </nav>
    </div>
    @endif

    @else
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/><path d="M17.5 21a5.5 5.5 0 0 0 -11 0"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada leads</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Mulai tambahkan prospek untuk mengelola CRM.</p>
      <a href="{{ route('crm-leads.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Lead</span>
      </a>
    </div>
    @endif
  </section>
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
