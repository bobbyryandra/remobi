@extends('layouts.app')

@section('content')
        <div x-data="{ tab: 'account', dirty: false }">

        <!-- PAGE HEAD -->
        <div class="ax-page-head">
          <div class="ax-page-head__row">
            <div>
              <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
              <h1 class="ax-page-head__title">Pengaturan Profil</h1>
              <p class="ax-page-head__subtitle">Kelola akun dan keamanan Anda.</p>
            </div>
            <div class="ax-page-head__actions">
              <a href="{{ route('profile.show') }}" class="ax-btn ax-btn--ghost">
                <span class="ax-btn__label">Lihat Profil</span>
              </a>
            </div>
          </div>
        </div>

        <!-- SETTINGS LAYOUT -->
        <div class="ax-dash-grid">
          <!-- LEFT TAB RAIL -->
          <nav class="ax-card ax-col--3" role="region" aria-label="Settings sections" style="align-self:start;">
            <div class="ax-card__body" style="padding:var(--ax-space-3);">
              <div role="tablist" aria-orientation="vertical" aria-label="Settings" style="display:flex;flex-direction:column;gap:2px;">
                <button type="button" role="tab" class="ax-btn ax-btn--ghost ax-btn--block" style="justify-content:flex-start;"
                        :aria-selected="tab==='account'" :class="{ 'is-selected': tab==='account' }" @click="tab='account'">
                  <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 7a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                  <span class="ax-btn__label">Akun</span>
                </button>
                <button type="button" role="tab" class="ax-btn ax-btn--ghost ax-btn--block" style="justify-content:flex-start;"
                        :aria-selected="tab==='security'" :class="{ 'is-selected': tab==='security' }" @click="tab='security'">
                  <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/><path d="M11 11a1 1 0 1 0 2 0a1 1 0 0 0 -2 0"/><path d="M12 12l0 2.5"/></svg>
                  <span class="ax-btn__label">Keamanan</span>
                </button>
              </div>
            </div>
          </nav>

          <!-- RIGHT PANELS -->
          <div class="ax-col--9" style="display:flex;flex-direction:column;gap:var(--ax-space-6);">

            <!-- ACCOUNT -->
            <div role="tabpanel" aria-label="Account settings" x-show="tab==='account'"
                 style="display:flex;flex-direction:column;gap:var(--ax-space-6);">
              <section class="ax-card" role="region" aria-label="Profile photo">
                <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Foto Profil</h2><p class="ax-card__subtitle">PNG atau JPG, maksimal 2 MB.</p></div></div>
                <div class="ax-card__body" style="padding-top:0;">
                  <div style="display:flex;align-items:center;gap:var(--ax-space-5);">
                    @if($user->avatar)
                      <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="ax-avatar ax-avatar--xl ax-avatar--ringed" style="width:80px;height:80px;object-fit:cover;">
                    @else
                      <span class="ax-avatar ax-avatar--xl ax-avatar--ringed" style="background:color-mix(in oklab,var(--ax-accent) 16%,transparent);color:var(--ax-accent);"><span class="ax-avatar__initials" style="font-size:var(--ax-text-lg);">{{ strtoupper(substr($user->name, 0, 1)) }}</span></span>
                    @endif
                    <div>
                      <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data" style="display:inline;">
                        @csrf
                        @method('PUT')
                        <label class="ax-btn ax-btn--secondary ax-btn--sm" style="cursor:pointer;">
                          <span class="ax-btn__label">Pilih Foto</span>
                          <input type="file" name="avatar" accept="image/png,image/jpeg" style="display:none;" onchange="this.form.submit()">
                        </label>
                      </form>
                      @if($user->avatar)
                        <form action="{{ route('profile.avatar.remove') }}" method="POST" style="display:inline;margin-left:8px;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="ax-btn ax-btn--ghost ax-btn--sm ax-btn--danger"><span class="ax-btn__label">Hapus</span></button>
                        </form>
                      @endif
                      @error('avatar')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                  </div>
                </div>
              </section>

              <section class="ax-card" role="region" aria-label="Personal information">
                <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Informasi Pribadi</h2></div></div>
                <div class="ax-card__body" style="padding-top:0;">
                  <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                      <div>
                        <label class="ax-label" for="name">Nama</label>
                        <input id="name" type="text" name="name" class="ax-input" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
                      </div>
                      <div>
                        <label class="ax-label" for="email">Email</label>
                        <input id="email" type="email" name="email" class="ax-input" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
                      </div>
                      <div>
                        <label class="ax-label" for="phone">Telepon</label>
                        <input id="phone" type="tel" name="phone" class="ax-input" value="{{ old('phone', $user->phone) }}">
                        @error('phone')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
                      </div>
                      <div>
                        <label class="ax-label">Role</label>
                        <input type="text" class="ax-input" value="{{ ucfirst($user->role) }}" disabled style="opacity:.6;">
                      </div>
                    </div>
                    <div style="margin-top:var(--ax-space-5);display:flex;justify-content:flex-end;">
                      <button type="submit" class="ax-btn ax-btn--primary">Simpan Perubahan</button>
                    </div>
                  </form>
                </div>
              </section>
            </div>

            <!-- SECURITY -->
            <div role="tabpanel" aria-label="Security settings" x-show="tab==='security'" x-cloak
                 style="display:flex;flex-direction:column;gap:var(--ax-space-6);">
              <section class="ax-card" role="region" aria-label="Change password">
                <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Ubah Password</h2><p class="ax-card__subtitle">Minimal 8 karakter.</p></div></div>
                <div class="ax-card__body" style="padding-top:0;max-width:480px;">
                  @if(session('success'))
                    <div class="ax-alert ax-alert--success" role="note" style="margin-bottom:var(--ax-space-4);">
                      <div class="ax-alert__content"><p class="ax-alert__message">{{ session('success') }}</p></div>
                    </div>
                  @endif
                  @if($errors->any())
                    <div class="ax-alert ax-alert--danger" role="alert" style="margin-bottom:var(--ax-space-4);">
                      <div class="ax-alert__content">@foreach($errors->all() as $error)<p class="ax-alert__message">{{ $error }}</p>@endforeach</div>
                    </div>
                  @endif
                  <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div style="margin-bottom:var(--ax-space-4);">
                      <label class="ax-label" for="current_password">Password Saat Ini</label>
                      <input id="current_password" type="password" name="current_password" class="ax-input" required>
                    </div>
                    <div style="margin-bottom:var(--ax-space-4);">
                      <label class="ax-label" for="password">Password Baru</label>
                      <input id="password" type="password" name="password" class="ax-input" required>
                    </div>
                    <div style="margin-bottom:var(--ax-space-4);">
                      <label class="ax-label" for="password_confirmation">Konfirmasi Password Baru</label>
                      <input id="password_confirmation" type="password" name="password_confirmation" class="ax-input" required>
                    </div>
                    <div style="display:flex;justify-content:flex-end;">
                      <button type="submit" class="ax-btn ax-btn--primary">Ubah Password</button>
                    </div>
                  </form>
                </div>
              </section>
            </div>

          </div>
        </div>

@if(session('success'))
  <div id="profile-toast" style="position:fixed;bottom:80px;right:20px;z-index:9999;">
    <div class="ax-alert ax-alert--success" role="note" style="margin:0;box-shadow:var(--ax-shadow-lg);">
      <span class="ax-alert__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg></span>
      <div class="ax-alert__content"><p class="ax-alert__message">{{ session('success') }}</p></div>
    </div>
  </div>
  <script>
    setTimeout(function() {
      var toast = document.getElementById('profile-toast');
      if (toast) {
        toast.style.transition = 'opacity 0.3s ease';
        toast.style.opacity = '0';
        setTimeout(function() { if (toast.parentNode) toast.parentNode.removeChild(toast); }, 300);
      }
    }, 3000);
  </script>
@endif
        </div>
@endsection