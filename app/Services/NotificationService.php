<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Unit;
use Carbon\Carbon;

class NotificationService
{
    /**
     * Check all units for upcoming STNK/KIR expiry and create notifications.
     * Creates a notification when expiry is within 30 days.
     */
    public static function checkDocumentExpiry(): int
    {
        $count = 0;
        $today = Carbon::today();
        $threshold = $today->copy()->addDays(30);

        $units = Unit::whereNotNull('stnk_expired_date')
            ->orWhereNotNull('kir_expired_date')
            ->get();

        foreach ($units as $unit) {
            // STNK check
            if ($unit->stnk_expired_date) {
                $expiry = Carbon::parse($unit->stnk_expired_date);
                $daysLeft = $today->diffInDays($expiry, false);

                if ($daysLeft >= 0 && $daysLeft <= 30) {
                    $exists = Notification::where('type', 'document_expiry')
                        ->whereJsonContains('data->unit_id', $unit->id)
                        ->whereJsonContains('data->doc_type', 'stnk')
                        ->whereDate('created_at', $today)
                        ->exists();

                    if (!$exists) {
                        Notification::create([
                            'type' => 'document_expiry',
                            'title' => 'STNK Akan Habis',
                            'message' => "STNK unit {$unit->plat_nomor} ({$unit->merk} {$unit->model}) habis dalam {$daysLeft} hari (" . $expiry->format('d M Y') . ").",
                            'data' => [
                                'unit_id' => $unit->id,
                                'doc_type' => 'stnk',
                                'days_left' => $daysLeft,
                                'expiry_date' => $expiry->format('Y-m-d'),
                            ],
                        ]);
                        $count++;
                    }
                }
            }

            // KIR check
            if ($unit->kir_expired_date) {
                $expiry = Carbon::parse($unit->kir_expired_date);
                $daysLeft = $today->diffInDays($expiry, false);

                if ($daysLeft >= 0 && $daysLeft <= 30) {
                    $exists = Notification::where('type', 'document_expiry')
                        ->whereJsonContains('data->unit_id', $unit->id)
                        ->whereJsonContains('data->doc_type', 'kir')
                        ->whereDate('created_at', $today)
                        ->exists();

                    if (!$exists) {
                        Notification::create([
                            'type' => 'document_expiry',
                            'title' => 'KIR Akan Habis',
                            'message' => "KIR unit {$unit->plat_nomor} ({$unit->merk} {$unit->model}) habis dalam {$daysLeft} hari (" . $expiry->format('d M Y') . ").",
                            'data' => [
                                'unit_id' => $unit->id,
                                'doc_type' => 'kir',
                                'days_left' => $daysLeft,
                                'expiry_date' => $expiry->format('Y-m-d'),
                            ],
                        ]);
                        $count++;
                    }
                }
            }
        }

        return $count;
    }

    /**
     * Create a notification for a new booking.
     */
    public static function notifyNewBooking(int $bookingId, string $noBooking, string $customerName, string $unitName): void
    {
        Notification::create([
            'type' => 'booking_reminder',
            'title' => 'Booking Baru',
            'message' => "Booking {$noBooking} - {$customerName} ({$unitName}) telah dibuat.",
            'data' => [
                'booking_id' => $bookingId,
                'no_booking' => $noBooking,
            ],
        ]);
    }

    /**
     * Create a notification for payment received.
     */
    public static function notifyPaymentReceived(int $paymentId, string $invoiceNumber, float $amount): void
    {
        $formatted = 'Rp' . number_format($amount, 0, ',', '.');
        Notification::create([
            'type' => 'payment_due',
            'title' => 'Pembayaran Diterima',
            'message' => "Pembayaran {$formatted} untuk invoice {$invoiceNumber} telah diterima.",
            'data' => [
                'payment_id' => $paymentId,
                'invoice_number' => $invoiceNumber,
                'amount' => $amount,
            ],
        ]);
    }

    /**
     * Create a notification for maintenance due.
     */
    public static function notifyMaintenanceDue(int $unitId, string $unitName, int $km): void
    {
        Notification::create([
            'type' => 'maintenance_due',
            'title' => 'Maintenance Jatuh Tempo',
            'message' => "Unit {$unitName} sudah mencapai {$km} km, perlu service berkala.",
            'data' => [
                'unit_id' => $unitId,
                'km' => $km,
            ],
        ]);
    }

    /**
     * Get unread notification count.
     */
    public static function getUnreadCount(): int
    {
        return Notification::whereNull('read_at')->count();
    }

    /**
     * Get recent notifications for the bell dropdown.
     */
    public static function getRecent(int $limit = 10)
    {
        return Notification::latest()
            ->limit($limit)
            ->get()
            ->map(function ($n) {
                $typeMap = [
                    'document_expiry' => ['icon' => 'warning', 'color' => 'warning'],
                    'booking_reminder' => ['icon' => 'info', 'color' => 'info'],
                    'payment_due' => ['icon' => 'success', 'color' => 'success'],
                    'maintenance_due' => ['icon' => 'warning', 'color' => 'warning'],
                    'system' => ['icon' => 'info', 'color' => 'info'],
                ];
                $meta = $typeMap[$n->type] ?? ['icon' => 'info', 'color' => 'info'];
                $n->icon_type = $meta['icon'];
                $n->color_class = $meta['color'];
                return $n;
            });
    }
}
