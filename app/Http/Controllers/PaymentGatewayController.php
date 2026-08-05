<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Setting;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    public function __construct(protected MidtransService $midtrans)
    {
    }

    /**
     * Create a Midtrans Snap payment for the given payment record.
     * Redirects to the Snap URL for browser requests, returns JSON for API requests.
     */
    public function createPayment(Request $request, Payment $payment)
    {
        // If a payment URL already exists, reuse it
        if ($payment->midtrans_payment_url) {
            return $this->resolveResponse($request, $payment, 'Payment URL already exists.');
        }

        try {
            $result = $this->midtrans->createTransaction($payment);
            $payment->refresh();

            return $this->resolveResponse($request, $payment, 'Midtrans transaction created.');
        } catch (\Throwable $e) {
            return $this->resolveResponse(
                $request,
                $payment,
                'Gagal membuat transaksi Midtrans: ' . $e->getMessage(),
                true,
            );
        }
    }

    /**
     * Handle Midtrans webhook notification (no auth, POST from Midtrans).
     */
    public function webhook(Request $request)
    {
        $data = $request->all();

        try {
            $this->midtrans->handleNotification($data);

            return response()->json(['status' => 'ok'], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Return the current payment status as JSON.
     */
    public function status(Payment $payment)
    {
        return response()->json([
            'payment_id' => $payment->id,
            'jumlah' => $payment->jumlah,
            'tipe' => $payment->tipe,
            'metode' => $payment->metode,
            'midtrans_transaction_id' => $payment->midtrans_transaction_id,
            'midtrans_status' => $payment->midtrans_status,
            'midtrans_payment_url' => $payment->midtrans_payment_url,
        ]);
    }

    /**
     * Resolve the response — redirect for browser, JSON for API.
     */
    protected function resolveResponse(Request $request, Payment $payment, string $message, bool $isError = false)
    {
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'status' => $isError ? 'error' : 'ok',
                'message' => $message,
                'payment_url' => $payment->midtrans_payment_url,
                'midtrans_status' => $payment->midtrans_status,
                'midtrans_transaction_id' => $payment->midtrans_transaction_id,
            ], $isError ? 422 : 200);
        }

        if ($isError) {
            return redirect()
                ->route('payments.show', $payment)
                ->with('error', $message);
        }

        if ($payment->midtrans_payment_url) {
            return redirect()->away($payment->midtrans_payment_url);
        }

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', $message);
    }
}
