@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">{{ $title ?? 'Daftar' }}</h1>
      <p class="ax-page-head__subtitle">{{ $subtitle ?? '' }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ $createRoute ?? '#' }}" class="ax-btn ax-btn--primary">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        <span class="ax-btn__label">Tambah Baru</span>
      </a>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body" style="padding:0;">
    <div class="ax-table-responsive">
      <table class="ax-table ax-table--hover">
        <thead>
          <tr>
            @foreach($columns as $col)
              <th>{{ $col['label'] }}</th>
            @endforeach
            <th style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($records as $record)
            <tr>
              @foreach($columns as $col)
                <td>
                  @if(isset($col['type']) && $col['type'] === 'badge')
                    <span class="ax-badge ax-badge--soft ax-badge--{{ $col['badge_class'] ?? 'default' }}">{{ $record->{$col['key']} }}</span>
                  @elseif(isset($col['type']) && $col['type'] === 'currency')
                    Rp{{ number_format($record->{$col['key']}, 0, ',', '.') }}
                  @elseif(isset($col['type']) && $col['type'] === 'date')
                    {{ \Carbon\Carbon::parse($record->{$col['key']})->format('d M Y') }}
                  @elseif(isset($col['type']) && $col['type'] === 'relation')
                    {{ $record->{$col['relation']}->{$col['relation_field']} ?? '-' }}
                  @else
                    {{ $record->{$col['key']} ?? '-' }}
                  @endif
                </td>
              @endforeach
              <td>
                <div class="ax-cluster" style="gap:4px;">
                  <a href="{{ route($routePrefix . '.show', $record) }}" class="ax-btn ax-btn--ghost ax-btn--icon ax-btn--sm" title="Lihat">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="16" height="16" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                  </a>
                  <a href="{{ route($routePrefix . '.edit', $record) }}" class="ax-btn ax-btn--ghost ax-btn--icon ax-btn--sm" title="Edit">
                    <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="16" height="16" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                  </a>
                  <form action="{{ route($routePrefix . '.destroy', $record) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="ax-btn ax-btn--ghost ax-btn--icon ax-btn--sm" title="Hapus">
                      <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="16" height="16" aria-hidden="true"><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="{{ count($columns) + 1 }}" style="text-align:center;padding:40px;color:var(--ax-text-muted);">
                Belum ada data. <a href="{{ $createRoute ?? '#' }}">Tambah baru</a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if(method_exists($records, 'links'))
    <div class="ax-card__footer" style="padding:12px 20px;">
      {{ $records->links() }}
    </div>
  @endif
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
