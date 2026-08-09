<?php

namespace App\Http\Requests\Wallet;

use Illuminate\Foundation\Http\FormRequest;

class WalletChargeRequestStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'requested_amount' => 'required|integer|min:10000',
            'receipt' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
        ];
    }
}
