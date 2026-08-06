<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class ShippingMethodRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:150',
            'key' => 'required|string|max:100|unique:shipping_methods,key,' . $this->route('shipping_method'),
            'cost' => 'required|integer|min:0',
            'delivery_days_min' => 'nullable|integer|min:0',
            'delivery_days_max' => 'nullable|integer|min:0',
            'status' => 'required|in:active,pending',
        ];
    }
}
