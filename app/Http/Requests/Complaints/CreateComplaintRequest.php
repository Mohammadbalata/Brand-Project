<?php

namespace App\Http\Requests\Complaints;

use Illuminate\Foundation\Http\FormRequest;

class CreateComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'damage_report_id' => 'required|integer|exists:damage_reports,id',
            'description' => 'required|string|min:10|max:2000',
            'type' => 'sometimes|string|in:COMPLAINT,OBJECTION',
        ];
    }
}
