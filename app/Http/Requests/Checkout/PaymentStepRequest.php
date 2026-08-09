<?php

namespace App\Http\Requests\Checkout;

use Illuminate\Foundation\Http\FormRequest;

class PaymentStepRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'payment_method_key' => 'required|string|exists:payment_methods,key',
        ];
    }

    public function messages()
    {
        return [
            'payment_method_key.required' => 'لطفا درگاه پرداخت را انتخاب کنید',
        ];
    }
}
