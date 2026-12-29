<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Setting;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 30,
            'verify' => false,
        ]);
    }

    /**
     * Create a Midtrans Snap transaction for the given payment.
     *
     * @return array{snap_token: string, redirect_url: string}
     */
    public function createTransaction(Payment $payment): array
    {
        $snapUrl = Setting::get('midtrans.snap_url');
        $serverKey = Setting::get('midtrans.server_key');

        $orderId = $this->generateOrderId($payment);
        $payment->update([
            'midtrans_transaction_id' => $orderId,
            'midtrans_status' => 'pending',
        ]);

        $booking = $payment->booking;
        $customer = $booking?->customer;

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) round((float) $payment->jumlah),
            ],
            'customer_details' => [
                'first_name' => $customer?->nama ?? 'Customer',
                'phone' => $customer?->telp ?? '',
                'email' => '',
            ],
            'item_details' => [
                [
                    'id' => (string) $payment->id,
                    'price' => (int) round((float) $payment->jumlah),
                    'quantity' => 1,
                    'name' => $this->itemLabel($payment),
                ],
            ],
            'callbacks' => [
                'finish' => route('payments.show', $payment),
            ],
        ];

        $response = $this->client->post($snapUrl, [
            'auth' => [$serverKey, ''],
            'json' => $payload,
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);

        $body = json_decode($response->getBody()->getContents(), true);

        $payment->update([
            'midtrans_payment_url' => $body['redirect_url'] ?? null,
        ]);

        return [
            'snap_token' => $body['token'] ?? '',
            'redirect_url' => $body['redirect_url'] ?? '',
        ];
    }

    /**
     * Handle incoming Midtrans webhook notification.
     */
    public function handleNotification(array $data): void
    {
        $orderId = $data['order_id'] ?? null;
        $transactionStatus = $data['transaction_status'] ?? null;
        $fraudStatus = $data['fraud_status'] ?? null;

        if (!$orderId) {
            Log::warning('Midtrans notification missing order_id', $data);
            return;
        }

        // Verifikasi signature Midtrans: sha512(order_id + status_code + gross_amount + server_key)
        $serverKey = (string) Setting::get('midtrans.server_key', '');
        $expected = hash('sha512', $orderId . ($data['status_code'] ?? '') . ($data['gross_amount'] ?? '') . $serverKey);
        $signature = (string) ($data['signature_key'] ?? '');
        if ($serverKey === '' || $signature === '' || !hash_equals($expected, $signature)) {
            Log::warning('Midtrans notification signature mismatch', ['order_id' => $orderId]);
            return;
        }

        $payment = Payment::where('midtrans_transaction_id', $orderId)->first();

        if (!$payment) {
            Log::warning('Midtrans notification: payment not found', ['order_id' => $orderId]);
            return;
        }

        // Determine effective status
        $effectiveStatus = $this->mapStatus($transactionStatus, $fraudStatus);

        $payment->update([
            'midtrans_status' => $effectiveStatus,
        ]);

        // If settlement/capture → mark as paid
        if (in_array($effectiveStatus, ['settlement', 'capture'])) {
            if (!$payment->tgl_bayar) {
                $payment->update(['tgl_bayar' => now()]);
            }
            if (!$payment->referensi) {
                $payment->update(['referensi' => $orderId]);
            }
        }
    }

    /**
     * Query the payment status from Midtrans API.
     *
     * @return array<string, mixed>
     */
    public function getPaymentStatus(string $orderId): array
    {
        $isProduction = Setting::get('midtrans.is_production', false);
        $serverKey = Setting::get('midtrans.server_key');

        $baseUrl = $isProduction
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        $response = $this->client->get("{$baseUrl}/v2/{$orderId}/status", [
            'auth' => [$serverKey, ''],
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * Generate a unique order ID for Midtrans.
     */
    protected function generateOrderId(Payment $payment): string
    {
        return 'PAY-' . str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT) . '-' . time();
    }

    /**
     * Build an item label for the payment.
     */
    protected function itemLabel(Payment $payment): string
    {
        $labels = [
            'dp' => 'DP Rental',
            'pelunasan' => 'Pelunasan Rental',
            'denda' => 'Denda',
            'extra' => 'Biaya Extra',
            'refund' => 'Refund',
        ];

        return $labels[$payment->tipe] ?? 'Pembayaran';
    }

    /**
     * Map Midtrans transaction/fraud status to a single effective status.
     */
    protected function mapStatus(?string $transactionStatus, ?string $fraudStatus): string
    {
        if ($transactionStatus === 'capture') {
            return $fraudStatus === 'challenge' ? 'challenge' : 'capture';
        }

        if ($transactionStatus === 'settlement') {
            return 'settlement';
        }

        if (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'])) {
            return $transactionStatus;
        }

        if ($transactionStatus === 'pending') {
            return 'pending';
        }

        return $transactionStatus ?? 'unknown';
    }
}
