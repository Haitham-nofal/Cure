<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'name' => 'string|required|min:4|max:255',
            'email' => 'email|required|unique:users,email',
            'phone' => 'string|required|unique:users,phone',
            'password' => ['required', Password::min(7)->letters()->uncompromised(), 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'These credentials are already in use.',
            'phone.unique' => 'These credentials are already in use.',
        ];
    }
}
