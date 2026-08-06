@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Template Notifikasi</h1>
      <p class="ax-page-head__subtitle">Template pesan notifikasi.</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('notification-templates.create') }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Template</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  {{-- 1 · Total Templates --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Template {{ $stats['total'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Total Template</div>
      <div class="ax-kpi__value ax-num">{{ $stats['total'] }}</div>
    </div>
  </div>

  {{-- 2 · Channels Used --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Channel Terpakai {{ $stats['channels'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c2">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7l9 -4l9 4l-9 4z"/><path d="M3 17l9 4l9 -4"/><path d="M3 12l9 4l9 -4"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Channel Terpakai</div>
      <div class="ax-kpi__value ax-num">{{ $stats['channels'] }}</div>
    </div>
  </div>

  {{-- 3 · Avg Body Length --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Rata-rata Panjang Body {{ $stats['avg_length'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c3">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h10"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Rata-rata Body</div>
      <div class="ax-kpi__value ax-num">{{ $stats['avg_length'] }}</div>
    </div>
  </div>

  {{-- 4 · Latest --}}
  <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Template Terbaru {{ $stats['latest'] }}">
    <div class="ax-card__body">
      <div class="ax-kpi__top">
        <span class="ax-kpi__icon ax-kpi__icon--c4">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
        </span>
      </div>
      <div class="ax-kpi__label">Dibuat Hari Ini</div>
      <div class="ax-kpi__value ax-num">{{ $stats['today'] }}</div>
    </div>
  </div>

  {{-- DATA TABLE CARD --}}
  <section class="ax-card ax-col--12" role="region" aria-label="Template Notifikasi table">

    {{-- toolbar --}}
    <div class="ax-card__header" style="flex-wrap:wrap;gap:var(--ax-space-3);">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Daftar Template</h2>
        <p class="ax-card__subtitle ax-num" style="font-family:var(--ax-font-mono);">{{ $notificationTemplates->total() }} total template</p>
      </div>
      <div class="ax-card__actions" style="flex-wrap:wrap;gap:var(--ax-space-2);">
        <form method="GET" action="{{ route('notification-templates.index') }}" style="display:contents;">
          <div style="position:relative;flex:1 1 180px;min-width:160px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
            <input type="search" class="ax-input ax-input--sm" placeholder="Cari template..." name="search" value="{{ request('search') }}" style="padding-inline-start:34px;" aria-label="Cari template">
          </div>
          <select class="ax-select ax-select--sm" name="channel_id" aria-label="Filter channel" style="flex:1 1 180px;min-width:150px;">
            <option value="">Semua Channel</option>
            @foreach($channels as $ch)
              <option value="{{ $ch->id }}" {{ request('channel_id') == $ch->id ? 'selected' : '' }}>{{ $ch->name }}</option>
            @endforeach
          </select>
          
                  <button type="submit" class="ax-btn ax-btn--primary ax-btn--sm" style="margin-left:auto;">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21l-6 -6"/></svg>
            <span class="ax-btn__label">Cari</span>
          </button>

          @if(request('search') || request('channel_id'))
            <a href="{{ route('notification-templates.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($notificationTemplates->count() > 0)
    {{-- table --}}
    <div class="ax-table-wrap">
      <table class="ax-table ax-table--hover" style="min-width:760px;">
        <caption class="ax-visually-hidden">Daftar template notifikasi</caption>
        <thead class="ax-table__head">
          <tr>
            <th class="ax-table__th" scope="col">Nama</th>
            <th class="ax-table__th" scope="col">Channel</th>
            <th class="ax-table__th" scope="col">Subjek</th>
            <th class="ax-table__th" scope="col" style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($notificationTemplates as $t)
            <tr class="ax-table__row">
              <td class="ax-table__td" style="font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">{{ $t->name }}</td>
              <td class="ax-table__td">
                @if($t->channel)
                  <span class="ax-badge ax-badge--soft ax-badge--pill ax-badge--accent"><span class="ax-badge__dot"></span>{{ $t->channel->name }}</span>
                @else
                  <span style="color:var(--ax-text-muted);">-</span>
                @endif
              </td>
              <td class="ax-table__td">
                <span class="ax-text-truncate" style="display:inline-block;max-width:320px;color:var(--ax-text);">{{ $t->subject ?? '-' }}</span>
              </td>
              <td class="ax-table__td">
                <div class="ax-cluster" style="gap:6px;flex-wrap:nowrap;">
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('notification-templates.show', $t) }}" aria-label="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a class="ax-btn ax-btn--secondary ax-btn--sm ax-btn--icon" href="{{ route('notification-templates.edit', $t) }}" aria-label="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route('notification-templates.destroy', $t) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus template ini?')">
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

    {{-- footer / pagination --}}
    @if(method_exists($notificationTemplates, 'links') && $notificationTemplates->hasPages())
    <div class="ax-card__footer ax-flex" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--ax-space-3);">
      <span class="ax-pagination__summary ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);">
        Showing {{ $notificationTemplates->firstItem() }}-{{ $notificationTemplates->lastItem() }} of {{ $notificationTemplates->total() }}
      </span>
      <nav class="ax-pagination" aria-label="Pagination">
        {{ $notificationTemplates->links() }}
      </nav>
    </div>
    @endif

    @else
    {{-- empty state --}}
    <div class="ax-card__body" style="text-align:center;padding:var(--ax-space-10) var(--ax-space-5);">
      <span class="ax-avatar ax-avatar--xl ax-avatar--squircle" style="background:var(--ax-surface-subtle);color:var(--ax-text-subtle);margin:0 auto var(--ax-space-4);display:flex;">
        <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:28px;height:28px;"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/></svg>
      </span>
      <h3 style="color:var(--ax-text-strong);font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);">Belum ada template</h3>
      <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-4);">Buat template untuk standardisasi pesan notifikasi.</p>
      <a href="{{ route('notification-templates.create') }}" class="ax-btn ax-btn--secondary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Template</span>
      </a>
    </div>
    @endif

  </section>
</div>
@endsection
