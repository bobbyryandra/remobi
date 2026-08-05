<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InvoiceScheduler
{
    /**
     * Generate monthly invoices for a long-term booking.
     *
     * Each invoice represents one billing period (1 month).
     * Total annual value is split evenly across billing months.
     * Invoice format: INV-YYYYMM-XXX (sequential within the month).
     *
     * @param  \App\Models\Booking  $booking
     * @return \App\Models\Invoice[] Array of created invoices (empty if already generated)
     */
    public function generateSchedule(Booking $booking): array
    {
        $booking->load('customer');

        // Skip if invoices already exist for this booking (idempotent)
        $existingCount = Invoice::where('booking_id', $booking->id)->count();
        if ($existingCount > 0) {
            return Invoice::where('booking_id', $booking->id)
                ->orderBy('due_date')
                ->get()
                ->all();
        }

        $tglMulai = Carbon::parse($booking->tgl_mulai);
        $tglSelesai = Carbon::parse($booking->tgl_selesai);

        // Determine billing cycle interval in months
        $intervalMonths = match ($booking->billing_cycle) {
            'quarterly' => 3,
            'annual'    => 12,
            default     => 1,
        };

        // Calculate total billing periods (number of invoices to generate)
        $totalMonths = $tglMulai->diffInMonths($tglSelesai);
        $billingPeriods = max(1, (int) ceil($totalMonths / $intervalMonths));

        // Monthly total = booking total / number of billing periods
        $ppnRate = (float) ($booking->ppn_rate ?? 0);
        $totalPerPeriod = round((float) $booking->total / $billingPeriods, 2);
        $dpp = $ppnRate > 0
            ? round($totalPerPeriod / (1 + $ppnRate / 100), 2)
            : $totalPerPeriod;
        $ppnAmount = round($totalPerPeriod - $dpp, 2);

        $billingDay = (int) ($booking->billing_day ?? 1);
        $billingDay = max(1, min(31, $billingDay));

        $created = [];
        $periodStart = $tglMulai->copy();

        DB::transaction(function () use (
            $booking, $periodStart, $intervalMonths, $billingPeriods,
            $totalPerPeriod, $dpp, $ppnRate, $ppnAmount, $billingDay,
            $tglSelesai, &$created
        ) {
            for ($i = 0; $i < $billingPeriods; $i++) {
                // Due date falls on the billing day of the current period start month
                $dueDate = $periodStart->copy();
                $lastDayOfMonth = (int) $dueDate->copy()->endOfMonth()->format('d');
                $dueDate->day(min($billingDay, $lastDayOfMonth));

                $noInvoice = $this->generateInvoiceNumber($dueDate);

                $invoice = Invoice::create([
                    'booking_id' => $booking->id,
                    'no_invoice' => $noInvoice,
                    'dpp'        => $dpp,
                    'ppn_rate'   => $ppnRate,
                    'ppn_amount' => $ppnAmount,
                    'total'      => $totalPerPeriod,
                    'status'     => 'draft',
                    'due_date'   => $dueDate->toDateString(),
                ]);

                $created[] = $invoice;

                // Advance to next billing period
                $periodStart->addMonths($intervalMonths);
            }
        });

        // Trigger payment risk check for the customer
        if ($booking->customer) {
            $this->checkCustomerRisk($booking->customer);
        }

        return $created;
    }

    /**
     * Generate invoice number: INV-YYYYMM-XXX
     * XXX is a sequential counter scoped per YYYYMM.
     */
    protected function generateInvoiceNumber(Carbon $date): string
    {
        $ym = $date->format('Ym');
        $prefix = 'INV-' . $ym . '-';

        // Find the highest sequence for this month
        $last = Invoice::where('no_invoice', 'like', $prefix . '%')
            ->orderByDesc('no_invoice')
            ->first();

        $seq = 1;
        if ($last) {
            $parts = explode('-', $last->no_invoice);
            $seq = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Check payment risk for a customer based on overdue invoices.
     * If any invoice is overdue > 30 days, set risk_score = 'flagged'.
     *
     * @param  \App\Models\Customer  $customer
     * @return string The resulting risk score.
     */
    public function checkCustomerRisk(Customer $customer): string
    {
        $today = Carbon::today();

        $hasRisky = Invoice::whereHas('booking', function ($q) use ($customer) {
            $q->where('customer_id', $customer->id);
        })
            ->where('status', '!=', 'paid')
            ->where('status', '!=', 'cancelled')
            ->where('due_date', '<', $today->copy()->subDays(30)->toDateString())
            ->exists();

        $hasBlacklist = Invoice::whereHas('booking', function ($q) use ($customer) {
            $q->where('customer_id', $customer->id);
        })
            ->where('status', '!=', 'paid')
            ->where('status', '!=', 'cancelled')
            ->where('due_date', '<', $today->copy()->subDays(90)->toDateString())
            ->exists();

        $newRisk = $customer->risk_score;
        if ($hasBlacklist && $customer->risk_score !== 'blacklist') {
            $newRisk = 'blacklist';
        } elseif ($hasRisky && $customer->risk_score !== 'blacklist') {
            $newRisk = 'flagged';
        }

        if ($newRisk !== $customer->risk_score) {
            $customer->risk_score = $newRisk;
            $customer->save();
        }

        return $newRisk;
    }

    /**
     * Batch check all customers with corporate bookings.
     * Useful for scheduled command / cron job.
     *
     * @return int Number of customers flagged.
     */
    public function batchCheckRisks(): int
    {
        $flagged = 0;
        $customers = Customer::where('tipe', 'perusahaan')
            ->whereHas('bookings', fn($q) => $q->where('tipe', 'long_term'))
            ->get();

        foreach ($customers as $customer) {
            $risk = $this->checkCustomerRisk($customer);
            if ($risk === 'flagged' || $risk === 'blacklist') {
                $flagged++;
            }
        }

        return $flagged;
    }
}
