<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCardRequest extends FormRequest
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
        return [
            // "patient_id" => "required|exists:users,id", 
            "card_token" => "required|string",
            "brand" => "required|string|max:50",
            "last4" => "required|numeric|digits:4",
            "is_default" => "boolean",
        ];
    }
}
