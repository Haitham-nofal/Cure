<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SendMessageRequest extends FormRequest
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
            'content'        => 'required_without:media_url|string|nullable',
            'type'           => 'required|in:text,image,audio,file',
            'file'           => 'nullable|file|max:10240',
            'media_url'      => 'nullable|string',
            'file_name'      => 'nullable|string',
            'file_size'      => 'nullable|integer',
            'media_duration' => 'nullable|integer',
            'sender_id'      => 'nullable|uuid', // ضفناها عشان التست المحلي لو تبعت sender_id يمر بدون مشاكل
        ];
    }

    public function messages(): array
    {
        return [
            'content.required_without' => 'يجب كتابة نص الرسالة في حال عدم إرفاق ملف أو ميديا.',
            'type.required'            => 'نوع الرسالة مطلوب.',
            'type.in'                  => 'نوع الرسالة غير مدعوم (يجب أن يكون: text, image, audio, file).',
        ];
    }
}
