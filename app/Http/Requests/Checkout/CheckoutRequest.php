<?php

namespace App\Http\Requests\Checkout;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class CheckoutRequest extends FormRequest
{
    public function authorize()
    {
        return Auth::check();
    }

    public function rules()
    {
        return [
            'address_id' => 'required|exists:addresses,id',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'shipping_time_slot_id' => 'nullable|exists:shipping_time_slots,id',
            'payment_method_key' => 'required|string|exists:payment_methods,key',
        ];
    }

    public function messages()
    {
        return [
            'address_id.required' => 'لطفا آدرس تحویل را انتخاب کنید',
            'shipping_method_id.required' => 'لطفا روش ارسال را انتخاب کنید',
            'payment_method_key.required' => 'لطفا درگاه پرداخت را انتخاب کنید',
        ];
    }
}
