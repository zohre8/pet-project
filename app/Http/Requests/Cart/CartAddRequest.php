<?php

namespace App\Http\Requests\Cart;

use Illuminate\Foundation\Http\FormRequest;

class CartAddRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'variant_id' => 'required|exists:product_variants,id',
            'qty' => 'nullable|integer|min:1',
            'extra_services' => 'nullable|array',
            'extra_services.*.id' => 'required_with:extra_services|integer',
            'extra_services.*.title' => 'required_with:extra_services|string',
            'extra_services.*.price' => 'required_with:extra_services|integer|min:0',
        ];
    }
}
