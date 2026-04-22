<?php

namespace App\Http\Requests\Citizen;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCurrentLocationRequest extends FormRequest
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
            "accommodation_place" => "required|in:inside_gaza,outside_gaza",
            "latitude" => "required_if:accommodation_place,inside_gaza",
            "longitude" => "required_if:accommodation_place,inside_gaza",
            "address" => "required|string",
            "governorate_id" => "required_if:accommodation_place,inside_gaza|exists:governorates,id",
            "municipality_id" => "required_if:accommodation_place,inside_gaza|exists:municipalities,id",
            "neighborhood_id" => "required_if:accommodation_place,inside_gaza|exists:neighborhoods,id",
            "landmark_id" => "nullable|exists:landmarks,id",
        ];
    }
}
