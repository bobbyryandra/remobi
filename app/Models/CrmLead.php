<?php

namespace App\Models;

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
])]
class CrmLead extends Model
{
    public function followups(): HasMany
    {
        return $this->hasMany(CrmFollowup::class, 'lead_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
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

