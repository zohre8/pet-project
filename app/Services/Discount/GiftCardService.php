<?php

namespace App\Services\Discount;

use App\Models\GiftCard;

class GiftCardService
{
    public function validate(string $code): GiftCard
    {
        $giftCard = GiftCard::active()->where('code', $code)->first();

        if (!$giftCard) {
            throw new \Exception('کد کارت هدیه معتبر نیست');
        }

        if ($giftCard->isExpired()) {
            throw new \Exception('این کارت هدیه منقضی شده است');
        }

        if ($giftCard->balance <= 0) {
            throw new \Exception('موجودی این کارت هدیه به پایان رسیده است');
        }

        return $giftCard;
    }
}
