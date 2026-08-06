<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\Order\OrderService;
use App\Services\Payment\Contracts\PaymentRedirectResult;
use Illuminate\Http\Request;

class PaymentService
{
    public function __construct(protected OrderService $orderService)
    {
    }

    public function start(Order $order): PaymentRedirectResult
    {
        $gateway = PaymentGatewayFactory::make($order->payment_method_key);

        $result = $gateway->pay($order);

        PaymentTransaction::create([
            'order_id' => $order->id,
            'gateway_key' => $gateway->key(),
            'amount' => $order->total,
            'authority' => $result->authority,
            'status' => 'pending',
            'ip_address' => request()->ip(),
        ]);

        return $result;
    }

    public function verify(Order $order, Request $request): bool
    {
        $gateway = PaymentGatewayFactory::make($order->payment_method_key);

        $transaction = PaymentTransaction::where('order_id', $order->id)
            ->where('gateway_key', $gateway->key())
            ->latest()
            ->first();

        $result = $gateway->verify($order, $request);

        if ($transaction) {
            $transaction->update([
                'status' => $result->success ? 'success' : 'failed',
                'ref_id' => $result->refId,
                'card_pan' => $result->cardPan,
                'description' => $result->message,
                'callback_payload' => $result->rawPayload,
            ]);
        }

        if ($result->success) {
            $this->orderService->markAsPaid($order);
        }

        return $result->success;
    }
}
