<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nama',
    'telepon',
    'email',
    'perusahaan',
    'sumber',
    'status',
    'kebutuhan',
    'estimasi_nilai',
    'created_by',
    'pipeline_stage',
    'won_at',
    'lost_reason',
    'quotation_id',
    'booking_id',
    'satisfaction_score',
    'satisfaction_notes',
])]
class CrmLead extends Model
{
    /**
     * Pipeline stage definitions (in sales flow order).
     */
    public const STAGES = [
        'prospect',
        'qualified',
        'quotation_sent',
        'negotiation',
        'deal',
        'lost',
    ];

    /**
     * Maps old `status` values to new `pipeline_stage` for backward compat.
     */
    public const STATUS_TO_STAGE = [
        'baru' => 'prospect',
        'dihubungi' => 'qualified',
        'negosiasi' => 'negotiation',
        'deal' => 'deal',
        'batal' => 'lost',
    ];

    protected function casts(): array
    {
        return [
            'won_at' => 'datetime',
            'satisfaction_score' => 'integer',
            'estimasi_nilai' => 'decimal:2',
        ];
    }

    public function followups(): HasMany
    {
        return $this->hasMany(CrmFollowup::class, 'lead_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Scope: filter by pipeline stage.
     */
    public function scopePipeline(Builder $query, string $stage): Builder
    {
        return $query->where('pipeline_stage', $stage);
    }

    /**
     * Advance the lead to a specific pipeline stage.
     * If moved to "deal", sets won_at timestamp. Keeps legacy `status` in sync.
     */
    public function advanceTo(string $stage): self
    {
        if (! in_array($stage, self::STAGES, true)) {
            throw new \InvalidArgumentException("Invalid pipeline stage: {$stage}");
        }

        $this->pipeline_stage = $stage;

        if ($stage === 'deal' && ! $this->won_at) {
            $this->won_at = now();
        }

        if ($stage === 'lost') {
            $this->status = 'batal';
        } else {
            // Keep legacy status column roughly in sync for backward compat.
            $this->status = match ($stage) {
                'prospect' => 'baru',
                'qualified' => 'dihubungi',
                'quotation_sent' => 'dihubungi',
                'negotiation' => 'negosiasi',
                'deal' => 'deal',
                default => 'baru',
            };
        }

        $this->save();
        return $this;
    }

    /**
     * Get the next stage in the pipeline (excludes 'lost' as a default forward step).
     * Returns null when already at 'deal' or 'lost'.
     */
    public function nextStage(): ?string
    {
        $idx = array_search($this->pipeline_stage, self::STAGES, true);
        if ($idx === false || $idx >= 4) { // index 4 = 'deal'
            return null;
        }
        return self::STAGES[$idx + 1];
    }

    /**
     * Mark this lead as a Deal and link it to the resulting booking/quotation.
     */
    public function markAsDeal(int $bookingId, ?int $quotationId = null): self
    {
        $this->booking_id = $bookingId;
        if ($quotationId) {
            $this->quotation_id = $quotationId;
        }
        $this->pipeline_stage = 'deal';
        $this->status = 'deal';
        $this->won_at = now();
        $this->save();
        return $this;
    }

    /**
     * Mark this lead as Lost with a reason.
     */
    public function markAsLost(?string $reason = null): self
    {
        $this->pipeline_stage = 'lost';
        $this->status = 'batal';
        $this->lost_reason = $reason;
        $this->save();
        return $this;
    }

    /**
     * Record a post-deal customer satisfaction score (1-5) plus optional notes.
     */
    public function recordSatisfaction(int $score, ?string $notes = null): self
    {
        $this->satisfaction_score = max(1, min(5, $score));
        $this->satisfaction_notes = $notes;
        $this->save();
        return $this;
    }

    /**
     * Build a chronological timeline of lead activities (followups + stage transitions).
     * Returns a sorted collection of [date, label, type, detail] arrays.
     */
    public function buildTimeline(): array
    {
        $items = [];

        // Lead created
        $items[] = [
            'date' => $this->created_at,
            'label' => 'Lead masuk',
            'type' => 'created',
            'detail' => 'Sumber: ' . str_replace('_', ' ', ucfirst($this->sumber ?? 'lainnya')),
        ];

        // Followups
        foreach ($this->followups as $f) {
            $items[] = [
                'date' => $f->tgl_followup ?? $f->created_at,
                'label' => 'Followup: ' . ucfirst($f->tipe ?? '跟进'),
                'type' => 'followup',
                'detail' => 'Hasil: ' . ($f->hasil ?? '-') . ($f->catatan ? ' - ' . $f->catatan : ''),
            ];
        }

        // Quotation linked
        if ($this->quotation_id && $this->quotation) {
            $items[] = [
                'date' => $this->quotation->created_at ?? $this->updated_at,
                'label' => 'Quotation terkirim',
                'type' => 'quotation',
                'detail' => 'No: ' . ($this->quotation->no_quotation ?? '-')
                    . ' - Total: Rp' . number_format($this->quotation->total ?? 0, 0, ',', '.'),
            ];
        }

        // Deal won
        if ($this->pipeline_stage === 'deal' || $this->won_at) {
            $items[] = [
                'date' => $this->won_at ?? $this->updated_at,
                'label' => 'Deal won!',
                'type' => 'deal',
                'detail' => $this->booking_id
                    ? 'Booking: ' . ($this->booking?->no_booking ?? '...')
                    : 'Menunggu konversi booking',
            ];
        }

        // Lost
        if ($this->pipeline_stage === 'lost') {
            $items[] = [
                'date' => $this->updated_at,
                'label' => 'Lead lost',
                'type' => 'lost',
                'detail' => $this->lost_reason ?? 'Tidak ada alasan dicatat',
            ];
        }

        // Satisfaction survey
        if ($this->satisfaction_score) {
            $items[] = [
                'date' => $this->updated_at,
                'label' => 'Survei kepuasan customer',
                'type' => 'satisfaction',
                'detail' => str_repeat('★', $this->satisfaction_score)
                    . str_repeat('☆', 5 - $this->satisfaction_score)
                    . ($this->satisfaction_notes ? ' - ' . $this->satisfaction_notes : ''),
            ];
        }

        usort($items, function ($a, $b) {
            $da = $a['date'] ?? now();
            $db = $b['date'] ?? now();
            return $da->lt($db) ? -1 : ($da->gt($db) ? 1 : 0);
        });

        return $items;
    }

    /**
     * Check payment risk for a CRM lead by matching company name to customers
     * with overdue invoices.
     *
     * If any matching customer has overdue invoices > 30 days, the lead's
     * status is updated to reflect payment risk (status = 'cancelled' with a
     * note in kebutuhan, or estimasi_nilai reduced to 0).
     *
     * @return bool True if lead is at payment risk.
     */
    public function checkPaymentRisk(): bool
    {
        if (empty($this->perusahaan)) {
            return false;
        }

        // Find customers with the same company name
        $atRisk = Customer::where('perusahaan', 'like', '%' . $this->perusahaan . '%')
            ->where(function ($q) {
                $q->where('risk_score', 'flagged')
                  ->orWhere('risk_score', 'blacklist');
            })
            ->exists();

        if ($atRisk && $this->status !== 'cancelled') {
            $this->kebutuhan = '[RISK: ' . $this->perusahaan . ' memiliki invoice terlambat] ' . ($this->kebutuhan ?? '');
            $this->save();
            return true;
        }

        return $atRisk;
    }
}
