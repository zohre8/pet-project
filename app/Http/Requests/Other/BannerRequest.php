<?php

namespace App\Http\Requests\Other;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class BannerRequest extends FormRequest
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
                    'link' => 'nullable|url',
                    'photo' => "required|image|mimes:jpeg,jpg,png,webp,gif|max:512",
                    'photo_default' => "nullable|image|mimes:jpeg,jpg,png,webp,gif|max:512",
                ];
            }
            case 'PATCH':
            {
                return [
                    'title' => 'required|max:255',
                    'link' => 'nullable|url',
                    'photo' => "nullable|image|mimes:jpeg,jpg,png,webp,gif|max:512",
                    'photo_default' => "nullable|image|mimes:jpeg,jpg,png,webp,gif|max:512",
                ];
            }
            default:
                break;
        }
    }
}
