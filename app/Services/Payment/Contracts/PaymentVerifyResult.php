<?php

namespace App\Services\Payment\Contracts;

class PaymentVerifyResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $refId = null,
        public readonly ?string $cardPan = null,
        public readonly ?string $message = null,
        public readonly array $rawPayload = [],
    ) {
    }
}
