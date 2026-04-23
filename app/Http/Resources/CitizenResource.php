<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CitizenResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'national_id' => $this->national_id,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'whatsapp_number' => $this->whatsapp_number,
            'avatar' => $this->avatar,
            'avatar_url' => $this->avatar_url,
            'alternate_phone_number' => $this->alternate_phone_number,
            'mother_name' => $this->mother_name,
            'family_members_number' => $this->family_members_number,
            'place_of_birth' => $this->place_of_birth,
            'country' => $this->country,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'marital_status' => $this->marital_status,
            'status' => $this->status,
            'verification_status' => $this->verification_status,
            'current_location' => [
                'accommodation_place' => $this->accommodation_place,
                'governorate' => $this->whenLoaded('governorate'),
                'municipality' => $this->whenLoaded('municipality'),
                'neighborhood' => $this->whenLoaded('neighborhood'),
                'landmark' => $this->whenLoaded('landmark'),
                'address' => $this->address,
                'latitude' => $this->when($this->latitude, fn() => $this->latitude),
                'longitude' => $this->when($this->longitude, fn() => $this->longitude),
            ],
            'email_verified_at' => $this->email_verified_at,
            'phone_verified_at' => $this->phone_verified_at,
            'whatsapp_verified_at' => $this->whatsapp_verified_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
