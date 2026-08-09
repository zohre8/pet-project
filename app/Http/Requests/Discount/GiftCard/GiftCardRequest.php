<?php

namespace App\Http\Requests\Discount\GiftCard;

use Illuminate\Foundation\Http\FormRequest;

class GiftCardRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'initial_amount' => 'required|integer|min:1000',
            'expires_at' => 'nullable|date|after:today',
            'status' => 'required|in:active,pending',
        ];
    }
}
