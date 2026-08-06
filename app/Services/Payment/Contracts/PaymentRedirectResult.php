<?php

namespace App\Services\Payment\Contracts;

class PaymentRedirectResult
{
    public function __construct(
        public readonly string $redirectUrl,
        public readonly ?string $authority = null,
    ) {
    }
}
