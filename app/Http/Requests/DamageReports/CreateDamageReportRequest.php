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
            'municipality_id' => ['required', 'integer', 'exists:municipalities,id'],
            'governorate_id' => ['required', 'integer', 'exists:governorates,id'],
            'landmark_id' => ['nullable', 'integer', 'exists:landmarks,id'],
            'damage_details' => ['required', 'json'],
            'before_damage_image' => ['nullable', 'file', 'image', 'max:5120'],
            'after_damage_image' => ['nullable', 'file', 'image', 'max:5120'],
            'ownership_documents' => ['nullable', 'array', 'max:5'],
            'ownership_documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }
}



/*
 // Independent Building

            'building_type' => ['required', 'string', 'in:independent_building,apartment_inside_building'],

            'independent_building' => ['required_if:building_type,independent_building', 'array'],
            'independent_building.number_of_floors' => ['required_if:building_type,independent_building', 'integer', 'min:0'],
            'independent_building.ground_floor_area' => ['required_if:building_type,independent_building', 'numeric', 'min:0'],
            'independent_building.common_floor_area' => ['required_if:building_type,independent_building', 'numeric', 'min:0'],
            'independent_building.roof_type' => ['required_if:building_type,independent_building', 'string', 'max:255'],
            'independent_building.wall_type' => ['required_if:building_type,independent_building', 'string', 'max:255'],
            'independent_building.building_age' => ['required_if:building_type,independent_building', 'string', 'max:255'],
            'independent_building.damage_percentage' => ['required_if:building_type,independent_building', 'string', 'max:255'],
            'independent_building.damage_type' => ['required_if:building_type,independent_building', 'string', 'max:255'],
            'independent_building.damage_types' => ['required_if:building_type,independent_building', 'array'],
            'independent_building.is_habitable' => ['required_if:building_type,independent_building', 'string', 'max:255'],
            'independent_building.additional_notes' => ['required_if:building_type,independent_building', 'string'],
            'independent_building.property_type' => ['required_if:building_type,independent_building', 'string', 'max:255'],
            'independent_building.property_owner_name' => ['required_if:building_type,independent_building', 'string', 'max:255'],

            // Apartment Inside Building

            'apartment_inside_building' => ['required_if:building_type,apartment_inside_building', 'array'],
            'apartment_inside_building.floor_number' => ['required_if:building_type,apartment_inside_building', 'integer'],
            'apartment_inside_building.apartment_number' => ['required_if:building_type,apartment_inside_building', 'string', 'max:255'],
            'apartment_inside_building.property_area' => ['required_if:building_type,apartment_inside_building', 'numeric', 'min:0'],
            'apartment_inside_building.property_type' => ['required_if:building_type,apartment_inside_building', 'string', 'max:255'],
            'apartment_inside_building.property_owner_name' => ['required_if:building_type,apartment_inside_building', 'string', 'max:255'],
            'apartment_inside_building.usage_type' => ['required_if:building_type,apartment_inside_building', 'string', 'max:255'],
            'apartment_inside_building.main_building_damage' => ['required_if:building_type,apartment_inside_building', 'string', 'max:255'],
            'apartment_inside_building.main_building_age' => ['required_if:building_type,apartment_inside_building', 'string', 'max:255'],
            'apartment_inside_building.damage_type' => ['required_if:building_type,apartment_inside_building', 'string', 'max:255'],
            'apartment_inside_building.damage_types' => ['required_if:building_type,apartment_inside_building', 'array'],
            'apartment_inside_building.damage_percentage' => ['required_if:building_type,apartment_inside_building', 'string', 'max:255'],
            'apartment_inside_building.is_habitable' => ['required_if:building_type,apartment_inside_building', 'string', 'max:255'],
            'apartment_inside_building.additional_notes' => ['required_if:building_type,apartment_inside_building', 'string'],

            // Residential Building
            'residential_building' => ['required_if:building_type,residential_building', 'array'],
            'residential_building.floors_count' => ['required_if:building_type,residential_building', 'integer', 'min:0'],
            'residential_building.ground_floor_area' => ['required_if:building_type,residential_building', 'numeric', 'min:0'],
            'residential_building.common_floor_area' => ['required_if:building_type,residential_building', 'numeric', 'min:0'],
            'residential_building.apartments_per_floor' => ['required_if:building_type,residential_building', 'integer', 'min:0'],
            'residential_building.property_type' => ['required_if:building_type,residential_building', 'string', 'max:255'],
            'residential_building.property_owner_name' => ['required_if:building_type,residential_building', 'string', 'max:255'],
            'residential_building.building_age' => ['required_if:building_type,residential_building', 'string', 'max:255'],
            'residential_building.usage_type' => ['required_if:building_type,residential_building', 'string', 'max:255'],
            'residential_building.other_usage_type' => ['required_if:building_type,residential_building', 'string', 'max:255'],
            'residential_building.collapsed_floors' => ['required_if:building_type,residential_building', 'integer', 'min:0'],
            'residential_building.partial_collapses' => ['required_if:building_type,residential_building', 'integer', 'min:0'],
            'residential_building.critical_column_damage' => ['required_if:building_type,residential_building', 'boolean'],
            'residential_building.critical_shear_wall_damage' => ['required_if:building_type,residential_building', 'boolean'],
            'residential_building.critical_roof_belts' => ['required_if:building_type,residential_building', 'boolean'],
            'residential_building.damage_type' => ['required_if:building_type,residential_building', 'string', 'max:255'],
            'residential_building.damage_types' => ['required_if:building_type,residential_building', 'array'],
            'residential_building.unusable_floors' => ['required_if:building_type,residential_building', 'integer', 'min:0'],
            'residential_building.damage_percentage' => ['required_if:building_type,residential_building', 'string', 'max:255'],
            'residential_building.is_habitable' => ['required_if:building_type,residential_building', 'string', 'max:255'],
            'residential_building.additional_notes' => ['required_if:building_type,residential_building', 'string'],
            'residential_building.mixed_usage' => ['required_if:building_type,residential_building', 'array'],
            'residential_building.mixed_usage_floors' => ['required_if:building_type,residential_building', 'array'],
            'residential_building.mixed_usage_floors_ground' => ['required_if:building_type,residential_building', 'boolean'],
            'residential_building.mixed_usage_floors_mezzanine' => ['required_if:building_type,residential_building', 'boolean'],
            'residential_building.mixed_usage_floors_roof' => ['required_if:building_type,residential_building', 'boolean'],
            'residential_building.mixed_usage_units' => ['required_if:building_type,residential_building', 'array'],
            'residential_building.mixed_usage_units_ground' => ['required_if:building_type,residential_building', 'array'],
            'residential_building.mixed_usage_units_mezzanine' => ['required_if:building_type,residential_building', 'array'],
            'residential_building.mixed_usage_units_roof' => ['required_if:building_type,residential_building', 'array'],

            // tower
            'tower' => ['required_if:building_type,tower', 'array'],
            'tower.total_floors' => ['required_if:building_type,tower', 'integer', 'min:0'],
            'tower.ground_floor_area' => ['required_if:building_type,tower', 'numeric', 'min:0'],
            'tower.common_floor_area' => ['required_if:building_type,tower', 'numeric', 'min:0'],
            'tower.units_count' => ['required_if:building_type,tower', 'integer', 'min:0'],
            'tower.property_type' => ['required_if:building_type,tower', 'string', 'max:255'],
            'tower.property_owner_name' => ['required_if:building_type,tower', 'string', 'max:255'],
            'tower.building_age' => ['required_if:building_type,tower', 'string', 'max:255'],
            'tower.usage_type' => ['required_if:building_type,tower', 'string', 'max:255'],
            'tower.other_usage_type' => ['required_if:building_type,tower', 'string', 'max:255'],
            'tower.collapsed_floors' => ['required_if:building_type,tower', 'integer', 'min:0'],
            'tower.partial_collapses' => ['required_if:building_type,tower', 'integer', 'min:0'],
            'tower.critical_column_damage' => ['required_if:building_type,tower', 'boolean'],
            'tower.critical_shear_wall_damage' => ['required_if:building_type,tower', 'boolean'],
            'tower.critical_roof_belts' => ['required_if:building_type,tower', 'boolean'],
            'tower.unusable_floors' => ['required_if:building_type,tower', 'integer', 'min:0'],
            'tower.damage_type' => ['required_if:building_type,tower', 'string', 'max:255'],
            'tower.damage_types' => ['required_if:building_type,tower', 'array'],
            'tower.damage_percentage' => ['required_if:building_type,tower', 'string', 'max:255'],
            'tower.is_habitable' => ['required_if:building_type,tower', 'string', 'max:255'],
            'tower.additional_notes' => ['required_if:building_type,tower', 'string'],
            'tower.mixed_usage' => ['required_if:building_type,tower', 'array'],
            'tower.mixed_usage.floors' => ['required_if:building_type,tower', 'array'],
            'tower.mixed_usage.floors.ground' => ['required_if:building_type,tower', 'boolean'],
            'tower.mixed_usage.floors.mezzanine' => ['required_if:building_type,tower', 'boolean'],
            'tower.mixed_usage.floors.roof' => ['required_if:building_type,tower', 'boolean'],
            'tower.mixed_usage.units' => ['required_if:building_type,tower', 'array'],
            'tower.mixed_usage.units.ground' => ['required_if:building_type,tower', 'array'],
            'tower.mixed_usage.units.mezzanine' => ['required_if:building_type,tower', 'array'],
            'tower.mixed_usage.units.roof' => ['required_if:building_type,tower', 'array'],

            // Comp House
            'comp_house' => ['required_if:building_type,comp_house', 'array'],
            'comp_house.property_area' => ['required_if:building_type,comp_house', 'numeric', 'min:0'],
            'comp_house.property_type' => ['required_if:building_type,comp_house', 'string', 'max:255'],
            'comp_house.property_owner_name' => ['required_if:building_type,comp_house', 'string', 'max:255'],
            'comp_house.building_age' => ['required_if:building_type,comp_house', 'string', 'max:255'],
            'comp_house.damage_type' => ['required_if:building_type,comp_house', 'string', 'max:255'],
            'comp_house.damage_types' => ['required_if:building_type,comp_house', 'array'],
            'comp_house.damage_percentage' => ['required_if:building_type,comp_house', 'string', 'max:255'],
            'comp_house.is_habitable' => ['required_if:building_type,comp_house', 'string', 'max:255'],
            'comp_house.additional_notes' => ['required_if:building_type,comp_house', 'string'],

            // Additional Buildings
            'additional_buildings' => ['required_if:building_type,additional_buildings', 'array'],
            'additional_buildings.room_type' => ['required_if:building_type,additional_buildings', 'string', 'max:255'],
            'additional_buildings.other_room_type' => ['required_if:building_type,additional_buildings', 'string', 'max:255'],
            'additional_buildings.property_area' => ['required_if:building_type,additional_buildings', 'numeric', 'min:0'],
            'additional_buildings.floors_count' => ['required_if:building_type,additional_buildings', 'integer', 'min:0'],
            'additional_buildings.common_floor_area' => ['required_if:building_type,additional_buildings', 'numeric', 'min:0'],
            'additional_buildings.construction_type' => ['required_if:building_type,additional_buildings', 'string', 'max:255'],
            'additional_buildings.property_type' => ['required_if:building_type,additional_buildings', 'string', 'max:255'],
            'additional_buildings.property_owner_name' => ['required_if:building_type,additional_buildings', 'string', 'max:255'],
            'additional_buildings.building_age' => ['required_if:building_type,additional_buildings', 'string', 'max:255'],
            'additional_buildings.damage_type' => ['required_if:building_type,additional_buildings', 'string', 'max:255'],
            'additional_buildings.damage_types' => ['required_if:building_type,additional_buildings', 'array'],
            'additional_buildings.damage_percentage' => ['required_if:building_type,additional_buildings', 'string', 'max:255'],
            'additional_buildings.is_habitable' => ['required_if:building_type,additional_buildings', 'string', 'max:255'],
            'additional_buildings.additional_notes' => ['required_if:building_type,additional_buildings', 'string'],
        
*/
