<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'receiver_name' => 'required|string|max:100',
            'receiver_mobile' => 'required|string|max:20',
            'province_id' => 'required|exists:provinces,id',
            'city_id' => 'required|exists:cities,id',
            'address' => 'required|string',
            'postal_code' => 'required|string|max:20',
            'plaque' => 'nullable|string|max:20',
            'unit' => 'nullable|string|max:20',
            'is_default' => 'nullable|boolean',
        ];
    }
}
