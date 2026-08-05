@php
/**
 * Pipeline action buttons partial.
 * Variables expected:
 * @var \App\Models\CrmLead $lead
 * @var string|null         $nextStage
 */
$stageIcons = [
    'qualified'      => '<path d="M9 12l2 2l4 -4"/><circle cx="12" cy="12" r="9"/>',
    'quotation_sent' => '<path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1 -2 -2V5a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 13h6"/><path d="M9 17h6"/>',
    'negotiation'    => '<path d="M8 10h.01"/><path d="M12 10h.01"/><path d="M16 10h.01"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>',
    'deal'           => '<path d="M5 12l5 5l10 -10"/>',
];
@endphp

<div class="ax-cluster" style="gap:6px;flex-wrap:wrap;">

  @if($lead->pipeline_stage === 'lost')
    <span class="ax-badge ax-badge--soft ax-badge--danger">
      <span class="ax-badge__dot"></span>
      Lost
    </span>
  @else

    @if($nextStage)
      <form method="POST" action="{{ route('crm-leads.advance', $lead) }}" style="display:inline;">
        @csrf
        <button type="submit" class="ax-btn ax-btn--secondary ax-btn--sm" style="font-size:11px;">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            {!! $stageIcons[$nextStage] ?? '<path d="M5 12h14"/><path d="M13 6l6 6l-6 6"/>' !!}
          </svg>
          <span class="ax-btn__label">Pindah ke {{ ucfirst(str_replace('_', ' ', $nextStage)) }}</span>
        </button>
      </form>
    @endif

    @if($lead->pipeline_stage === 'quotation_sent' || $lead->pipeline_stage === 'negotiation')
      <a href="{{ route('quotations.create') }}?lead={{ $lead->id }}" class="ax-btn ax-btn--ghost ax-btn--sm" style="font-size:11px;">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1 -2 -2V5a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 13h6"/></svg>
        <span class="ax-btn__label">Buat Quotation</span>
      </a>
    @endif

    @if($lead->pipeline_stage === 'negotiation')
      <a href="{{ route('crm-leads.show', $lead) }}#convert" class="ax-btn ax-btn--primary ax-btn--sm" style="font-size:11px;">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
        <span class="ax-btn__label">Convert to Booking</span>
      </a>
    @endif

    @if($lead->pipeline_stage === 'deal' && ! $lead->satisfaction_score)
      <a href="{{ route('crm-leads.satisfaction.form', $lead) }}" class="ax-btn ax-btn--secondary ax-btn--sm" style="font-size:11px;">
        <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.875l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.875l1.179 6.873z"/></svg>
        <span class="ax-btn__label">Survei Kepuasan</span>
      </a>
    @endif

    {{-- Lost button (hidden for already-deal leads) --}}
    @if($lead->pipeline_stage !== 'deal')
      <button type="button" class="ax-btn ax-btn--ghost ax-btn--sm" style="font-size:11px;color:var(--ax-danger-500);" onclick="document.getElementById('lost-modal-{{ $lead->id }}').showModal()">
        <span class="ax-btn__label">Tandai Lost</span>
      </button>

      <dialog id="lost-modal-{{ $lead->id }}" style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:0;max-width:420px;background:var(--ax-surface);">
        <form method="POST" action="{{ route('crm-leads.lost', $lead) }}" style="padding:var(--ax-space-5);">
          @csrf
          <h3 style="font-family:var(--ax-font-display);margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Tandai sebagai Lost</h3>
          <p style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);margin-bottom:var(--ax-space-3);">Catat alasan kenapa lead ini hilang, agar bisa dianalisis ke depan.</p>
          <label class="ax-label" for="lost-reason-{{ $lead->id }}">Alasan</label>
          <textarea id="lost-reason-{{ $lead->id }}" name="lost_reason" class="ax-input" rows="3" required placeholder="Contoh: Harga terlalu mahal, pilih kompetitor, dll." style="width:100%;"></textarea>
          <div class="ax-cluster" style="gap:var(--ax-space-2);margin-top:var(--ax-space-4);justify-content:flex-end;">
            <button type="button" class="ax-btn ax-btn--secondary ax-btn--sm" onclick="document.getElementById('lost-modal-{{ $lead->id }}').close()"><span class="ax-btn__label">Batal</span></button>
            <button type="submit" class="ax-btn ax-btn--sm" style="background:var(--ax-danger-500);color:#fff;"><span class="ax-btn__label">Konfirmasi Lost</span></button>
          </div>
        </form>
      </dialog>
    @endif

  @endif
</div>
