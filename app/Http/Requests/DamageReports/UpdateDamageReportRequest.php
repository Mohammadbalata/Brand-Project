<?php

namespace App\Http\Requests\DamageReports;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDamageReportRequest extends FormRequest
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
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'address' => ['nullable', 'string', 'max:255'],
            'neighborhood_id' => ['nullable', 'integer', 'exists:neighborhoods,id'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'damage_details' => ['nullable', 'json', 'max:1000'],
            'initial_damage_level' => ['nullable', 'string', 'max:255'],
            'beforeWarImage' => ['nullable', 'file', 'image', 'max:5120'],
            'afterWarImage' => ['nullable', 'file', 'image', 'max:5120'],
            'ownershipDocuments' => ['nullable', 'array', 'max:5'],
            'ownershipDocuments.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }
}
