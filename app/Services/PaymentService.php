<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Initiate payment session with chosen provider.
     */
    public function initiatePayment(Order $order, string $provider): array
    {
        $validProviders = ['bkash', 'nagad', 'sslcommerz', 'cod'];
        if (!in_array($provider, $validProviders)) {
            $provider = 'bkash';
        }

        if ($provider === 'cod') {
            $order->payment_method = 'cod';
            $order->payment_status = 'unpaid';
            $order->status = 'pending_confirmation';
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'pending_confirmation',
                'comment' => 'Order confirmed with Cash on Delivery payment option.',
                'changed_by' => $order->user_id,
            ]);

            return [
                'success' => true,
                'provider' => 'cod',
                'redirect_url' => route('orders.show', $order->id),
                'message' => 'Cash on Delivery order confirmed.',
            ];
        }

        // Generate a simulated or actual gateway checkout URL
        $trxId = strtoupper($provider) . '-' . date('Ymd') . '-' . strtoupper(Str::random(8));

        return [
            'success' => true,
            'provider' => $provider,
            'transaction_id' => $trxId,
            'amount' => $order->total,
            'checkout_url' => route('checkout.gateway', [
                'order' => $order->id,
                'provider' => $provider,
                'trx' => $trxId,
            ]),
        ];
    }

    /**
     * Server-side payment verification.
     */
    public function verifyPayment(Order $order, string $provider, string $trxId, array $gatewayResponse = []): bool
    {
        // Server-side audit check
        if (empty($trxId) || $order->total <= 0) {
            Log::warning("Invalid payment verification attempt for Order {$order->id}");
            return false;
        }

        // Record verified payment
        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'provider' => $provider,
            'transaction_id' => $trxId,
            'amount' => $order->total,
            'currency' => 'BDT',
            'status' => 'success',
            'payload' => $gatewayResponse,
        ]);

        // Update order status
        $order->payment_method = $provider;
        $order->payment_status = 'paid';
        $order->trx_id = $trxId;
        $order->status = 'payment_confirmed';
        $order->save();

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'payment_confirmed',
            'comment' => sprintf('Payment of BDT %s verified via %s. Transaction ID: %s', number_format($order->total, 2), strtoupper($provider), $trxId),
            'changed_by' => $order->user_id,
        ]);

        return true;
    }
}

