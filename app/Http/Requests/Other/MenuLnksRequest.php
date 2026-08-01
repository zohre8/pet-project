<?php

namespace App\Http\Requests\Other;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class MenuLnksRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
     public function rules(): array
    {
        switch ($this->method()) {
            case 'GET':
            case 'DELETE':
            {
                return [];
            }
            case 'POST':
            {
                return [
                    'title' => 'required|max:255',
                    'title_footer' => 'nullable|max:255',
                    'link' => 'required',
                    'footer'=>'required',
                ];
            }
            case 'PATCH':
            {
                return [
                     'title' => 'required|max:255',
                    'title_footer' => 'nullable|max:255',
                    'link' => 'required',
                    'footer'=>'required',
                ];
            }
            default:
                break;
        }
    }
}
