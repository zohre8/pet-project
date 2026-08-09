<?php

namespace App\Http\Requests\Checkout;

use Illuminate\Foundation\Http\FormRequest;

class ShippingStepRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'address_id' => 'required|exists:addresses,id',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'shipping_time_slot_id' => 'nullable|exists:shipping_time_slots,id',
        ];
    }

    public function messages()
    {
        return [
            'address_id.required' => 'لطفا آدرس تحویل را انتخاب کنید',
            'shipping_method_id.required' => 'لطفا روش ارسال را انتخاب کنید',
        ];
    }
}
