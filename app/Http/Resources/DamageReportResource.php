<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DamageReportResource extends JsonResource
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
            'report_code' => $this->report_code,
            'citizen_id' => $this->citizen_id,
            'neighborhood_id' => $this->neighborhood_id,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'address' => $this->address,
            'landmark' => $this->landmark,
            'description' => $this->description,
            'initial_damage_level' => $this->initial_damage_level,
            'status' => $this->status,
            'report_process_stage' => $this->report_process_stage,
            'damage_details' => $this->damage_details,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'notes' => NoteResource::collection($this->whenLoaded('notes')),
            'damageAttachments' => DamageAttachmentResource::collection($this->whenLoaded('damageAttachments')),
        ];
    }
}
