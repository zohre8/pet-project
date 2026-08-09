<?php

namespace App\Http\Requests\Wallet;

use Illuminate\Foundation\Http\FormRequest;

class WalletChargeApproveRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'approved_amount' => 'required|integer|min:1',
            'admin_note' => 'nullable|string|max:255',
        ];
    }
}
