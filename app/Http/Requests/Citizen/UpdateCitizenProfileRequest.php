<?php

namespace App\Http\Requests\Citizen;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCitizenProfileRequest extends FormRequest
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
            'full_name' => 'nullable|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'whatsapp_number' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'family_members_number' => 'nullable|string|max:255',
            'place_of_birth' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:255',
            'marital_status' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'current_location' => 'nullable|string|max:255',
        ];
    }
}
