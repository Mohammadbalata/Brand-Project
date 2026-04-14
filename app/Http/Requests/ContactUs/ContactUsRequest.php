<?php

namespace App\Http\Requests\ContactUs;

use Illuminate\Foundation\Http\FormRequest;

class ContactUsRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('app.api.messages.name_required'),
            'email.required' => __('app.api.messages.email_required'),
            'email.email' => __('app.api.messages.email_invalid'),
            'phone.required' => __('app.api.messages.phone_required'),
            'message.required' => __('app.api.messages.message_required'),
        ];
    }
}
