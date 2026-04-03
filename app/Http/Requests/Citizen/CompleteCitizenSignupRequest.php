<?php

namespace App\Http\Requests\Citizen;

use Illuminate\Foundation\Http\FormRequest;

class CompleteCitizenSignupRequest extends FormRequest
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
            'national_id' => 'required|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'email' => 'required|email|unique:citizens,email',
            'first_name' => 'required|string',
            'father_name' => 'required|string',
            'grandfather_name' => 'required|string',
            'family_name' => 'required|string',
            'password' => 'required|string|min:6',
            'family_members_number' => 'required|integer|min:1',
            'phone_number' => 'required|string|unique:citizens,phone_number',
            'whatsapp_number' => 'required|string|unique:citizens,whatsapp_number',
            'alternate_phone_number' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'national_id.required' => __('app.api.validation_messages.national_id_required'),
            // 'avatar.nullable' => __('app.api.validation_messages.avatar_required'),
            'avatar.image' => __('app.api.validation_messages.avatar_image'),
            'avatar.mimes' => __('app.api.validation_messages.avatar_mimes'),
            'avatar.max' => __('app.api.validation_messages.avatar_max'),
            'first_name.required' => __('app.api.validation_messages.first_name_required'),
            'father_name.required' => __('app.api.validation_messages.father_name_required'),
            'grandfather_name.required' => __('app.api.validation_messages.grandfather_name_required'),
            'family_name.required' => __('app.api.validation_messages.family_name_required'),
            'password.required' => __('app.api.validation_messages.password_required'),
            'password.min' => __('app.api.validation_messages.password_min'),
            'family_members_number.required' => __('app.api.validation_messages.family_members_number_required'),
            'family_members_number.integer' => __('app.api.validation_messages.family_members_number_integer'),
            'family_members_number.min' => __('app.api.validation_messages.family_members_number_min'),
            'phone_number.required' => __('app.api.validation_messages.phone_number_required'),
            'phone_number.unique' => __('app.api.validation_messages.phone_number_already_registered'),
            'email.required' => __('app.api.validation_messages.email_required'),
            'email.email' => __('app.api.validation_messages.email_invalid'),
            'email.unique' => __('app.api.validation_messages.email_already_registered'),
            'whatsapp_number.required' => __('app.api.validation_messages.whatsapp_number_required'),
            'whatsapp_number.string' => __('app.api.validation_messages.whatsapp_number_string'),
            'whatsapp_number.unique' => __('app.api.validation_messages.whatsapp_number_already_registered'),
        ];
    }
}
