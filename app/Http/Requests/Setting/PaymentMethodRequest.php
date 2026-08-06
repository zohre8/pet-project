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
            'key' => 'required|string|in:' . implode(',', PaymentGatewayFactory::keys()) . '|unique:payment_methods,key,' . $this->route('payment_method'),
            'status' => 'required|in:active,pending',
        ];
    }

    public function messages()
    {
        return [
            'key.in' => 'کلید انتخابی باید یکی از درگاه‌های پیاده‌سازی‌شده در سیستم باشد',
        ];
    }
}
