@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Pengaturan</h1>
      <p class="ax-page-head__subtitle">Kelola profil perusahaan, tarif, payment gateway, dan integrasi</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="ax-alert ax-alert--success" role="status">
    <span class="ax-alert__icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
    </span>
    <span class="ax-alert__message">{{ session('success') }}</span>
  </div>
@endif

<div class="ax-dash-grid">
  <div class="ax-col--12">
    {{-- Tab Navigation --}}
    <div class="ax-btn-group ax-btn-group--segmented" role="tablist" aria-label="Grup pengaturan" style="flex-wrap:wrap;margin-bottom:var(--ax-space-4);">
      @php $activeTab = request('tab', 'company'); @endphp
      @foreach($groups as $key => $label)
        <a href="?tab={{ $key }}"
           class="ax-btn ax-btn--sm"
           role="tab"
           id="tab-{{ $key }}"
           aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}"
           {{ $activeTab === $key ? 'aria-current="page"' : '' }}
           style="{{ $activeTab === $key ? 'color:var(--ax-accent);background:var(--ax-accent-wash);' : '' }}">
          <span class="ax-btn__label">{{ $label }}</span>
        </a>
      @endforeach
    </div>

    {{-- Settings Card --}}
    <section class="ax-card ax-col--12" role="region" aria-label="{{ $groups[$activeTab] ?? 'Pengaturan' }}">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-card__eyebrow">Pengaturan Sistem</span>
          <h2 class="ax-card__title">{{ $groups[$activeTab] ?? 'Pengaturan' }}</h2>
          <p class="ax-card__subtitle">Perubahan langsung diterapkan setelah disimpan</p>
        </div>
      </div>

      <div class="ax-card__body">
        @php $groupSettings = $settings[$activeTab] ?? collect([]); @endphp

        @if($groupSettings->isEmpty())
          <div style="display:flex;flex-direction:column;align-items:center;gap:var(--ax-space-3);padding:var(--ax-space-8) 0;color:var(--ax-text-muted);">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:40px;height:40px;"><circle cx="12" cy="12" r="9"/><path d="M9 9l6 6m0 -6l-6 6"/></svg>
            <p style="font-size:var(--ax-text-sm);">Tidak ada pengaturan untuk grup ini.</p>
          </div>
        @else
          <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="group" value="{{ $activeTab }}">

            <div class="ax-form-grid" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--ax-space-5);">
              @foreach($groupSettings as $setting)
                <div class="ax-form-group" style="{{ $setting->type === 'text' ? 'grid-column:1 / -1;' : '' }}">
                  <label class="ax-label" for="field-{{ $setting->key }}" style="display:block;margin-bottom:var(--ax-space-2);font-size:var(--ax-text-sm);font-weight:var(--ax-weight-semibold);color:var(--ax-text-strong);">
                    {{ $setting->label ?? ucfirst(str_replace('_', ' ', $setting->key)) }}
                  </label>

                  @if($setting->type === 'boolean')
                    <label class="ax-toggle" style="display:inline-flex;align-items:center;gap:var(--ax-space-3);cursor:pointer;">
                      <input type="checkbox"
                             name="settings[{{ $setting->key }}]"
                             value="1"
                             class="ax-toggle__input"
                             {{ $setting->value == '1' ? 'checked' : '' }}
                             style="position:absolute;opacity:0;width:0;height:0;">
                      <span class="ax-toggle__track" aria-hidden="true" style="width:40px;height:22px;background:var(--ax-fill-active);border-radius:var(--ax-radius-pill);position:relative;flex:none;transition:background var(--ax-motion-fast) var(--ax-ease-standard);">
                        <span class="ax-toggle__thumb" style="width:18px;height:18px;background:#fff;border-radius:50%;position:absolute;top:2px;left:2px;transition:transform var(--ax-motion-fast) var(--ax-ease-standard);"></span>
                      </span>
                      <span class="ax-toggle__label" style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);">{{ $setting->value == '1' ? 'Aktif' : 'Nonaktif' }}</span>
                    </label>
                    <style>
                      .ax-toggle__input:checked + .ax-toggle__track { background: var(--ax-accent, #00c896); }
                      .ax-toggle__input:checked + .ax-toggle__track .ax-toggle__thumb { transform: translateX(18px); }
                    </style>

                  @elseif($setting->type === 'text')
                    <textarea name="settings[{{ $setting->key }}]"
                              id="field-{{ $setting->key }}"
                              rows="3"
                              class="ax-input"
                              style="width:100%;" x-format-number>{{ old("settings.{$setting->key}", $setting->value) }}</textarea>

                  @elseif($setting->type === 'number')
                    <input type="number"
                           name="settings[{{ $setting->key }}]"
                           id="field-{{ $setting->key }}"
                           value="{{ old("settings.{$setting->key}", $setting->value) }}"
                           class="ax-input"
                           style="width:100%;" x-format-number>

                  @elseif($setting->type === 'password')
                    <input type="password"
                           name="settings[{{ $setting->key }}]"
                           id="field-{{ $setting->key }}"
                           value="{{ old("settings.{$setting->key}", $setting->value) }}"
                           class="ax-input"
                           autocomplete="off"
                           style="width:100%;" x-format-number>

                  @else
                    <input type="text"
                           name="settings[{{ $setting->key }}]"
                           id="field-{{ $setting->key }}"
                           value="{{ old("settings.{$setting->key}", $setting->value) }}"
                           class="ax-input"
                           style="width:100%;" x-format-number>
                  @endif
                </div>
              @endforeach
            </div>

            <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-6);padding-top:var(--ax-space-5);border-top:1px solid var(--ax-border);">
              <button type="submit" class="ax-btn ax-btn--primary">
                <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
                <span class="ax-btn__label">Simpan Perubahan</span>
              </button>
            </div>
          </form>
        @endif
      </div>
    </section>
  </div>
</div>
@endsection
