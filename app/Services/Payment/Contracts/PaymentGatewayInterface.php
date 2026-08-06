<?php

namespace App\Services\Payment\Contracts;

use App\Models\Order;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function key(): string;

    public function pay(Order $order): PaymentRedirectResult;

    public function verify(Order $order, Request $request): PaymentVerifyResult;
}
