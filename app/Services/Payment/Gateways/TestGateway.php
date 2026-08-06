<?php

namespace App\Services\Payment\Gateways;

use App\Models\Order;
use App\Services\Payment\Contracts\PaymentGatewayInterface;
use App\Services\Payment\Contracts\PaymentRedirectResult;
use App\Services\Payment\Contracts\PaymentVerifyResult;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TestGateway implements PaymentGatewayInterface
{
    public function key(): string
    {
        return 'test';
    }

    public function pay(Order $order): PaymentRedirectResult
    {
        $authority = 'TEST-' . strtoupper(Str::random(12));

        return new PaymentRedirectResult(
            redirectUrl: route('front.payment.test.show', [
                'order'     => $order->id,
                'authority' => $authority,
            ]),
            authority: $authority,
        );
    }

    public function verify(Order $order, Request $request): PaymentVerifyResult
    {
        $success = $request->input('result') === 'success';

        return new PaymentVerifyResult(
            success: $success,
            refId: $success ? 'TEST-REF-' . strtoupper(Str::random(8)) : null,
            cardPan: $success ? '6037-****-****-1234' : null,
            message: $success ? 'پرداخت تستی موفق' : 'پرداخت تستی ناموفق',
            rawPayload: $request->all(),
        );
    }
}
