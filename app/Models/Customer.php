<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'nama',
        'no_ktp',
        'no_sim',
        'alamat',
        'telp',
        'tipe',
        'perusahaan',
        'risk_score',
        'risk_notes',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Check payment risk based on associated overdue invoices.
     * - Overdue > 30 days  -> risk_score = 'flagged'
     * - Overdue > 90 days  -> risk_score = 'blacklist'
     * - Otherwise unchanged (or 'good' if previously flagged but now clean)
     *
     * Called from InvoiceScheduler after generating invoices, or from a
     * scheduled command to batch-process all customers.
     *
     * @return string Resulting risk score.
     */
    public function checkPaymentRisk(): string
    {
        $today = Carbon::today();

        // Get all non-paid, non-cancelled invoices for this customer
        $overdueInvoices = Invoice::whereHas('booking', function ($q) {
            $q->where('customer_id', $this->id);
        })
            ->where('status', '!=', 'paid')
            ->where('status', '!=', 'cancelled')
            ->where('due_date', '<', $today->toDateString())
            ->get();

        $hasBlacklistRisk = false;
        $hasFlagRisk = false;

        foreach ($overdueInvoices as $inv) {
            $daysOverdue = Carbon::parse($inv->due_date)->diffInDays($today);
            if ($daysOverdue > 90) {
                $hasBlacklistRisk = true;
            } elseif ($daysOverdue > 30) {
                $hasFlagRisk = true;
            }
        }

        $newRisk = $this->risk_score;
        if ($hasBlacklistRisk) {
            $newRisk = 'blacklist';
        } elseif ($hasFlagRisk) {
            $newRisk = 'flagged';
        }

        if ($newRisk !== $this->risk_score) {
            $this->risk_score = $newRisk;
            $notes = $this->risk_notes ?? '';
            $this->risk_notes = rtrim($notes) . "\n[" . now()->format('Y-m-d H:i') . "] Auto-flagged: {$newRisk} ({$overdueInvoices->count()} invoice overdue)";
            $this->save();
        }

        return $newRisk;
    }
}

