<?php

namespace App\Http\Requests\Verification;

use App\Enums\VerificationChannels;
use Illuminate\Foundation\Http\FormRequest;

class VerificationRequest extends FormRequest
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
            'type' => 'required|in:' . VerificationChannels::getImplodedArray(),
            'target' => $this->getTargetValidationRule(),
        ];
    }

    public function messages()
    {
        return [
            'national_id.required' => __('app.api.messages.national_id_required'),
            'type.required' => __('app.api.messages.type_required'),
            'type.in' => __('app.api.validation_messages.invalid_type'),
            'target.required' => $this->getTargetRequiredMessage(),
            'target.unique' => $this->getTargetUniqueMessage(),
            'target.email' => __('app.api.validation_messages.email_invalid'),
            'target.regex' => __('app.api.validation_messages.invalid_number_format'),
        ];
    }




    public function getTargetUniqueMessage()
    {
        return match ($this->type) {
            VerificationChannels::email->value => __('app.api.validation_messages.email_already_registered'),
            VerificationChannels::sms->value => __('app.api.validation_messages.phone_number_already_registered'),
            VerificationChannels::whatsapp->value => __('app.api.validation_messages.whatsapp_number_already_registered'),
        };
    }


    public function getTargetRequiredMessage()
    {
        return match ($this->type) {
            VerificationChannels::email->value => __('app.api.validation_messages.email_required'),
            VerificationChannels::sms->value => __('app.api.validation_messages.phone_number_required'),
            VerificationChannels::whatsapp->value => __('app.api.validation_messages.whatsapp_number_required'),
        };
    }

    public function getTargetValidationRule()
    {
        return match ($this->type) {
            VerificationChannels::email->value => [
                'required',
                'string',
                'email',
                'unique:citizens,email,' . $this->national_id . ',national_id',
            ],

            VerificationChannels::sms->value => [
                'required',
                'string',
                'regex:/^(059|056)\d{7}$/',
                'unique:citizens,phone_number,' . $this->national_id . ',national_id',
            ],

            VerificationChannels::whatsapp->value => [
                'required',
                'string',
                'regex:/^\+[1-9]\d{7,14}$/',
                'unique:citizens,whatsapp_number,' . $this->national_id . ',national_id',
            ],
        };
    }
}
