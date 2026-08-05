<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Setting;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function __construct(
        private readonly WhatsAppService $whatsapp,
    ) {}

    /**
     * Send booking confirmation WA to the booking's customer.
     */
    public function sendBookingNotification(Booking $booking)
    {
        if (!Setting::get('whatsapp.enable_wa')) {
            return back()->with('error', 'WhatsApp notification dinonaktifkan.');
        }

        if (empty($booking->customer?->telp)) {
            return back()->with('error', 'Nomor telepon customer tidak tersedia.');
        }

        try {
            $this->whatsapp->sendBookingConfirmation($booking);

            return back()->with('success', 'Notifikasi WhatsApp booking berhasil dikirim.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengirim WhatsApp: ' . $e->getMessage());
        }
    }

    /**
     * Send invoice payment reminder WA to the invoice's customer.
     */
    public function sendInvoiceNotification(Invoice $invoice)
    {
        if (!Setting::get('whatsapp.enable_wa')) {
            return back()->with('error', 'WhatsApp notification dinonaktifkan.');
        }

        if (empty($invoice->booking?->customer?->telp)) {
            return back()->with('error', 'Nomor telepon customer tidak tersedia.');
        }

        try {
            $this->whatsapp->sendInvoiceReminder($invoice);

            return back()->with('success', 'Reminder invoice WhatsApp berhasil dikirim.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengirim WhatsApp: ' . $e->getMessage());
        }
    }

    /**
     * Send a test WA message to a given number.
     */
    public function testMessage(Request $request)
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'min:8'],
        ]);

        if (!Setting::get('whatsapp.enable_wa')) {
            return back()->with('error', 'WhatsApp notification dinonaktifkan.');
        }

        try {
            $this->whatsapp->send($validated['number'], "✅ Tes notifikasi dari " . (Setting::get('company.nama_perusahaan') ?? 'Remobi') . " — koneksi Fonnte berhasil.");

            return back()->with('success', 'Pesan tes berhasil dikirim ke ' . $validated['number']);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengirim pesan tes: ' . $e->getMessage());
        }
    }
}
