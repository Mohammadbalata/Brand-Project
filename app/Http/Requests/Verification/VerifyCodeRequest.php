<?php

namespace App\Http\Requests\Verification;

use App\Enums\VerificationChannels;
use Illuminate\Foundation\Http\FormRequest;

class VerifyCodeRequest extends FormRequest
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
            'type' => 'required|in:' . VerificationChannels::email->value . ',' . VerificationChannels::sms->value . ',' . VerificationChannels::whatsapp->value,
            'target' => $this->getTargetValidationRule(),
            'code' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'national_id.required' => __('app.api.messages.national_id_required'),
            'type.required' => __('app.api.messages.type_required'),
            'target.required' => $this->getTargetRequiredMessage(),
            'target.unique' => $this->getTargetUniqueMessage(),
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
            VerificationChannels::email->value => 'required|string|email|unique:citizens,email,' . $this->national_id . ',national_id',
            VerificationChannels::sms->value => 'required|string|phone|unique:citizens,phone_number,' . $this->national_id . ',national_id',
            VerificationChannels::whatsapp->value => 'required|string|phone|unique:citizens,whatsapp_number,' . $this->national_id . ',national_id',
        };
    }
}
