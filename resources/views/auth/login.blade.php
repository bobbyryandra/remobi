<!doctype html>
<html lang="id" data-ax-route="auth/sign-in-cover">
<head>
  @include('partials.head')
  {{-- Remobi accent override: force teal #00c896 instead of Vireo verdigris default --}}
  <script>
    document.documentElement.style.setProperty('--ax-accent', '#00c896');
    document.documentElement.style.setProperty('--ax-accent-rgb', '0,200,150');
    document.documentElement.style.setProperty('--ax-on-accent', '#FFFFFF');
  </script>
</head>
<body style="margin:0;">
  @include('partials.loader')
  <div class="ax-ambient" aria-hidden="true"><i></i></div>

  <div class="ax-auth-cover" style="position:relative;z-index:1;min-block-size:100dvh;display:grid;">
    <!-- ════ COVER PANEL (left, lg+) ════ -->
    <aside class="ax-auth-cover__panel" aria-hidden="true"
           style="position:relative;overflow:hidden;display:none;flex-direction:column;justify-content:space-between;padding:var(--ax-space-12);
                  background:linear-gradient(150deg, var(--ax-accent-wash) 0%, var(--ax-surface-subtle) 65%, var(--ax-canvas) 100%);
                  border-inline-end:1px solid var(--ax-border);">
      <span aria-hidden="true" style="position:absolute;inset-block-start:-120px;inset-inline-end:-100px;inline-size:380px;block-size:380px;border-radius:50%;background:radial-gradient(circle, rgba(var(--ax-accent-rgb),.28), transparent 64%);filter:blur(8px);"></span>
      <span aria-hidden="true" style="position:absolute;inset-block-end:-160px;inset-inline-start:-120px;inline-size:420px;block-size:420px;border-radius:50%;background:radial-gradient(circle, rgba(var(--ax-accent-rgb),.16), transparent 66%);filter:blur(10px);"></span>

      <div class="ax-cluster" style="gap:var(--ax-space-3);position:relative;">
        <span class="ax-center"
              style="inline-size:40px;block-size:40px;border-radius:var(--ax-radius-md);background:var(--ax-gradient-accent);color:var(--ax-on-accent);box-shadow:0 8px 22px -8px rgba(var(--ax-accent-rgb),.7);">
          <span style="font-family:var(--ax-font-display);font-weight:800;font-size:18px;">R</span>
        </span>
        <span style="font-family:var(--ax-font-display);font-weight:var(--ax-weight-semibold);font-size:var(--ax-text-lg);color:var(--ax-text-strong);">Remobi</span>
      </div>

      <div style="position:relative;max-inline-size:30ch;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" width="34" height="34" style="color:var(--ax-accent);opacity:.55;margin-block-end:var(--ax-space-4);"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <p style="margin:0;font-family:var(--ax-font-display);font-size:var(--ax-text-xl);line-height:1.4;font-weight:var(--ax-weight-medium);color:var(--ax-text-strong);">Kelola rental mobil lebih mudah, lebih untung. Semua dalam satu dashboard.</p>
        <div class="ax-cluster" style="gap:var(--ax-space-3);margin-block-start:var(--ax-space-5);">
          <span class="ax-avatar ax-avatar--squircle" style="background:color-mix(in oklab, var(--ax-viz-violet) 18%, transparent);color:var(--ax-viz-violet);">
            <svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
          </span>
          <div><div style="font-weight:var(--ax-weight-semibold);color:var(--ax-text-strong);font-size:var(--ax-text-sm);">Bobby Ryandra</div><div style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);">Admin &middot; Remobi Rental</div></div>
        </div>
      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-5);position:relative;">
        <div><div class="ax-num" style="font-family:var(--ax-font-display);font-size:var(--ax-text-xl);font-weight:var(--ax-weight-semibold);color:var(--ax-text-strong);">56</div><div style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);">tabel database</div></div>
        <div><div class="ax-num" style="font-family:var(--ax-font-display);font-size:var(--ax-text-xl);font-weight:var(--ax-weight-semibold);color:var(--ax-text-strong);">22+</div><div style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);">modul bisnis</div></div>
        <div><div class="ax-num" style="font-family:var(--ax-font-display);font-size:var(--ax-text-xl);font-weight:var(--ax-weight-semibold);color:var(--ax-text-strong);">PPN 11%</div><div style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);">tax compliant</div></div>
      </div>
    </aside>

    <!-- ════ FORM PANE (right) ════ -->
    <main id="ax-main" style="position:relative;padding:var(--ax-space-8) var(--ax-space-6);display:flex;align-items:center;justify-content:center;min-block-size:100dvh;">
      <div class="ax-cluster" x-data="axOffappTools()" style="position:absolute;inset-block-start:var(--ax-space-5);inset-inline-end:var(--ax-space-5);gap:var(--ax-space-2);">
        <button type="button" class="ax-btn ax-btn--ghost ax-btn--sm" @click="cycleLocale()" aria-label="Change language">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M3.6 9h16.8"/><path d="M3.6 15h16.8"/><path d="M11.5 3a17 17 0 0 0 0 18"/><path d="M12.5 3a17 17 0 0 1 0 18"/></svg>
          <span class="ax-btn__label ax-num" x-text="locale"></span>
        </button>
        <button type="button" class="ax-icon-btn" @click="toggleTheme()" :aria-pressed="theme==='dark'" aria-label="Toggle dark mode">
          <svg class="ax-icon" x-show="theme==='dark'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="22" height="22" aria-hidden="true"><path d="M8 12a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7"/></svg>
          <svg class="ax-icon" x-show="theme!=='dark'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="22" height="22" aria-hidden="true"><path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454l0 .008"/></svg>
        </button>
      </div>

      <div x-data="axAuthForm()" style="inline-size:100%;max-inline-size:440px;display:flex;flex-direction:column;gap:var(--ax-space-6);">
        <a href="/landing" class="ax-cluster" aria-label="Remobi home" style="gap:var(--ax-space-3);text-decoration:none;">
          <span class="ax-center" aria-hidden="true" style="inline-size:38px;block-size:38px;border-radius:var(--ax-radius-md);background:var(--ax-gradient-accent);color:var(--ax-on-accent);box-shadow:0 8px 22px -8px rgba(var(--ax-accent-rgb),.7);">
            <span style="font-family:var(--ax-font-display);font-weight:800;font-size:16px;">R</span>
          </span>
          <span style="font-family:var(--ax-font-display);font-weight:var(--ax-weight-semibold);font-size:var(--ax-text-lg);color:var(--ax-text-strong);">Remobi</span>
        </a>

        <header style="display:flex;flex-direction:column;gap:var(--ax-space-1);">
          <h1 style="margin:0;font-family:var(--ax-font-display);font-size:var(--ax-text-2xl);font-weight:var(--ax-weight-semibold);color:var(--ax-text-strong);letter-spacing:-.015em;">Masuk</h1>
          <p style="margin:0;font-size:var(--ax-text-sm);color:var(--ax-text-muted);">Selamat datang kembali &mdash; masuk ke dashboard Remobi.</p>
        </header>

        <div class="ax-cluster" style="gap:var(--ax-space-3);flex-wrap:nowrap;">
          <hr class="ax-divider" style="flex:1 1 auto;" aria-hidden="true">
          <span style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);white-space:nowrap;">atau masuk dengan email</span>
          <hr class="ax-divider" style="flex:1 1 auto;" aria-hidden="true">
        </div>

        @if ($errors->any())
          <div role="alert" class="ax-alert ax-alert--danger" style="padding:var(--ax-space-3) var(--ax-space-4);">
            <svg class="ax-alert__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
            <div class="ax-alert__content"><p class="ax-alert__message" style="color:var(--ax-danger-500);">{{ $errors->first('email') ?? 'Email atau password salah.' }}</p></div>
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}" style="display:flex;flex-direction:column;gap:var(--ax-space-4);">
          @csrf
          <div class="ax-field">
            <label class="ax-label" for="email">Email</label>
            <input id="email" type="email" name="email" class="ax-input {{ $errors->has('email') ? 'is-invalid' : '' }}" autocomplete="username" placeholder="admin@remobi.id" value="{{ old('email') }}" required autofocus>
            @error('email')<p class="ax-field__message ax-field__message--error">{{ $message }}</p>@enderror
          </div>
          <div class="ax-field">
            <div class="ax-cluster" style="justify-content:space-between;">
              <label class="ax-label" for="password">Password</label>
              <a class="ax-link" href="/auth/reset-password-cover" style="font-size:var(--ax-text-xs);">Lupa password?</a>
            </div>
            <div class="ax-field__control">
              <input id="password" name="password" class="ax-input ax-input--with-trailing" autocomplete="current-password" placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;"
                     :type="reveal ? 'text':'password'" x-model="password" required>
              <button type="button" class="ax-field__affix ax-field__affix--trailing ax-field__affix--button" @click="reveal=!reveal" :aria-pressed="reveal" :aria-label="reveal ? 'Sembunyikan password' : 'Tampilkan password'">
                <svg x-show="!reveal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                <svg x-show="reveal" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"/><path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"/><path d="M3 3l18 18"/></svg>
              </button>
            </div>
            @error('password')<p class="ax-field__message ax-field__message--error">{{ $message }}</p>@enderror
          </div>
          <label class="ax-check" style="font-size:var(--ax-text-sm);color:var(--ax-text);">
            <input type="checkbox" name="remember" id="remember" class="ax-checkbox"><span>Ingat saya</span>
          </label>
          <button type="submit" class="ax-btn ax-btn--primary ax-btn--lg ax-btn--block">
            <span class="ax-btn__label">Masuk</span>
          </button>
        </form>

        @if(config('demo.autologin'))
          <a href="{{ route('demo.login') }}" class="ax-btn ax-btn--ghost ax-btn--lg ax-btn--block" style="margin-top:calc(-1 * var(--ax-space-4));">
            <span class="ax-btn__label">🚀 Masuk Demo (Autologin)</span>
          </a>
        @endif

        <p style="margin:0;font-size:var(--ax-text-sm);color:var(--ax-text-muted);text-align:center;">
          <a class="ax-link" href="/landing" style="font-weight:var(--ax-weight-medium);">Kembali ke halaman utama</a>
        </p>
      </div>
    </main>
  </div>

  <style>
    @media (min-width: 992px) {
      .ax-auth-cover { grid-template-columns: 52% 48%; }
      .ax-auth-cover__panel { display: flex !important; }
    }
  </style>
  {{-- Override Vireo JS title auto-set --}}
  <script>
    function fixRemobiTitle() { document.title = 'Masuk · Remobi'; }
    fixRemobiTitle();
    // Vireo app.js overrides title on DOMContentLoaded, so re-apply after
    document.addEventListener('DOMContentLoaded', fixRemobiTitle);
    setTimeout(fixRemobiTitle, 300);
    setTimeout(fixRemobiTitle, 1000);
  </script>
  <script>
    function axOffappTools() {
      return {
        theme: document.documentElement.getAttribute('data-ax-theme') || 'light',
        locale: (localStorage.getItem('ax:lang') || 'ID').toUpperCase(),
        toggleTheme() { this.theme = this.theme === 'dark' ? 'light' : 'dark'; document.documentElement.setAttribute('data-ax-theme', this.theme); try { localStorage.setItem('ax:theme', this.theme); } catch (e) {} },
        cycleLocale() { const o = ['ID','EN','JY','MS','AR']; this.locale = o[(o.indexOf(this.locale)+1)%o.length]; try { localStorage.setItem('ax:lang', this.locale); } catch (e) {} },
      };
    }
    function axAuthForm() {
      return {
        password: '', reveal: false,
      };
    }
  </script>
</body>
</html>
