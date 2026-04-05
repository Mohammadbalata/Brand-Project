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
            "latitude" => "required",
            "longitude" => "required",
            "address" => "required|string",
            "governorate_id" => "required|exists:governorates,id",
            "municipality_id" => "required|exists:municipalities,id",
            "neighborhood_id" => "required|exists:neighborhoods,id",
            "landmark_id" => "required|exists:landmarks,id",
            "street" => "nullable|string",
            "house_number" => "nullable|string",
        ];
    }
}
