@extends('layouts.app')

@section('content')
<div class="ax-dash-grid">
    <div class="ax-card">
        <div class="ax-card__header">
            <div>
                <h2 class="ax-card__title">Pengaturan Sistem</h2>
                <p class="ax-card__subtitle">Kelola profil perusahaan, tarif, payment gateway, dan integrasi</p>
            </div>
        </div>
        <div class="ax-card__body" style="padding: 0;">
            @if(session('success'))
                <div class="ax-alert ax-alert--success" style="margin: 16px 16px 0;">
                    <span class="ax-alert__icon">✓</span>
                    {{ session('success') }}
                </div>
            @endif

            <div style="display: flex; min-height: 500px;">
                <!-- Tab Nav -->
                <div style="width: 240px; border-right: 1px solid var(--ax-border, #e2e8f0); padding: 16px 12px; flex-shrink: 0;">
                    @foreach($groups as $key => $label)
                        <a href="?tab={{ $key }}"
                           class="ax-settings-tab"
                           style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 8px; margin-bottom: 4px; text-decoration: none; font-size: 14px; font-weight: 500; color: var(--ax-text-secondary, #64748b);"
                           id="tab-{{ $key }}">
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>

                <!-- Tab Content -->
                <div style="flex: 1; padding: 24px;">
                    @php
                        $activeTab = request('tab', 'company');
                        $groupSettings = $settings[$activeTab] ?? collect([]);
                    @endphp

                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="group" value="{{ $activeTab }}">

                        <h3 style="margin-bottom: 20px; font-size: 18px; font-weight: 700;">
                            {{ $groups[$activeTab] ?? 'Pengaturan' }}
                        </h3>

                        <div class="ax-form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            @foreach($groupSettings as $setting)
                                <div class="ax-form-group" style="{{ $setting->type === 'text' ? 'grid-column: 1 / -1;' : '' }}">
                                    <label class="ax-form-label" style="display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: var(--ax-text-primary, #1e293b);">
                                        {{ $setting->label ?? ucfirst(str_replace('_', ' ', $setting->key)) }}
                                    </label>

                                    @if($setting->type === 'boolean')
                                        <label class="ax-toggle-wrap" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                            <input type="checkbox"
                                                   name="settings[{{ $setting->key }}]"
                                                   value="1"
                                                   {{ $setting->value == '1' ? 'checked' : '' }}
                                                   style="width: 18px; height: 18px; accent-color: #00c896;">
                                            <span style="font-size: 13px; color: var(--ax-text-secondary, #64748b);">
                                                {{ $setting->value == '1' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </label>

                                    @elseif($setting->type === 'text')
                                        <textarea name="settings[{{ $setting->key }}]"
                                                  rows="3"
                                                  class="ax-input"
                                                  style="width: 100%; padding: 8px 12px; border: 1px solid var(--ax-border, #e2e8f0); border-radius: 8px; font-size: 14px;">{{ old("settings.{$setting->key}", $setting->value) }}</textarea>

                                    @elseif($setting->type === 'number')
                                        <input type="number"
                                               name="settings[{{ $setting->key }}]"
                                               value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                               class="ax-input"
                                               style="width: 100%; padding: 8px 12px; border: 1px solid var(--ax-border, #e2e8f0); border-radius: 8px; font-size: 14px;">

                                    @else
                                        <input type="text"
                                               name="settings[{{ $setting->key }}]"
                                               value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                               class="ax-input"
                                               style="width: 100%; padding: 8px 12px; border: 1px solid var(--ax-border, #e2e8f0); border-radius: 8px; font-size: 14px;">
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @if($groupSettings->isNotEmpty())
                            <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--ax-border, #e2e8f0);">
                                <button type="submit" class="ax-btn ax-btn--primary" style="padding: 10px 24px; background: #00c896; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                                    Simpan Perubahan
                                </button>
                            </div>
                        @else
                            <p style="color: var(--ax-text-muted, #94a3b8); font-size: 14px;">Tidak ada pengaturan untuk grup ini.</p>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.ax-settings-tab:hover { background: var(--ax-surface-hover, #f8fafc); color: var(--ax-text-primary, #1e293b) !important; }
.ax-settings-tab.active { background: #e6faf5; color: #00a67a !important; font-weight: 600; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const activeTab = '{{ request("tab", "company") }}';
    document.querySelectorAll('.ax-settings-tab').forEach(tab => {
        if (tab.id === 'tab-' + activeTab) tab.classList.add('active');
    });
});
</script>
@endsection
