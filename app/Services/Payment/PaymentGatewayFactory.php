<?php

namespace App\Services\Payment;

use App\Services\Payment\Contracts\PaymentGatewayInterface;
use App\Services\Payment\Gateways\TestGateway;
use InvalidArgumentException;

class PaymentGatewayFactory
{
    protected static array $gateways = [
        'test' => TestGateway::class,
    ];

    public static function make(string $key): PaymentGatewayInterface
    {
        if (!isset(self::$gateways[$key])) {
            throw new InvalidArgumentException("درگاه پرداخت '{$key}' یافت نشد");
        }

        return app(self::$gateways[$key]);
    }

    public static function keys(): array
    {
        return array_keys(self::$gateways);
    }
}
