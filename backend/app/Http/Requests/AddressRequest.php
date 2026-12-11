<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
         return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
       return ['shortAddress' => 'required|string|regex:/^[A-Za-z]{4}[0-9]{4}$/',];
    }
        public function messages(): array
    {
        return [
            'shortAddress.required' => 'Short address is required.',
            'shortAddress.regex' => 'Short address must contain 4 letters and 4 numbers.',
        ];
    }

}
