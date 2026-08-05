<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Fonnte API endpoint.
     */
    private const FONNTE_URL = 'https://api.fonnte.com/send';

    /**
     * Send a WhatsApp message via Fonnte API.
     *
     * @param  string       $to       Destination number (international format, e.g. 62812...)
     * @param  string       $message  Message body
     * @param  array        $options  Extra Fonnte payload options (device, schedule, etc.)
     * @return array                  Decoded JSON response from Fonnte
     */
    public function send(string $to, string $message, array $options = []): array
    {
        $token  = Setting::get('whatsapp.fonnte_token');
        $device = Setting::get('whatsapp.fonnte_device');

        $payload = array_merge([
            'device'       => $device,
            'destination'  => $to,
            'message'      => $message,
            'responseType' => 'json',
        ], $options);

        $response = Http::withHeaders([
            'Authorization' => $token,
            'Content-Type'  => 'application/json',
        ])->post(self::FONNTE_URL, $payload);

        $result = $response->json() ?? [];

        if (!isset($result['status']) || (isset($result['status']) && $result['status'] !== true && $result['status'] !== 'success')) {
            Log::warning('Fonnte send failed', [
                'to'      => $to,
                'status'  => $response->status(),
                'body'    => $response->body(),
            ]);
        }

        return $result;
    }

    /**
     * Send booking confirmation message to customer.
     */
    public function sendBookingConfirmation(Booking $booking): void
    {
        if (!Setting::get('whatsapp.enable_wa')) {
            return;
        }

        $booking->load(['customer', 'unit', 'driver']);

        $company = Setting::get('company.nama_perusahaan') ?? 'Remobi';

        $message  = "*KONFIRMASI BOOKING - {$company}*\n\n";
        $message .= "Halo {$booking->customer->nama}, booking Anda telah kami terima.\n\n";
        $message .= "*No. Booking:* {$booking->no_booking}\n";
        $message .= "*Unit:* {$booking->unit->merk} {$booking->unit->model} ({$booking->unit->plat_nomor})\n";
        $message .= "*Periode:* {$booking->tgl_mulai?->format('d M Y')} - {$booking->tgl_selesai?->format('d M Y')}\n";
        $message .= "*Durasi:* {$booking->durasi_hari} hari\n";
        if ($booking->driver) {
            $message .= "*Supir:* {$booking->driver->nama}\n";
        }
        $message .= "\n*Rincian Biaya:*\n";
        $message .= "Tarif/hari: Rp" . number_format($booking->tarif_per_hari, 0, ',', '.') . "\n";
        $message .= "Subtotal: Rp" . number_format($booking->subtotal, 0, ',', '.') . "\n";
        if ($booking->ppn_amount > 0) {
            $message .= "PPN ({$booking->ppn_rate}%): Rp" . number_format($booking->ppn_amount, 0, ',', '.') . "\n";
        }
        $message .= "*Total: Rp" . number_format($booking->total, 0, ',', '.') . "*\n";
        if ($booking->dp > 0) {
            $message .= "DP: Rp" . number_format($booking->dp, 0, ',', '.') . "\n";
        }
        $message .= "\nTerima kasih telah memilih {$company}.";

        $this->send($booking->customer->telp, $message);
    }

    /**
     * Send invoice payment reminder to customer.
     */
    public function sendInvoiceReminder(Invoice $invoice): void
    {
        if (!Setting::get('whatsapp.enable_wa')) {
            return;
        }

        $invoice->load('booking.customer');

        $company = Setting::get('company.nama_perusahaan') ?? 'Remobi';

        $message  = "*REMINDER PEMBAYARAN - {$company}*\n\n";
        $message .= "Halo {$invoice->booking->customer->nama}, ini pengingat pembayaran invoice Anda.\n\n";
        $message .= "*No. Invoice:* {$invoice->no_invoice}\n";
        $message .= "*No. Booking:* {$invoice->booking->no_booking}\n";
        $message .= "*DPP:* Rp" . number_format($invoice->dpp, 0, ',', '.') . "\n";
        $message .= "*PPN ({$invoice->ppn_rate}%):* Rp" . number_format($invoice->ppn_amount, 0, ',', '.') . "\n";
        $message .= "*Total Tagihan:* Rp" . number_format($invoice->total, 0, ',', '.') . "\n";
        if ($invoice->due_date) {
            $message .= "*Jatuh Tempo:* " . $invoice->due_date->format('d M Y') . "\n";
        }
        $message .= "\nMohon segera lakukan pembayaran sebelum jatuh tempo.\n";
        $message .= "Terima kasih.";

        $this->send($invoice->booking->customer->telp, $message);
    }

    /**
     * Send serah terima (handover) reminder to customer.
     */
    public function sendSerahTerimaReminder(Booking $booking): void
    {
        if (!Setting::get('whatsapp.enable_wa')) {
            return;
        }

        $booking->load(['customer', 'unit', 'driver']);

        $company = Setting::get('company.nama_perusahaan') ?? 'Remobi';

        $message  = "*PENGINGAT SERAH TERIMA - {$company}*\n\n";
        $message .= "Halo {$booking->customer->nama}, besok adalah jadwal serah terima unit Anda.\n\n";
        $message .= "*No. Booking:* {$booking->no_booking}\n";
        $message .= "*Unit:* {$booking->unit->merk} {$booking->unit->model} ({$booking->unit->plat_nomor})\n";
        $message .= "*Tanggal Mulai:* {$booking->tgl_mulai?->format('d M Y')}\n";
        if ($booking->driver) {
            $message .= "*Supir:* {$booking->driver->nama} ({$booking->driver->telp})\n";
        }
        $message .= "\nMohon hadir tepat waktu untuk proses serah terima.\n";
        $message .= "Terima kasih.";

        $this->send($booking->customer->telp, $message);
    }
}
