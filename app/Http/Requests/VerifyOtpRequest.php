<?php

namespace App\Http\Requests;

use App\Models\Otp;
use App\Services\OtpService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class VerifyOtpRequest extends FormRequest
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
        $routeTypeMap = [
            'auth.google.verify' => 'google-register',
            'auth.register-verify' => 'register',
            'auth.login-verify' => 'login',
            'auth.verify-reset-otp' => 'reset-password',
            'account.delete' => 'delete-account',
        ];

        $routeName = $this->route()?->getName();
        $type = $routeTypeMap[$routeName] ?? $this->input('type');

        if ($type) {
            $this->merge(['type' => $type]);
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
            'phone' => ['required', 'string', 'exists:users,phone'],
            'type' => ['required', 'string', 'in:register,login,reset-password,delete-account,google-register'],
            'code' => ['required', Rule::exists('otps', 'code')->where(function ($query) {
                $query->where('phone', $this->phone)->where('type', $this->type);
            })],
        ];
    }

    public function after(): array
    {
        return [

            function (Validator $validator) {
                if ($this->phone === OtpService::TEST_PHONE && $this->code === OtpService::TEST_CODE) {
                    return;
                }

                $otp = Otp::where('phone', $this->phone)->where('type', $this->type)->first();

                if ($otp && $otp->attempts_count >= 5) {

                    $validator->errors()->add('code', 'Too many wrong attempts!, you have to request another OTP');
                }

                $isExpired = Otp::where('phone', $this->phone)->where('type', $this->type)->where('code', $this->code)->where('expires_at', '<=', now())->exists();

                if ($isExpired) {
                    $validator->errors()->add('code', 'The OTP code has expired.');
                }

                if ($validator->errors()->has('code')) {

                    $otp?->increment('attempts_count');

                    return;
                }
            },
        ];
    }
}
