<!doctype html>
{{-- lang + dir are set by the anti-flash IIFE in partials.head before first paint;
     the @route attr seeds nav.js active-trail / breadcrumb (manifest slug). --}}
<html lang="id" data-ax-route="{{ $route ?? ltrim(str_replace(['.html', '?'], ['', ''], parse_url(request()->fullUrl(), PHP_URL_PATH) ?? '/'), '/') }}">
<head>@include('partials.head')</head>
<body>
  @include('partials.loader')
  <div class="ax-ambient" aria-hidden="true"><i></i></div>
  <div class="ax-layout">
    @include('partials.sidebar')
    <div class="ax-shell">
      @include('partials.header')
      <main class="ax-main" id="ax-main">
        
{{-- Flash notification from session --}}
@if(session('success') || session('error') || session('warning'))
  <div class="ax-toast-region" style="position:fixed;top:70px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:var(--ax-space-2);">
    @if(session('success'))
      <div class="ax-toast ax-toast--success" role="status" x-data="{ visible: true }" x-show="visible" x-transition.opacity.duration.200ms @keyup.escape="visible=false">
        <svg class="ax-toast__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M9 12l2 2l4 -4"/></svg>
        <div class="ax-toast__content"><p class="ax-toast__message">{{ session('success') }}</p></div>
        <button type="button" class="ax-toast__dismiss" @click="visible=false" aria-label="Dismiss"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6l-12 12"/><path d="M6 6l12 12"/></svg></button>
      </div>
    @endif
    @if(session('error'))
      <div class="ax-toast ax-toast--danger" role="status" x-data="{ visible: true }" x-show="visible" x-transition.opacity.duration.200ms @keyup.escape="visible=false">
        <svg class="ax-toast__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
        <div class="ax-toast__content"><p class="ax-toast__message">{{ session('error') }}</p></div>
        <button type="button" class="ax-toast__dismiss" @click="visible=false" aria-label="Dismiss"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6l-12 12"/><path d="M6 6l12 12"/></svg></button>
      </div>
    @endif
    @if(session('warning'))
      <div class="ax-toast ax-toast--warning" role="status" x-data="{ visible: true }" x-show="visible" x-transition.opacity.duration.200ms @keyup.escape="visible=false">
        <svg class="ax-toast__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4"/><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0"/><path d="M12 16h.01"/></svg>
        <div class="ax-toast__content"><p class="ax-toast__message">{{ session('warning') }}</p></div>
        <button type="button" class="ax-toast__dismiss" @click="visible=false" aria-label="Dismiss"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6l-12 12"/><path d="M6 6l12 12"/></svg></button>
      </div>
    @endif
  </div>
@endif

@yield('content')
      </main>
      @include('partials.footer')
    </div>
  </div>
  @include('partials.customizer')
  @include('partials.command-palette')

  {{-- Per-page scripts (charts/datatables/editors) push here; they run AFTER the
       Vite module bundle (resources/js/app.js) which boots Alpine + vireo.js. --}}
  @stack('scripts')
</body>
</html>
