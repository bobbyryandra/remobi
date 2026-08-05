@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">CRM Followups</h1>
      <p class="ax-page-head__subtitle">Daftar followup leads</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('crm-followups.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Followup</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- KPI 1 - Total --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Followup {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1 -9 8.5a8.5 8.5 0 0 1 -7 -3.5l1 -4l4 1"/><path d="M8 8a8.5 8.5 0 0 1 7 -3.5a8.38 8.38 0 0 1 9 8.5"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Followup</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- KPI 2 - Deal --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Deal {{ $stats['deal'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Deal</div>
      <div class="ax-kpi__value ax-num">{{ $stats['deal'] }}</div>
    </div>
  </div>

  {{-- KPI 3 - Positif --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Positif {{ $stats['positif'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 10v12"/><path d="M15 5.88L14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H7"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Positif</div>
      <div class="ax-kpi__value ax-num">{{ $stats['positif'] }}</div>
    </div>
  </div>

  {{-- KPI 4 - Followup Lagi --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Followup Lagi {{ $stats['followup_lagi'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Followup Lagi</div>
      <div class="ax-kpi__value ax-num">{{ $stats['followup_lagi'] }}</div>
    </div>
  </div>

  {{-- TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="CRM Followups table">
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Followup</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $followups->total() }} total followup</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('crm-followups.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari nama lead, catatan..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari followup">
          </div>
          <select class="ax-select ax-select--sm" name="hasil" aria-label="Filter hasil" style="flex:1 1 150px;min-width:130px;">
            <option value="">Semua Hasil</option>
            <option value="positif" {{ request('hasil') === 'positif' ? 'selected' : '' }}>Positif</option>
            <option value="negatif" {{ request('hasil') === 'negatif' ? 'selected' : '' }}>Negatif</option>
            <option value="followup_lagi" {{ request('hasil') === 'followup_lagi' ? 'selected' : '' }}>Followup Lagi</option>
            <option value="deal" {{ request('hasil') === 'deal' ? 'selected' : '' }}>Deal</option>
          </select>
          <select class="ax-select ax-select--sm" name="tipe" aria-label="Filter tipe" style="flex:1 1 150px;min-width:130px;">
            <option value="">Semua Tipe</option>
            <option value="telepon" {{ request('tipe') === 'telepon' ? 'selected' : '' }}>Telepon</option>
            <option value="whatsapp" {{ request('tipe') === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
            <option value="email" {{ request('tipe') === 'email' ? 'selected' : '' }}>Email</option>
            <option value="visit" {{ request('tipe') === 'visit' ? 'selected' : '' }}>Visit</option>
          </select>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>
          @if(request('search') || request('hasil') || request('tipe'))
            <a href="{{ route('crm-followups.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($followups->count() > 0)
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:900px;">
        <caption class="ax-visually-hidden">Daftar followup leads</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Lead</th>
            <th class="ax-table__th" scope="col">Tipe</th>
            <th class="ax-table__th" scope="col">Tanggal</th>
            <th class="ax-table__th" scope="col">Hasil</th>
            <th class="ax-table__th" scope="col">Followup Lagi</th>
            <th class="ax-table__th" scope="col" style="width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($followups as $f)
            @php
              $hasilBadge = match($f->hasil) {
                'positif' => 'success',
                'negatif' => 'danger',
                'followup_lagi' => 'warning',
                'deal' => 'accent',
                default => 'neutral'
              };
              $tipeBadge = match($f->tipe) {
                'telepon' => 'info',
                'whatsapp' => 'accent',
                'email' => 'neutral',
                'visit' => 'warning',
                default => 'neutral'
              };
            @endphp
            <tr class="ax-table__row">
              <td class="ax-table__td">
                <div style="min-width:0;">
                  <div class="ax-text-truncate" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $f->lead->nama ?? '-' }}</div>
                  <div class="ax-text-truncate" style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">{{ Str::limit($f->catatan, 40) }}</div>
                </div>
              </td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $tipeBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst($f->tipe) }}</span>
              </td>
              <td class="ax-table__td" style="white-space:nowrap;">{{ $f->tgl_followup?->format('d M Y') }}</td>
              <td class="ax-table__td">
                <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--{{ $hasilBadge }}"><span class="ax-badge__dot"></span>{{ ucfirst(str_replace('_', ' ', $f->hasil)) }}</span>
              </td>
              <td class="ax-table__td" style="white-space:nowrap;">
                @if($f->tgl_followup_berikutnya)
                  <span style="color:var(--ax-text-strong);">{{ $f->tgl_followup_berikutnya->format('d M Y') }}</span>
                @else
                  <span style="color:var(--ax-text-muted);">-</span>
                @endif
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('crm-followups.show', $f) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('crm-followups.edit', $f) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('crm-followups.destroy', $f) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus followup ini?')">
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

    @if(method_exists($followups, 'links') && $followups->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $followups->firstItem() }}-{{ $followups->lastItem() }} of {{ $followups->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $followups->links() }}
      </nav>
    </div>
    @endif

    @else
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;">
          <path d="M21 11.5a8.38 8.38 0 0 1 -9 8.5a8.5 8.5 0 0 1 -7 -3.5l1 -4l4 1"/><path d="M8 8a8.5 8.5 0 0 1 7 -3.5a8.38 8.38 0 0 1 9 8.5"/>
        </svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada followup</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Catat aktivitas followup untuk leads Anda.</p>
      <a href="{{ route('crm-followups.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Followup</span>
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
