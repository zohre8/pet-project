<?php

namespace App\Http\Requests\Setting;

use App\Services\Payment\PaymentGatewayFactory;
use Illuminate\Foundation\Http\FormRequest;

class PaymentMethodRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:150',
            'type' => 'required|in:gateway,wallet,cod',
            'key' => [
                'required', 'string',
                'unique:payment_methods,key,' . $this->route('payment_method'),
                function ($attribute, $value, $fail) {
                    if ($this->type === 'gateway' && !in_array($value, PaymentGatewayFactory::keys())) {
                        $fail('برای نوع «درگاه»، کلید باید یکی از درگاه‌های پیاده‌سازی‌شده باشد.');
                    }
                    if ($this->type === 'wallet' && $value !== 'wallet') {
                        $fail('برای نوع «کیف پول»، کلید باید wallet باشد.');
                    }
                    if ($this->type === 'cod' && $value !== 'cod') {
                        $fail('برای نوع «پرداخت درب منزل»، کلید باید cod باشد.');
                    }
                },
            ],
            'status' => 'required|in:active,pending',
        ];
    }
}
