@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Survei Kepuasan Customer</h1>
      <p class="ax-page-head__subtitle">Catat hasil survei after-sales untuk lead: {{ $lead->nama }}</p>
    </div>
    <div class="ax-page-head__actions">
      <a href="{{ route('crm-leads.show', $lead) }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Kembali</span></a>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--6" style="grid-column:2 / span 6;">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Form Survei</h2>
        <p class="ax-card__subtitle">Berapa penilaian customer terhadap layanan kita?</p>
      </div>
    </div>
    <div class="ax-card__body">
      <form action="{{ route('crm-leads.satisfaction', $lead) }}" method="POST">
        @csrf

        <input type="hidden" name="satisfaction_score" id="score-input" value="{{ old('satisfaction_score', $lead->satisfaction_score ?? 3) }}">

        <div style="margin-bottom:var(--ax-space-5);">
          <label class="ax-label">Rating (1-5 bintang)</label>
          <div id="star-rating" role="radiogroup" aria-label="Rating kepuasan" style="display:flex;gap:4px;font-size:32px;cursor:pointer;">
            @for($i = 1; $i <= 5; $i++)
              <span data-value="{{ $i }}" class="star" role="radio" aria-checked="false" tabindex="0" style="color:var(--ax-border);transition:color .15s ease;">&#9733;</span>
            @endfor
          </div>
          <p id="rating-label" style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);margin-top:4px;">Klik bintang untuk memberi nilai.</p>
        </div>

        <div style="margin-bottom:var(--ax-space-4);">
          <label class="ax-label" for="satisfaction_notes">Catatan / Feedback</label>
          <textarea name="satisfaction_notes" id="satisfaction_notes" class="ax-input" rows="4" placeholder="Tulis feedback customer di sini...">{{ old('satisfaction_notes', $lead->satisfaction_notes) }}</textarea>
        </div>

        <div class="ax-cluster" style="gap:var(--ax-space-3);justify-content:flex-end;border-top:1px solid var(--ax-border);padding-top:var(--ax-space-4);">
          <a href="{{ route('crm-leads.show', $lead) }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
          <button type="submit" class="ax-btn ax-btn--primary">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
            <span class="ax-btn__label">Simpan Survei</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
(function() {
  var stars = document.querySelectorAll('#star-rating .star');
  var input = document.getElementById('score-input');
  var label = document.getElementById('rating-label');
  var labels = {
    1: 'Sangat tidak puas',
    2: 'Tidak puas',
    3: 'Cukup',
    4: 'Puas',
    5: 'Sangat puas'
  };

  function paint(n) {
    stars.forEach(function(s) {
      var v = parseInt(s.getAttribute('data-value'), 10);
      s.style.color = v <= n ? 'var(--ax-warning-500, #f59e0b)' : 'var(--ax-border)';
      s.setAttribute('aria-checked', v === n ? 'true' : 'false');
    });
    label.textContent = n > 0 ? (n + ' / 5 - ' + labels[n]) : 'Klik bintang untuk memberi nilai.';
  }

  stars.forEach(function(s) {
    s.addEventListener('click', function() {
      var v = parseInt(s.getAttribute('data-value'), 10);
      input.value = v;
      paint(v);
    });
    s.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        s.click();
      }
    });
  });

  paint(parseInt(input.value, 10) || 0);
})();
</script>
@endsection
