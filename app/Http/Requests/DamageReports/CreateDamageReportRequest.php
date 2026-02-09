<?php

namespace App\Http\Requests\DamageReports;

use Illuminate\Foundation\Http\FormRequest;

class CreateDamageReportRequest extends FormRequest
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
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'address' => ['required', 'string', 'max:255'],
            'neighborhood_id' => ['required', 'integer', 'exists:neighborhoods,id'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'damage_details' => ['required', 'json', 'max:1000'],
            'before_damage_image' => ['nullable', 'file', 'image', 'max:5120'],
            'after_damage_image' => ['nullable', 'file', 'image', 'max:5120'],
            'ownership_documentss' => ['nullable', 'array', 'max:5'],
            'ownership_documentss.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }
}
