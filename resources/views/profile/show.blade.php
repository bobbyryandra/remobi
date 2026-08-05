@extends('layouts.app')

@section('content')

        <!-- PAGE HEAD -->
        <div class="ax-page-head">
          <div class="ax-page-head__row">
            <div>
              <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
              <h1 class="ax-page-head__title">Profil</h1>
              <p class="ax-page-head__subtitle">{{ $user->name }} - {{ ucfirst($user->role) }}</p>
            </div>
            <div class="ax-page-head__actions">
              <a href="{{ route('profile.settings') }}" class="ax-btn ax-btn--primary">
                <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3z"/><path d="M16 5l3 3"/></svg>
                <span class="ax-btn__label">Edit Profil</span>
              </a>
            </div>
          </div>
        </div>

        <!-- CONTENT GRID -->
        <div class="ax-dash-grid">

          <!-- IDENTITY HEADER -->
          <section class="ax-card ax-col--12" role="region" aria-label="Profile header" style="overflow:hidden;">
            <div aria-hidden="true" style="height:168px;background:
                radial-gradient(120% 160% at 12% 0%, color-mix(in oklab,var(--ax-accent) 42%,transparent), transparent 60%),
                radial-gradient(90% 140% at 88% 10%, color-mix(in oklab,var(--ax-viz-violet) 34%,transparent), transparent 58%),
                linear-gradient(120deg, var(--ax-surface-subtle), var(--ax-surface-raised));
                position:relative;">
              <span style="position:absolute;inset:0;background-image:linear-gradient(var(--ax-border) 1px,transparent 1px),linear-gradient(90deg,var(--ax-border) 1px,transparent 1px);background-size:34px 34px;opacity:.4;"></span>
            </div>
            <div class="ax-card__body" style="padding-top:0;">
              <div class="ax-cluster" style="gap:var(--ax-space-5);align-items:flex-end;flex-wrap:wrap;margin-top:-56px;position:relative;">
                @if($user->avatar)
                  <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="ax-avatar ax-avatar--2xl ax-avatar--ringed" style="width:80px;height:80px;object-fit:cover;box-shadow:0 0 0 4px var(--ax-surface-raised),0 0 0 6px var(--ax-accent);">
                @else
                  <span class="ax-avatar ax-avatar--2xl ax-avatar--ringed" style="box-shadow:0 0 0 4px var(--ax-surface-raised),0 0 0 6px var(--ax-accent);background:color-mix(in oklab,var(--ax-accent) 16%,var(--ax-surface-solid));color:var(--ax-accent);">
                    <span class="ax-avatar__initials" style="font-size:var(--ax-text-2xl);">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    <span class="ax-avatar__status ax-avatar__status--{{ $user->status === 'aktif' ? 'online' : 'offline' }}" aria-hidden="true"></span>
                  </span>
                @endif
                <div style="flex:1 1 240px;min-width:0;padding-bottom:var(--ax-space-2);">
                  <div class="ax-cluster" style="gap:var(--ax-space-2);">
                    <h2 style="font-family:var(--ax-font-display);font-size:var(--ax-text-xl);font-weight:700;color:var(--ax-text-strong);line-height:1.2;">{{ $user->name }}</h2>
                    <span class="ax-badge ax-badge--soft ax-badge--{{ $user->role === 'superadmin' ? 'danger' : ($user->role === 'admin' ? 'accent' : 'info') }} ax-badge--pill">{{ ucfirst($user->role) }}</span>
                  </div>
                  <div style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);margin-top:2px;">{{ $user->email }}</div>
                  <div class="ax-cluster" style="gap:var(--ax-space-4);margin-top:var(--ax-space-2);font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">
                    <span class="ax-cluster" style="gap:6px;">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/></svg>{{ $user->phone ?? '-' }}
                    </span>
                    <span class="ax-cluster" style="gap:6px;">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12"/><path d="M16 3v4"/><path d="M8 3v4"/><path d="M4 11h16"/></svg>Bergabung {{ $user->created_at?->format('M Y') }}
                    </span>
                    <span class="ax-cluster" style="gap:6px;color:{{ $user->status === 'aktif' ? 'var(--ax-viz-emerald)' : 'var(--ax-text-subtle)' }};">
                      <span style="width:7px;height:7px;border-radius:50%;background:{{ $user->status === 'aktif' ? 'var(--ax-viz-emerald)' : 'var(--ax-text-subtle)' }};"></span>{{ $user->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- LEFT RAIL: About + contact -->
          <div class="ax-col--4" style="display:flex;flex-direction:column;gap:var(--ax-space-6);">
            <!-- About -->
            <section class="ax-card" role="region" aria-label="About">
              <div class="ax-card__header">
                <div class="ax-card__titles"><h3 class="ax-card__title">Informasi Kontak</h3></div>
              </div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <ul class="ax-list ax-list--compact">
                  <li class="ax-list__row" style="padding-inline:0;">
                    <span class="ax-list__leading" style="color:var(--ax-text-subtle);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10"/><path d="M3 7l9 6l9 -6"/></svg></span>
                    <span class="ax-list__content"><span class="ax-list__title">{{ $user->email }}</span></span>
                  </li>
                  <li class="ax-list__row" style="padding-inline:0;">
                    <span class="ax-list__leading" style="color:var(--ax-text-subtle);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/></svg></span>
                    <span class="ax-list__content"><span class="ax-list__title ax-num" style="font-family:var(--ax-font-mono);">{{ $user->phone ?? '-' }}</span></span>
                  </li>
                  <li class="ax-list__row" style="padding-inline:0;">
                    <span class="ax-list__leading" style="color:var(--ax-text-subtle);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 7a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg></span>
                    <span class="ax-list__content"><span class="ax-list__title">{{ ucfirst($user->role) }}</span></span>
                  </li>
                </ul>
              </div>
            </section>

            <!-- Role Info -->
            <section class="ax-card" role="region" aria-label="Role permissions">
              <div class="ax-card__header">
                <div class="ax-card__titles"><h3 class="ax-card__title">Hak Akses</h3></div>
              </div>
              <div class="ax-card__body" style="padding-top:0;">
                <div class="ax-cluster" style="gap:var(--ax-space-2);">
                  @php
                    $permissions = [
                      'superadmin' => ['Semua Modul', 'User Management', 'Settings', 'Audit Log'],
                      'admin' => ['Semua Modul Operasional', 'Laporan', 'CRM'],
                      'operator' => ['Booking', 'Armada', 'Customer', 'Pembayaran'],
                      'cs' => ['Customer', 'CRM Leads', 'Booking'],
                    ];
                  @endphp
                  @foreach($permissions[$user->role] ?? ['Akses Dasar'] as $perm)
                    <span class="ax-badge ax-badge--soft ax-badge--neutral ax-badge--pill">{{ $perm }}</span>
                  @endforeach
                </div>
              </div>
            </section>
          </div>

          <!-- MAIN COLUMN: Tabs (Overview / Activity) -->
          <section class="ax-card ax-col--8" role="region" aria-label="Profile content"
                   x-data="{ tab: 'overview' }">
            <div class="ax-card__body">
              <div class="ax-tabs">
                <div class="ax-tabs__list" role="tablist" aria-label="Profile sections">
                  <button type="button" class="ax-tabs__tab" role="tab" :aria-selected="tab==='overview'" :class="{ 'is-active': tab==='overview' }" @click="tab='overview'">Ringkasan</button>
                  <button type="button" class="ax-tabs__tab" role="tab" :aria-selected="tab==='activity'" :class="{ 'is-active': tab==='activity' }" @click="tab='activity'">Aktivitas</button>
                </div>

                <!-- OVERVIEW -->
                <div class="ax-tabs__panel" role="tabpanel" x-show="tab==='overview'" x-cloak>
                  <div style="display:flex;gap:var(--ax-space-3);align-items:flex-start;margin-bottom:var(--ax-space-5);">
                    <span class="ax-avatar ax-avatar--sm" style="background:color-mix(in oklab,var(--ax-accent) 16%,transparent);color:var(--ax-accent);"><span class="ax-avatar__initials">{{ strtoupper(substr($user->name, 0, 1)) }}</span></span>
                    <div style="flex:1 1 auto;">
                      <textarea class="ax-textarea" rows="2" placeholder="Bagikan update..." style="min-height:64px;"></textarea>
                    </div>
                  </div>

                  <!-- Account Summary -->
                  <div style="padding:var(--ax-space-4);border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);">
                    <h4 style="font-weight:600;color:var(--ax-text-strong);font-size:var(--ax-text-sm);margin-bottom:var(--ax-space-3);">Ringkasan Akun</h4>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-3);font-size:var(--ax-text-sm);">
                      <div>
                        <span style="color:var(--ax-text-subtle);">Nama</span>
                        <p style="font-weight:600;color:var(--ax-text-strong);margin-top:2px;">{{ $user->name }}</p>
                      </div>
                      <div>
                        <span style="color:var(--ax-text-subtle);">Role</span>
                        <p style="font-weight:600;color:var(--ax-text-strong);margin-top:2px;">{{ ucfirst($user->role) }}</p>
                      </div>
                      <div>
                        <span style="color:var(--ax-text-subtle);">Email</span>
                        <p style="font-weight:600;color:var(--ax-text-strong);margin-top:2px;">{{ $user->email }}</p>
                      </div>
                      <div>
                        <span style="color:var(--ax-text-subtle);">Telepon</span>
                        <p style="font-weight:600;color:var(--ax-text-strong);margin-top:2px;">{{ $user->phone ?? '-' }}</p>
                      </div>
                      <div>
                        <span style="color:var(--ax-text-subtle);">Status</span>
                        <p style="margin-top:2px;"><span class="ax-badge ax-badge--soft ax-badge--{{ $user->status === 'aktif' ? 'success' : 'danger' }}">{{ $user->status }}</span></p>
                      </div>
                      <div>
                        <span style="color:var(--ax-text-subtle);">Bergabung</span>
                        <p style="font-weight:600;color:var(--ax-text-strong);margin-top:2px;">{{ $user->created_at?->format('d M Y') }}</p>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- ACTIVITY -->
                <div class="ax-tabs__panel" role="tabpanel" x-show="tab==='activity'" x-cloak>
                  <ul class="ax-timeline">
                    <li class="ax-timeline__item ax-timeline__item--success">
                      <span class="ax-timeline__marker"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg></span>
                      <div class="ax-timeline__content"><p class="ax-timeline__title"><b style="color:var(--ax-text-strong);">Login</b> ke sistem</p><span class="ax-timeline__time ax-num" style="font-family:var(--ax-font-mono);">{{ $user->updated_at?->diffForHumans() }}</span></div>
                    </li>
                    <li class="ax-timeline__item">
                      <span class="ax-timeline__marker" style="color:var(--ax-viz-violet);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"/><path d="M7 9l5 -5l5 5"/><path d="M12 4l0 12"/></svg></span>
                      <div class="ax-timeline__content"><p class="ax-timeline__title">Akun dibuat</p><span class="ax-timeline__time ax-num" style="font-family:var(--ax-font-mono);">{{ $user->created_at?->format('d M Y') }}</span></div>
                    </li>
                  </ul>
                </div>

              </div>
            </div>
          </section>

        </div>
@endsection