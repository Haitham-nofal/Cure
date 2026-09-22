<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->has('doctor_id') && ($this->route('doctor') || $this->route('id'))) {
            $this->merge([
                'doctor_id' => $this->route('doctor') ?? $this->route('id'),
            ]);
        }

        if (blank($this->input('consultation_type'))) {
            $this->merge([
                'consultation_type' => 'in_person',
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'doctor_id' => ['required', 'string', 'uuid', 'exists:doctors,id'],
            'slot_id' => ['required', 'string', 'uuid', 'exists:availabilities,id'],
            'consultation_type' => ['sometimes', 'string', 'in:in_person,video,audio'],
        ];
    }
}
